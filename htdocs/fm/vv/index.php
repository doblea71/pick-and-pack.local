<?php 
	include ("../conectar.php"); 
	include ("tamanos.php"); 
	require_once '../funciones/PHPPaging.lib.php';		
	
	$busqcaproddesc=$_POST["busqcaproddesc"];	
	$tipobusqueda=$_POST["tipobusqueda"];	
	$parametro=$_POST["parametro"];
	$codpedidotmp=$_POST["codpedidotmp"];
	$user_id=$_POST["user_id"];	
	$local=$_POST["local"];	
	
	$fechadeinicio=$_POST["fechadeinicio"];	
	if (!isset($fechadeinicio) or $fechadeinicio=='') { 
		$fechadeinicio=date("Ymd");
	}
	if ( $parametro=='LIMPIA' ) { 
		$fechadeinicio=date("Ym01");
	}	
	$fechadefin=$_POST["fechadefin"];	
	if (!isset($fechadefin) or $fechadefin=='') { 
		$fechadefin=date("Ymd");
	}
	
	if (!isset($tipobusqueda)) { $tipobusqueda="D"; }
	if (!isset($busqcaproddesc)) { $busqcaproddesc=""; }

	if (!isset($codpedidotmp)) { 
		$codpedidotmp=$_GET["codpedidotmp"];
		if (!isset($codpedidotmp)) { $codpedidotmp=0; }
	}
	if (!isset($user_id) or $user_id=='') { 
		$user_id=$_GET["user_id"];
	}
	if (!isset($local)) {
		$local=$_GET["local"];
//		if (!isset($local)) { 
//			$busqueda_loc =" SELECT * FROM bodega_usuarios WHERE usuario=$user_id ";
//			$rs_tmp_loc=mysql_query($busqueda_loc);
//			if ( 0 < mysql_num_rows($rs_tmp_loc) ) {
//				$local=mysql_result($rs_tmp_loc,0,"ubicacion");
//			}	
//		}	
	}	
	
	//     VALIDAR ACCESO SIN CLAVE
	//=====================================
	if (!isset($user_id) or $user_id=='') { 
		echo "Ingrese usuario y clave para acceder...";
		exit;
	}
	
	if ( $local==0 or $local=='' ) {
	  //$busqueda.=" WHERE f.borrado=0 AND f.estado=1 AND f.fecha>='".$fechadeinicio."' AND f.fecha<='".$fechadefin."' ";
		$condicion=" WHERE f.borrado=0 AND f.fecha>='".$fechadeinicio."' AND f.fecha<='".$fechadefin."' ";
	} else {
		$condicion=" WHERE f.borrado=0 AND f.fecha>='".$fechadeinicio."' AND f.fecha<='".$fechadefin."' ";
	}

	$busqueda =" SELECT sum(fl.importe) as ventas, sum(fl.cantidad) as cantidad ";
	$busqueda.=" FROM facturas f ";
	$busqueda.=" LEFT JOIN factulinea fl ON f.codfactura=fl.codfactura ";
	$busqueda.=" LEFT JOIN articulos a ON fl.codigo=a.codarticulo ";
 	$busqueda.= $condicion;
	$busqueda.=" ORDER BY cantidad DESC ";
	$rs_totales=mysql_query($busqueda);	
	if ( 0<mysql_num_rows($rs_totales) ) {			
		$totventas=mysql_result($rs_totales,0,"ventas");
		$totcantidad=mysql_result($rs_totales,0,"cantidad");
	}
	
	$busqueda =" SELECT a.referencia as codigo, a.descripcion, fl.precio, sum(fl.importe) as ventas, sum(fl.cantidad) as cantidad, precio_compra ";
	$busqueda.=" FROM facturas f ";
	$busqueda.=" LEFT JOIN factulinea fl ON f.codfactura=fl.codfactura ";
	$busqueda.=" LEFT JOIN articulos a ON fl.codigo=a.codarticulo ";
	$busqueda.= $condicion;;
	$busqueda.=" GROUP BY a.referencia ";
	$busqueda.=" ORDER BY cantidad DESC	";
	
	$paging = new PHPPaging;
	$paging->agregarConsulta($busqueda);
	$paging->porPagina(100);
	$paging->ejecutar();  
	
