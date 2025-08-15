<?php

    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	if (!isset($_SESSION['datos_sesion']['username'])) {
		header("Location: login.php");
		exit;
	}

    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

    include ( "trae_parametro.php" );
    $ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

    if ( $ambiente_ejecucion==1 ) {
        $titulo_pagina='CAJA (AMBIENTE DE PRUEBAS)';
    } else {
        $titulo_pagina='CAJA';
    }

    $folios_agotados = false;
    $folios_33agotados = false;
    $folios_39agotados = false;
    $mensajefolios="";
    $verifica_folios= "
        SELECT * 
        FROM sii_folios 
        where 
            rut_emi='$rut_emis' and 
            tipodte=33 and 
            vigentes=1 and 
            ambiente=$ambiente_ejecucion
    ";
    $resultado_folios = $conn->query($verifica_folios);
    if ( $resultado_folios->num_rows == 0 ) {
        $folios_33agotados = true;
        $mensajefolios="FACTURAS";
    }    

    $verifica_folios= "
        SELECT * 
        FROM sii_folios 
        where 
            rut_emi='$rut_emis' and 
            tipodte=39 and 
            vigentes=1 and 
            ambiente=$ambiente_ejecucion
    ";
    $resultado_folios = $conn->query($verifica_folios);
    if ( $resultado_folios->num_rows == 0 ) {
        $folios_39agotados = true;
        $mensajefolios="BOLETAS";
    }    

    if ( $folios_33agotados || $folios_39agotados ) {
//      $folios_agotados=true;
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta</title>
    <link href="../estilos/estilosfmlinea.css" type="text/css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="../js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* Estilos aplicados */
        label {
            font-weight: bold;
            color: #555;
            font-size: 14px;
        }
        input, select {
            color: #004085;
            font-weight: normal;
            font-size: 16px;
        }
        input:focus, select:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
        .row.mb-3 {
            margin-bottom: 10px;
        }
        /* 📌 Reducir el tamaño del input de cantidad */
        .cantidad {
            width: 90px !important;
            text-align: center;
        }
        /* 📌 Reducir el tamaño de los inputs */
        .precio-neto, .precio-con-iva {
            width: 130px !important;
            text-align: right;
        }

        /* Efecto hover para resaltar la fila completa */
        #lista_productos tr:hover td {
            background-color: #d3e9ff !important; /* Un celeste claro */
            transition: background-color 0.2s ease-in-out;
        }

        .w-80 { width: 35% !important; }
        .h-80 { height: 35% !important; }

        #procesar_venta {
            background-color: #28a745; /* Verde original */
            border-color: #28a745;
            color: white;
        }

        #procesar_venta:hover {
            background-color: #FF8C00; /* Naranja vibrante para alto contraste */
            border-color: #FF8C00;
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 140, 0, 0.8); /* Sombra naranja */
        }

        #procesar_venta:active {
            background-color: #e67e00; /* Naranja más oscuro al hacer clic */
            border-color: #d97600;
            box-shadow: 0 0 20px rgba(230, 126, 0, 0.9);
            color: #fff;
        }

        .sin-flechas::-webkit-inner-spin-button,
        .sin-flechas::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .sin-flechas {
            appearance: textfield;
        }  

    </style>
