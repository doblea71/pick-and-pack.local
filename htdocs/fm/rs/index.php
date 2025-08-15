<?php 
	header('Content-type: text/html; charset=utf-8');
	include ("../conectar.php"); 
	include ("tamanos.php"); 
	include ("../funciones/trae_parametros.php");	
	
	$user_id=$_POST["usuariotp"];
	$clave=$_POST["clave"];
	
	if ( $user_id=='0' OR $user_id=='' OR $clave=='0' OR $clave=='' ) {
		echo '<script> alert( "Ingrese usuario y clave..." ); location.href="login.php"; </script>';			
		return;
	} else {
		$clave=MD5($clave);
		$query_operacion = " SELECT * FROM jos_users WHERE id='$user_id' AND password='$clave'";
		$rs_operacion=mysql_query($query_operacion);	

		if ( 0==mysql_num_rows($rs_operacion) ) {			
			echo '<script> alert( "Ingrese usuario y clave..." ); location.href="login.php"; </script>';
			return;
		}
	}
	
	$colorfondo='black';
	$colorletras='white';
	
?>
<html>
	<head>
		<title>Tomar Pedido</title>
		<link href="../estilos/rs.css" type="text/css" rel="stylesheet">
		<meta charset=utf-8">	
		<meta name="viewport" content="width=device-width">		
		<script language="javascript">
			
			function muestra_botones(){
				miPopup = window.open("frame_botones.php?user_id=<? echo $user_id;?>","frame_botones","width=700,height=80,scrollbars=yes");
			}			
					
			function muestra_detalle( codped, codpedori, codmesa, entrada ){
				miPopup = window.open("frame_detpedido.php?codped="+codped+"&codpedori="+codpedori+"&entrada="+entrada+"&codmesa="+codmesa+"&user_id=<? echo $user_id;?>","frame_detalle","width=700,height=80,scrollbars=yes");
			}			
					
			function inicio() {
				muestra_botones();
				muestra_detalle(0,0,0,0);
			}						
					
		</script>
	</head>
	<body onload=inicio(); style="background-color:<? echo $colorfondo;?>; " >
		<div id="productos" class="aspectomarco" style="width:100%; background-color:<? echo $colorfondo;?>" >
			<div id="buscaproductos" >
			
				<form id="formulario_producto" name="formulario_producto" method="post" action="" >
				
					<div id="botones" align="left"  >
						<iframe id="frame_botones" name="frame_botones" height="23%" width="100%" frameborder="0">
							<ilayer width="98%" height="23%" id="frame_botones" name="frame_botones">
							</ilayer>	
						</iframe>					
					</div>

					<div id="menu" >
						<iframe id="frame_detalle" name="frame_detalle" height="100%" width="100%" frameborder="0">
							<ilayer width="98%" height="100%" id="frame_detalle" name="frame_detalle">
							</ilayer>	
						</iframe>					
					</div>
		
					<BR><BR><BR><BR>
					
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1  >
						<tr align="center" style="color:<? echo $colorletras;?> "  >
							<td width="100%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla-12;?>px" >
								<? echo "www.FactureMas.com"; ?>
							</td>
						</tr>						
						<tr align="center" style="color:<? echo $colorletras;?> "  >
							<td width="100%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla-12;?>px" >
								<? echo "oscar.pizarro@facturemas.com"; ?>
							</td>
						</tr>				
						<tr align="center" style="color:<? echo $colorletras;?> "  >
							<td width="100%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla-12;?>px" >
								<? echo "Celular: +56 9 9906 8908"; ?>
							</td>
						</tr>				
					</table>
					
                </form>	
			</div>
		</div>                
	</body>
</html>