?>
<html>
	<head>
		<title>Ventas</title>
		<link href="../estilos/tp.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
		<script language="javascript">

			function buscapro(cual)	{
				document.formulario_producto.parametro.value="SI";
				document.formulario_producto.tipobusqueda.value=cual;
				document.formulario_producto.submit();			
			}

			function limpiar()	{
				document.formulario_producto.parametro.value="LIMPIA";
				document.formulario_producto.fechadeinicio.value='';
				document.formulario_producto.fechadefin.value='';
				document.formulario_producto.submit();			
			}

			function inicio()	{
				document.formulario_producto.fechadeinicio.focus();							
				var laCaja = document.formulario_producto.fechadeinicio; 
				//poner_cursor_Alfinal(laCaja);  
			}			

			function poner_cursor_Alfinal(campo)
			{
			   var range = campo.createTextRange();
			   range.collapse(false);
			   range.select();
			}			
						
			function buscar(codpro)	{
				codpedidotmp=document.formulario_producto.codpedidotmp.value;
				user_id=document.formulario_producto.user_id.value;
				local=document.formulario_producto.local.value;
				//location.href="cantidad.php?codpedidotmp="+codpedidotmp+"&user_id="+user_id+"&codpro="+codpro+"&local="+local+"&parametro=NADA";		
			}			
			
			function salirlogin() {
				document.formulario_producto.user_id.value='';
				location.href="login.php";		
			}			
			
			function lee_ean13(campo){
				if ( campo=='I' ) {
					ncodigo=document.formulario_producto.fechadeinicio.value;
				} else {
					ncodigo=document.formulario_producto.fechadefin.value;
				}
				codpedidotmp=document.formulario_producto.codpedidotmp.value;				
			}			
			
			function agregaguion()	{
				var datos=document.formulario_producto.busqcaproddesc.value;							
				document.formulario_producto.busqcaproddesc.value=datos+'-';	
				lee_ean13();	
			}		
			
			function numero(dato) {
				var datos=document.formulario_producto.fechadeinicio.value;							
				document.formulario_producto.fechadeinicio.value=datos+dato;	
				buscapro('C');	
			}						
						
		</script>
	</head>
	<body onload=inicio() >
		<div id="productos" class="aspectomarco" style="width:100%; height:800px " >
			<div id="buscaproductos" >
				<form id="formulario_producto" name="formulario_producto" method="post" action="index.php" >
				  				
					<table class="fuente7" width="100%" cellspacing=0 cellpadding=2 border=0  >
						<tr>
							<td width="10%" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px" >
								<? echo "VENTAS $ ".number_format($totventas,0,",","."); ?>
								<? echo "( ".$totcantidad." )"; ?>
							</td>
						</tr>								
						<tr>
							<td height="31" colspan="2" align="left">
						  
							<input type="button" onClick="numero(0)" id="n0" width="1" height="64" value="0" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" />
							<input type="button" onClick="numero(1)" id="n1" width="1" height="64" value="1" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(2)" id="n2" width="1" height="64" value="2" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(3)" id="n3" width="1" height="64" value="3" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(4)" id="n4" width="1" height="64" value="4" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(5)" id="n5" width="1" height="64" value="5" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(6)" id="n6" width="1" height="64" value="6" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(7)" id="n7" width="1" height="64" value="7" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(8)" id="n8" width="1" height="64" value="8" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
							<input type="button" onClick="numero(9)" id="n9" width="1" height="64" value="9" style='width:<? echo $ancho_boton_n;?>px; height:<? echo $alto_boton_n;?>px; font-size:<? echo $tamano_letra_boton_n;?>px' onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  />
                          
							</td>
						</tr>
						<tr>
							<td width="10%" align="left" style="font-size:<? echo $tamano_letra_tabla;?>px" >
								Desde <input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' name="fechadeinicio" type="text" id="fechadeinicio"  onKeyup="lee_ean13('I');" value='<? echo $fechadeinicio ?>' size="8" maxlength="8"   onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								al <input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' name="fechadefin" type="text" id="fechadefin"  onKeyup="lee_ean13('F');" value='<? echo $fechadefin ?>' size="8" maxlength="8"   onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="limpiar()" id="limpia" width="15" height="44" value="M" />
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="buscapro('D')" id="buscjava2" width="15" height="44" value="BUSCAR" />
								<input style='height:<? echo $alto_boton;?>px; font-size:<? echo $tamano_letra_boton;?>px' type="button" onClick="salirlogin()" id="salir" width="15" height="44" value="SALIR" />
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
							<td width="20%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><div align="left">
								<a href="#" onClick="buscar('<?php echo $datos['codigo']?>')" style="font-size:<? echo $tamano_letra_tabla;?>px" >  <? echo substr($datos['codigo'],0,10) ?> 
								</a></div></td>
							<td width="70%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><div align="left"><? echo substr($datos['descripcion'],0,20)?></div></td>
							<td width="70%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><div align="right"><? echo number_format($datos['precio'],0,",",".")?></div></td>
							<td width="70%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><div align="right"><? echo number_format($datos['precio_compra'],0,",",".")?></div></td>
							<td width="70%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><div align="right"><? echo number_format($datos['ventas'],0,",",".")?></div></td>
							<td width="70%"style="width:auto; height:auto; font-size:<? echo $tamano_letra_tabla;?>px" ><div align="right"><? echo number_format($datos['cantidad'],0,",",".")?></div></td>
						</tr>				
						<?php $contador++;
					} ?>
				</table>
                </form>	
			</div>
		</div>                
	</body>
</html>