<?php

	// eliminar_pedidos.php
	require 'conexion.php'; // Asegúrate de que este archivo conecta a tu base de datos

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'eliminar') {
		try {
			// Vaciar tabla pedidolinea primero para mantener integridad referencial
			$pdo->exec("DELETE FROM pedidolinea");
			$pdo->exec("DELETE FROM pedidos");

			echo "Pedidos eliminados correctamente.";
		} catch (PDOException $e) {
			http_response_code(500);
			echo "Error al eliminar pedidos: " . $e->getMessage();
		}
	} else {
		http_response_code(400);
		echo "Solicitud no válida.";
	}
	
?>