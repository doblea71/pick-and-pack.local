<?php 
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$id_usuario=$_GET["id_usuario"];	
?>
<html>
	<head>
		<title>Editar Clientes</title>
		<script language="javascript">

			function inicio() { 
				location.href="../clientes/editar_cliente.php?codcliente=<? echo $registro;?>&cadena_busqueda=''&accion=modificar";
			}
			
		</script>
	</head>
	<body onload="inicio();"></body>
</html>
