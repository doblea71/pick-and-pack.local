<?php 
	include ("../conectar.php"); 
	include ("tamanos.php"); 
	require_once '../funciones/PHPPaging.lib.php';		

	$colorfondo='black';
	$colorletras='white';		
	
	$busqcaproddesc=$_POST["busqcaproddesc"];	
	$tipobusqueda=$_POST["tipobusqueda"];	
	$parametro=$_POST["parametro"];
	$codpedidotmp=$_POST["codpedidotmp"];
	$user_id=$_POST["user_id"];	
	$local=$_GET["local"];	
	
	if (!isset($codpedidotmp)) { 
		$codpedidotmp=$_GET["codpedidotmp"];
		if (!isset($codpedidotmp)) { $codpedidotmp=0; }
	}
	if (!isset($user_id) or $user_id=='') { 
		$user_id=$_GET["user_id"];
	}
	
	//     VALIDAR ACCESO SIN CLAVE
	//=====================================
	if (!isset($user_id) or $user_id=='') { 
		echo "Ingrese usuario y clave para acceder...";
		exit;
	}
	
	$busqueda = "SELECT * FROM impr_ticket ";
	$paging = new PHPPaging;
	$paging->agregarConsulta($busqueda);
	$paging->porPagina(20);
	$paging->ejecutar();  
	
?>
<html>
	<head>
		<title>Impresoras</title>
		<link href="../estilos/tp.css" type="text/css" rel="stylesheet">
		<meta charset=utf-8">		
		<meta name="viewport" content="width=device-width">			
		<script language="javascript">

			function vuelta()	{
				//document.formulario_producto.parametro.value="SI";
				//document.formulario_producto.submit();	
				location.href="verpedido.php?codpedidotmp=<? echo $codpedidotmp?>&user_id=<? echo $user_id; ?>&local=<? echo $local; ?>";
			}
			
			function sellocal(idimpr)	{
				location.href="verpedido.php?codpedidotmp=<? echo $codpedidotmp?>&user_id=<? echo $user_id; ?>&local=<? echo $local; ?>&impr="+idimpr;
			}
			
		</script>
	</head>
	<body style="background-color:<? echo $colorfondo;?>" >
		<div id="productos" class="aspectomarco" style="width:100%; height:1400px; background-color:<? echo $colorfondo;?>" >
			<div id="buscaproductos" >
				<form id="formulario_producto" name="formulario_producto" method="post" action="index.php" >
				  				
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0  >
						<tr>
							<td width="10%" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="vuelta()" id="buscjava2" width="15" height="44" value="VOLVER" />
								<? echo "(".$user_id.")" ?>
							</td>
						</tr>								
					</table>
					<input id="parametro" name="parametro" value='<? echo $parametro ?>' type="hidden">							
					<input id="codpedidotmp" name="codpedidotmp" value='<? echo $codpedidotmp ?>' type="hidden">							
					<input id="user_id" name="user_id" value='<? echo $user_id ?>' type="hidden">							
					<input id="local" name="local" value='<? echo $local ?>' type="hidden">							
					<input id="tipobusqueda" name="tipobusqueda" value="C" type="hidden">							
				
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=1  >
						<?php
						
						$contador=0;
						while($datos = $paging->fetchResultado()) { 
			
							?>
							<tr>
								<td width="20%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
									<div align="left">
										<a href="#" onClick="sellocal('<?php echo $datos['id'];?>')" style="font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
											<? echo substr($datos['id'],0,10) ?> 
										</a>
									</div>
								</td>
								<td width="70%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
									<div align="left">
										<a href="#" onClick="sellocal('<?php echo $datos['id']; ?>')" style="font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
											<? echo $datos['puerto']; ?>
										</a>
									</div>
								</td>
								<td width="70%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
									<div align="left">
										<a href="#" onClick="sellocal('<?php echo $datos['id']; ?>')" style="font-size:<? echo $tamano_letra_tabla;?>px; color:white;" >
											<? echo $datos['impresora']; ?>
										</a>
									</div>
								</td>								
							</tr>				
							<?php $contador++;
						} ?>
					</table>
                </form>	
			</div>
		</div>                
	</body>
</html>