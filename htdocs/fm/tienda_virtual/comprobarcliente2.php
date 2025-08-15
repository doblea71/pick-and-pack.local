<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">
		function pon_prefijocli(codcliente,localidad,provincia,nombrecli,telefono,email,direccion) {
			opener.document.formulario.nombre.value=nombrecli;
			opener.document.formulario.telefono.value=telefono;
			opener.document.formulario.mail.value=email;
			opener.document.formulario.direccion.value=direccion;
			opener.document.formulario.comuna.value=localidad;
			opener.document.formulario.ciudad.value=provincia;
			opener.document.formulario.codcliente.value=codcliente;
		}
	</script>
	<?php include ("../conectar.php"); ?>

	<body>
		<?php 
		$rut=$_GET["rut"];
		$origen=$_GET["origen"];
		echo "RMM7";
		if ($origen==1) {
			$consulta="SELECT * FROM clientes WHERE codcliente='$codcliente' AND borrado=0";
		} else if ($origen==2) {
			$consulta="SELECT * FROM clientes WHERE nombre='$nombrecli' AND borrado=0";
		} else if ($origen==3) {
			$consulta="SELECT * FROM clientes WHERE nif='$rut' AND borrado=0";
		}

		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
		
			$codcliente=mysql_result($rs_tabla,0,codcliente);
			$nombrecli=mysql_result($rs_tabla,0,nombre);
			$email=mysql_result($rs_tabla,0,email);
			
			$telefono=mysql_result($rs_tabla,0,"telefono");
			$direccion=mysql_result($rs_tabla,0,"direccion");
			$localidad=mysql_result($rs_tabla,0,"localidad");
			$provincia=mysql_result($rs_tabla,0,"codprovincia");
			
			?><script language="javascript">
				pon_prefijocli('<?php echo $codcliente?>','<?php echo $localidad?>','<?php echo $provincia?>','<?php echo $nombrecli?>','<?php echo $telefono?>','<?php echo $email?>','<?php echo $direccion?>');
			</script>
			<?php 
		} ?>
	</body>

</html>
