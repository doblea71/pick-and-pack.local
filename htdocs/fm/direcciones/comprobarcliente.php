<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">

		function pon_prefijo(nombre,codigo_cli,rut_cli) {
			parent.document.formulario.nombre_cliente.value=nombre;
			parent.document.formulario.codcliente.value=codigo_cli;
			parent.document.formulario.rut_cli.value=rut_cli;
			parent.document.formulario.Adireccion.focus();
		}

		function limpiar() {
			parent.document.formulario.arut.value="";
			parent.document.formulario.arut.focus();
		}

	</script>
	<? include ("../conectar.php"); ?>
	<body>
		<?
			$rut=$_GET["rut"];
			$consulta="SELECT * FROM clientes WHERE nif='$rut' AND borrado=0";
			$rs_tabla = mysql_query($consulta);
			if (mysql_num_rows($rs_tabla)>0) {
				?>
				<script languaje="javascript">
				parent.document.formulario.ret_val.value=1;
				pon_prefijo("<? echo mysql_result($rs_tabla,0,nombre) ?>","<? echo mysql_result($rs_tabla,0,codcliente) ?>","<? echo $rut?>");
				</script>
				<? 
			} else { ?>
				<script>
					alert ("No existe ningun cliente con ese rut...");
					limpiar();
					parent.document.formulario.ret_val.value=0;
				</script>
			<? }
		?>
	</body>
</html>
