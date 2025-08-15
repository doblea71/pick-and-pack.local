$(document).ready(function() {

    // Variables de estado
    let paginaActual = 1;
    const registrosPorPagina = 13;
    let totalPaginas = 1;
    let cajaAbierta = false;
  
    obtenerMontoApertura();

    function obtenerMontoApertura() {
        const ambiente = document.getElementById('ambiente_ejecucion').value;
        const url = `monto_apertura.php?ambiente=${ambiente}`;
    
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (!data.success) {
                    console.error('Error del servidor:', data.message);
                    return;
                }
                const montoInput = document.getElementById('montoInicial');
                montoInput.value = data.monto;
                console.log(`Estado caja: ${data.abierta ? 'Abierta' : 'Cerrada'}, Monto: $${data.monto}`);
            })
            .catch(error => {
                console.error('Error al obtener monto:', error.message);
            });
    }

    $('#montoInicial').trigger('focus');
    $('#montoInicial').select();

    // Evento de teclado para flechas
    $(document).on('keydown', function(e) {
        if (e.key === 'ArrowLeft' && paginaActual > 1) {
            e.preventDefault();
            cambiarPagina(paginaActual - 1);
        } else if (e.key === 'ArrowRight' && paginaActual < totalPaginas) {
            e.preventDefault();
            cambiarPagina(paginaActual + 1);
        }
    });

    // Cargar movimientos iniciales
    cargarMovimientos($('#fechaFiltro').val());

    // Botones de paginación
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        cambiarPagina($(this).data('pagina'));
    });

    // Función para cambiar de página
    function cambiarPagina(nuevaPagina) {
        if (nuevaPagina < 1 || nuevaPagina > totalPaginas) return;
        paginaActual = nuevaPagina;
        cargarMovimientos($('#fechaFiltro').val(), paginaActual);
        $('.contenedor-tabla').scrollTop(0);
    }

    // Función para cargar movimientos
    function cargarMovimientos(fecha = '', pagina = 1) {
        $.get('api.php', {
            action: 'getMovimientos',
            fecha: fecha,
            pagina: pagina
        }, function(response) {
            // Renderizar tabla
            let html = '';
            response.movimientos.forEach(mov => {
                html += `
                    <tr>
                        <td class="celda-truncate">${mov.id}</td>
                        <td class="celda-truncate">${mov.fecha}</td>
                        <td class="celda-truncate">${mov.tipodoc}</td> 
                        <td class="celda-truncate">${mov.codforp}</td>
                        <td class="celda-truncate">${mov.numdoc}</td>
                        <td class="celda-truncate">${mov.totciva.toLocaleString()}</td>
                        <td class="celda-truncate">${mov.rutdoc}</td>
                        <td class="celda-truncate" title="${mov.rznsoc}">${mov.rznsoc}</td>
                        <td class="celda-truncate">${mov.nombre_usuario || 'N/A'}</td>
                    </tr>
                `;
            });
            $('#tablaMovimientos').html(html);
            
            // Actualizar paginación
            totalPaginas = response.paginas;
            renderizarPaginacion(totalPaginas, pagina);
            
            // Activar tooltips para texto truncado
            $('[title]').tooltip({ placement: 'top' });
        }, 'json');
    }

    // Función para renderizar paginación
    function renderizarPaginacion(totalPaginas, paginaActual) {
        let html = `
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <li class="page-item ${paginaActual === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-pagina="${paginaActual - 1}">&laquo;</a>
                    </li>`;
        
        for (let i = 1; i <= totalPaginas; i++) {
            html += `
                <li class="page-item ${i === paginaActual ? 'active' : ''}">
                    <a class="page-link" href="#" data-pagina="${i}">${i}</a>
                </li>`;
        }
        
        html += `
                    <li class="page-item ${paginaActual === totalPaginas ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-pagina="${paginaActual + 1}">&raquo;</a>
                    </li>
                </ul>
            </nav>`;
        
        $('#paginacion').html(html);
    }

    $('#btnBuscar').click(function() {
        cargarMovimientos($('#fechaFiltro').val());
    });

    document.getElementById('imprimeInforme').addEventListener('click', function() {
        let fecha_informe=$('#fechaFiltro').val();
        window.open( 'imprime_informe_caja.php?fechainforme=' + fecha_informe, "frame_datos","width=0,height=0,scrollbars=yes" );
    });
    
    document.getElementById('btnCerrarCaja').addEventListener('click', function() {
        const codloc = document.getElementById('locempresa').value;
        const ambiente = document.getElementById('ambiente_ejecucion').value;

         // Mostrar confirmación
        if(confirm(`¿Está seguro que desea cerar la caja de hoy...?`)) {
            // Llamar a la función PHP via AJAX
            cerrarLaCaja( codloc, ambiente );
        }
    });

    function cerrarLaCaja( codloc, ambiente ) {
        // Mostrar loading o feedback al usuario
        const btn = document.getElementById('btnCerrarCaja');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Procesando...';

        let montoInicial=0;
        
        fetch('cerrar_caja.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `montoInicial=${montoInicial}&codloc=${codloc}&ambiente=${ambiente}`
        })
        .then(response => {
            if(!response.ok) {
                throw new Error('Error en la red');
            }
            return response.json();
        })
        .then(data => {
            if(data.success) {
                cajaAbierta = false;
                $('#estadoCaja').text('Cerrada').css('color', 'red');
                $('#btnAbrirCaja').prop('disabled', false);
                $('#btnCerrarCaja').prop('disabled', true);

                alert('Caja cerrada exitosamente...');
                // Recargar la página o actualizar UI
                location.reload();
            } else {
                throw new Error(data.message || 'Error desconocido');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert(error.message);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = 'Cerrar Caja';
        });
    }

    document.getElementById('abrirCajaBtn').addEventListener('click', function() {
        // Obtener el monto inicial
        const montoInicial = document.getElementById('montoInicial').value;
        const codloc = document.getElementById('locempresa').value;
        const ambiente = document.getElementById('ambiente_ejecucion').value;
        
        if ( montoInicial=='' || montoInicial==0 ) {
            alert("Debe ingresar un monto inicial...");
            $('#montoInicial').trigger('focus');
            return;
        }

        // Mostrar confirmación
        if(confirm(`¿Está seguro que desea abrir la caja con un monto inicial de $${montoInicial}?`)) {
            // Llamar a la función PHP via AJAX
            abrirCaja( montoInicial, codloc, ambiente );
        }
    });

    function abrirCaja( montoInicial, codloc, ambiente ) {
        // Mostrar loading o feedback al usuario
        const btn = document.getElementById('abrirCajaBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Procesando...';
        
        fetch('abrir_caja_hoy.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `montoInicial=${montoInicial}&codloc=${codloc}&ambiente=${ambiente}`
        })
        .then(response => {
            if(!response.ok) {
                throw new Error('Error en la red');
            }
            return response.json();
        })
        .then(data => {
            if(data.success) {
                cajaAbierta = true;
                $('#estadoCaja').text('Abierta').css('color', 'green');
                $('#btnAbrirCaja').prop('disabled', true);
                $('#btnCerrarCaja').prop('disabled', false);
               
                alert('Caja abierta exitosamente');
                // Recargar la página o actualizar UI
                location.reload();
            } else {
                throw new Error(data.message || 'Error desconocido');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert(error.message);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = 'Abrir Caja';
        });
    }
    
});

