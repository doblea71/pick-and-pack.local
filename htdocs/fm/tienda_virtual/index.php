<?php

    if (file_exists('../../joomla/eco.php')) {
		include('../../joomla/eco.php');
	} 
	if (file_exists('../joomla/eco.php')) {
		include('../joomla/eco.php');
	} 
	if (file_exists('../../eco.php')) {
		include('../../eco.php');
	}    
	if (file_exists('../eco.php')) {
		include('../eco.php');
	}   
	if (JFactory::getUser()->usertype == NULL) {
		// El usuario no esta logueado	
		$usuarioid=0;
	} else {
		// El usuario esta logueado
		$user = JFactory::getUser();
		$usuarioid=$user->id;
	}

    session_start();
	include ("../conectar.php");
	require_once '../funciones/PHPPaging.lib.php';

	$cadena_busqueda=$_GET["cadena_busqueda"];
	if (!isset($cadena_busqueda)) { 
		$cadena_busqueda="";
	} else { 
		$cadena_busqueda=str_replace("",",",$cadena_busqueda); 
	}
	
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$codfamilia1=$array_cadena_busqueda[1];
		$codpedidotmp=$array_cadena_busqueda[2];
	} else {
		$codfamilia1=$_GET["categoria"];
		if (!isset($codfamilia1)) { 
			$codfamilia1=9; 
		} 
		$codpedidotmp=$_SESSION['codpedidotmp'];
	}
	
	//========================================================================
	//     Si no existe el codigo guardado, en la session  se crea y se guarda en la sesion     
	//========================================================================	
	if (!isset($codpedidotmp)) 
	{
		$fechahoy=date("Y-m-d");
		$sel_fact="INSERT INTO pedidostmp (codpedido, fecha) VALUE ('','$fechahoy')";
		$rs_fact=mysql_query($sel_fact);
		$codpedidotmp=mysql_insert_id();
		$_SESSION['codpedidotmp']=$codpedidotmp;

	} else {
	
		//$codpedidotmp=$_SESSION['codpedidotmp'];
        if ($usuarioid != 0)
		{
            //------------------------------------------------------------------------------------------  
            // Creo cabecera
            //------------------------------------------------------------------------------------------
            $fechahoy=date("Y-m-d");
     	    $sel_fact="INSERT INTO pedidostmp (codpedido, fecha) VALUE ('$codpedidotmp','$fechahoy')";
            $rs_fact=mysql_query($sel_fact);
            //------------------------------------------------------------------------------------------
            // Rescato codcliente
            //------------------------------------------------------------------------------------------
            $result="SELECT codcliente as codcliente FROM clientes WHERE userj='$usuarioid'";
            $res_cate=mysql_query($result);
			
			if (mysql_num_rows($res_cate)>0) {				
				$cliente=mysql_result($res_cate,0,"codcliente");          

				//------------------------------------------------------------------------------------------
				// Rescato su codpedido
				//------------------------------------------------------------------------------------------
				$result2="select max(codpedido) as max_codpedido from pedidos where codcliente = '$cliente'";
				$res_cate2=mysql_query($result2);
				$codpedido=mysql_result($res_cate2,0,"max_codpedido");
				//-------------------------------------------------------------------------------------------
				// Inserto en tabla pedidoslineatmp  
				//-------------------------------------------------------------------------------------------
				$insertar="SELECT * FROM pedidolinea WHERE codpedido='$codpedido' ORDER BY numlinea ASC";
				$contador=0;
				$rs_insertar = mysql_query($insertar);
				while ($contador < mysql_num_rows($rs_insertar)) 
				{
				   $numlinea=mysql_result($rs_insertar,$contador,"numlinea");
				   $codigo=mysql_result($rs_insertar,$contador,"codigo");
				   $codfamilia=mysql_result($rs_insertar,$contador,"codfamilia");
				   $cantidad=mysql_result($rs_insertar,$contador,"cantidad");
				   $precio=mysql_result($rs_insertar,$contador,"precio");
				   $importe=mysql_result($rs_insertar,$contador,"importe");
				   $dcto=mysql_result($rs_insertar,$contador,"dcto");
				   $sel_insert = "INSERT INTO pedidoslineatmp (codpedido,numlinea,codigo,codfamilia,cantidad,precio,importe,dcto) VALUES ('$codpedidotmp','$numlinea','$codigo','$codfamilia','$cantidad','$precio','$importe','$dcto')";
				   $rs_insert = mysql_query($sel_insert);
				   $contador++;	
				}
			}
		}
	}
	$where="1=1";
	if ($codfamilia1 <> 0) { 
		$where.=" AND articulos.codfamilia='$codfamilia1'"; 
	}
	$where.=" ORDER BY descripcion ASC";
	$busqueda =" SELECT imagen, articulos.xllegar, articulos.codarticulo, articulos.referencia, articulos.descripcion, ";
    $busqueda.=" articulos.precio_almacen as precio_tienda, articulos.stock, articulos.stock_minimo, embalajes.nombre as nomemb, ";
    $busqueda.=" articulos.precio_pvp ";
    $busqueda.=" FROM articulos";
	$busqueda.=" LEFT JOIN embalajes ON articulos.codembalaje=embalajes.codembalaje ";	
    $busqueda.=" Where articulos.borrado=0 AND ".$where;
	//===========================================
	//     Configuracion de parametros de paginacion
	//===========================================
	// Instanciamos el objeto
	$paging = new PHPPaging;

	// Indicamos la consulta al objeto 
	$paging->agregarConsulta($busqueda);

	// Poniendo 20 resultados por página 
	$paging->porPagina(4);
		
	// Personalizando el título de los links
	$paging->linkTitulo('Página %1$s: Ver registros del %2$s al %3$s (Total: %4$s)');
								
	// Cambiando el texto hacia la primera y última páginas 
	$paging->mostrarPrimera("|<", true); 
	$paging->mostrarUltima(">|", true); 
								
	// Ejecutamos la paginación
	$paging->ejecutar();  
						
	//Devuelve el número total de páginas

	$num_paginas = $paging->numTotalPaginas();

	//Devuelve el número de página actual
	$pagina_actual = $paging->numEstaPagina();

	//Devuelve el número del primer elemento mostrado en la página actual
	$primer_elemento = $paging->numPrimerRegistro();

	//Devuelve el número del último elemento mostrado en la página actual
	$ultimo_elemento = $paging->numUltimoRegistro();

	//Devuelve el número total de registros
	$total_registros = $paging->numTotalRegistros();

	//Devuelve el número de registros mostrados en la página actual
	$num_registros_aqui = $paging->numRegistrosMostrados();			

