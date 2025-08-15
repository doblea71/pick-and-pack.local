<?php

    session_start();
    if (!isset($_SESSION['datos_sesion']['username'])) {
		header("Location: login.php");
		exit;
	}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración de Inventario</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .modal-header {
            background-color: #0A74DA;
            color: #F9F9F9;
        }
        .btn-primary {
            background-color: #0A74DA;
            border-color: #0A74DA;
        }
        .btn-warning {
            background-color: #FF8C00;
            border-color: #FF8C00;
            color: white;
        }
        body {
            background-color: #F9F9F9;
            color: #333333;
        }
        .form-check-input:checked {
            background-color: #0A74DA;
            border-color: #0A74DA;
        }
        #loadingSpinner {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
        }
    </style>
</head>
<body>
    <!-- Spinner de carga -->
    <div id="loadingSpinner" class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Cargando...</span>
    </div>

    <!-- Modal de Configuración de Inventario -->
    <div class="modal fade" id="configInventarioModal" tabindex="-1" aria-labelledby="configInventarioModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="configInventarioModalLabel">Configuración de Movimiento de Inventario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formConfigInventario">
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="restaFactura" name="restaFactura" value="on">
                            <label class="form-check-label" for="restaFactura">Resta inventario x Factura</label>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="restaBoleta" name="restaBoleta" value="on">
                            <label class="form-check-label" for="restaBoleta">Resta inventario x Boleta</label>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="restaGuia" name="restaGuia" value="on">
                            <label class="form-check-label" for="restaGuia">Resta inventario x Guía de Despacho</label>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="restaPedido" name="restaPedido" value="on">
                            <label class="form-check-label" for="restaPedido">Resta inventario x Pedido en Caja</label>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="sumaNotaCredito" name="sumaNotaCredito" value="on">
                            <label class="form-check-label" for="sumaNotaCredito">Suma Inventario x Nota de Crédito</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
                    <button onclick="guardarConfiguracion();" class="btn btn-primary">
                        Guardar Configuración
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
 
        $(document).ready(function() {
            // Primero configuramos el evento para cargar la configuración
            $('#configInventarioModal').on('show.bs.modal', function() {
                cargarConfiguracion();
            });
            
            // Configurar evento para redireccionar al cerrar
            $('#configInventarioModal').on('hidden.bs.modal', function() {
                redirectToAdmin();
            });

            // Luego mostramos la modal
            var myModal = new bootstrap.Modal(document.getElementById('configInventarioModal'));
            myModal.show();
        });
        
        function cargarConfiguracion() {
            $('#loadingSpinner').show();
            
            $.ajax({
                url: 'cargar_config_inventario.php',
                type: 'GET',
                dataType: 'json',
                success: function(config) {
                    $('#restaFactura').prop('checked', config.restaFactura);
                    $('#restaBoleta').prop('checked', config.restaBoleta);
                    $('#restaGuia').prop('checked', config.restaGuia);  
                    $('#restaPedido').prop('checked', config.restaPedido);
                    $('#sumaNotaCredito').prop('checked', config.sumaNotaCredito);
                    $('#loadingSpinner').hide();
                },
                error: function() {
                    alert('Error al cargar configuración');
                    $('#loadingSpinner').hide();
                }
            });
        }

        function guardarConfiguracion() {
            const form = document.getElementById('formConfigInventario'); // Asegúrate que tu form tiene este ID
            const formData = new FormData(form);

            fetch('guardar_config_inventario.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alert(data.success ? 'Configuración guardada' : 'Error: ' + data.message);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error de conexión');
            });
        }

        function redirectToAdmin() {
            try {
                // 1. Intenta acceder directamente al frame (para frames tradicionales)
                if (window.frames && window.frames['contentFrame']) {
                    window.frames['contentFrame'].location.href = 'image.html';
                    return;
                }
                
                // 2. Busca iframes en el documento actual
                const iframe = document.querySelector('iframe[name="contentFrame"]');
                if (iframe) {
                    iframe.src = 'image.html';
                    return;
                }
                
                // 3. Si está en un frame superior (para páginas embebidas)
                if (window.parent && window.parent.frames['contentFrame']) {
                    window.parent.frames['contentFrame'].location.href = 'image.html';
                    return;
                }
                
                // 4. Busca el enlace de administración para hacer click
                const adminLink = document.querySelector('a[href="image.html"][target="contentFrame"]');
                if (adminLink) {
                    adminLink.click();
                    return;
                }
                
                // 5. Si nada funciona, abre en nueva pestaña como último recurso
                console.warn('Redirección alternativa: abriendo image.html en nueva pestaña');
                window.open('image.html', '_blank');
                
            } catch (error) {
                console.error('Error en redirectToAdmin:', error);
                // Redirección de emergencia
                window.location.href = 'image.html';
            }
        }

    </script>
</body>
</html>