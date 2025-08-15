<?php 

	//    		FRAME LINEAS SE UTILIZA SOLO EN VENTAS EN EL MOSTRADOR
	//		ES DECIR SON SOLO INGRESOS DE LINEAS DE ITEMS Y ELIMINACIONES NO HAY MODIFICACIONES
	//		===================================================================================================
	
	include ("../conectar.php");
	
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		</script>
	</head>
	<body>
				<?php 
				
				$sel_lineas =" SELECT * FROM articulos ";
				
				$baseimp=0;
				$rs_lineas=mysql_query($sel_lineas);
				$lineas=mysql_num_rows($rs_lineas);
				for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
					$codarticulo=mysql_result($rs_lineas,$i,"codarticulo");
					$precio_pvp=mysql_result($rs_lineas,$i,"precio_pvp");
					$precio_almacen=mysql_result($rs_lineas,$i,"precio_almacen");

					$precio_pvp = (string) number_format($precio_pvp,0,"","");
					$precio_almacen = (string) number_format($precio_almacen,0,"","");
					$largonumero=strleng;
				var ultimodigito=1*valortotal.substring(largonumero-1,largonumero);
				if ( ultimodigito>4 ) { numeropara=numeropara+(10-ultimodigito); }
				else {  numeropara=numeropara-ultimodigito; }
				return numeropara;	
			
				

				var decimales = parseFloat(decimales);
				return Math.round(cantidad * Math.pow(10, decimales)) / Math.pow(10, decimales);
			} 		
						


					
				} 
				?>

	</body>	
</html>	