</head>
<body onLoad="inicio();">

    <?php $menu=3; ?>

    <?php if ( $menu==1 )  { include "interfaz1.html"; } ?>
    <?php if ( $menu==2 )  { include "interfaz2.html"; } ?>
    <?php if ( $menu==3 )  { include "interfaz_beta.html"; } ?>

    <div id="bottom">
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
            <ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
        </iframe>
    </div>

    <!-- Modal HTML -->
    <div class="modal fade" id="foliosAgotadosModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="background-color: #2c3e50; color: #ecf0f1; border: 3px solid #3498db; border-radius: 10px;">
                <div class="modal-header" style="border-bottom: 1px solid #3498db;">
                    <h5 class="modal-title"><i class="fas fa-exclamation-circle me-2"></i>Aviso Importante</h5>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-4x mb-3" style="color: #e74c3c;"></i>
                    <h4 class="mb-3">¡Se acabaron los folios de <?php echo $mensajefolios; ?> !</h4>
                    <p>Llame al administrador del sistema</p>
                </div>
                <div class="modal-footer justify-content-center" style="border-top: 1px solid #3498db;">
                    <button type="button" class="btn" style="background-color: #3498db; color: #ecf0f1; border: none;" id="btnRedirigir">
                        <i class="fas fa-check me-2"></i>Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        
        <?php if($folios_agotados): ?>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('foliosAgotadosModal');
                const btnRedirigir = document.getElementById('btnRedirigir');
                if (!modalElement || !btnRedirigir) {
                    console.error('No se encontraron los elementos del modal');
                    return;
                }
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
                function redirigir() {
                    try {
                        if (window.parent.document && window.parent.document.getElementsByName('contentFrame').length > 0) {
                            window.parent.document.getElementsByName('contentFrame')[0].src = 'image.html';
                        } 
                        else {
                            window.location.href = 'image.html';
                        }
                    } catch (e) {
                        console.error('Error al redirigir:', e);
                        window.location.href = 'image.html';
                    }
                }
                btnRedirigir.addEventListener('click', redirigir);
                modalElement.addEventListener('hidden.bs.modal', redirigir);
            });
        <?php endif; ?>

        function inicio() {
            document.getElementById("titulo-pvnta").innerText=document.getElementById("titulo_pagina").value;
            $('#venta_rapida').prop('checked', true);
            $('#cliente').val("1"); // Código del cliente genérico
            $('#rut').val("99999999-9").prop("readonly", true);
            $('#razon_social').val("ATENCION RAPIDA").prop("readonly", true);
            $('#giro').val("CONSUMIDOR FINAL").prop("readonly", true);
            $('#direccion').val("DIRECCION CLIENTE").prop("readonly", true);
            $('#comuna').val("COMUNA").prop("readonly", true);
            $('#ciudad').val("CIUDAD").prop("readonly", true);
            $('#email').val("cliente@cliente.cl").prop("readonly", true);
            $('#celular').val("123456789").prop("readonly", true);           
        } 

        $(document).ready(function() {

            let today = new Date().toISOString().split('T')[0]; // Formato YYYY-MM-DD
            $('#fecha_documento').val(today);

            $('#pedido').focus();

            $(document).on('keydown', function(event) {
                if (event.key === "Escape") { // Detecta la tecla Escape
                    $('#producto_sugerencias').hide(); // Oculta el buscador de productos
                    $('#cliente_sugerencias').hide();  // Oculta el buscador de clientes 
                    $('#cliente_busqueda').val(""); // Limpia el campo de búsqueda y lo vuelve a enfocar
                    $('#producto_busqueda').val("").focus(); // Limpia el campo de búsqueda y lo vuelve a enfocar
                }
            });

            $('#limpiar_cliente').click(function() {
                $('#venta_rapida').prop('checked', false);
                $('#cliente_busqueda').val("").focus(); // Limpia el campo de búsqueda y pone el foco
                $('#cliente').val("0");
                $('#rut').val("");
                $('#razon_social').val("");
                $('#giro').val("");
                $('#direccion').val("");
                $('#comuna').val("");
                $('#ciudad').val("");
                $('#email').val("");
                $('#celular').val("");
                $('#guardar_cliente').show(); // Vuelve a mostrar el botón de guardar
                $('#rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular')
                        .prop("readonly", false);
            });

            $('#venta_rapida').change(function() {
                if ($(this).is(':checked')) {
                    // Hacer una solicitud AJAX para obtener los datos del cliente con codcliente = 1
                    $.ajax({
                        url: 'trae_cliente.php', // Archivo PHP que obtiene los datos del cliente
                        type: 'POST',
                        data: { codcliente: 1 }, // Enviar el código del cliente genérico
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                $('#cliente').val(response.data.codcliente);
                                $('#rut').val(response.data.nif).prop("readonly", true);
                                $('#razon_social').val(response.data.nombre).prop("readonly", true);
                                $('#giro').val(response.data.girocliente).prop("readonly", true);
                                $('#direccion').val(response.data.direccion).prop("readonly", true);
                                $('#comuna').val(response.data.localidad).prop("readonly", true);
                                $('#ciudad').val(response.data.codprovincia).prop("readonly", true);
                                $('#email').val(response.data.email).prop("readonly", true);
                                $('#celular').val(response.data.movil).prop("readonly", true);
                            } else {
                                alert("No se encontró el cliente genérico.");
                            }
                        },
                        error: function() {
                            alert("Error al obtener los datos del cliente.");
                        }
                    });
                } else {
                    // Si se desmarca la venta rápida, limpiar los campos y habilitar edición
                    $('#limpiar_cliente').click();
                    $('#rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular')
                        .prop("readonly", false);
                }
            });

            document.addEventListener("keydown", function(event) {
                if (event.key === "F2") {
                    event.preventDefault(); // Evita que se abra la ayuda del navegador
                    console.log("F2 presionado");
            
                    // Aquí puedes ejecutar tu función personalizada
                    miFuncionPersonalizada();
                }
            });
            
            function miFuncionPersonalizada() {
                alert("¡Se presionó F2!");
            }

            $('#procesar_venta').click(function() {
                abrirPopupPago();
            });

      

            // Cuando el usuario escribe en el campo de entrada con id 'cliente_busqueda'
            // Permite al usuario buscar clientes en tiempo real sin recargar la página.
            // Muestra lista de clientes que calzan con el filtro de busqueda para seleccionar uno
            $('#cliente_busqueda').on('input', function() {
                let query = $(this).val();
                if (query.length > 2) {
                    $.post('../backend/buscar_cliente.php', { query: query }, function(data) {
                        $('#cliente_sugerencias').html(data).show();
                    });
                } else {
                    $('#cliente_sugerencias').hide();
                }
            });

            // Detecta el clic en cualquier elemento con la clase 'cliente-item'
            // El clic se hace en la lista de clientes que calzan con el filtro de busqueda para seleccionar uno
            $(document).on('click', '.cliente-item', function() {
                let clienteId = $(this).data('id');
                $('#cliente_busqueda').val($(this).text());
                $('#cliente').val(clienteId);
                $('#cliente_sugerencias').hide();

                $.post('../backend/obtener_direccion.php', { cliente_id: clienteId }, function(data) {
                    try {
                        if (typeof data === "string") {
                            data = JSON.parse(data);
                        }

                        if (data.error) {
                            alert(data.error);
                        } else {
                            // Llenar los datos en la interfaz
                            $('#rut').val(data.rut.trim());
                            $('#razon_social').val(data.razon_social.trim());
                            $('#giro').val(data.giro.trim());
                            $('#direccion').val(data.direccion.trim());
                            $('#comuna').val(data.comuna.trim());
                            $('#ciudad').val(data.ciudad.trim());
                            $('#email').val(data.email.trim());
                            $('#celular').val(data.celular.trim());
                            
                            $('#venta_rapida').prop('checked', false);
                            $('#cliente_busqueda').val("");
                            $('#rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular')
                            .prop("readonly", false);

                        }
                        
                        // 🔹 Después de seleccionar el cliente, mover el foco al campo de búsqueda de productos
                        $('#producto_busqueda').focus();
                        
                    } catch (error) {
                        console.error("❌ Error al procesar JSON:", error);
                        alert("Error en la respuesta del servidor. Revisa la consola.");
                    }
                }).fail(function(jqXHR, textStatus, errorThrown) {
                    console.error("❌ Error en AJAX:", textStatus, errorThrown);
                });
            });

            $('#guardar_cliente').click(function() {

                let cliente_id=$('#cliente').val();

                let clienteData = {
                    id: $('#cliente').val(),
                    rut: $('#rut').val(),
                    razon_social: $('#razon_social').val(),
                    giro: $('#giro').val(),
                    direccion: $('#direccion').val(),
                    comuna: $('#comuna').val(),
                    ciudad: $('#ciudad').val(),
                    email: $('#email').val(),
                    codtarifa: $('#codtarifa').val(),
                    celular: $('#celular').val()
                };

                if ( cliente_id !== '1' ) {

                    $.post('../backend/guardar_cliente.php', clienteData, function(response) {
                        console.log("🔍 Respuesta del servidor:", response);

                        try {
                            if (typeof response === "string") {
                                response = JSON.parse(response);
                            }

                            if (response.status === "success") {
                                alert(response.message);
                                $('#cliente').val(response.codcliente || clienteData.id);
                            } else {
                                alert("❌ Error: " + response.message);
                            }
                        } catch (error) {
                            console.error("❌ Error al procesar JSON:", error, response);
                            alert("Error en la respuesta del servidor.");
                        }
                    }).fail(function(jqXHR, textStatus, errorThrown) {
                        console.error("❌ Error en AJAX:", textStatus, errorThrown);
                        alert("Fallo en la comunicación con el servidor.");
                    });

                } else {
                    alert("Cliente atencion rapida no se modifica...");
                }  

            });

            // Escucha el evento 'input' en el campo '#producto_busqueda'
            // Se busca un articulo que calce con el filtro 
            $(document).on('input', '#producto_busqueda', function() {
                let query = $(this).val().trim();
                if (query.length > 1) {
                    $.post('../backend/buscar_producto.php', { query: query }, function(data) {
                        $('#producto_sugerencias').html(data).show();
                    });
                } else {
                    $('#producto_sugerencias').hide();
                }
            });
            
            // 🔹 Aseguramos que no haya eventos previos que afecten la funcionalidad
            $(document).off('click', '.producto-item');
            $(document).off('click', '.btn-outline-primary, .btn-outline-secondary, .btn-outline-success');

            // 🔹 Deshabilitamos la selección al hacer clic en cualquier parte de la fila (previniendo duplicaciones)
            $(document).on('click', '.producto-item', function(event) {
                event.stopPropagation(); // No propaga el evento al documento
                event.preventDefault(); // Evita cualquier acción predeterminada
            });

            // 🔹 Habilitamos la selección solo cuando se presiona un botón de precio
            $(document).on('click', '.btn-outline-primary, .btn-outline-secondary, .btn-outline-success', function(event) {
                event.preventDefault();
                event.stopPropagation();

                let button = $(this);
                let fila = button.closest('tr'); // Obtiene la fila del producto

                let id = fila.data('id');
                let nombre = fila.data('nombre');
                let sku = fila.data('sku');
                let codigo = fila.data('codigo');
                let precio = parseFloat(button.text().replace('$', '').trim()); // Obtiene el precio desde el botón presionado

                // 🔹 Agregar SIEMPRE un nuevo producto sin verificar si ya existe
                agregarProducto(id, nombre, sku, codigo, precio);

                // 🔹 Limpia el campo de búsqueda y lo vuelve a enfocar
                $('#producto_sugerencias').hide();
                $('#producto_busqueda').val("").focus();
            });

            // Detecta cuando se presiona una tecla en '#producto_busqueda'
            // Sirve para cuando se ingresa un EAn o un SKU 
            $('#producto_busqueda').keypress(function(event) {
                if (event.which == 13) { // Tecla Enter
                    event.preventDefault();
                    let query = $(this).val().trim();
                    if (query.length > 0) {
                        $.post('../backend/buscar_producto.php', { query: query, modo: "json" }, function(data) {
                            if (typeof data === "string") {
                                try {
                                    data = JSON.parse(data);
                                } catch (error) {
                                    console.error("❌ Error al parsear JSON:", error, data);
                                    return;
                                }
                            }

                            if (!Array.isArray(data) || data.length === 0) {
                                alert("⚠ No se encontró el producto.");
                                return;
                            }

                            // 🔹 Agrega automáticamente el primer producto encontrado
                            let producto = data[0];
                            agregarProducto(producto.id, producto.nombre, producto.sku, producto.codigo, producto.precio);

                            // 🔹 Limpia el campo de búsqueda y lo vuelve a enfocar
                            $('#producto_busqueda').val("").focus();
                            $('#producto_sugerencias').hide();

                        }).fail(function(jqXHR, textStatus, errorThrown) {
                            console.error("❌ Error en AJAX:", textStatus, errorThrown);
                        });
                    }
                }
            });     

            // Detecta el clic en un elemento con la clase 'eliminar-producto'
            $(document).on('click', '.eliminar-producto', function() {
                $(this).closest('tr').remove();
                actualizarIndices();
                actualizarTotal(0);
            });

            // Detecta cada vez que el usuario escribe o cambia el valor en el campo descuento.
            $('#descuento').on('input', function() {
                actualizarTotal(0);
            });


            // Detecta si el usuario cambia el valor en campo descvalor ( pesos ).
            $('#descvalor').on('input', function() {
                actualizarTotal(1);
            });

            $('#cliente_busqueda, #rut, #razon_social, #fecha_documento, #direccion, #comuna, #ciudad, #giro, #email, #celular').on('keydown', function(event) {
                if (event.key === 'Enter' || event.which === 13) {  // Detecta tecla Enter
                    return false;                                   // Detiene todo (acción por defecto + propagación)
                }
            });

            $(document).on('keydown', '.subtotal', function(event) {
                if (event.key === 'Enter' || event.which === 13) {  // Detecta tecla Enter
                    event.preventDefault();                         // Detiene la acción por defecto
                    return false;                                   // Detiene la propagación
                }
            });

            $(document).on('keypress', '.precio-neto, .precio-iva, .cantidad', function(event) {
                if (event.which === 13) { // Código de la tecla Enter
                    event.preventDefault(); // Evita que se agregue un nuevo registro
                    $(this).blur(); // Quita el foco del campo para que se registre el cambio

                }
            });

            // Se activa al cambiar el valor de cualquier campo con las clases: .cantidad .precio-neto .precio-iva
            $(document).on('change', '.cantidad, .precio-neto, .precio-iva', function () {

                // Selecciona la fila completa (<tr>) donde ocurrió el cambio
                let fila = $(this).closest('tr');

                // Obtiene el valor del campo cantidad (por defecto 1 si está vacío).
                //let cantidad = parseInt(fila.find('.cantidad').val()) || 1;
                let cantidad = parseFloat(fila.find('.cantidad').val()) || 1.00;                

                // Obtiene el valor del campo precio neto (por defecto 0 si está vacío).
                let precioNeto = parseFloat(fila.find('.precio-neto').val()) || 0;
                
                // 🔹 Si se cambia el precio con IVA, recalcula el neto
                if ($(this).hasClass('precio-iva')) {
                    precioNeto = (parseFloat($(this).val()) / 1.19).toFixed(2);
                    fila.find('.precio-neto').val(precioNeto);
                } else {
                    // 🔹 Calcula el precio con IVA basado en el precio neto
                    let precioConIVA = (precioNeto * 1.19).toFixed(2);
                    fila.find('.precio-iva').val(precioConIVA);
                }

                // 🔹 Calcula el subtotal con el precio neto y la cantidad, queda con coma los decimales
//=====================================================================================
//========= REDONDEO SUBTOTAL
//=====================================================================================
    //          let subtotal = (precioNeto * cantidad).toLocaleString('es-ES', { minimumFractionDigits: 2 });
    //          let subtotal = Math.round(precioNeto * cantidad).toString();
                let subtotal = (precioNeto * cantidad).toFixed(2);
//=====================================================================================

                fila.find('.subtotal').val(`$${subtotal}`);

                actualizarTotal(0);
            });

            $(document).on('change', '.cantidad', function() {
                // Mueve el foco al campo precio-iva de la misma fila
                let campoPrecioIva = $(this).closest('tr').find('.precio-iva');
                if (campoPrecioIva.length > 0) {
                    campoPrecioIva.focus(); // Enfoca el campo
                    campoPrecioIva.select(); // Selecciona el valor actual para sobrescribirlo
                }
//              $('#producto_busqueda').focus();
            });

            $(document).on('keydown', '.cantidad', function(event) {
                // Si el usuario presiona Enter, mover el foco al campo precio-iva
                if (event.key === 'Enter' || event.which === 13) {
                    event.preventDefault(); // Evita el comportamiento por defecto de Enter
                    let campoPrecioIva = $(this).closest('tr').find('.precio-iva');
                    if (campoPrecioIva.length > 0) {
                        campoPrecioIva.focus(); // Enfoca el campo
                        campoPrecioIva.select(); // Selecciona el valor actual para sobrescribirlo
                    }
//                  $('#producto_busqueda').focus();
                }   
            });

            $(document).on('change', '.precio-neto', function() {
                // Mueve el foco al campo precio-iva de la misma fila
                let campoPrecioIva = $(this).closest('tr').find('.precio-iva');
                if (campoPrecioIva.length > 0) {
                    campoPrecioIva.focus(); // Enfoca el campo
                    campoPrecioIva.select(); // Selecciona el valor actual para sobrescribirlo
                }
            });

            $(document).on('keydown', '.precio-neto', function(event) {
                // Si el usuario presiona Enter, mover el foco al campo precio-iva
                if (event.key === 'Enter' || event.which === 13) {
                    event.preventDefault(); // Evita el comportamiento por defecto de Enter
                    let campoPrecioIva = $(this).closest('tr').find('.precio-iva');
                    if (campoPrecioIva.length > 0) {
                        campoPrecioIva.focus(); // Enfoca el campo
                        campoPrecioIva.select(); // Selecciona el valor actual para sobrescribirlo
                    }
                }
            });

            $(document).on('change', '.precio-iva', function() {
                // Mueve el foco al campo de búsqueda de productos
                $('#producto_busqueda').focus();
            });

            $(document).on('keydown', '.precio-iva', function(event) {
                // Si el usuario presiona Enter, mover el foco al campo de búsqueda de productos
                if (event.key === 'Enter' || event.which === 13) {
                    event.preventDefault(); // Evita el comportamiento por defecto de Enter
                    $('#producto_busqueda').focus(); // Enfoca el campo de búsqueda de productos
                }
            });

            $(document).on('keydown', '#producto_busqueda', function(event) {
                // Si el usuario presiona Enter y el campo está vacío
                if ((event.key === 'Enter' || event.which === 13) && $(this).val().trim() === "") {
                    event.preventDefault(); // Evita el comportamiento por defecto de Enter

                    // Mueve el foco al campo de descuento por porcentaje
                    $('#descuento').focus(); // Enfoca el campo
                    $('#descuento').select(); // Selecciona el valor actual para sobrescribirlo
                }
            });

            $(document).on('keydown', '#descuento', function(event) {
                // Si el usuario presiona Enter
                if (event.key === 'Enter' || event.which === 13) {
                    event.preventDefault(); // Evita el comportamiento por defecto de Enter
                    // Muestra el modal de confirmación
                    abrirPopupPago();
                }
            });

            // Cuando el modal se muestra completamente, mover el foco al botón "Aceptar"
            $('#confirmarVentaModal').on('shown.bs.modal', function() {
                $('#confirmarVentaBtn').focus(); // Mueve el foco al botón "Aceptar"
            });

            // Manejar el clic en el botón "Aceptar" del modal
            $('#confirmarVentaBtn').on('click', function() {
                // Cierra el modal
                $('#confirmarVentaModal').modal('hide');

                // Invoca la misma rutina que se ejecuta al presionar el botón GRABAR
                $('#procesar_venta').click(); // Simula un clic en el botón GRABAR
            });

        });

        // FUNCIONES
        
