# Configuración
$folderToWatch = "C:\PrtWrk\PRT1"
$printerName = "SLK-TS400"
$logFile = "C:\xampp\pservice\print-service.log"

# Comandos ESC/POS para reset y limpieza
$resetCommand = [byte[]]@(0x1B, 0x40)   # ESC @ (Reset)
$cleanBuffer = [byte[]]@(0x0C)          # Form Feed (limpiar buffer)

# Función para logging
function Write-Log {
    param ([string]$message)
    $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
    "$timestamp - $message" | Out-File $logFile -Append -Encoding UTF8
}

try {
    Write-Log "=== SERVICIO INICIADO ==="
    
    # Bucle principal
    while ($true) {
        Get-ChildItem "$folderToWatch\*.txt" | ForEach-Object {
            try {
                Write-Log "Procesando: $($_.Name)"
                
                # Leer contenido del archivo como bytes
                $fileContent = [System.IO.File]::ReadAllBytes($_.FullName)
                
                # Agregar comandos de limpieza al inicio
                $printContent = $resetCommand + $cleanBuffer + $fileContent
                
                # Crear archivo temporal modificado
                $tempFile = [System.IO.Path]::GetTempFileName()
                [System.IO.File]::WriteAllBytes($tempFile, $printContent)
                
                # Enviar a impresora
                $retryCount = 0
                $maxRetries = 3
                $success = $false
                
                while (-not $success -and $retryCount -lt $maxRetries) {
                    try {
                        Copy-Item $tempFile "\\localhost\$printerName" -Force
                        $success = $true
                        Write-Log "Impreso correctamente: $($_.Name)"
                    } catch {
                        $retryCount++
                        Write-Log "Intento $retryCount fallido para $($_.Name): $_"
                        Start-Sleep -Milliseconds 500
                    }
                }
                
                # Limpiar archivo temporal
                Remove-Item $tempFile -Force
                
                # Mover a procesados
                $processedFolder = "$folderToWatch\procesados"
                if (-not (Test-Path $processedFolder)) { 
                    New-Item -ItemType Directory -Path $processedFolder | Out-Null 
                }
                Move-Item $_.FullName "$processedFolder\$($_.Name)" -Force
                
            } catch {
                Write-Log "ERROR grave procesando $($_.Name): $_"
            }
        }
        Start-Sleep -Milliseconds 300
    }
} catch {
    Write-Log "ERROR CRÍTICO: $_"
    throw
}