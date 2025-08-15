<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">

		function pon_prefijocli(codcom) {
			//Llena combo con direcciones del cliente
			opener.document.getElementById("cbodireccion").length=0;
			arreglo=codcom.split(";");

			opener.document.getElementById("cbodireccion").options[0]=new Option("Seleccione la Direccion",0);			
			for(var i=1; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");		
				opener.document.getElementById("cbodireccion").options[i]=new Option(codigos[1],codigos[0]);
			} i--;
			opener.document.getElementById("cbodireccion").options.length=i;
			opener.document.getElementById("cbodireccion").options[0].selected = true;
		}
		
		function limpiarcli() {
			opener.document.formulario.arut.value="";
			opener.document.getElementById("cbodireccion").length=0;
			opener.document.getElementById("cbodireccion").options[0]=new Option("Seleccione la Direccion");
			opener.document.getElementById("cbodireccion").options.length=1;
		}

	</script>
	<?php include ("../conectar.php"); ?>

	<body>
		<?php 
		$rut=$_GET["rut"];
		$consulta="SELECT * FROM clientes WHERE nif='$rut' AND borrado=0";

		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
		
			$codcliente=mysql_result($rs_tabla,0,codcliente);

			// Busca Direcciones		
			$query_dir="SELECT coddireccion, direccion FROM direcciones WHERE codcliente='$codcliente' AND borrado=0";
			$res_dir=mysql_query($query_dir);
			if (mysql_num_rows($res_dir)>0) {
				$codcom="";
				for ($i = 0; $i < mysql_num_rows($res_dir); $i++) {
					$codcom=$codcom.mysql_result($res_dir,$i,coddireccion)."-".mysql_result($res_dir,$i,direccion).";";
				}
			} 
			?>
			<script language="javascript">
				pon_prefijocli('<?php echo $codcom?>');
			</script>
			<?php
			
		} else { ?>
			<script language="javascript">
				alert ("No existe ningun cliente con ese codigo");
				limpiarcli();
			</script>
		<?php } ?>
	</body>

</html>
