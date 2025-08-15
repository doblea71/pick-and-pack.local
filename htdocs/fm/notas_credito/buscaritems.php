<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
			function pon_prefijocli(codcom,fecfac,restafechas ) {		
			
				//Llena combo con direcciones del cliente
				opener.document.getElementById("cboitem").length=0;
				opener.document.getElementById("cboitem").options[0]=new Option("Seleccione un Item");
				arreglo=codcom.split(";");
				
				for(var i=0; i<arreglo.length; i++){
					codigos=arreglo[i].split("~");		
					opener.document.getElementById("cboitem").options[i+1]=new Option(codigos[1],codigos[0]);
				} 
				opener.document.getElementById("ffactura").value=fecfac;
				opener.document.getElementById("diasfactura").value=restafechas;

				opener.document.getElementById("cboitem").options.length=i;
				opener.document.getElementById("cboitem").options[0].selected = true;
				opener.document.getElementById("cboitem").focus();

				if (restafechas>90) { alert ("\nLa factura excede los 90 dias de plazo para devoluciones ..."); }
			}
			
			function limpiarcli() {
				opener.document.getElementById("diasfactura").value="";			
				opener.document.getElementById("ffactura").value="";		
				opener.document.getElementById("cboitem").length=0;
				opener.document.getElementById("cboitem").options[0]=new Option("Seleccione un Item");
				opener.document.getElementById("cboitem").options.length=1;
			}

		</script>
	</head>
	<body>
		<?php
			//header('Cache-Control: no-cache');
			//header('Pragma: no-cache'); 		
			include ("../conectar.php");
			include ("../funciones/fechas.php");	
			
			$factura=$_GET["nfactura"];
			$arut=$_GET["arut"];

			// SE REVISA SI LA FACTURA PERTENECE AL CLIENTE Y SI ESTA EN ESTADO IMPRESA (4)
			$consulta = " select * from facturas";
			$consulta.= " LEFT JOIN clientes ON clientes.codcliente=facturas.codcliente";
			$consulta.= " where numfacturaimpresa='$factura' and clientes.nif='$arut' and facturas.estado=4";
			$rs_factura = mysql_query($consulta);

			if (mysql_num_rows($rs_factura)>0) {
			
				$codfactura=mysql_result($rs_factura,0,codfactura);
			
				$consulta = " select * from factulinea";
				$consulta.= " LEFT JOIN articulos ON factulinea.codigo=articulos.codarticulo";
				$consulta.= " where codfactura='$codfactura'";
					
				$rs_tabla = mysql_query($consulta);
				if (mysql_num_rows($rs_tabla)>0) {
						
					$codcom="";
					for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
						$codcom=$codcom.mysql_result($rs_tabla,$i,codigo)."~(".mysql_result($rs_tabla,$i,referencia).") ".mysql_result($rs_tabla,$i,descripcion).";";
					}

					// Saca la diferencia en dias entre la fecha de la factura y hoy
					$fechafactura=mysql_result($rs_factura,0,fecha);
					$fechafactura2=implota($fechafactura);
					$fechahoy=date("d-m-Y");
					$resultado_resta = restaFechas( $fechafactura2, $fechahoy );			
					?>
					<script language="javascript">
						pon_prefijocli('<?php echo $codcom?>','<?php echo implota($fechafactura)?>','<?php echo $resultado_resta?>' );
					</script>
					<?php
				}

			} else { ?>
				<script language="javascript">
					alert ("No existe la factura para este cliente o su estado no es IMPRESA...");
					limpiarcli();
				</script><?php
			} 
		?>
	</body>
</html>
