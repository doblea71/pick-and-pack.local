<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
	
		function inicio() {
			let savedLeftWidth = localStorage.getItem("leftPanelWidth");
			let savedRightWidth = localStorage.getItem("rightPanelWidth");

			if (savedLeftWidth && savedRightWidth) {
				$("#leftPanel").css("width", savedLeftWidth + "%");
				$("#rightPanel").css("width", savedRightWidth + "%");
			}
		    let today = new Date().toISOString().split('T')[0];
			
			// Asignar la fecha al campo de fecha
			document.getElementById("fecha_documento").value = today;
			// Establecer el foco en el campo de búsqueda de clientes al cargar la página
			document.getElementById("cliente_busqueda").focus();
		}
	
        function togglePanel(side) {
            let leftPanel = $("#leftPanel");
            let rightPanel = $("#rightPanel");
            
            if (side === "left") {
                if (leftPanel.hasClass("collapsed")) {
                    leftPanel.removeClass("collapsed").addClass("expanded");
                    rightPanel.removeClass("expanded").addClass("collapsed");
                } else {
                    leftPanel.removeClass("expanded").addClass("collapsed");
                    rightPanel.removeClass("collapsed").addClass("expanded");
                }
            } else {
                if (rightPanel.hasClass("collapsed")) {
                    rightPanel.removeClass("collapsed").addClass("expanded");
                    leftPanel.removeClass("expanded").addClass("collapsed");
                } else {
                    rightPanel.removeClass("expanded").addClass("collapsed");
                    leftPanel.removeClass("collapsed").addClass("expanded");
                }
            }
        }

        $(function() {
            let isResizing = false;
            let lastDownX = 0;
            let leftPanel = $("#leftPanel");
            let rightPanel = $("#rightPanel");
            let resizer = $("#resizer");

            resizer.on("mousedown", function(e) {
                isResizing = true;
                lastDownX = e.clientX;
                $(document).on("mousemove", resizePanels);
                $(document).on("mouseup", stopResizing);
            });

			function resizePanels(e) {
				if (!isResizing) return;
				
				let containerWidth = $("#contentArea").width();
				let leftWidth = (e.clientX / containerWidth) * 100;
				let rightWidth = 100 - leftWidth;

				if (leftWidth > 5 && rightWidth > 5) {
					leftPanel.css("width", leftWidth + "%");
					rightPanel.css("width", rightWidth + "%");

					// Guardar valores en localStorage
					localStorage.setItem("leftPanelWidth", leftWidth);
					localStorage.setItem("rightPanelWidth", rightWidth);
				}
			}

            function stopResizing() {
                isResizing = false;
                $(document).off("mousemove", resizePanels);
                $(document).off("mouseup", stopResizing);
            }
		});
		
		$(document).keydown(function(e) {
			// Detecta la tecla de flecha izquierda (ArrowLeft)
			if (e.key === "ArrowLeft") {
				togglePanel('left'); // Mueve el panel izquierdo
			}

			// Detecta la tecla de flecha derecha (ArrowRight)
			if (e.key === "ArrowRight") {
				togglePanel('right'); // Mueve el panel derecho
			}
		});

		let rightArrowPressCount = 0;
		let timer;

		$(document).keydown(function(e) {
			// Detecta la tecla de flecha izquierda (ArrowLeft)
			if (e.key === "ArrowLeft") {
				togglePanel('left'); // Mueve el panel izquierdo
			}

			// Detecta la tecla de flecha derecha (ArrowRight)
			if (e.key === "ArrowRight") {
				rightArrowPressCount++;

				// Si se presiona la flecha derecha dos veces en 500ms
				clearTimeout(timer);
				timer = setTimeout(function() {
					rightArrowPressCount = 0; // Reinicia el contador después de un pequeño retraso
				}, 500);

				if (rightArrowPressCount === 2) {
					centerPanel(); // Centra los paneles si se presiona dos veces
					rightArrowPressCount = 0; // Reinicia el contador
				} else {
					togglePanel('right'); // Si solo se presionó una vez, mueve el panel derecho
				}
			}
		});

		function centerPanel() {
			let leftPanel = $("#leftPanel");
			let rightPanel = $("#rightPanel");

			// Establece el 50% de ancho para ambos paneles
			leftPanel.removeClass("collapsed expanded").css("width", "50%");
			rightPanel.removeClass("collapsed expanded").css("width", "50%");
		}
		
		$(document).ready(function() {
			let productList = $('#productList');

			$(document).keydown(function(e) {
				let scrollAmount = 50; // Controla la velocidad del scroll

				if (e.key === "ArrowUp") {
					e.preventDefault();
					productList.scrollTop(productList.scrollTop() - scrollAmount);
				} else if (e.key === "ArrowDown") {
					e.preventDefault();
					productList.scrollTop(productList.scrollTop() + scrollAmount);
				}
			});
		});
		
    </script>	
    <style>
        .top-bar { height: 10vh; background: #0A74DA; color: white; }
        .bottom-bar { height: 10vh; background: #FF8C00; color: white; }
        .left-panel, .right-panel { height: 80vh; transition: width 0.3s ease-in-out; }
        .left-panel { bottom: 150px; background: #F9F9F9; width: 50%; }
        .right-panel { background: #DDDDDD; width: 50%; }
        .expanded { width: 95% !important; }
		.toggle-btn {
			cursor: pointer;
			color: white;
			padding: 5px 10px;
			display: block;
			text-align: right;
			font-size: 2rem; /* Aumenta el tamaño de la flecha */
		}.resizer {
			width: 20px; /* Aumenta el grosor de la línea */
			cursor: ew-resize;
			background: #999;
			position: relative;
		}		
        .sticky-top, .search-bar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #F9F9F9; /* Fondo sólido para evitar que se vea contenido detrás */
            padding: 10px 20px; /* Agrega espacio en los lados */
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1); /* Sombra ligera para separación */
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            border-radius: 10px; /* Redondea los bordes */
        }
        .input-group {
            flex-grow: 1;
        }
		.bottom-bar {
            height: 10vh; /* Aumenta la altura de la barra */
            background: #FF8C00;
            color: white;
            padding: 10px 20px; /* Ajusta el espaciado interno */
        }
		
		.collapsed {
			width: 5% !important;
			overflow: hidden;
			position: relative;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		/* Ocultar todos los elementos dentro del panel colapsado, excepto el botón */
		.collapsed > *:not(.toggle-btn) {
			display: none !important;
		}

		/* Asegurar que el botón sea visible y bien posicionado */
		.collapsed .toggle-btn {
			position: absolute;
			top: 50%;
			left: 50%;
			transform: translate(-50%, -50%);
			z-index: 10;
			display: block;
			font-size: 2rem;
		}	
			
		#productList {
			flex-grow: 1; 
			min-height: 200px; /* Evita que se colapse en pantallas pequeñas */
			max-height: calc(100vh - 300px); /* Se ajusta según la pantalla */
			overflow-y: auto; /* Activa solo un scroll */
		}
		
		.logo-img {
			height: 75px; /* Ajusta la altura sin perder calidad */
			max-width: 100%; /* Asegura que no se desborde */
			object-fit: contain; /* Mantiene la proporción sin recortar */
		}

		.logo-img {
			height: 65px; /* Ajusta la altura del logo */
			max-width: 100%; /* Asegura que el logo no se desborde */
			object-fit: contain; /* Mantiene la proporción sin recortar */
			box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3); /* Sombra más sutil para imagen transparente */
		}

		.top-bar h4 {
			font-size: 2.2rem; /* Ajusta el tamaño del texto si es necesario */
			color: white; /* Cambia el color del texto si prefieres otro */
			text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5); /* Efecto de sombra */
		}
		
		.pago-container {
			text-align: center;
			margin-top: 0; /* Asegúrate de que no haya margen superior en el contenedor */
			margin-bottom: 20px; /* Mantengo el margen inferior */
		}

		.pago-container h2 {
			font-size: 24px;
			font-weight: bold;
			text-transform: uppercase;
			margin: 0;
		}
		
		.list-group-item {
			list-style-type: none;
			padding: 0;
		}

		.list-group-item {
			padding: 10px;
			margin: 5px 0;
			background-color: #F9F9F9; /* Color de fondo de cada producto */
			border: 1px solid #DDD; /* Borde alrededor del producto */
			cursor: pointer; /* Muestra un cursor de mano al pasar el ratón */
			transition: background-color 0.3s ease, transform 0.2s ease; /* Transición suave */
		}

		.list-group-item:hover {
			background-color: #B0D4F1; /* Cambia el fondo al pasar el ratón */
			color: white; /* Cambia el color del texto a blanco */
		   /* transform: scale(1.05); /* Agranda el ítem ligeramente */
		}
	
		.bottom-bar {
			position: relative;
			z-index: 10;
		}

    </style>
