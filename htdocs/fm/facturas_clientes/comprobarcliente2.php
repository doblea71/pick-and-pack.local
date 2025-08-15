<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">

		function pon_prefijocli(codcategoria, tarifa, dctoc, codtra, codtransporte, codfp, codformapago, codven, codvendedor, codcom, codcliente, nombrecli, rut) {
			opener.document.formulario.nombre.value=nombrecli;
			opener.document.formulario.codvendedor.value=codvendedor;
			opener.document.formulario.codcliente.value=codcliente;			
			opener.document.formulario.arut.value=rut;
			opener.document.formulario_lineas.descuentototalf.value=dctoc;
			opener.document.formulario_lineas.tipocli.value=codcategoria;
			opener.document.formulario.descuentototal.value=dctoc;
			opener.document.formulario_lineas.tarifacliente.value=tarifa;
					
			//Llena combo con transporte
			opener.document.getElementById("transportec").length=0;
			arreglo=codtra.split(";");
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");		
				opener.document.getElementById("transportec").options[i]=new Option(codigos[1],codigos[0]);
				if ( codigos[0]==codtransporte ) {
					opener.document.getElementById("transportec").options[i].selected = true;
				}	
			} i--;
			opener.document.getElementById("transportec").options.length=i;
			
			//Llena combo con forma de pago
			opener.document.getElementById("formaopagoc").length=0;
			arreglo=codfp.split(";");
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");		
				opener.document.getElementById("formaopagoc").options[i]=new Option(codigos[1],codigos[0]);
				if ( codigos[0]==codformapago ) {
					opener.document.getElementById("formaopagoc").options[i].selected = true;
				}	
			} i--;
			opener.document.getElementById("formaopagoc").options.length=i;			

			//Llena combo con direcciones del cliente
			opener.document.getElementById("cboDireccion").length=0;
			arreglo=codcom.split(";");
			
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");		
				opener.document.getElementById("cboDireccion").options[i]=new Option(codigos[1],codigos[0]);
			} i--;
			opener.document.getElementById("cboDireccion").options.length=i;
			opener.document.getElementById("cboDireccion").options[0].selected = true;
			
			//Llena combo con vendedores y selecciona el asignado al cliente
			opener.document.getElementById("codvendedor").length=0;
			arreglo=codven.split(";");
			
			for(var i=0; i<arreglo.length; i++){
				codigos=arreglo[i].split("-");		
				opener.document.getElementById("codvendedor").options[i]=new Option(codigos[1],codigos[0]);
				if ( codigos[0]==codvendedor ) {
					opener.document.getElementById("codvendedor").options[i].selected = true;
				}	
			} i--;
			opener.document.getElementById("codvendedor").options.length=i;
			opener.document.getElementById("cboDireccion").focus();			

			// SE LLAMA EL FORMULARIO PARA QUE ATUALICE EL DCTO
			opener.document.formulario_lineas.submit();
		}
		
		function limpiarcli() {
			opener.document.formulario.nombre.value="";
			opener.document.formulario.arut.value="";
			opener.document.formulario.codcliente.value="";			
			opener.document.formulario_lineas.tipocli.value="";			
			opener.document.getElementById("cboDireccion").length=0;
			opener.document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
			opener.document.getElementById("cboDireccion").options.length=1;
			opener.document.getElementById("codvendedor").length=0;
			opener.document.getElementById("codvendedor").options[0]=new Option("Seleccione el Vendedor");
			opener.document.getElementById("codvendedor").options.length=1;			
			opener.document.getElementById("formaopagoc").length=0;
			opener.document.getElementById("formaopagoc").options[0]=new Option("Seleccione Forma de Pago");
			opener.document.getElementById("formaopagoc").options.length=1;				
			opener.document.getElementById("transportec").length=0;
			opener.document.getElementById("transportec").options[0]=new Option("Seleccione un Transporte");
			opener.document.getElementById("transportec").options.length=1;	
			opener.document.getElementById("tarifacliente").value=0;	
		}

	</script>
	<?php include ("../conectar.php"); ?>

	<body>
		<?php 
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
			$codtransporte=mysql_result($rs_tabla,0,codtransporte);
			$codformapago=mysql_result($rs_tabla,0,codformapago);
			$dctoc=mysql_result($rs_tabla,0,dctoc);
			$tarifa=mysql_result($rs_tabla,0,tarifa);
			$codcategoria=mysql_result($rs_tabla,0,"codcategoria");				
			
			if ($tarifa=="") { $tarifa=0; }
			
			// Busca Transporte
			$query_vendedor="SELECT * FROM transporte WHERE borrado=0";	
			$res_vendedor=mysql_query($query_vendedor);			
			if (mysql_num_rows($res_vendedor)>0) {
				$codtra="";
				for ($i = 0; $i < mysql_num_rows($res_vendedor); $i++) {
					$codtra=$codtra.mysql_result($res_vendedor,$i,codtransporte)."-".mysql_result($res_vendedor,$i,nombre).";";
				}
			}			
		
			// Busca Forma de Pago
			$query_vendedor="SELECT * FROM formapago WHERE borrado=0";	
			$res_vendedor=mysql_query($query_vendedor);			
			if (mysql_num_rows($res_vendedor)>0) {
				$codfp="";
				for ($i = 0; $i < mysql_num_rows($res_vendedor); $i++) {
					$codfp=$codfp.mysql_result($res_vendedor,$i,codformapago)."-".mysql_result($res_vendedor,$i,nombrefp).";";
				}
			}			
					
			// Busca Vendedores
			$query_vendedor="SELECT * FROM vendedores WHERE borrado=0";	
			$res_vendedor=mysql_query($query_vendedor);			
			if (mysql_num_rows($res_vendedor)>0) {
				$codven="";
				for ($i = 0; $i < mysql_num_rows($res_vendedor); $i++) {
					$codven=$codven.mysql_result($res_vendedor,$i,codvendedor)."-".mysql_result($res_vendedor,$i,nombre).";";
				}
			}	 		

			// Busca Direcciones		
			$query_dir="SELECT coddireccion, direccion, codvendedorc FROM direcciones WHERE codcliente='$codcliente' AND borrado=0";
			$res_dir=mysql_query($query_dir);
			if (mysql_num_rows($res_dir)>0) {
				$codcom="";
				for ($i = 0; $i < mysql_num_rows($res_dir); $i++) {
					$codcom=$codcom.mysql_result($res_dir,$i,coddireccion)."-".mysql_result($res_dir,$i,direccion).";";
				}
			} ?>
			
			<script language="javascript">
				pon_prefijocli(<?php echo $codcategoria?>,<?php echo $tarifa?>,<?php echo $dctoc?>,'<?php echo $codtra?>','<?php echo $codtransporte?>','<?php echo $codfp?>','<?php echo $codformapago?>','<?php echo $codven?>','<?php echo $codvendedor?>','<?php echo $codcom?>',<?php echo $codcliente?>,'<?php echo $nombrecli?>','<?php echo $rut?>');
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