///========================================================================================

// Función para cargar un pedido
function cargarPedido(codPedido) {
    // Limpiar la interfaz primero
    // limpiarInterfaz();

    // Limpiar los campos de entrada
    $('#cliente_busqueda, #rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular').val("");

    // Restablecer valores por defecto
    $('#cliente').val("0");
    $('#descuento').val("0");
    
    // Restaurar la fecha al día actual
    let today = new Date().toISOString().split('T')[0];
    $('#fecha_documento').val(today);

    // Limpiar los totales
    $('#neto').text("$0");
    $('#iva').text("$0");
    $('#total').text("$0");

    // Limpiar Modal de Pago (solo si los elementos existen)
    let montoPagado = document.getElementById("monto_pagado");
    let vuelto = document.getElementById("vuelto");
    
    if (montoPagado) montoPagado.value = 0;
    if (vuelto) vuelto.value = 0;

    // Enfocar nuevamente el campo de cliente
    $('#cliente_busqueda').focus();
    
    // Realizar petición AJAX para obtener los datos del pedido
    $.ajax({
        url: '../backend/obtener_pedido.php',
        type: 'POST',
        data: { codpedido: codPedido },
        dataType: 'json',
        beforeSend: function() {
            // Limpiar antes de hacer la petición
            $('#lista_productos').empty();
        },
        success: function(response) {
            if (response.success) {
                if (!response.cliente) {
                console.error("Datos del cliente no recibidos");
                alert("Error: No se recibieron datos del cliente");
                return;
            }

            // Cargar datos del cliente con validación
            $('#cliente').val(response.pedido.codcliente || "");
            
            // Verifica cada campo antes de asignarlo
            if (response.cliente.rut) $('#rut').val(response.cliente.rut);
            if (response.cliente.razon_social) $('#razon_social').val(response.cliente.razon_social);
            if (response.cliente.giro) $('#giro').val(response.cliente.giro);
            if (response.cliente.direccion) $('#direccion').val(response.cliente.direccion);
            if (response.cliente.comuna) $('#comuna').val(response.cliente.comuna);
            if (response.cliente.ciudad) $('#ciudad').val(response.cliente.ciudad);
            if (response.cliente.email) $('#email').val(response.cliente.email);
            if (response.cliente.celular) $('#celular').val(response.cliente.celular);
            
            // Cargar fecha del pedido
            if (response.pedido.fecha) $('#fecha_documento').val(response.pedido.fecha);
                    
                let productos = [];
                response.detalle.forEach(function(item) {
                    agregarProducto(
                        item.id, 
                        item.nombre,  
                        item.sku,
                        item.codigo, 
                        parseFloat(item.precio), 
                        item.cantidad 
                    );
                    
                    $('#lista_productos tr').each(function() {
                        let producto = {
                            id: $(this).data('id'),
                            cantidad: $(this).find('.cantidad').val(),
                            precio: $(this).find('.precio-neto').val(),
                            precio_iva: $(this).find('.precio-iva').val()
                        };
                        productos.push(producto);
                    });

                    // Establecer cantidad
                    let primeraFila = $('#lista_productos tr:first');
                    primeraFila.find('.cantidad').val(parseFloat(item.cantidad));
                    
                    // Actualizar subtotal
                    primeraFila.find('.precio-neto').trigger('change');
                });
                
                // Cargar descuento si existe
                if (response.pedido.descuentototal) {
                    $('#descvalor').val(response.pedido.descuentototal);
                    $('#descvalor').trigger('input');
                }
                
                let codigo_cliente=response.pedido.codcliente;
                if ( codigo_cliente == '1' ) {
                    $('#rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular')
                    .prop("readonly", true);
                    $('#venta_rapida').prop('checked', true);
                } else {
                    $('#rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular')
                    .prop("readonly", false);
                    $('#venta_rapida').prop('checked', false);
                }   

                $('#producto_busqueda').focus();

            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error("Error en AJAX:", status, error);
            alert("Error al cargar el pedido");
        }
    });
}

// Evento para buscar pedido al presionar Enter
$('#pedido').keypress(function(event) {
    if (event.which == 13) { // Tecla Enter
        event.preventDefault();
        let codPedido = $(this).val().trim();
        if (codPedido.length > 0) {
            cargarPedido(codPedido);
            $('#producto_busqueda').focus();
        } else {
            alert("Ingrese un número de pedido válido");
        }
    }
});

function seleccionarFormato(elemento) {
    let formato = elemento.value;
    localStorage.setItem("formato_impresion", formato );
}

function abrirPopupPago() {

    const modalHTML = `
    <div class="modal fade" id="modalPago" tabindex="-1" aria-labelledby="modalPagoLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0A74DA; color: white;">
                    <h4 class="modal-title fw-bold" id="modalPagoLabel">INGRESE OPCIONES DE PAGO</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formPago" action="" method="post">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="tipo_documento" class="form-label fw-bold fs-5">Tipo de Documento</label>
                                <select class="form-select form-select-lg" onchange="guardarTipoDocumento(this)" id="tipo_documento" name="tipo_documento" required>
                                    <option value="39">Boleta</option>
                                    <option value="33">Factura</option>
                                    <option value="99">Cotizacion</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="monto_total" class="form-label fw-bold fs-5">Monto Total a Pagar</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text fs-4">$</span>
                                    <input type="text" class="form-control text-end fs-4" id="monto_total" name="monto_total" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="medio_pago" class="form-label fw-bold fs-5">Medio de Pago</label>
                                <select class="form-select form-select-lg" id="medio_pago" name="medio_pago" required>
                                    <option value="1">Efectivo</option>
                                    <option value="2">Tarjeta de Débito</option>
                                    <option value="3">Tarjeta de Crédito</option>
                                    <option value="4">Transferencia</option>
                                    <option value="5">Cheque</option>
                                    <option value="6">Credito</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="monto_pagado" class="form-label fw-bold fs-5">Monto</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text fs-4">$</span>
                                    <input type="number" class="form-control text-end fs-4" id="monto_pagado" name="monto_pagado" required>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="medio_pago2" class="form-label fw-bold fs-5">Medio de Pago</label>
                                <select class="form-select form-select-lg" id="medio_pago2" name="medio_pago2" required>
                                    <option value="0">Seleccione Medio Pago</option>
                                    <option value="2">Tarjeta de Débito</option>
                                    <option value="3">Tarjeta de Crédito</option>
                                    <option value="4">Transferencia</option>
                                    <option value="5">Cheque</option>
                                    <option value="6">Credito</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="monto_pagado2" class="form-label fw-bold fs-5">Monto</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text fs-4">$</span>
                                    <input type="number" class="form-control text-end fs-4" id="monto_pagado2" name="monto_pagado2" required>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6"></div>
                            <div class="col-md-6">
                                <label for="vuelto" class="form-label fw-bold fs-5">Vuelto</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text fs-4">$</span>
                                    <input type="text" class="form-control text-end fs-4" id="vuelto" name="vuelto" readonly>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <div class="d-flex justify-content-between w-100">
                        <div class="d-flex align-items-center">
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="formato_impresion" id="pdf" value="1" checked onchange="seleccionarFormato(this);" >
                                <label class="form-check-label fs-5" for="pdf">PDF</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="formato_impresion" id="termica" value="2" onchange="seleccionarFormato(this);" >
                                <label class="form-check-label fs-5" for="termica">TÉRMICA</label>
                            </div>
                        </div>
                        <div>
                            <button type="button" class="btn btn-secondary btn-lg me-2" data-bs-dismiss="modal">Cancelar Venta</button>
                            <button type="button" id="ConfPago" class="btn btn-primary btn-lg" style="background-color: #0A74DA;" onclick="procesarPago()">
                                Imprimir
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>`;
    
    // Agregar al body y mostrar
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    const modalPagoElement = document.getElementById('modalPago');

    modalPago = new bootstrap.Modal(modalPagoElement);

    const textoTotal = $('#total').text().trim();
    const limpio = textoTotal.replace(/[^\d]/g, '');
    const numeroTotal = parseInt(limpio, 10) || 0;         // Convierte a entero

    document.getElementById('monto_total').value = numeroTotal;
    document.getElementById('monto_pagado').addEventListener('input', calcularVuelto);
    
    // Esperar a que el modal esté completamente cargado antes de restaurar la opción seleccionada
    document.getElementById('modalPago').addEventListener('shown.bs.modal', function () {

        let formatoGuardado = localStorage.getItem("formato_impresion");
        if (formatoGuardado) {
            let opcion = document.querySelector(`input[name="formato_impresion"][value="${formatoGuardado}"]`);
            if (opcion) {
                opcion.checked = true;
            }
        }

        const tipoGuardado = localStorage.getItem("tipo_documento");
        if (tipoGuardado) {
            const select = document.getElementById("tipo_documento");
            select.value = tipoGuardado; // Selecciona automáticamente la opción guardada
        }

    });

    modalPago.show();

    setTimeout(() => {
        document.getElementById('tipo_documento').focus();
    }, 300);     

    document.getElementById('tipo_documento').addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Evita que se envíe el formulario si está dentro de uno
            document.getElementById('medio_pago').focus();
        }
    });

    document.getElementById('medio_pago').addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Evita que se envíe el formulario si está dentro de uno
            if (this.value === '1') { // Si es "Efectivo"
                document.getElementById('monto_pagado').focus();
            } else { // Para cualquier otro medio de pago
                document.getElementById('ConfPago').focus();
            }
        }
    });

    document.getElementById('medio_pago2').addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Evita que se envíe el formulario si está dentro de uno
            document.getElementById('ConfPago').focus();
        }
    });    

    document.getElementById('monto_pagado').addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Evita que se envíe el formulario si está dentro de uno
            
            const montoPagadoInput = document.getElementById('monto_pagado2');
            const montoPagado2 = parseFloat(montoPagadoInput.value) || 0;
            if ( montoPagado2==0 ) {
                document.getElementById('ConfPago').focus();
            } else {
                document.getElementById('medio_pago2').focus();
            }
            
        }
    });

    const montoPagadoInput = document.getElementById('monto_pagado');
    const montoTotalInput = document.getElementById('monto_total');
    const montoPagado2Input = document.getElementById('monto_pagado2');

    // Agregar evento de cambio al campo monto_pagado
    montoPagadoInput.addEventListener('input', function() {
        // Obtener los valores como números
        const montoPagado = parseFloat(montoPagadoInput.value) || 0;
        const montoTotal = parseFloat(montoTotalInput.value) || 0;

        // Validar y calcular la diferencia
        if (montoPagado < montoTotal) {
            const diferencia = montoTotal - montoPagado;
            montoPagado2Input.value = diferencia.toFixed(0); // Mostrar con 2 decimales
        } else {
            montoPagado2Input.value = '0';
        }
    });

    // También puedes agregar validación cuando cambia el monto_total
    montoTotalInput.addEventListener('input', function() {
        montoPagadoInput.dispatchEvent(new Event('input'));
    });

}

