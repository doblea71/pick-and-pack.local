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
			
			//============================================================
			//         DESCUENTO DEL CLIENTE HAY QUE REVISAR
			//============================================================
			//opener.document.formulario_lineas.descuentotdoc.value=dctoc;
			//opener.document.formulario.dctodoc.value=dctoc;
			
			
			opener.document.formulario.arut.value=rut;
			//opener.document.formulario_lineas.tarifacliente.value=tarifa;			
			//opener.document.formulario_lineas.catcliente.value=codcategoria;			
			opener.document.formulario_producto.tipocli.value=codcategoria;			

			//Llena combo box con las categorias de clientes
			//opener.document.getElementById("catcliente").length=0;
			//arreglo=codcat.split(";");
			
			//for(var i=0; i<arreglo.length; i++){
			//	codigos=arreglo[i].split("~");		
			//	opener.document.getElementById("catcliente").options[i]=new Option(codigos[1],codigos[0]);
			//	if (codigos[0]==codcategoria) { opener.document.getElementById("catcliente").options[i].selected = true; }
			//}
			//i--;
			//opener.document.getElementById("catcliente").options.length=i;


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
			//opener.document.formulario_lineas.submit();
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
			$consulta = " SELECT clientes.*, tarifas.tarifa as tarifa ";
			$consulta.= " FROM clientes ";
			$consulta.= " LEFT JOIN tarifas ON clientes.codtarifa=tarifas.codtarifa ";
			$consulta.= " WHERE codcliente='$codcliente' AND clientes.borrado=0";
		} else if ($origen==2) {
			$consulta = " SELECT clientes.*, tarifas.tarifa as tarifa ";
			$consulta.= " FROM clientes ";
			$consulta.= " LEFT JOIN tarifas ON clientes.codtarifa=tarifas.codtarifa ";
			$consulta.= " WHERE nombre='$nombrecli' AND clientes.borrado=0";		
		} else if ($origen==3) {
			$consulta = " SELECT clientes.*, tarifas.tarifa as tarifa ";
			$consulta.= " FROM clientes ";
			$consulta.= " LEFT JOIN tarifas ON clientes.codtarifa=tarifas.codtarifa ";
			$consulta.= " WHERE nif='$rut' AND clientes.borrado=0";			
		}		
		
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
		
			$codcliente=mysql_result($rs_tabla,0,codcliente);
			$nombrecli=mysql_result($rs_tabla,0,nombre);
			$rut=mysql_result($rs_tabla,0,nif);
			$codvendedor=mysql_result($rs_tabla,0,codvendedor);
			$dctoc=mysql_result($rs_tabla,0,dctoc);
			$tarifa=mysql_result($rs_tabla,0,tarifa);
			$codcategoria=mysql_result($rs_tabla,0,codcategoria);
			
			if ($tarifa=="") { $tarifa=0; }			
			
			//$query_vendedor="SELECT * FROM vendedores WHERE borrado=0";	
			//$res_vendedor=mysql_query($query_vendedor);			
			//if (mysql_num_rows($res_vendedor)>0) {
			//	$codven="";
			//	for ($i = 0; $i < mysql_num_rows($res_vendedor); $i++) {
			//		$codven=$codven.mysql_result($res_vendedor,$i,codvendedor)."~".mysql_result($res_vendedor,$i,nombre).";";
			//	}
			//}			
			
			$query_dir="SELECT coddireccion, direccion FROM direcciones WHERE codcliente='$codcliente' AND borrado=0";
			$res_dir=mysql_query($query_dir);
			if (mysql_num_rows($res_dir)>0) {
				$codcom="";
				for ($i = 0; $i < mysql_num_rows($res_dir); $i++) {
					$codcom=$codcom.mysql_result($res_dir,$i,coddireccion)."~".mysql_result($res_dir,$i,direccion).";";
				}
			} 

			$query_categoria="SELECT * FROM categorias WHERE borrado=0";	
			$res_categoria=mysql_query($query_categoria);			
			if (mysql_num_rows($res_categoria)>0) {
				$codcat="";
				for ($i = 0; $i < mysql_num_rows($res_categoria); $i++) {
					$codcat=$codcat.mysql_result($res_categoria,$i,codcategoria)."~".mysql_result($res_categoria,$i,nombrecategoria).";";
				}
			} ?>

			<script language="javascript">
				pon_prefijocli('<?php echo $codcategoria?>','<?php echo $codcat?>',<?php echo $tarifa?>,'<?php echo $codcliente?>','<?php echo $dctoc?>','<?php echo $codven?>','<?php echo $codvendedor?>','<?php echo $codcom?>','<?php echo $nombrecli?>','<?php echo $rut?>');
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