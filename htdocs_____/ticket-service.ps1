# CONFIGURACIÓN PRINCIPAL
$folderToWatch = "C:\PrtWrk\PRT1"
$printerName = "SLK-TS400"  # Nombre exacto de tu impresora
$logFile = "C:\PrtWrk\printer-service.log"

# FUNCIÓN PARA LOG
function Write-Log {
    param ([string]$message)
    $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
    "$timestamp - $message" | Out-File $logFile -Append
}

# FUNCIÓN DE IMPRESIÓN MEJORADA
function Send-ToPrinter {
    param ([string]$filePath)
    
    try {
        # Esperar a que el archivo esté completamente escrito
        $timeout = 10  # segundos máximo de espera
        $startTime = Get-Date
        $lastSize = -1
        
        while (((Get-Date) - $startTime).TotalSeconds -lt $timeout) {
            $currentSize = (Get-Item $filePath).Length
            if ($currentSize -eq $lastSize -and $currentSize -gt 0) { break }
            $lastSize = $currentSize
            Start-Sleep -Milliseconds 100
        }

        # Usar Copy-Item que sabemos que funciona
        $printerPath = "\\localhost\$printerName"
        Copy-Item $filePath $printerPath -Force
        
        Write-Log "Impresión exitosa: $(Split-Path $filePath -Leaf)"
        return $true
    } catch {
        Write-Log "ERROR al imprimir $(Split-Path $filePath -Leaf): $_"
        return $false
    }
}

# CONFIGURAR EL MONITOR
$watcher = New-Object System.IO.FileSystemWatcher
$watcher.Path = $folderToWatch
$watcher.Filter = "*.prn"
$watcher.NotifyFilter = [System.IO.NotifyFilters]'FileName, LastWrite'
$watcher.IncludeSubdirectories = $false

# ACCIÓN AL DETECTAR ARCHIVO
$action = {
    $filePath = $Event.SourceEventArgs.FullPath
    $fileName = $Event.SourceEventArgs.Name
    
    try {
        Write-Log "Detectado nuevo ticket: $fileName"
        
        # Intentar imprimir hasta 3 veces
        $maxRetries = 3
        $retryCount = 0
        $printed = $false
        
        while (-not $printed -and $retryCount -lt $maxRetries) {
            $printed = Send-ToPrinter $filePath
            if (-not $printed) {
                $retryCount++
                Start-Sleep -Seconds 1
            }
        }
        
        # Mover a procesados (si se imprimió) o a errores
        $destinationFolder = if ($printed) { "procesados" } else { "errores" }
        $destinationPath = Join-Path (Split-Path $filePath) $destinationFolder
        
        if (-not (Test-Path $destinationPath)) {
            New-Item -ItemType Directory -Path $destinationPath | Out-Null
        }
        
        Move-Item $filePath (Join-Path $destinationPath $fileName) -Force
    } catch {
        Write-Log "ERROR CRÍTICO procesando $fileName : $_"
    }
}

# INICIAR MONITOREO
Register-ObjectEvent $watcher "Created" -Action $action -SourceIdentifier "FileCreated"
Write-Log "==== SERVICIO INICIADO ===="
Write-Log "Monitorizando: $folderToWatch"
Write-Log "Impresora destino: $printerName"

# MANTENER EL SCRIPT EJECUTANDO
try {
    do {
        Start-Sleep -Seconds 10
    } while ($true)
} finally {
    Unregister-Event -SourceIdentifier "FileCreated"
    $watcher.Dispose()
    Write-Log "==== SERVICIO DETENIDO ===="
}