function guardarTipoDocumento(elemento) {
    const valorSeleccionado = elemento.value;
    localStorage.setItem("tipo_documento", valorSeleccionado);
}

function procesarPago() {
    
    let montoPagado2 = document.getElementById("monto_pagado2").value;
    let montoPagado = document.getElementById("monto_pagado").value;
    let tipodocu = document.getElementById("tipo_documento").value;
    let mediopag = document.getElementById("medio_pago").value;
    let mediopag2 = document.getElementById("medio_pago2").value;

    if ( montoPagado2>0 && mediopag2==0 ) {
        alert("Seleccione segundo medio de pago...");  
        document.getElementById('medio_pago2').focus();
    } else {
        confirmaPago();
        if (modalPago) {
            modalPago.hide(); 
        }
    }

}

function calcularVuelto() {
    const total = parseFloat(document.getElementById('monto_total').value.replace(/\./g, '')) || 0;
    const pagado = parseFloat(document.getElementById('monto_pagado').value) || 0;
    const vuelto = pagado - total;
    
    const vueltoFormateado = new Intl.NumberFormat('es-CL', {
        style: 'decimal',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(vuelto > 0 ? vuelto : 0);
    
    document.getElementById('vuelto').value = vueltoFormateado;
}

    function confirmaPago() {

        let medio_pago2 = document.getElementById("medio_pago2").value;
        let monto_pagado2 = document.getElementById("monto_pagado2").value;

        let montoPagado = document.getElementById("monto_pagado").value;
        let tipodocu = document.getElementById("tipo_documento").value;
        let mediopag = document.getElementById("medio_pago").value;

        let seleccionado = document.querySelector('input[name="formato_impresion"]:checked');
        let donde_imprime = seleccionado.value;
      
        let cliente = $('#cliente').val();

        let metodoPago = mediopag;
        let tipodoc = tipodocu;

        let descuento = $('#descuento').val();
        let descvalor = $('#descvalor').val();
        let productos = [];

        // Datos del cliente editados
        let razon_social = $('#razon_social').val();
        let giro = $('#giro').val();
        let direccion = $('#direccion').val();
        let comuna = $('#comuna').val();
        let ciudad = $('#ciudad').val();
        let email = $('#email').val();
        let celular = $('#celular').val();
        let fecha_documento = $('#fecha_documento').val();
        let pedidoing = $('#pedido').val();

        $('#lista_productos tr').each(function() {
            let producto = {
                id: $(this).data('id'),
                cantidad: $(this).find('.cantidad').val(),
                precio: $(this).find('.precio-neto').val(),
                precio_iva: $(this).find('.precio-iva').val()
            };
            productos.push(producto);
        });
        
        if (cliente == 0) {
            alert("Debe seleccionar un cliente...");
            return;
        }
        if (productos.length === 0) {
            alert("Debe agregar un producto...");
            return;
        }
        if (comuna.length === 0) {
            alert("Debe agregar la comuna...");
            return;
        }
        if (ciudad.length === 0) {
            alert("Debe agregar la ciudad...");
            return;
        }
        if (direccion.length === 0) {
            alert("Debe agregar la direccion...");
            return;
        }
        if (giro.length === 0) {
            alert("Debe agregar el giro...");
            return;
        }
        if (razon_social.length === 0) {
            alert("Debe agregar la razon social...");
            return;
        }
         
        $.post('../backend/procesar_venta_beta.php', {
            cliente: cliente,
            metodo_pago: metodoPago,
            tipodoc: tipodoc,
            descuento: descuento,
            descvalor: descvalor,
            productos: JSON.stringify(productos),
            razon_social: razon_social,
            giro: giro,
            direccion: direccion,
            comuna: comuna,
            ciudad: ciudad,
            email: email,
            pedidoing: pedidoing,
            fecha_documento: fecha_documento,
            celular: celular,
            monto_pagado2: monto_pagado2,
            medio_pago2: medio_pago2
        }).done(function(response) {
            console.log("🔍 Respuesta sin procesar:", response);
            try {
                if (typeof response === "string") {
                    response = JSON.parse(response); // Convertir a JSON si viene como string
                }
                console.log("✅ JSON válido:", response);
                if (response.status === "success") {
                    alert('Documento generado con éxito N°: ' + response.factura_id);

                    if ( tipodoc==99) { // Pedido 
                        window.location.href = 'imprime_ticket.php?idticket=' + response.factura_id;
                    }
                    if ( tipodoc==39) { // Boleta 
                        window.location.href = 'imprime_boleta_pv.php?idboleta=' + response.factura_id;
                    }
                    if ( tipodoc==33) { // Factura 
                        if ( donde_imprime==2 ) { // Termica 
                            window.location.href = 'imprime_factura.php?idfactura=' + response.factura_id;
                        }
                        if ( donde_imprime==1 ) { // PDF 
                            window.open( 'imprime_factura_pdf.php?folio=' + response.factura_id, "","width=550,height=380,scrollbars=yes" );
                        }
                    }
                    limpiarInterfaz();

                } else {
                    if ( response.factura_id==-1 ) { mensajevuelta="Se acavaron los folios..."; }
                    if ( response.factura_id==-2 ) { mensajevuelta="No hay folios definidos..."; }
                    if ( response.factura_id==-3 ) { mensajevuelta="No se actualizo registro de folios..."; }
                    alert( ' ⚠️ Alerta, ' + mensajevuelta ); 
                }
            } catch (error) {
                console.error("❌ Error al parsear JSON:", error, response);
                alert("❌ Error en la respuesta del servidor. Revisa la consola para más detalles.");
            }
        }).fail(function(jqXHR, textStatus, errorThrown) {
            console.error("❌ Error en AJAX:", textStatus, errorThrown);
        });  
    }      

///========================================================================================

        function actualizarIndices() {
            let totalProductos = $('#lista_productos tr').length;
            $('#lista_productos tr').each(function(index) {
                $(this).find('.indice').text(totalProductos - index);
            });
        }

        function agregarProducto(id, nombre, sku, codigo, precio) {

            let totalFilas = $('#lista_productos tr').length + 1;
            if ( totalFilas<60 ) {

                // Calcula el precio con neto
                let precioNeto = ( precio / ( 1 + (19 / 100) ) ).toFixed(2); 

                //=====================================================================================
                //========= REDONDEO SUBTOTAL
                //=====================================================================================
                //  let subtotal = (precioNeto * 1).toLocaleString('es-ES', { minimumFractionDigits: 2 });
                let subtotal = Math.round(precioNeto * 1).toString();
                //=====================================================================================

                //  let precioConIVA = (precio * 1.19).toFixed(2);
                //  let subtotal = (precio * 1).toLocaleString('es-ES', { minimumFractionDigits: 2 });

                // Genera la fila HTML con los datos del producto
                let filaHTML = `
                    <tr data-id="${id}" data-precio="${precio}">
                        <td class="indice"></td>
                        <td>${sku} - ${nombre} - ${codigo}</td>
                        <td><input type='number' class='form-control sin-flechas cantidad text-center' value='1.00' min='1' step='0' style="width: 80px;"></td>                        
                        <td><input type='number' class='form-control sin-flechas precio-neto text-end' value='${precioNeto}' step='0' style="width: 130px;"></td>
                        <td><input type='number' class='form-control sin-flechas precio-iva text-end' value='${precio}' step='0' style="width: 130px;"></td>
                        <td><input type='text' class='form-control subtotal text-end' value='$${subtotal}' readonly style="width: 130px;"></td>
                        <td><button type='button' class='btn btn-danger eliminar-producto'>X</button></td>
                    </tr>
                `;

                // Inserta la fila al principio de la tabla
                $('#lista_productos').prepend(filaHTML);

                // Actualiza los índices y el total después de agregar el producto
                actualizarIndices();
                actualizarTotal(0);

                // 🔹 Mueve el foco al campo de cantidad del último registro agregado
                setTimeout(function() {
                    let campoCantidad = $('#lista_productos tr:first-child .cantidad');
                    if (campoCantidad.length > 0) {
                        campoCantidad.focus(); // Enfoca el campo
                        campoCantidad.select(); // Selecciona el valor actual para sobrescribirlo
                    } else {
                        console.error("El campo de cantidad no se encontró en el DOM.");
                    }
                }, 10); // Pequeño retraso para asegurar que el DOM se haya actualizado
            } else {
                alert( "Maxima cantidad de productos es 59 ..." );
            }    
        }

        // 📌 Función para actualizar los totales generales
        function actualizarTotal( cdesc ) {
            let total = 0;                                      // Variable para acumular el total general                        
            
            // 🔹 Recorre cada fila de productos
            $('#lista_productos tr').each(function () {
                let precioNeto = parseFloat($(this).find('.precio-neto').val()) || 0;
                let cantidad = parseFloat($(this).find('.cantidad').val()) || 1.00; // Ahora acepta decimales
                
                let subtotal = precioNeto * cantidad;
                $(this).find('.subtotal').val(`$${subtotal.toFixed(2)}`); // Muestra siempre 2 decimales
                
                total += subtotal;
            });

            if ( cdesc==1 ) {
                // 🔹 Calcula el porcentaje de descuento
                let descvalor = parseFloat($('#descvalor').val()) || 0;
                let descuentoPorcentaje = total > 0 ? ((descvalor / total) * 100).toFixed(2) : 0;
                $('#descuento').val(descuentoPorcentaje.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
            }    

            // 🔹 Aplica el descuento
            let descuento = parseFloat($('#descuento').val()) || 0;
            let totalDescuento = total * (descuento / 100);

            // **ACTUALIZA el campo descvalor** 
            if ( cdesc==0 ) {
                $('#descvalor').val(totalDescuento.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
            }    

            // 🔹 Calcula Totales, IVA (19%) y redondea sin decimales
//=====================================================================================
//========= REDONDEO SUBTOTAL
//=====================================================================================
//          let neto = Math.round(total - totalDescuento);
            let neto = total - totalDescuento;
//=====================================================================================
            
            //let iva = Math.round(neto * 0.19);
            let iva = neto * 0.19;

            //let totalConIva = Math.round(neto + iva);
            let totalConIva = neto + iva;

            // 🔹 Actualiza los totales formateados con coma decimal
            $('#neto').text(`$${neto.toLocaleString('es-ES', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}`);
            $('#iva').text(`$${iva.toLocaleString('es-ES', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}`);
            $('#total').text(`$${totalConIva.toLocaleString('es-ES', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}`);
        }

        function limpiarInterfaz() {
            console.log("🧹 Limpiando la interfaz...");
            
            // Limpiar los campos de entrada
            $('#cliente_busqueda, #rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular, #pedido').val("");

            // Restablecer valores por defecto
            $('#cliente').val("0");
//            $('#metodo_pago').val("efectivo");
//            $('#tipodoc').val("39"); // Boleta por defecto
            $('#descuento').val("0");
            
            // Limpiar la lista de productos
            $('#lista_productos').empty();

            // Restaurar la fecha al día actual
            let today = new Date().toISOString().split('T')[0];
            $('#fecha_documento').val(today);

            // Limpiar los totales
            $('#neto').text("$0");
            $('#iva').text("$0");
            $('#total').text("$0");

            // Limpia Modal de Pago
            document.getElementById("monto_pagado").value=0;
            document.getElementById("vuelto").value=0;

            // Enfocar nuevamente el campo de cliente
            $('#cliente_busqueda').focus();
        } 
        
    </script>

</body>
</html>
