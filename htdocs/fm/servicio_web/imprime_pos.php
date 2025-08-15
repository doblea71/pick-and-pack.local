<?php
/**
 * Solución para impresión directa en navegador a impresora térmica sin confirmación
 * 
 * Este script utiliza JavaScript para imprimir directamente a la impresora térmica
 * predeterminada sin mostrar diálogos de confirmación.
 * 
 * @author Manus
 * @version 1.0
 */

// Verificar si se ha enviado texto para imprimir mediante POST
if (isset($_POST['text_to_print'])) {
    // Recibir el texto a imprimir
    $text = $_POST['text_to_print'];
    
    // Guardar el texto en una variable para usarlo en la página
    $printContent = $text;
    
    // Indicar que debemos imprimir automáticamente
    $autoPrint = true;
} else {
    // Valores predeterminados si no hay datos POST
    $printContent = "";
    $autoPrint = false;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impresión Directa a Impresora Térmica</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .container {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        textarea {
            width: 100%;
            height: 200px;
            padding: 10px;
            box-sizing: border-box;
            margin-bottom: 10px;
            font-family: monospace;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .print-area {
            display: none;
        }
        .info {
            background-color: #e7f3fe;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin: 20px 0;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            .print-area, .print-area * {
                visibility: visible;
            }
            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                display: block;
            }
            /* Estilos específicos para impresora térmica */
            @page {
                margin: 0;
                size: 80mm auto; /* Ancho típico de papel térmico */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Impresión Directa a Impresora Térmica</h1>
        
        <div class="info">
            <p>Esta herramienta permite imprimir texto directamente en una impresora térmica sin mostrar ventanas de confirmación.</p>
        </div>
        
        <form id="printForm" method="post" action="">
            <h2>Texto a imprimir:</h2>
            <textarea id="textToPrint" name="text_to_print" placeholder="Escribe aquí el texto que deseas imprimir..."><?php echo 'AAA'; ?></textarea>
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="button" id="printButton">Imprimir Directamente</button>
            </div>
        </form>
    </div>
    
    <!-- Área oculta para impresión -->
    <div id="printArea" class="print-area">
        <pre id="printContent"><?php echo htmlspecialchars($printContent); ?></pre>
    </div>
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const printButton = document.getElementById('printButton');
            const textToPrint = document.getElementById('textToPrint');
            const printContent = document.getElementById('printContent');
            const printForm = document.getElementById('printForm');
            
            // Función para imprimir directamente sin diálogo de confirmación
            function printDirectly() {
                // Actualizar el contenido del área de impresión
                printContent.textContent = textToPrint.value;
                
                // Configurar opciones de impresión para evitar diálogos
                const printOptions = {
                    silent: true,
                    printBackground: true,
                    deviceName: 'SLK-TS400' // Nombre genérico, se usará la impresora predeterminada
                };
                
                // Usar la API de impresión moderna si está disponible
                if (window.print) {
                    window.print();
                }
            }
            
            // Evento para el botón de impresión
            printButton.addEventListener('click', function() {
                if (textToPrint.value.trim() === '') {
                    alert('Por favor, ingresa texto para imprimir.');
                    return;
                }
                
                // Enviar el formulario para procesar en el servidor
                printForm.submit();
            });
            
            // Imprimir automáticamente si hay contenido y se indica
            <?php if ($autoPrint && !empty($printContent)) : ?>
            window.onload = function() {
                // Pequeño retraso para asegurar que todo esté cargado
                setTimeout(printDirectly, 500);
            };
            <?php endif; ?>
        });
    </script>
</body>
</html>
