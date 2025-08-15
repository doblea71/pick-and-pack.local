<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
	<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
<script language="javascript">

	function pon_prefijocli(codcom, codcliente, nombrecli, rut, nombrevendedor, codvendedor) {
		opener.document.formulario.codcliente.value=codcliente;
		opener.document.formulario.nombre.value=nombrecli;
		opener.document.formulario.rut.value=rut;
		opener.document.formulario.nombrevendedor.value=nombrevendedor;
		opener.document.formulario.cboVendedor.value=codvendedor;	
		
		
		//Llena combo box solo con direcciones del cliente
		opener.document.getElementById("cboDireccion").length=0;
		arreglo=codcom.split(";");
		for(var i=0; i<arreglo.length; i++){
			codigos=arreglo[i].split("-");
			opener.document.getElementById("cboDireccion").options[i]=new Option(codigos[1],codigos[0]);
		}
		i--;
		opener.document.getElementById("cboDireccion").options.length=i;
		opener.document.getElementById("cboDireccion").options[0].selected = true;
		
		var indice=opener.document.getElementById("cboDireccion").selectedIndex;
		var dato=opener.document.getElementById("cboDireccion").options[indice].value;

		opener.document.getElementById("referencia").focus();
	}
	
	function limpiarcli() {
		opener.document.formulario.nombre.value="";
		opener.document.formulario.rut.value="";
		opener.document.formulario.codcliente.value="";
		opener.document.formulario.cboVendedor.value="";
		opener.document.formulario.nombrevendedor.value="";
		opener.document.formulario.coddireccion.value="";	
		opener.document.getElementById("cboDireccion").length=0;
		opener.document.getElementById("cboDireccion").options[0]=new Option("Seleccione la Direccion");
		opener.document.getElementById("cboDireccion").options.length=1;
	}

</script>
<?php include ("../conectar.php"); ?>
<body>
	<?php 
	$codcliente=$_GET["codcliente"];
	$nombrecli=$_GET["nombrecli"];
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
		$codcliente=mysql_result($rs_tabla,0,codcliente);
		$nombrecli=mysql_result($rs_tabla,0,nombre);
		$rut=mysql_result($rs_tabla,0,nif);
		$codvendedor=mysql_result($rs_tabla,0,"codvendedor");
		
		if ($codvendedor<>"") {
			$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
			$res_vendedor=mysql_query($query_vendedor);
			$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
		} else {
			$codvendedor="0";
			$nombrevendedor="Sin determinar";						
		}
		
		$query_dir="SELECT coddireccion, direccion FROM direcciones WHERE codcliente='$codcliente' AND borrado=0";
		$res_dir=mysql_query($query_dir);
		if (mysql_num_rows($res_dir)>0) {
			$codcom="";
			$codigos=array(0=>"0"); 
			for ($i = 0; $i < mysql_num_rows($res_dir); $i++) {
				$codcom=$codcom.mysql_result($res_dir,$i,"coddireccion")."-".mysql_result($res_dir,$i,"direccion").";";
				$codigos[$i]=mysql_result($res_dir,$i,"coddireccion");
			}
		} ?>
		
		<script language="javascript">
		    pon_prefijocli('<?php echo $codcom?>',<?php echo $codcliente?>,'<?php echo $nombrecli?>','<?php echo $rut?>','<?php echo $nombrevendedor?>','<?php echo $codvendedor?>');
		</script>
		<?php 
	} else { ?>
		<script language="javascript">
			alert ("No existe ningun cliente con ese codigo");
			limpiarcli();
		</script>
	<?php } ?>
	
</div>
</body>
</html>
