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

		function pon_prefijocli(cantidad,precio,importe,dcto,tiponcred) {
			//Llena combo con direcciones del cliente
			opener.document.getElementById("cantidad").value=cantidad;
			opener.document.getElementById("precioitem").value=precio;
			opener.document.getElementById("precio").value=precio;
			opener.document.getElementById("descuento").value=dcto;
			opener.document.getElementById("descuentoitem").value=dcto;
			opener.document.getElementById("importe").value=importe;

			if (opener.document.getElementById("tiponcred").value==2) { 
				opener.document.getElementById("descuento").focus();
				opener.document.getElementById("descuento").select();
			}
			if (opener.document.getElementById("tiponcred").value==3) { 
				opener.document.getElementById("cantidad").focus();
				opener.document.getElementById("cantidad").select();
			}
			if (opener.document.getElementById("tiponcred").value==5) { 
				opener.document.getElementById("cantidad").focus();
				opener.document.getElementById("cantidad").select();
			}			
		}
		
		function limpiarcli() {
			opener.document.formulario.nombre.value="";
			opener.document.formulario.arut.value="";
			opener.document.formulario.codcliente.value="";				
			opener.document.getElementById("cboitem").length=0;
			opener.document.getElementById("cboitem").options[0]=new Option("Seleccione un Item");
			opener.document.getElementById("cboitem").options.length=1;
			opener.document.getElementById("codvendedor").length=0;
			opener.document.getElementById("codvendedor").options[0]=new Option("Seleccione el Vendedor");
			opener.document.getElementById("codvendedor").options.length=1;			
			opener.document.getElementById("formaopagoc").length=0;
			opener.document.getElementById("formaopagoc").options[0]=new Option("Seleccione Forma de Pago");
			opener.document.getElementById("formaopagoc").options.length=1;				
			opener.document.getElementById("transportec").length=0;
			opener.document.getElementById("transportec").options[0]=new Option("Seleccione un Transporte");
			opener.document.getElementById("transportec").options.length=1;	
		}

	</script>
	<body>
		<?php 
		$factura=$_GET["nfactura"];
		$ncoditem=$_GET["ncoditem"];
		
		$consulta = " SELECT factulinea.cantidad as cantidad, factulinea.precio as precio, factulinea.importe as importe, factulinea.dcto as dcto, ";
		$consulta.= " facturas.descuentototal as dctototal, facturas.iva ";
		$consulta.= " from facturas ";
		$consulta.= " LEFT JOIN factulinea ON facturas.codfactura=factulinea.codfactura ";
		$consulta.= " LEFT JOIN articulos ON factulinea.codigo=articulos.codarticulo ";
		$consulta.= " where facturas.numfacturaimpresa='$factura' AND factulinea.codigo='$ncoditem'";		
	
		$rs_tabla = mysql_query($consulta);
		if (mysql_num_rows($rs_tabla)>0) {
			$cantidad=mysql_result($rs_tabla,0,cantidad);
			$precio=mysql_result($rs_tabla,0,precio);
			$importe=mysql_result($rs_tabla,0,importe);
			$dcto=mysql_result($rs_tabla,0,dcto);
			$dctototal=mysql_result($rs_tabla,0,dctototal);
			$iva=mysql_result($rs_tabla,0,iva);

			$preciof=$precio-($precio*($dcto/100));
			$preciof=$preciof-($preciof*($dctototal/100));
			
			$dcto=100-($preciof*100/$precio);
			$importe=number_format($preciof+($preciof*($iva/100)),0,",",".");			
			
			?><script language="javascript">
				pon_prefijocli('<?php echo $cantidad?>','<?php echo $precio?>','<?php echo $importe?>','<?php echo $dcto?>','<?php echo $tiponcred?>');
			</script>
			<?php
		} else { ?>
			<script language="javascript">
				alert ("No existe la factura indicada...");
				limpiarcli();
			</script>
		<?php } ?>
	</body>

</html>
