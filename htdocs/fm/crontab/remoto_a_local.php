<?php

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Sincronización de Tablas</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
	
	  .btn-naranja {
    background-color: #FF8C00;
    color: white;
    border: none;
  }

  .btn-naranja:hover {
    background-color: #e67600;
    color: white;
  }
	
  </style>
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4 text-center">Descargar Tablas del Sistema</h2>
  <div class="row g-4">

    <!-- GRUPO 1 -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
          <span>Grupo 1</span>
          <button class="btn btn-sm btn-naranja btn-sync" data-grupo="grupo1">🔄 Sincronizar</button>
        </div>
        <ul class="list-group list-group-flush grupo-grupo1">
          <li class="list-group-item d-flex justify-content-between">articulos <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">stock_productos <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">clientes <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">direcciones <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">parametros_fm <span class="status-icon">⏺</span></li>
        </ul>
      </div>
    </div>

    <!-- GRUPO 2 -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
          <span>Grupo 2</span>
          <button class="btn btn-sm btn-naranja btn-sync" data-grupo="grupo2">🔄 Sincronizar</button>
        </div>
        <ul class="list-group list-group-flush grupo-grupo2">
          <li class="list-group-item d-flex justify-content-between">factulinea <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">facturas <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">guias <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">guias_linea <span class="status-icon">⏺</span></li>
        </ul>
      </div>
    </div>

    <!-- GRUPO 3 -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
          <span>Grupo 3</span>
          <button class="btn btn-sm btn-naranja btn-sync" data-grupo="grupo3">🔄 Sincronizar</button>
        </div>
        <ul class="list-group list-group-flush grupo-grupo3">
          <li class="list-group-item d-flex justify-content-between">ncred <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">ncred_linea <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">proveedores <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">caja <span class="status-icon">⏺</span></li>
          <li class="list-group-item d-flex justify-content-between">users <span class="status-icon">⏺</span></li>
        </ul>
      </div>
    </div>

	<!-- GRUPO 4: Enviar Pedidos -->
	<div class="row justify-content-center mt-4">
	  <div class="col-md-4">
		<h4 class="text-center mb-3">Enviar Pedidos al Hosting</h4>
		<div class="card">
		  <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
			<span>Pedidos</span>
			<button class="btn btn-sm btn-naranja btn-send-pedidos">📤 Enviar</button>
		  </div>
		  <ul class="list-group list-group-flush grupo-grupo4">
			<li class="list-group-item d-flex justify-content-between">pedidos <span class="status-icon">⏺</span></li>
			<li class="list-group-item d-flex justify-content-between">pedidolinea <span class="status-icon">⏺</span></li>
		  </ul>
		</div>
	  </div>
	</div>

  </div>
</div>


<!-- JavaScript -->
<script>
	document.querySelectorAll('.btn-sync').forEach(button => {
	  button.addEventListener('click', function () {
		const grupoID = this.dataset.grupo;
		const container = document.querySelector(`.grupo-${grupoID}`);
		const rut_cli = '12345678';     // <- Asignar dinámicamente si es necesario
		const rutempresa = '99999999';  // <- Asignar dinámicamente si es necesario

		// Reiniciar estado
		container.querySelectorAll('.status-icon').forEach(icon => {
		  icon.textContent = '⏳';
		  icon.title = 'Sincronizando...';
		});

		fetch('sincronizar_grupo.php', {
		  method: 'POST',
		  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		  body: new URLSearchParams({
			grupo: grupoID,
			rut_cli: rut_cli,
			rutempresa: rutempresa
		  })
		})
		.then(response => response.json())
		.then(data => {
		  for (const [tabla, estado] of Object.entries(data)) {
			const item = [...container.children].find(li => li.textContent.includes(tabla));
			if (item) {
			  const icon = item.querySelector('.status-icon');
			  icon.textContent = estado === 'ok' ? '✅' : '❌';
			  icon.title = estado === 'ok' ? 'Sincronizado' : 'Error al sincronizar';
			}
		  }
		})
		.catch(error => {
		  alert('Error al sincronizar el grupo');
		  console.error(error);
		});
	  });
	});
	
	// Manejo del grupo de pedidos
	document.querySelector('.btn-send-pedidos').addEventListener('click', function () {
		const container = document.querySelector('.grupo-grupo4');

		// Cambiar íconos a estado "enviando"
		container.querySelectorAll('.status-icon').forEach(icon => {
			icon.textContent = '⏳';
			icon.title = 'Enviando...';
		});

		fetch('extraer_enviar.php')
			.then(response => response.json())
			.then(data => {
				for (const [tabla, estado] of Object.entries(data)) {
					const item = [...container.children].find(li => li.textContent.includes(tabla));
					if (item) {
						const icon = item.querySelector('.status-icon');
						icon.textContent = estado === 'ok' ? '✅' : '❌';
						icon.title = estado === 'ok' ? 'Enviado' : 'Error al enviar';
					}
				}
			})
			.catch(error => {
				alert('Error al enviar los pedidos');
				console.error(error);
			});
	});
	
</script>
</body>
</html>

