<?php

    header('Content-type: text/html; charset=utf-8');
    include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

    $conn = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

    session_start();
    if (!isset($_SESSION['usuario'])) {
    //   header("Location: login.php");
    //   exit();
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta</title>
    <link href="../estilos/estilosfmlinea.css" type="text/css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            width: 110px !important;
            text-align: right;
        }

        /* Efecto hover para resaltar la fila completa */
        #lista_productos tr:hover td {
            background-color: #d3e9ff !important; /* Un celeste claro */
            transition: background-color 0.2s ease-in-out;
        }

    </style>
</head>
<body>

    <?php $menu=2; ?>

    <?php if ( $menu==1 )  { include "interfaz1.html"; } ?>
    <?php if ( $menu==2 )  { include "interfaz2.html"; } ?>

    <div id="bottom">
        <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
            <ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
        </iframe>
    </div>

    <script>
        
        $(document).ready(function() {

            let today = new Date().toISOString().split('T')[0]; // Formato YYYY-MM-DD
            $('#fecha_documento').val(today);

            $('#cliente_busqueda').focus();

            $(document).on('keydown', function(event) {
                if (event.key === "Escape") { // Detecta la tecla Escape
                    $('#producto_sugerencias').hide(); // Oculta el buscador de productos
                    $('#producto_busqueda').val("").focus(); // Limpia el campo de búsqueda y lo vuelve a enfocar
                }
            });

            $('#limpiar_cliente').click(function() {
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
                    $('#cliente').val("999"); // Código del cliente genérico
                    $('#rut').val("99999999-9").prop("readonly", true);
                    $('#razon_social').val("Cliente Genérico").prop("readonly", true);
                    $('#giro').val("Consumidor Final").prop("readonly", true);
                    $('#direccion').val("No Especificada").prop("readonly", true);
                    $('#comuna').val("comuna").prop("readonly", true);
                    $('#ciudad').val("ciudad").prop("readonly", true);
                    $('#email').val("a@a.cl").prop("readonly", true);
                    $('#celular').val("123456789").prop("readonly", true);
                } else {
                    // Deshabilitar venta rápida, limpiar los campos y permitir edición
                    $('#limpiar_cliente').click();
                    $('#rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular')
                        .prop("readonly", false);
                }
            });            

            $('#procesar_venta').click(function() {
                let cliente = $('#cliente').val();
                let metodoPago = $('#metodo_pago').val();
                let tipodoc = $('#tipodoc').val();
                let descuento = $('#descuento').val();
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
                        precio: $(this).data('precio')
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
//                              window.location.href = 'ticket_esc.php?idticket=' + response.factura_id;
                            }

                            limpiarInterfaz();

                        } else {
                            alert('❌ Error: ' + response.message);
                        }
                    } catch (error) {
                        console.error("❌ Error al parsear JSON:", error, response);
                        alert("❌ Error en la respuesta del servidor. Revisa la consola para más detalles.");
                    }
                }).fail(function(jqXHR, textStatus, errorThrown) {
                    console.error("❌ Error en AJAX:", textStatus, errorThrown);
                });          
            });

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

            $('#cliente_busqueda').on('blur', function() {
                let clienteIngresado = $(this).val();

                if (clienteIngresado.length > 2) {
                    $.post('../backend/obtener_direccion.php', { cliente_id: clienteIngresado }, function(data) {
                        try {
                            if (typeof data === "string") {
                                data = JSON.parse(data);
                            }

                            if (data.error) {
                                console.log("⚠️ Cliente no encontrado, permitiendo ingreso manual.");
                                $('#razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular')
                                    .val("")
                                    .prop("readonly", false);
                                $('#guardar_cliente').show(); // Mostrar botón para guardar nuevo cliente
                            }
                        } catch (error) {
                            console.error("❌ Error en JSON:", error);
                        }
                    });
                }
            });            
 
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

            $(document).on('click', '.producto-item', function() {
                let id = $(this).data('id');
                let nombre = $(this).data('nombre');
                let sku = $(this).data('sku');
                let codigo = $(this).data('codigo');
                let precio = $(this).data('precio');

                agregarProducto(id, nombre, sku, codigo, precio);

                // 🔹 Limpia el campo de búsqueda y lo vuelve a enfocar
                $('#producto_busqueda').val("").focus();
                $('#producto_sugerencias').hide();
            });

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

            //  🔹 Agregar el producto solo si no está en la lista para evitar duplicados accidentales
            //  if ($("#lista_productos tr[data-id='" + id + "']").length === 0) {
            //      agregarProducto(id, nombre, sku, codigo, precio);
            //  }

                // 🔹 Agregar SIEMPRE un nuevo producto sin verificar si ya existe
                agregarProducto(id, nombre, sku, codigo, precio);

                // 🔹 Limpia el campo de búsqueda y lo vuelve a enfocar
                $('#producto_sugerencias').hide();
                $('#producto_busqueda').val("").focus();
            });

 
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

            $(document).on('click', '.seleccionar-producto', function () {
                let id = $(this).data('id');
                let nombre = $(this).data('nombre');
                let sku = $(this).data('sku');
                let precio = 0; // Precio inicial en caso de que más adelante se agreguen opciones de precios.

                // Agregar producto a la lista de compra
                agregarProducto(id, nombre, sku, precio);
            });

            $(document).on('click', '.eliminar-producto', function() {
                $(this).closest('tr').remove();
                actualizarIndices();
                actualizarTotal();
            });

            $('#descuento').on('input', function() {
                actualizarTotal();
            });

            $(document).on('keypress', '.precio-neto, .precio-iva, .cantidad', function(event) {
                if (event.which === 13) { // Código de la tecla Enter
                    event.preventDefault(); // Evita que se agregue un nuevo registro
                    $(this).blur(); // Quita el foco del campo para que se registre el cambio
                }
            });

            $(document).on('change', '.cantidad, .precio-neto, .precio-iva', function () {
                let fila = $(this).closest('tr');
                let cantidad = parseInt(fila.find('.cantidad').val()) || 1;
                let precioNeto = parseFloat(fila.find('.precio-neto').val()) || 0;
                
                // 🔹 Si se cambia el precio con IVA, recalcula el neto
                if ($(this).hasClass('precio-iva')) {
                    precioNeto = (parseFloat($(this).val()) / 1.19).toFixed(2);
                    fila.find('.precio-neto').val(precioNeto);
                }

                // 🔹 Calcula el precio con IVA basado en el precio neto
                let precioConIVA = (precioNeto * 1.19).toFixed(2);
                fila.find('.precio-iva').val(precioConIVA);

                // 🔹 Calcula el subtotal con el precio neto y la cantidad
                let subtotal = (precioNeto * cantidad).toFixed(2);
                fila.find('.subtotal').val(`$${subtotal}`);

                actualizarTotal();
            });


        });

        // FUNCIONES

        function actualizarIndices() {
            let totalProductos = $('#lista_productos tr').length;
            $('#lista_productos tr').each(function(index) {
                $(this).find('.indice').text(totalProductos - index);
            });
        }

        function agregarProducto(id, nombre, sku, codigo, precio) {
            let precioConIVA = (precio * 1.19).toFixed(2);
            let subtotal = (precio * 1).toFixed(2); // Inicialmente cantidad = 1

            let filaHTML = `
                <tr data-id="${id}" data-precio="${precio}">
                    <td class="indice"></td>
                    <td>${nombre} (SKU: ${sku}, EAN: ${codigo})</td>
                    <td><input type='number' class='form-control cantidad text-center' value='1' min='1' style="width: 80px;"></td>
                    <td><input type='number' class='form-control precio-neto text-center' value='${precio}' step='0.01' style="width: 100px;"></td>
                    <td><input type='number' class='form-control precio-iva text-center' value='${precioConIVA}' step='0.01' style="width: 100px;"></td>
                    <td><input type='text' class='form-control subtotal text-center' value='$${subtotal}' readonly style="width: 120px;"></td>
                    <td><button type='button' class='btn btn-danger eliminar-producto'>X</button></td>
                </tr>
            `;

            $('#lista_productos').prepend(filaHTML);
            actualizarIndices();
            actualizarTotal();
        }

        // 📌 Función para actualizar los totales generales
        function actualizarTotal() {
            let total = 0;
            $('#lista_productos tr').each(function () {
                let precioNeto = parseFloat($(this).find('.precio-neto').val()) || 0;
                let cantidad = parseInt($(this).find('.cantidad').val()) || 1;
                let subtotal = (precioNeto * cantidad).toFixed(2);

                $(this).find('.subtotal').text(`$${subtotal.toLocaleString('es-ES')}`);
                total += parseFloat(subtotal);
            });

            let descuento = parseFloat($('#descuento').val()) || 0;
            let totalDescuento = (total * (descuento / 100)).toFixed(2);
            let neto = (total - totalDescuento).toFixed(2);
            let iva = (neto * 0.19).toFixed(2);
            let totalConIva = (parseFloat(neto) + parseFloat(iva)).toFixed(2);

            $('#neto').text(`$${neto.toLocaleString('es-ES')}`);
            $('#iva').text(`$${iva.toLocaleString('es-ES')}`);
            $('#total').text(`$${totalConIva.toLocaleString('es-ES')}`);
        }

        function limpiarInterfaz() {
            console.log("🧹 Limpiando la interfaz...");
            
            // Limpiar los campos de entrada
            $('#cliente_busqueda, #rut, #razon_social, #giro, #direccion, #comuna, #ciudad, #email, #celular, #pedido').val("");

            // Restablecer valores por defecto
            $('#cliente').val("0");
            $('#metodo_pago').val("efectivo");
            $('#tipodoc').val("39"); // Boleta por defecto
            $('#descuento').val("0");
            
            // Limpiar la lista de productos
            $('#lista_productos').empty();

            // Restaurar la fecha al día actual
            let today = new Date().toISOString().split('T')[0];
            $('#fecha_documento').val(today);

            // Enfocar nuevamente el campo de cliente
            $('#cliente_busqueda').focus();
        } 





        

    </script>
</body>
</html>