?>

<html>
	<head>
		<title>Proveedores</title>
		<link href="../estilos/estilos_pedidos_fm.css" type="text/css" rel="stylesheet">
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />	
		<style type="text/css">
        </style>		
		<script language="javascript">
		
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
			
			//  =======================================
			//  Llamadas a otros scrip PHP
			//  =======================================
			function detalle_pedido(referencia) 
			{
				cadena_busqueda=hacer_cadena_busqueda();	
				codpedidotmp=document.getElementById("codpedidotmp").value;				
				location.href="agregar_producto.php?referencia=" + referencia + "&codpedidotmp=" + codpedidotmp + "&cadena_busqueda=" + cadena_busqueda;
			}
					
			function ver_articulo(codarticulo) 
			{
				cadena_busqueda=document.getElementById("cadena_busqueda").value;
				location.href="ver_articulo.php?codarticulo=" + codarticulo + "&cadena_busqueda="+cadena_busqueda;
			}
			
			function ver_pedido() 
			{
				cadena_busqueda=hacer_cadena_busqueda();	
				codpedidotmp=document.getElementById("codpedidotmp").value;				
				location.href="ver_pedido.php?codpedidotmp=" + codpedidotmp + "&cadena_busqueda="+cadena_busqueda;
			}			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function hacer_cadena_busqueda() {
				var codpedidotmp=document.getElementById("codpedidotmp").value;
				var codfamilia=document.getElementById("codfamilia").value;
				var cadena="~"+codfamilia+"~"+codpedidotmp+"~";
				return cadena;
			}
			
			function buscar() 
			{
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
			}			
				
			function inicio() 
			{

			}			
		
			function CambiaColor(esto,fondo,texto) 
			{
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto) 
			{
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}
			
			function actprecio(esto,precio,puntero) 
			{
				var el = document.getElementById("Resultados");
				var as1 = el.getElementsByTagName("SPAN");
				as1[puntero].innerHTML="$ "+esto.value*precio; 
			}			
			
			function agregar_pedido( referencia, puntero ) 
			{
				var el = document.getElementById("Resultados");
				var as1 = el.getElementsByTagName("input");
				cantidad=as1[puntero].value; 
				
				if (cantidad>0) {
					cadena_busqueda=hacer_cadena_busqueda();	
					codpedidotmp=document.getElementById("codpedidotmp").value;				
					location.href="guardar_producto.php?referencia=" + referencia + "&cantidad=" + cantidad + "&codpedidotmp=" + codpedidotmp + "&cadena_busqueda=" + cadena_busqueda;
				} else {
					alert("Ingrese una cantidad para el articulo ...");
				}
			}			
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<form id="form_busqueda" name="form_busqueda" method="post" action="index.php" >
				<input id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>" type="hidden" >
				<input id="codpedidotmp" name="codpedidotmp" value="<? echo $codpedidotmp?>" type="hidden" >					
				<input id="codfamilia" name="codfamilia" value="<? echo $codfamilia1?>" type="hidden" >					
			</form>
			<div id="Resultados" >

				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Table2">
					<?php 
						$sel_nomf="SELECT * FROM familias WHERE codfamilia='$codfamilia1'";
						$rs_fam=mysql_query($sel_nomf);	
						if ( 0 < mysql_num_rows($rs_fam)) { $nombrecategoria=mysql_result($rs_fam,0,"nombre"); } else { $nombrecategoria=""; } 
					?>
					<tr>
						<td height="36" colspan="6" align="left" valign="top">
                        	<div id="categoriad"><?php echo "Categoria ".$nombrecategoria ?></div>
                        </td>
						<td></td>
					</tr>
					<?php	
					$contador=0;
					while($datos = $paging->fetchResultado()) { 
						if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						
                        <tr class="<?php echo $fondolinea ?>"  >
							<td width="43%" rowspan="6" align="center">
								<div align="centre">
									<?php if (file_exists("../fotos/".$datos['imagen'])) { ?>
									<img src="../fotos/<?php echo $datos['imagen']?>" width="180" height="145px" border="0">
									<?php } ?>
										
							  </div>
							</td>
							<td width="2%">&nbsp;</td>
							<td  colspan="4" height="1" valign="top">&nbsp;</td>
							<td width="1%">&nbsp;</td>
						</tr>
                        <tr class="<?php echo $fondolinea ?>"  >
                          <td height="24">&nbsp;</td>
                          <td  colspan="4" rowspan="2" valign="top"><? echo $datos['descripcion']?></td>
                          <td>&nbsp;</td>
                        </tr>
                        <tr class="<?php echo $fondolinea ?>"  >
                          <td height="46">&nbsp;</td>
                          <td>&nbsp;</td>
                  </tr>
                        <tr class="<?php echo $fondolinea ?>"  >
                          <td>&nbsp;</td>
                          <td width="29%" height="30"><? echo "Valor por ".$datos['nomemb']?></td>
                          <td width="8%">Cantidad</td>
                          <td width="5%">Sub-Total</td>
                          <td width="12%">&nbsp;</td>
                          <td>&nbsp;</td>
                        </tr>
                        <tr class="<?php echo $fondolinea ?>"  >
                          <td height="34">&nbsp;</td>
                          <td><? echo "$ ".number_format($datos['precio_pvp'],0,'','.')?></td>
                          <td><input id="cant" value=0 onKeyUp="actprecio(this, '<?php echo $datos['precio_pvp']?>','<?php echo $contador?>');" style="text-align:right;" type="text" name="cant"  size="3" maxlength="3" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';"  ></td>
                          <td><SPAN id="totar"> $ 0</SPAN></td>
                          <td><a href="#"><img onClick="agregar_pedido('<?php echo $datos['referencia']?>','<?php echo $contador?>')" src="../img/agregar.jpg" width="60" height="22" border="0" title="Agregar al Pedido"></a></td>
                          <td>&nbsp;</td>
                  </tr>
                        <tr class="<?php echo $fondolinea ?>" >
                          <td height="18">&nbsp;</td>
                          <td>&nbsp;</td>
                          <td>&nbsp;</td>
                          <td></td>
                          <td>&nbsp;</td>
                          <td>&nbsp;</td>
						</tr>
                        <?php $contador++;
					} ?>
				</table>		
			
				<?php echo "<br>"; ?>
				<div class="navigation" >
					<?php echo $paging->fetchNavegacion(); ?>
				</div>				
			</div>
            <div id="pedido">
				<? 
				session_start();
				$codpedidotmp=$_SESSION['codpedidotmp'];
				$busqueda    =" SELECT referencia, pedidoslineatmp.numlinea as numlinea, pedidostmp.codpedido, imagen, descripcion, codigo, sum(cantidad) as cantidad, precio, sum(importe) as importe ";
				$busqueda.=" FROM pedidostmp";
				$busqueda.=" LEFT JOIN pedidoslineatmp ON pedidostmp.codpedido=pedidoslineatmp.codpedido";
				$busqueda.=" LEFT JOIN articulos ON articulos.codarticulo=pedidoslineatmp.codigo";
				$busqueda.=" WHERE pedidostmp.codpedido='$codpedidotmp'";
				$busqueda.=" GROUP BY codigo";
				$rs_tabla = mysql_query($busqueda);
 				$total=0;
				$contador=0;
				?>

				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0 ID="Pedido2">
					<tr>
						<td height="40"></td>
						<td colspan="3" align="center" valign="middle">
							<img src="../img/carrocompras.jpg" width="176" height="32" border="0" >
						</td>
						<td></td>
					</tr>
					<tr>
						<td height="22"></td>                                        
					  <td>Producto</td>                                        
						<td align="right">Cantidad</td>
						<td align="right">Valor</td>                                        
						<td></td>                                        
					</tr>	
					<? while ($contador < mysql_num_rows($rs_tabla)) { ?>
						<tr>
							<td align="left" valign="middle">&nbsp;</td>
							<td colspan="3" align="left" valign="middle"><? echo substr(mysql_result($rs_tabla,$contador,descripcion),0,26); ?></td>
							<td align="left" valign="middle">&nbsp;</td>						
						</tr>					
						<tr>
							<td width="4%"></td>
							<td width="28%">
													
							</td>                                        
							<td width="21%" align="right">
								<? echo mysql_result($rs_tabla,$contador,cantidad); ?>						
							</td>
							<td width="43%" align="right">
								<? 
								$total=$total+mysql_result($rs_tabla,$contador,importe);
								echo "$ ".number_format(mysql_result($rs_tabla,$contador,importe),0,'','.'); ?>	
							</td>                                        
							<td width="4%"></td>
						</tr>
						<? $contador=$contador+1;	
						}?>
			        <tr>
				        <td></td>
				        <td  align="left" >&nbsp;</td>
				        <td></td>
				        <td align="right">&nbsp;</td>
				        <td></td>
					</tr>
			        <tr>
			          <td height="23"></td>
			          <td>TOTAL</td>
			          <td></td>
			          <td align="right"><? echo "$ ".number_format($total,0,'','.'); ?></td>
			          <td></td>
		          </tr>
			        <tr>
					      <td height="18"></td>
				      <td>&nbsp;</td>
					      <td></td>
					      <td align="right">&nbsp;</td>
					      <td></td>
		        </tr>
					
		            <? if ($total > 0) { ?>    	
	 				    <tr>
							<td></td>                                        
							<td colspan="3" align="center" valign="middle">
								<a href="#"><img src="../img/revisarcarro.jpg" onClick="ver_pedido();" width="176" height="32" border="0" ></a>
	                        </td>                                        
							<td></td>                                        
						</tr>
					<? } ?>
				</table>
             </div>
        </div>   
	</body>
</html>