</head>
<body onload='inicio();'>
    <div class="container-fluid p-0">
        <!-- Área Superior -->
        <div class="top-bar d-flex align-items-center justify-content-between px-3">
			<div class="top-bar d-flex align-items-center justify-content-between px-3">
				<a href="#">
					<img src="Fmas.png" alt="Logo" class="logo-img">
				</a>
			</div>
			
			<h4 class="text-center flex-grow-1">PUNTO DE ATENCIÓN</h4> <!-- Título centrado -->
			
			<div class="col-md-1">
                <input type="date" id="fecha_documento" class="form-control">
            </div>
        </div>
        
        <!-- Área de Contenido -->
        <div class="d-flex position-relative" id="contentArea">
		
			<!-- Panel Izquierdo (Carrito) -->
			<div id="leftPanel" class="left-panel p-3">
	
				<div class="d-flex align-items-center mb-3 sticky-top">
					<div class="d-flex align-items-center">
						<span class="toggle-btn" onclick="togglePanel('left')">⏪</span>
					</div>
					<div class="input-group ms-3">
						<input type="text" class="form-control" placeholder="Buscar productos ...">
						<button class="btn btn-primary">Buscar</button>
					</div>
				</div>
					
                <!-- Tabla de productos -->
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Neto</th>
                            <th>Con IVA</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="lista_productos">
                        <!-- Productos agregados dinámicamente -->
                    </tbody>
                </table>

				<ul class="list-group" id="productList">
					<li class="list-group-item d-flex align-items-center">
						<span class="me-2">1</span> <!-- Número de fila -->
						<img src="ruta_imagen.jpg" alt="Producto" class="img-thumbnail me-2" style="width: 150px; height: 150px;"> <!-- Foto del producto (Agrandada) -->
						<span class="flex-grow-1">Descripción del producto</span> <!-- Descripción -->
						<input type="number" class="form-control text-center me-2" value="1" min="1" style="width: 60px;"> <!-- Cantidad -->
						<span class="me-2 text-end" style="width: 80px;">$100.00</span> <!-- Neto -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Con IVA -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Total -->
						<button class="btn btn-danger" style="font-size: 2rem; padding: 8px 12px;">
							<i class="fas fa-trash-alt"></i>
						</button>
					</li>
					<li class="list-group-item d-flex align-items-center">
						<span class="me-2">1</span> <!-- Número de fila -->
						<img src="ruta_imagen.jpg" alt="Producto" class="img-thumbnail me-2" style="width: 150px; height: 150px;"> <!-- Foto del producto (Agrandada) -->
						<span class="flex-grow-1">Descripción del producto</span> <!-- Descripción -->
						<input type="number" class="form-control text-center me-2" value="1" min="1" style="width: 60px;"> <!-- Cantidad -->
						<span class="me-2 text-end" style="width: 80px;">$100.00</span> <!-- Neto -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Con IVA -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Total -->
						<button class="btn btn-danger" style="font-size: 2rem; padding: 8px 12px;">
							<i class="fas fa-trash-alt"></i>
						</button>
					</li>
					<li class="list-group-item d-flex align-items-center">
						<span class="me-2">1</span> <!-- Número de fila -->
						<img src="ruta_imagen.jpg" alt="Producto" class="img-thumbnail me-2" style="width: 150px; height: 150px;"> <!-- Foto del producto (Agrandada) -->
						<span class="flex-grow-1">Descripción del producto</span> <!-- Descripción -->
						<input type="number" class="form-control text-center me-2" value="1" min="1" style="width: 60px;"> <!-- Cantidad -->
						<span class="me-2 text-end" style="width: 80px;">$100.00</span> <!-- Neto -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Con IVA -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Total -->
						<button class="btn btn-danger" style="font-size: 2rem; padding: 8px 12px;">
							<i class="fas fa-trash-alt"></i>
						</button>
					</li>
					<li class="list-group-item d-flex align-items-center">
						<span class="me-2">1</span> <!-- Número de fila -->
						<img src="ruta_imagen.jpg" alt="Producto" class="img-thumbnail me-2" style="width: 150px; height: 150px;"> <!-- Foto del producto (Agrandada) -->
						<span class="flex-grow-1">Descripción del producto</span> <!-- Descripción -->
						<input type="number" class="form-control text-center me-2" value="1" min="1" style="width: 60px;"> <!-- Cantidad -->
						<span class="me-2 text-end" style="width: 80px;">$100.00</span> <!-- Neto -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Con IVA -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Total -->
						<button class="btn btn-danger" style="font-size: 2rem; padding: 8px 12px;">
							<i class="fas fa-trash-alt"></i>
						</button>
					</li>
					<li class="list-group-item d-flex align-items-center">
						<span class="me-2">1</span> <!-- Número de fila -->
						<img src="ruta_imagen.jpg" alt="Producto" class="img-thumbnail me-2" style="width: 150px; height: 150px;"> <!-- Foto del producto (Agrandada) -->
						<span class="flex-grow-1">Descripción del producto</span> <!-- Descripción -->
						<input type="number" class="form-control text-center me-2" value="1" min="1" style="width: 60px;"> <!-- Cantidad -->
						<span class="me-2 text-end" style="width: 80px;">$100.00</span> <!-- Neto -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Con IVA -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Total -->
						<button class="btn btn-danger" style="font-size: 2rem; padding: 8px 12px;">
							<i class="fas fa-trash-alt"></i>
						</button>
					</li>
					<li class="list-group-item d-flex align-items-center">
						<span class="me-2">1</span> <!-- Número de fila -->
						<img src="ruta_imagen.jpg" alt="Producto" class="img-thumbnail me-2" style="width: 150px; height: 150px;"> <!-- Foto del producto (Agrandada) -->
						<span class="flex-grow-1">Descripción del producto</span> <!-- Descripción -->
						<input type="number" class="form-control text-center me-2" value="1" min="1" style="width: 60px;"> <!-- Cantidad -->
						<span class="me-2 text-end" style="width: 80px;">$100.00</span> <!-- Neto -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Con IVA -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Total -->
						<button class="btn btn-danger" style="font-size: 2rem; padding: 8px 12px;">
							<i class="fas fa-trash-alt"></i>
						</button>
					</li>
					<li class="list-group-item d-flex align-items-center">
						<span class="me-2">1</span> <!-- Número de fila -->
						<img src="ruta_imagen.jpg" alt="Producto" class="img-thumbnail me-2" style="width: 150px; height: 150px;"> <!-- Foto del producto (Agrandada) -->
						<span class="flex-grow-1">Descripción del producto</span> <!-- Descripción -->
						<input type="number" class="form-control text-center me-2" value="1" min="1" style="width: 60px;"> <!-- Cantidad -->
						<span class="me-2 text-end" style="width: 80px;">$100.00</span> <!-- Neto -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Con IVA -->
						<span class="me-2 text-end" style="width: 80px;">$116.00</span> <!-- Total -->
						<button class="btn btn-danger" style="font-size: 2rem; padding: 8px 12px;">
							<i class="fas fa-trash-alt"></i>
						</button>
					</li>
				</ul>
				
			</div>
            
            <!-- Resizer -->
            <div id="resizer" class="resizer"></div>
            
            <!-- Panel Derecho (Clientes) -->
            <div id="rightPanel" class="right-panel p-3">
                
                <div class="search-bar mb-3">
                    <span class="toggle-btn text-end" onclick="togglePanel('right')">⏩</span>
                    <div class="col-md-0">
                        <input type="checkbox" id="venta_rapida" class="form-check-input me-2">
                    </div>
                    <div class="input-group ms-3">
                        <input type="text" id="cliente_busqueda" class="form-control" placeholder="Buscar Cliente por RUT o Nombre">
                        <div id="cliente_sugerencias" class="list-group mt-1" style="max-height: 200px; overflow-y: auto; display: none;"></div>
                        <input type="hidden" id="cliente" value="0">
                        <button class="btn btn-primary">Buscar</button>
                    </div>
					<div>
						<button type="button" id="limpiar_cliente" class="btn btn-warning limpiar-btn">Limpiar</button>
					</div>
                </div>

				<div class="row gx-2 mb-1"> <!-- gx-1 reduce el espacio horizontal entre columnas -->
                    <div class="col-md-3">
                        <label>RUT</label>
                        <input type="text" id="rut" class="form-control">
                    </div>
                    <div class="col-md-9">
                        <label>Razón Social (Nombre)</label>
                        <input type="text" id="razon_social" class="form-control">
                    </div>
                </div>

                <!-- Tercera fila: Dirección y contacto -->
				<div class="row gx-2 mb-1"> <!-- gx-1 reduce el espacio horizontal entre columnas -->
                    <div class="col-md-6">
                        <label>Dirección</label>
                        <input type="text" id="direccion" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>Ciudad</label>
                        <input type="text" id="ciudad" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>Comuna</label>
                        <input type="text" id="comuna" class="form-control">
                    </div>
                </div>

				<div class="row gx-2 mb-1"> <!-- gx-1 reduce el espacio horizontal entre columnas -->
                    <div class="col-md-6">
                        <label>Giro</label>
                        <input type="text" id="giro" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>Celular</label>
                        <input type="text" id="celular" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>Email</label>
                        <input type="text" id="email" class="form-control">
                    </div>
                </div>
				
				<div class="card mt-3 shadow p-3" style="background-color: #f8f9fa; border: 2px solid #0A74DA;">
					<div class="card-body">
					
           <!-- Sección de totales mejorada -->
		   <div class="row mt-3 align-items-start">

