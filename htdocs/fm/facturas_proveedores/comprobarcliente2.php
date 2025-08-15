<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">

		function pon_prefijocli(impuesto,simbolom, codmoneda, codtra, codproveedor, nombrecli, rut) {
			opener.document.formulario.nombre.value=nombrecli;
			opener.document.formulario.codproveedor.value=codproveedor;			
			opener.document.formulario.arut.value=rut;
			opener.document.formulario.simbolomo.value=simbolom;
			opener.document.formulario_lineas.simbolomo2.value=simbolom;
			opener.document.formulario_lineas.simbolomo3.value=simbolom;
			opener.document.formulario_lineas.simbolomo4.value=simbolom;
			opener.document.formulario.iva.value=impuesto;
			opener.document.formulario_lineas.ivafinal.value=impuesto;			
			
			//Llena combo con moneda
			opener.document.getElementById("codmoneda").length=0;
			arreglo=codtra.split(";");
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");		
				opener.document.getElementById("codmoneda").options[i]=new Option(codigos[1],codigos[0]);
				if ( codigos[0]==codmoneda ) {
					opener.document.getElementById("codmoneda").options[i].selected = true;
				}	
			} i--;
			opener.document.getElementById("codmoneda").options.length=i;
			opener.document.getElementById("numerofactura").focus();			
		}
		
		function limpiarcli() {
			opener.document.formulario.nombre.value="";
			opener.document.formulario.arut.value="";
			opener.document.formulario.codproveedor.value="";				
			opener.document.getElementById("codmoneda").length=0;
			opener.document.getElementById("codmoneda").options[0]=new Option("Seleccione la Moneda");
			opener.document.getElementById("codmoneda").options.length=1;
			opener.document.formulario.numerofactura.value="";			
			opener.document.formulario.simbolomo.value="";
			opener.document.formulario_lineas.simbolomo2.value="";
			opener.document.formulario_lineas.simbolomo3.value="";			
			opener.document.formulario.iva.value=0;
			opener.document.formulario_lineas.ivafinal.value=0;				
		}

	</script>
	<?php include ("../conectar.php"); ?>

	<body>
		<?php 
		$nombrecli=$_GET["nombrecli"];
		$rut=$_GET["rut"];
		$origen=$_GET["origen"];
		$ivafinal=$_GET["ivafinal"];
		$llamada=$_GET["llamada"];			
		
		if ($origen==1) {
			$consulta="SELECT * FROM proveedores WHERE codproveedor='$codcliente' AND borrado=0";
		} else if ($origen==2) {
			$consulta="SELECT * FROM proveedores WHERE nombre='$nombrecli' AND borrado=0";
		} else if ($origen==3) {
			$consulta="SELECT * FROM proveedores WHERE nif='$rut' AND borrado=0";
		}

		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
		
			$codproveedor=mysql_result($rs_tabla,0,codproveedor);
			$codmoneda=mysql_result($rs_tabla,0,codmoneda);
			$nombrecli=mysql_result($rs_tabla,0,nombre);
			$rut=mysql_result($rs_tabla,0,nif);
			$impuesto=mysql_result($rs_tabla,0,factorprecio);			
			
			if ( $llamada!="nuevaguia" ) {
				if ($ivafinal!=$impuesto) { $impuesto=$ivafinal; }			
			}			
			
			// Busca monedas
			$query_vendedor="SELECT * FROM monedas WHERE borrado=0";	
			$res_vendedor=mysql_query($query_vendedor);			
			if (mysql_num_rows($res_vendedor)>0) {
				$codtra="";
				for ($i = 0; $i < mysql_num_rows($res_vendedor); $i++) {
					$codtra=$codtra.mysql_result($res_vendedor,$i,codmoneda)."-".mysql_result($res_vendedor,$i,nombremoneda).";";
					if ($codmoneda==mysql_result($res_vendedor,$i,codmoneda)) { $simbolom=mysql_result($res_vendedor,$i,simbolo); }
				}
			} ?>
			
			<script language="javascript">
				pon_prefijocli('<?php echo $impuesto?>','<?php echo $simbolom?>',<?php echo $codmoneda?>,'<?php echo $codtra?>',<?php echo $codproveedor?>,'<?php echo $nombrecli?>','<?php echo $rut?>');
			</script>
			<?php 
		} else { ?>
			<script language="javascript">
				alert ("No existe un proveedor con ese codigo ...");
				limpiarcli();
			</script>
		<?php } ?>
	</body>

</html>
