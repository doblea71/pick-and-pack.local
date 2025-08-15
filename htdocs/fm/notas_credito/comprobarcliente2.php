<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">

		function pon_prefijocli(codtra, codtransporte, codfp, codformapago, codven, codvendedor, codcom, codcliente, nombrecli, rut) {
			opener.document.formulario.nombre.value=nombrecli;
			opener.document.formulario.codcliente.value=codcliente;			
			opener.document.formulario.arut.value=rut;
					
			//Llena combo con direcciones del cliente
			opener.document.getElementById("cboDireccion").length=0;
			arreglo=codcom.split(";");
			
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");		
				opener.document.getElementById("cboDireccion").options[i]=new Option(codigos[1],codigos[0]);
			} i--;
			opener.document.getElementById("cboDireccion").options.length=i;
			opener.document.getElementById("cboDireccion").options[0].selected = true;
			
			opener.document.getElementById("cbotiponc").focus();			
		}
		
		function limpiarcli() {
			opener.document.formulario.nombre.value="";
			opener.document.formulario.arut.value="";
			opener.document.formulario.codcliente.value="";				
			opener.document.getElementById("cboDireccion").length=0;
			opener.document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
			opener.document.getElementById("cboDireccion").options.length=1;
		}

	</script>
	<?php include ("../conectar.php"); ?>

	<body>
		<?php 
		$nombrecli=$_GET["nombrecli"];
		$rut=$_GET["rut"];
		$origen=$_GET["origen"];
		
		if ($origen==1) {
			$consulta="SELECT * FROM clientes WHERE codcliente='$codcliente' AND borrado=0";
		}
		if ($origen==2) {
			$consulta="SELECT * FROM clientes WHERE nombre='$nombrecli' AND borrado=0";
		}
		if ($origen==3) {
			$consulta="SELECT * FROM clientes WHERE nif='$rut' AND borrado=0";
		}

		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
		
			$codcliente=mysql_result($rs_tabla,0,codcliente);
			$nombrecli=mysql_result($rs_tabla,0,nombre);
			$rut=mysql_result($rs_tabla,0,nif);
			$codvendedor=mysql_result($rs_tabla,0,codvendedor);
			$codtransporte=mysql_result($rs_tabla,0,codtransporte);
			$codformapago=mysql_result($rs_tabla,0,codformapago);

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
				pon_prefijocli('<?php echo $codtra?>','<?php echo $codtransporte?>','<?php echo $codfp?>','<?php echo $codformapago?>','<?php echo $codven?>','<?php echo $codvendedor?>','<?php echo $codcom?>',<?php echo $codcliente?>,'<?php echo $nombrecli?>','<?php echo $rut?>');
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
