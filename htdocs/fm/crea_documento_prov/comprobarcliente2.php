<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
	
	include ("../conectar.php"); 	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">

		function pon_prefijocli(codcategoria, codcat, tarifa, codcliente, dctoc, codven, codvendedor, codcom, nombrecli, rut) {
			opener.document.formulario.nombre.value=nombrecli;
			//opener.document.formulario.codvendedor.value=codvendedor;
			opener.document.formulario.codcliente.value=codcliente;
			opener.document.formulario_producto.codprov.value=codcliente;
			opener.document.formulario_producto.busqcaprod.value='';
			opener.document.formulario_producto.busqcaproddesc.value='';
			opener.document.formulario_lineas.descuentotdoc.value=dctoc;
			opener.document.formulario.dctodoc.value=dctoc;
			opener.document.formulario.arut.value=rut;

			//opener.document.formulario_lineas.tarifacliente.value=tarifa;			
			//opener.document.formulario_lineas.catcliente.value=codcategoria;			
			opener.document.formulario_producto.tipocli.value=codcategoria;			

			//Llena combo box solo con direcciones del cliente
			opener.document.getElementById("cboDireccion").length=0;
			arreglo=codcom.split(";");
			
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("~");		
				opener.document.getElementById("cboDireccion").options[i]=new Option(codigos[1],codigos[0]);
			}
			i--;
			opener.document.getElementById("cboDireccion").options.length=i;
			opener.document.getElementById("cboDireccion").options[0].selected = true;
			
			//Llena combo box con vendedores y selecciona el asignado al cliente
			//opener.document.getElementById("codvendedor").length=0;
			//arreglo=codven.split(";");
			
			//for(var i=0; i<arreglo.length; i++){
			//	codigos=arreglo[i].split("~");		
			//	opener.document.getElementById("codvendedor").options[i]=new Option(codigos[1],codigos[0]);
			//	if ( codigos[0]==codvendedor ) {
			//		opener.document.getElementById("codvendedor").options[i].selected = true;
			//	}	
			//}
			//i--;
			//opener.document.getElementById("codvendedor").options.length=i;
			opener.document.getElementById("busqcaprod").focus();	

			opener.document.getElementById("producton").value="dcto";
			opener.document.formulario_producto.submit();
			opener.document.formulario_lineas.submit();
		}
		
		function limpiarcli() {
			opener.document.formulario.nombre.value="";
			opener.document.formulario.arut.value="";
			opener.document.getElementById("cboDireccion").length=0;
			opener.document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
			opener.document.getElementById("cboDireccion").options.length=1;
		}

	</script>


	<body>
		<?php 
		$codcliente=$_GET["codcliente"];
		$nombrecli=$_GET["nombrecli"];
		$rut=$_GET["rut"];
		$origen=$_GET["origen"];

		if ($origen==1) {
			$consulta = " SELECT * ";
			$consulta.= " FROM proveedores ";
			$consulta.= " WHERE codproveedor=$codcliente AND borrado=0";
		} else if ($origen==2) {
			$consulta = " SELECT * ";
			$consulta.= " FROM proveedores ";
			$consulta.= " WHERE nombre='$nombrecli' AND borrado=0";		
		} else if ($origen==3) {
			$consulta = " SELECT * ";
			$consulta.= " FROM proveedores ";
			$consulta.= " WHERE nif='$rut' AND borrado=0";			
		}		
		
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
		
			$codcliente=mysql_result($rs_tabla,0,codproveedor);
			$nombrecli=mysql_result($rs_tabla,0,nombre);
			$rut=mysql_result($rs_tabla,0,nif);
			$direccion=mysql_result($rs_tabla,0,direccion);
			$codvendedor=1;
			$dctoc=0;
			$tarifa=1;
			$codcategoria=1;
			
			if ($tarifa=="") { $tarifa=0; }			
			
			$codcom="1~".$direccion.";";
			$codcat="1~categoria;";
			?>

			<script language="javascript">
				pon_prefijocli('<?php echo $codcategoria?>','<?php echo $codcat?>',<?php echo $tarifa?>,'<?php echo $codcliente?>','<?php echo $dctoc?>','<?php echo $codven?>','<?php echo $codvendedor?>','<?php echo $codcom?>','<?php echo $nombrecli?>','<?php echo $rut?>');
			</script>
			<?php 
		} else { ?>
			<script language="javascript">
				alert ("No existe ningun proveedor con ese RUT ...");
				limpiarcli();
			</script>
		<?php } ?>
	</body>

</html>