<div class="col-md-4 d-flex justify-content-start">
	<button type="button" id="procesar_venta" class="btn btn-success w-80 h-80"
			style="aspect-ratio: 1 / 1; font-size: 1.5rem; border-radius: 12px; transition: background-color 0.3s, box-shadow 0.3s;">
		GRABAR
	</button>
</div>

<div class="col-md-8">
	<!-- Línea para los descuentos -->
	<div class="row mb-2 justify-content-end">
		<label class="col-auto fw-bold align-self-center">Descuento ( $ o % ):</label>
		<div class="col-3">
			<input type="text" id="descvalor" class="form-control text-end" placeholder="$" value="0">
		</div>
		<div class="col-3">
			<input type="number" id="descuento" class="form-control text-end" placeholder="%" value="0" min="0" max="100">
		</div>
	</div>

	<!-- Totales alineados -->
	<div class="row mb-2 justify-content-end">
		<label class="col-auto fw-bold align-self-center">Neto:</label>
		<div class="col-3 text-end">
			<span id="neto">$0</span>
		</div>
	</div>

	<div class="row mb-2 justify-content-end">
		<label class="col-auto fw-bold align-self-center">IVA (19%):</label>
		<div class="col-3 text-end">
			<span id="iva">$0</span>
		</div>
	</div>

	<div class="row justify-content-end">
		<div class="col-auto">
			<h4 class="fw-bold">Total c/IVA:</h4>
		</div>
		<div class="col-3 text-end">
			<h4 id="total" class="fw-bold text-success">$0</h4>
		</div>
	</div>
</div>
</div>

					</div>
				</div>

            </div>
			
        </div>
        
        <!-- Área Inferior -->
        <div class="bottom-bar d-flex align-items-center justify-content-between px-3">
			
            <button class="btn btn-light">Finalizar Venta</button>


        </div>
		
    </div>
</body>
</html>