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
		
		if ($origen==1) {
			$consulta="SELECT * FROM clientes WHERE codcliente='$codcliente' AND borrado=0";
		} else if ($origen==2) {
			$consulta="SELECT * FROM clientes WHERE nombre='$nombrecli' AND borrado=0";
		} else if ($origen==3) {
			$consulta="SELECT * FROM clientes WHERE nif='$rut' AND borrado=0";
		}

		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {

			$codcliente=mysql_result($rs_tabla,0,"codcliente");		
			$nombre=mysql_result($rs_tabla,0,"nombre");		
			$direccion=mysql_result($rs_tabla,0,"direccion");		
			$ciudad=mysql_result($rs_tabla,0,"codprovincia");		
			$comuna=mysql_result($rs_tabla,0,"localidad");		
			$telefono=mysql_result($rs_tabla,0,"telefono");		
			$email=mysql_result($rs_tabla,0,"email");		
			
			//----------------------------------------------------------------------------------------------------------
			// Saca la direccion 
			//----------------------------------------------------------------------------------------------------------
			$query_tmpdr="SELECT * FROM direcciones WHERE codcliente='$codcliente' ";
			$rs_tmpdr=mysql_query($query_tmpdr);
			if (0 < mysql_num_rows($rs_tmpdr)) {
				$telefono=mysql_result($rs_tmpdr,0,"dirtelefono");
				$direccion=mysql_result($rs_tmpdr,0,"direccion");
				$comuna=mysql_result($rs_tmpdr,0,"dirlocalidad");
				$ciudad=mysql_result($rs_tmpdr,0,"dircodprovincia");
				if ($email=="") { $email=mysql_result($rs_tmpdr,0,"diremail"); }
			}
			
		} else {
			$codcliente=0;		
			$nombre='';		
			$direccion='';		
			$ciudad='';		
			$comuna='';		
			$telefono='';		
			$email='';		
		}
			
		?><script language="javascript">
			opener.document.formulario.nombre.value='<?echo $nombre?>';
			opener.document.formulario.telefono.value='<?echo $telefono?>';
			opener.document.formulario.correo.value='<?echo $email?>';
			opener.document.formulario.direccion.value='<?echo $direccion?>';
			opener.document.formulario.comuna.value='<?echo $comuna?>';
			opener.document.formulario.ciudad.value='<?echo $ciudad?>';
		</script> 
		
	</body>

</html>
