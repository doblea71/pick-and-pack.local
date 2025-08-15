<?php

    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

	session_start();
	if (!isset($_SESSION['datos_sesion']['username'])) {
		header("Location: login.php");
		exit;
	}

    $rut_emis = $_SESSION['datos_sesion']['rut_emisor'];
    $loc_emp  = $_SESSION['datos_sesion']['loc_emp'];

    include ( "trae_parametro.php" );
    $ambiente_ejecucion = paramx( "$rut_emis", $loc_emp,'AMBIENTE', 'valor');

    if ( $ambiente_ejecucion==1 ) {
        $titulo_pagina='PUNTO DE ATENCIÓN (AMBIENTE DE PRUEBAS)';
    } else {
        $titulo_pagina='PUNTO DE ATENCIÓN';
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

    </style>
</head>
<body onLoad="inicio();">

    <?php $menu=3; ?>

    <?php if ( $menu==1 )  { include "interfaz1.html"; } ?>
    <?php if ( $menu==2 )  { include "interfaz2.html"; } ?>
    <?php if ( $menu==3 )  { include "interfaz3.html"; } ?>

    <div id="bottom">
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
            <ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
        </iframe>
    </div>

    <script>
        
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

            $('#cliente_busqueda').focus();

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
            });

            $('#venta_rapida').change(function() {
                if ($(this).is(':checked')) {
                    // Habilitar venta rápida, se cargan datos de un cliente genérico
                    $('#cliente_busqueda').val("");
                    $('#cliente').val("1"); // Código del cliente genérico
                    $('#rut').val("99999999-9").prop("readonly", true);
                    $('#razon_social').val("ATENCION RAPIDA").prop("readonly", true);
                    $('#giro').val("CONSUMIDOR FINAL").prop("readonly", true);
                    $('#direccion').val("DIRECCION CLIENTE").prop("readonly", true);
                    $('#comuna').val("COMUNA").prop("readonly", true);
                    $('#ciudad').val("CIUDAD").prop("readonly", true);
                    $('#email').val("cliente@cliente.cl").prop("readonly", true);
                    $('#celular').val("123456789").prop("readonly", true);
                } else {
                    // Deshabilitar venta rápida, limpiar los campos y permitir edición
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

            $(document).on('click', '#ConfPago', function() {

                let montoPagado = document.getElementById("monto_pagado").value;
                let tipodocu = document.getElementById("tipo_documento").value;
                let mediopag = document.getElementById("medio_pago").value;

                let seleccionado = document.querySelector('input[name="formato_impresion"]:checked');
                let donde_imprime = seleccionado.value;
              
                let cliente = $('#cliente').val();

// alert( "tipodocu : "+tipodocu+" mediopag : "+mediopag+" cliente : "+cliente );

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
                    alert("Debe seleccionar un cliente.");
                    return;
                }
                if (productos.length === 0) {
                    alert("Debe agregar al menos un producto.");
                    return;
                }
                 
                $.post('../backend/procesar_venta.php', {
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
                    fecha_documento: fecha_documento,
                    celular: celular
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
                                window.location.href = 'imprime_factura.php?idfactura=' + response.factura_id;
                            }
                            limpiarInterfaz();

                        } else {
                            if ( response.factura_id==-1 ) { mensajevuelta="Se acavaron los folios..."; }
                            if ( response.factura_id==-2 ) { mensajevuelta="No hay folios definidos..."; }
                            if ( response.factura_id==-3 ) { mensajevuelta="No se actualizo registro de folios..."; }
                            alert('❌ Error: ' + mensajevuelta );
                        }
                    } catch (error) {
                        console.error("❌ Error al parsear JSON:", error, response);
                        alert("❌ Error en la respuesta del servidor. Revisa la consola para más detalles.");
                    }
                }).fail(function(jqXHR, textStatus, errorThrown) {
                    console.error("❌ Error en AJAX:", textStatus, errorThrown);
                });  
                               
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
                let clienteData = {
                    id: $('#cliente').val(),
                    rut: $('#rut').val(),
                    razon_social: $('#razon_social').val(),
                    giro: $('#giro').val(),
                    direccion: $('#direccion').val(),
                    comuna: $('#comuna').val(),
                    ciudad: $('#ciudad').val(),
                    email: $('#email').val(),
                    celular: $('#celular').val()
                };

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
            });

            // Escucha el evento 'input' en el campo '#producto_busqueda'
            // Se busca un articulo que calce con el filtro 
            $(document).on('input', '#producto_busqueda', function() {
                let query = $(this).val().trim();
                if (query.length > 2) {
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
                let cantidad = parseInt(fila.find('.cantidad').val()) || 1;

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
                let subtotal = (precioNeto * cantidad).toLocaleString('es-ES', { minimumFractionDigits: 2 });
                fila.find('.subtotal').val(`$${subtotal}`);

                actualizarTotal(0);
            });

            $(document).on('change', '.cantidad', function() {
                // Mueve el foco al campo precio-neto de la misma fila
                  let campoPrecioNeto = $(this).closest('tr').find('.precio-neto');
//                if (campoPrecioNeto.length > 0) {
//                    campoPrecioNeto.focus(); // Enfoca el campo
//                    campoPrecioNeto.select(); // Selecciona el valor actual para sobrescribirlo
//                }
                $('#producto_busqueda').focus();
            });

            $(document).on('keydown', '.cantidad', function(event) {
                // Si el usuario presiona Enter, mover el foco al campo precio-neto
                if (event.key === 'Enter' || event.which === 13) {
                    event.preventDefault(); // Evita el comportamiento por defecto de Enter
                    $('#producto_busqueda').focus();

//                    let campoPrecioNeto = $(this).closest('tr').find('.precio-neto');
//                    if (campoPrecioNeto.length > 0) {
//                        campoPrecioNeto.focus(); // Enfoca el campo
//                        campoPrecioNeto.select(); // Selecciona el valor actual para sobrescribirlo
//                    }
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
                    $('#confirmarVentaModal').modal('show');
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
                                <select class="form-select form-select-lg" id="tipo_documento" name="tipo_documento" required>
                                    <option value="33">Factura</option>
                                    <option value="39">Boleta</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="medio_pago" class="form-label fw-bold fs-5">Medio de Pago</label>
                                <select class="form-select form-select-lg" id="medio_pago" name="medio_pago" required>
                                    <option value="1">Efectivo</option>
                                    <option value="2">Tarjeta de Débito</option>
                                    <option value="3">Tarjeta de Crédito</option>
                                    <option value="4">Transferencia Bancaria</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="monto_total" class="form-label fw-bold fs-5">Total a Pagar</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text fs-4">$</span>
                                    <input type="text" class="form-control text-end fs-4" id="monto_total" name="monto_total" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="monto_pagado" class="form-label fw-bold fs-5">Monto Pagado</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text fs-4">$</span>
                                    <input type="number" class="form-control text-end fs-4" id="monto_pagado" name="monto_pagado" required>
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
                                Guardar Documento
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

    const textoTotal = $('#total').text();                                      // Obtiene total de la venta
    const numeroTotal = parseFloat(textoTotal.replace(/[^\d.-]/g, '')) || 0;    // Convierte a 0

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
    });

    modalPago.show();
}

function procesarPago() {
    if (modalPago) {
        modalPago.hide(); 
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

///========================================================================================

        function actualizarIndices() {
            let totalProductos = $('#lista_productos tr').length;
            $('#lista_productos tr').each(function(index) {
                $(this).find('.indice').text(totalProductos - index);
            });
        }

        function agregarProducto(id, nombre, sku, codigo, precio) {
            // Calcula el precio con IVA al 19% y el subtotal (cantidad por defecto: 1)
            let precioConIVA = (precio * 1.19).toFixed(2);
            let subtotal = (precio * 1).toLocaleString('es-ES', { minimumFractionDigits: 2 });

            // Genera la fila HTML con los datos del producto
            let filaHTML = `
                <tr data-id="${id}" data-precio="${precio}">
                    <td class="indice"></td>
                    <td>${sku} - ${nombre} - ${codigo}</td>
                    <td><input type='number' class='form-control cantidad text-center' value='1' min='1' style="width: 50px;"></td>
                    <td><input type='number' class='form-control precio-neto text-right' value='${precio}' step='0.01' style="width: 130px;"></td>
                    <td><input type='number' class='form-control precio-iva text-right' value='${precioConIVA}' step='0.01' style="width: 130px;"></td>
                    <td><input type='text' class='form-control subtotal text-right' value='$${subtotal}' readonly style="width: 130px;"></td>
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
        }

        // 📌 Función para actualizar los totales generales
        function actualizarTotal( cdesc ) {
            let total = 0;                                      // Variable para acumular el total general                        
            
            // 🔹 Recorre cada fila de productos
            $('#lista_productos tr').each(function () {
                let precioNeto = parseFloat($(this).find('.precio-neto').val()) || 0;
                let cantidad = parseInt($(this).find('.cantidad').val()) || 1;

                // 🔹 Calcula el subtotal
                let subtotal = precioNeto * cantidad;
                $(this).find('.subtotal').text(`$${subtotal.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`);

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
            let neto = Math.round(total - totalDescuento);
            let iva = Math.round(neto * 0.19);
            let totalConIva = Math.round(neto + iva);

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

            // Enfocar nuevamente el campo de cliente
            $('#cliente_busqueda').focus();
        } 
        
    </script>

</body>
</html>
