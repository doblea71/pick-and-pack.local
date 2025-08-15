#Requires -RunAsAdministrator
# Instalador Automático de Servicio de Impresión Térmica

param(
    [string]$printerName = "SLK-TS400",
    [string]$folderBase = "C:\PrtWrk\PRT1"
)

$ErrorActionPreference = 'Stop'
$serviceName = "PrintServiceTermica"
$nssmUrl = "https://nssm.cc/ci/nssm-2.24-101-g897c7ad.zip"
$logFile = "$folderBase\install.log"

# Función de logging
function Write-Log {
    param([string]$message)
    $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
    "$timestamp - $message" | Out-File $logFile -Append -Encoding UTF8
    Write-Host $message -ForegroundColor Cyan
}

try {
    # Verificar sistema operativo
    if ([System.Environment]::OSVersion.Version -lt [Version]"6.1") {
        throw "Sistema no compatible. Requiere Windows 7 SP1 o superior"
    }

    # Crear estructura de carpetas
    Write-Log "=== INICIO DE INSTALACIÓN ==="
    Write-Log "Creando estructura de carpetas..."
    $folders = @(
        $folderBase,
        "$folderBase\procesados",
        "$folderBase\scripts",
        "$folderBase\temp"
    )
    
    foreach ($folder in $folders) {
        if (-not (Test-Path $folder)) {
            New-Item -Path $folder -ItemType Directory -Force | Out-Null
            Write-Log "Carpeta creada: $folder"
        }
    }

    # Descargar e instalar NSSM (gestor de servicios)
    Write-Log "Instalando NSSM..."
    $nssmPath = "$folderBase\nssm"
    if (-not (Test-Path "$nssmPath\nssm.exe")) {
        New-Item -Path $nssmPath -ItemType Directory -Force | Out-Null
        $tempZip = "$env:TEMP\nssm.zip"
        
        # Descargar NSSM
        Invoke-WebRequest -Uri $nssmUrl -OutFile $tempZip -UseBasicParsing
        
        # Extraer
        Expand-Archive -Path $tempZip -DestinationPath $nssmPath -Force
        Remove-Item $tempZip -Force
        
        Write-Log "NSSM instalado en: $nssmPath"
    }

    # Crear script de servicio
    $scriptPath = "$folderBase\scripts\PrintService.ps1"
    Write-Log "Creando servicio en: $scriptPath"

    @'
# Configuración
$folderToWatch = "$folderBase"
$printerName = "$printerName"
$logFile = "$folderBase\print-service.log"

# Comandos ESC/POS esenciales
$resetCommand = [byte[]]@(0x1B, 0x40)  # ESC @ (Reset completo)
$cleanBuffer = [byte[]]@(0x0C)          # Form Feed (limpia buffer)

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
                Move-Item $_.FullName "$processedFolder\$($_.Name)" -Force -ErrorAction SilentlyContinue
                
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
'@ | Set-Content -Path $scriptPath -Encoding UTF8

    # Reemplazar variables en el script
    (Get-Content $scriptPath) -replace '\$folderBase', $folderBase | Set-Content $scriptPath
    (Get-Content $scriptPath) -replace '\$printerName', $printerName | Set-Content $scriptPath

    # Configurar el servicio con NSSM
    Write-Log "Configurando servicio Windows..."
    $nssmExe = "$nssmPath\nssm.exe"

    # Detener y eliminar servicio si existe
    if (Get-Service $serviceName -ErrorAction SilentlyContinue) {
        Stop-Service $serviceName -Force
        Start-Sleep -Seconds 2
        & $nssmExe remove $serviceName confirm
    }

    # Crear nuevo servicio
    & $nssmExe install $serviceName "C:\Windows\System32\WindowsPowerShell\v1.0\powershell.exe" "-ExecutionPolicy Bypass -File `"$scriptPath`""
    & $nssmExe set $serviceName AppDirectory "$folderBase"
    & $nssmExe set $serviceName Description "Servicio de impresión automática para boletas térmicas"
    & $nssmExe set $serviceName Start SERVICE_AUTO_START
    & $nssmExe set $serviceName AppStdout "$folderBase\service.log"
    & $nssmExe set $serviceName AppStderr "$folderBase\service-error.log"
    & $nssmExe set $serviceName AppRotateFiles 1
    & $nssmExe set $serviceName AppRotateOnline 1
    & $nssmExe set $serviceName AppRotateSeconds 86400
    & $nssmExe set $serviceName AppRotateBytes 1048576

    # Configurar permisos
    Write-Log "Configurando permisos..."
    $acl = Get-Acl $folderBase
    $rule = New-Object System.Security.AccessControl.FileSystemAccessRule(
        "Todos", 
        "Modify", 
        "ContainerInherit,ObjectInherit", 
        "None", 
        "Allow"
    )
    $acl.AddAccessRule($rule)
    Set-Acl -Path $folderBase -AclObject $acl

    # Iniciar servicio
    Write-Log "Iniciando servicio..."
    Start-Service $serviceName

    # Crear acceso directo en escritorio
    $shortcutPath = [System.IO.Path]::Combine([Environment]::GetFolderPath('Desktop'), "Carpeta de Impresión.lnk")
    $shell = New-Object -ComObject WScript.Shell
    $shortcut = $shell.CreateShortcut($shortcutPath)
    $shortcut.TargetPath = $folderBase
    $shortcut.Save()

    Write-Log "Instalación completada exitosamente!"
    Write-Host "`n=== INSTALACIÓN EXITOSA ===" -ForegroundColor Green
    Write-Host "Servicio: $serviceName"
    Write-Host "Carpeta monitoreada: $folderBase"
    Write-Host "Acceso directo creado en el escritorio"
    Write-Host "`nReinicie el servicio desde: services.msc" -ForegroundColor Yellow

} catch {
    $errorMsg = "Error en instalación: $_"
    Write-Log $errorMsg
    Write-Host $errorMsg -ForegroundColor Red
    exit 1
}