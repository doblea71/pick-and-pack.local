# Script: ServiceTrayMonitor.ps1
# Requiere: PowerShell 5.1+ (Windows 10/11)
# Descripción: Muestra ícono en systray para monitorear/controlar el servicio POSPrinterService

Add-Type -AssemblyName System.Windows.Forms
Add-Type -AssemblyName System.Drawing

# Configuración
$serviceName = "POSPrinterService"
$iconPath = "C:\xampp\pservice\service_icon.ico"  # Cambia por tu ruta de ícono personalizado (opcional)

# Crear ícono en bandeja
$trayIcon = New-Object System.Windows.Forms.NotifyIcon
$trayIcon.Text = "Monitor de Servicio POSPrinterService"

# Usar ícono personalizado o ícono genérico
if (Test-Path $iconPath) {
    $trayIcon.Icon = [System.Drawing.Icon]::ExtractAssociatedIcon($iconPath)
} else {
    # Ícono por defecto (puedes cambiarlo)
    $trayIcon.Icon = [System.Drawing.SystemIcons]::Information
}

# Menú contextual
$contextMenu = New-Object System.Windows.Forms.ContextMenuStrip

# Opciones del menú
$startItem = $contextMenu.Items.Add("Iniciar Servicio")
$stopItem = $contextMenu.Items.Add("Detener Servicio")
$contextMenu.Items.Add("-") # Separador
$exitItem = $contextMenu.Items.Add("Salir")

# Actualizar estado y visibilidad de opciones
function Update-ServiceStatus {
    $service = Get-Service -Name $serviceName -ErrorAction SilentlyContinue
    
    if ($service) {
        $trayIcon.Text = "POSPrinterService: $($service.Status)"
        
        if ($service.Status -eq "Running") {
            $trayIcon.Icon = [System.Drawing.SystemIcons]::Shield
            $startItem.Enabled = $false
            $stopItem.Enabled = $true
        } else {
            $trayIcon.Icon = [System.Drawing.SystemIcons]::Exclamation
            $startItem.Enabled = $true
            $stopItem.Enabled = $false
        }
    } else {
        $trayIcon.Text = "Servicio no encontrado!"
        $trayIcon.Icon = [System.Drawing.SystemIcons]::Error
    }
}

# Eventos del menú
$startItem.Add_Click({
    try {
        Start-Service -Name $serviceName -ErrorAction Stop
        [System.Windows.Forms.MessageBox]::Show("Servicio iniciado correctamente", "Éxito", "OK", "Information")
    } catch {
        [System.Windows.Forms.MessageBox]::Show("Error al iniciar: $_", "Error", "OK", "Error")
    }
    Update-ServiceStatus
})

$stopItem.Add_Click({
    try {
        Stop-Service -Name $serviceName -Force -ErrorAction Stop
        [System.Windows.Forms.MessageBox]::Show("Servicio detenido correctamente", "Éxito", "OK", "Information")
    } catch {
        [System.Windows.Forms.MessageBox]::Show("Error al detener: $_", "Error", "OK", "Error")
    }
    Update-ServiceStatus
})

$exitItem.Add_Click({
    $trayIcon.Visible = $false
    [System.Windows.Forms.Application]::Exit()
})

# Configurar ventana oculta
$form = New-Object System.Windows.Forms.Form
$form.WindowState = "Minimized"
$form.ShowInTaskbar = $false
$form.Visible = $false

# Mostrar ícono
$trayIcon.ContextMenuStrip = $contextMenu
$trayIcon.Visible = $true

# Actualizar estado inicial
Update-ServiceStatus

# Temporizador para actualizar estado cada 5 segundos
$timer = New-Object System.Windows.Forms.Timer
$timer.Interval = 5000  # 5 segundos
$timer.Add_Tick({ Update-ServiceStatus })
$timer.Start()

# Mantener el script en ejecución
[System.Windows.Forms.Application]::Run($form)