<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">

			function pon_prefijocli(simbolo) {
				opener.document.formulario.simbolomo.value=simbolo;
				opener.document.formulario_lineas.simbolomo2.value=simbolo;
				opener.document.formulario_lineas.simbolomo3.value=simbolo;
			}

		</script>
	</head>
	<body>
		<?php 
		include ("../conectar.php");		
		
		$codmoneda=$_GET["codmoneda"];
		
		$consulta="SELECT * FROM monedas WHERE codmoneda='$codmoneda' AND borrado=0";
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
		
			$codmoneda=mysql_result($rs_tabla,0,codmoneda);
			$nombremoneda=mysql_result($rs_tabla,0,nombremoneda);
			$simbolo=mysql_result($rs_tabla,0,simbolo); ?>
	
			<script language="javascript">
				pon_prefijocli('<?php echo $simbolo?>');
			</script>
			<?php 
		} ?>
	</body>

</html>
