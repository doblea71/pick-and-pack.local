<?php 
include ("../conectar.php"); 

$query_mostrar="SELECT * FROM parametros";
$rs_mostrar=mysql_query($query_mostrar);
$numfact=mysql_result($rs_mostrar,0,"setnumfac");
$numeronotac=mysql_result($rs_mostrar,0,"numeronotac");
$numnota=mysql_result($rs_mostrar,0,"inicionumeronc");

$numeroguia=mysql_result($rs_mostrar,0,"numeroguia");
$inicionumeroguia=mysql_result($rs_mostrar,0,"inicionumeroguia");
$layoutguia=mysql_result($rs_mostrar,0,"layoutguia");


$fondofac=mysql_result($rs_mostrar,0,"fondofac");
$fondoguia=mysql_result($rs_mostrar,0,"fondoguia");
$imagenguia=mysql_result($rs_mostrar,0,"imagenguia");
$filasdetallefactura=mysql_result($rs_mostrar,0,"filasdetallefactura");
$ivaimponible=mysql_result($rs_mostrar,0,"ivaimp");
$ivacompra=mysql_result($rs_mostrar,0,"ivacompra");
$nombremoneda=mysql_result($rs_mostrar,0,"nombremoneda");
$simbolomoneda=mysql_result($rs_mostrar,0,"simbolomoneda");
$codigomoneda=mysql_result($rs_mostrar,0,"codigomoneda");
$nombreempresa=mysql_result($rs_mostrar,0,"nomempresa");
$giro=mysql_result($rs_mostrar,0,"giro");
$fonos=mysql_result($rs_mostrar,0,"fonos");
$direccion=mysql_result($rs_mostrar,0,"direccion");
$comuna=mysql_result($rs_mostrar,0,"comuna");
$ciudadactual=mysql_result($rs_mostrar,0,"ciudadactual");
$numerofiscal=mysql_result($rs_mostrar,0,"numerofiscal");
$resolucionsii=mysql_result($rs_mostrar,0,"resolucionsii");
$rutempresa=mysql_result($rs_mostrar,0,"rutempresa");
$giro2=mysql_result($rs_mostrar,0,"giro2");
$cprecios=mysql_result($rs_mostrar,0,"cprecios");
$Avalrut=mysql_result($rs_mostrar,0,"Avalrut");
$editprecio=mysql_result($rs_mostrar,0,"editprecio");
$editdescuento=mysql_result($rs_mostrar,0,"editdescuento");
$nombrerut=mysql_result($rs_mostrar,0,"nombrerut");
$clientemostrador=mysql_result($rs_mostrar,0,"clientemostrador");
$layoutfactura=mysql_result($rs_mostrar,0,"layoutfactura");
$layoutnotac=mysql_result($rs_mostrar,0,"layoutnotac");
$catxmayor=mysql_result($rs_mostrar,0,"catxmayor");
$codformapago=mysql_result($rs_mostrar,0,"codformapago");

// Se recupera la numeracion  maxima de la factura
// ==========================================
$sel_maximo="SELECT max(factura) as maximo FROM numerofacturas";
$rs_factura=mysql_query($sel_maximo);
$numeracion=mysql_result($rs_factura,0,"maximo");

// Se recupera la numeracion  maxima de notas de creditos
// ================================================
$sel_maximo="SELECT max(notac) as maximo FROM numeronotac";
$rs_notac=mysql_query($sel_maximo);
$numeracionnotac=mysql_result($rs_notac,0,"maximo");

// Se recupera la numeracion  maxima de las guias de despacho
// ====================================================
$sel_maximo="SELECT max(guia) as maximo FROM numeroguias";
$rs_guia=mysql_query($sel_maximo);
$numeroguia=mysql_result($rs_guia,0,"maximo");
 
?>
<html>
	<head>
		<title>Parametros del sistema</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<script type="text/javascript" src="../funciones/validar.js"></script>
		<script language="javascript">
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
			
		function guardar() {
			document.getElementById("formulario").submit();
		}
		
		function salir() {
			location.href="../central3.php";
		}
        
		</script>
	</head>
	<body>
		<div id="wraper">
			<div id="zonaContenido">
				<div align="center">
				<div id="tituloForm" class="header">PARAMETROS DEL SISTEMA</div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_parametros.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>						
						<tr>
							<td width="16%">Ultima Guia Despacho</td>
							<td width="30%"><input name="Anumeroguia" type="text" class="cajaPequena" id="Anumeroguia" size="15" maxlength="15" value="<? echo $numeroguia ?>"></td>
							<td width="18%">Iniciar Numero Guia Despacho</td>
							<td width="30%"><select id="Anumguia" type="text" class="cajaPequena" name="Anumguia" maxlength="10">
							<? if ($inicionumeroguia==0) { ?>
									<option value="0" selected="selected">0</option>
									<option value="1">1</option>
							<?} else {?>
									<option value="1" selected="selected">1</option>
									<option value="0">0</option>
							<?}?>
							
							</select></td>
						</tr>
						<tr>
							<td width="16%">Ultima Nota Credito</td>
							<td width="30%"><input name="Anumeronotac" type="text" class="cajaPequena" id="Anumeronotac" size="15" maxlength="15" value="<? echo $numeracionnotac ?>"></td>
							<td width="18%">Iniciar Numero Nota Credito</td>
							<td width="30%"><select id="Anumnota" type="text" class="cajaPequena" name="Anumnota" maxlength="10">
							<? if ($numnota==0) { ?>
									<option value="0" selected="selected">0</option>
									<option value="1">1</option>
							<?} else {?>
									<option value="1" selected="selected">1</option>
									<option value="0">0</option>
							<?}?>
							
							</select></td>
						</tr>		
						<tr>
							<td width="16%">Ultima Factura</td>
							<td width="30%"><input name="Anumeracion" type="text" class="cajaPequena" id="Anumeracion" size="15" maxlength="15" value="<? echo $numeracion ?>"></td>
							<td width="18%">Iniciar Numero de Factura</td>
							<td width="30%"><select id="Anumfact" type="text" class="cajaPequena" name="Anumfact" maxlength="10">
							<? if ($numfact==0) { ?>
									<option value="0" selected="selected">0</option>
									<option value="1">1</option>
							<?} else {?>
									<option value="1" selected="selected">1</option>
									<option value="0">0</option>
							<?}?>
							
							</select></td>
						</tr>						
						<tr>
							<td>Imagen de Fondo Guia</td>
							<td><select id="Afondoguia" name="Afondoguia" type="text" class="cajaPequena" maxlength="5">
							<?
							if ($fondoguia=='SI') { ?>
							<option value="SI" selected="selected">SI</option>
							<option value="NO">NO</option>
							<?} else {?>
							<option value="NO" selected="selected">NO</option>
							<option value="SI">SI</option>
							<?}?>
							</select></td>

							<td>Imagen de Fondo Factura</td>
							<td><select id="Afondofacturaq" type="text" class="cajaPequena" name="Afondofacturaq" maxlength="5">
					    	<?
							if ($fondofac=='SI') { ?>
							<option value="SI" selected="selected">SI</option>
							<option value="NO">NO</option>
							<?} else {?>
							<option value="NO" selected="selected">NO</option>
							<option value="SI">SI</option>
							<?}?>
							
							</select></td>
						</tr>	
						<tr>
							<td>Iva Imponible</td>
							<td><input name="Aivaimp" type="text" class="cajaPequena" id="Aivaimp" size="35" maxlength="5" value="<? echo $ivaimponible ?>">
%</td>
							<td>Numero Filas Detalle Factura</td>
							<td><input name="Afilasdetalle" type="text" class="cajaPequena" id="Afilasdetalle" size="35" maxlength="5" value="<? echo $filasdetallefactura ?>"></td>
					    </tr>
						<tr>
							<td>Simbolo de Moneda</td>
							<td><input name="Asimbolomoneda" type="text" class="cajaPequena" id="Asimbolomoneda" size="35" maxlength="5" value="<? echo $simbolomoneda ?>"></td>
							<td>Impuesto de Compra</td>
							<td><input name="Aivacompra" type="text" class="cajaPequena" id="Aivacompra" size="35" maxlength="5" value="<? echo $ivacompra ?>">
%</td>
					    </tr>
						<tr>
							<td><?php echo $nombrerut; ?> de la Empresa</td>
							<td><input name="Arutempresa" type="text" class="cajaPequena" id="Arutempresa" size="35" maxlength="45" value="<? echo $rutempresa ?>"></td>
							<td>Resolucion SII</td>
							<td><input name="Aresolucionsii" type="text" class="cajaMedia" id="Aresolucionsii" size="35" maxlength="100" value="<? echo $resolucionsii ?>"></td>
						</tr>
						<tr>
							<td>Telefono</td>
							<td><input name="Afono" type="text" class="cajaMedia" id="Afono" size="35" maxlength="50" value="<? echo $fonos ?>"></td>
							<td>Layout Guia Despacho</td>
							<td>
								<select id="layoutguia" name="layoutguia" class="cajaMedia" >
									<option value="default_guia_despacho"  <?php if("default_guia_despacho" == $layoutguia) echo "selected"; ?> >Default_Guia_Despacho</option>
								</select>
							</td>
						</tr>
						<tr>
							<td>Comuna</td>
							<td><input name="Acomuna" type="text" class="cajaMedia" id="Acomuna" size="35" maxlength="70" value="<? echo $comuna ?>"></td>
							<td>Nombre de la Moneda</td>
							<td><input name="Anombremoneda" type="text" class="cajaMedia" id="Anombremoneda" size="35" maxlength="50" value="<? echo $nombremoneda ?>"></td>
					    </tr>
						<tr>
							<td>Numero Fiscal</td>
							<td><input name="Anumerofiscal" type="text" class="cajaMedia" id="Anumerofiscal" size="35" maxlength="50" value="<? echo $numerofiscal ?>"></td>
							<td>Ciudad</td>
							<td><input name="Aciudad" type="text" class="cajaMedia" id="Aciudad" size="35" maxlength="70" value="<? echo $ciudadactual ?>"></td>
					    </tr>
						<tr>
							<td>Nombre de Empresa</td>
							<td><input name="Anombreempresa" type="text" class="cajaMedia" id="Anombreempresa" size="35" maxlength="100" value="<? echo $nombreempresa ?>"></td>
							<td>Layout Nota Credito</td>
							<td>
								<select id="layoutnotac" name="layoutnotac" class="cajaMedia" >
									<option value="default_nota_credito"  <?php if("default_nota_credito" == $layoutnotac) echo "selected"; ?> >Default_Nota_Credito</option>
								</select>
							</td>
						</tr>
						<tr>
							<td>Giro de la Empresa</td>
							<td><input name="Agiro" type="text" class="cajaMedia" id="Agiro" size="35" maxlength="100" value="<? echo $giro ?>"></td>
							<td>Direccion</td>
							<td><input name="Adireccion" type="text" class="cajaMedia" id="Adireccion" size="35" maxlength="80" value="<? echo $direccion ?>"></td>
					    </tr>
						
						<tr>
							<td>Segunda fila para Giro</td>
							<td><input name="Agiro2" type="text" class="cajaMedia" id="Agiro2" size="35" maxlength="100" value="<? echo $giro2 ?>"></td>
							<td>Calculo Automatico Precios</td>
							<td>
								<select id="cprecios" name="cprecios" type="text" class="cajaPequena" maxlength="5">
									<? if ($cprecios=='SI') { ?>
											<option value="SI" selected="selected">SI</option>
											<option value="NO">NO</option>
									<?} else {?>
											<option value="NO" selected="selected">NO</option>
											<option value="SI">SI</option>
									<?}?>
								</select>
							</td>
						</tr>
						
						<tr>
							<td>Validación del RUT</td>
							<td>
								<select id="Avalrut" name="Avalrut" type="text" class="cajaPequena" maxlength="5">
								<? if ($Avalrut=='SI') { ?>
							       <option value="SI" selected="selected">SI</option>
							       <option value="NO">NO</option>
							    <?} else {?>
							       <option value="NO" selected="selected">NO</option>
							       <option value="SI">SI</option>
							    <?}?>
							    </select>
							</td>
							<td>Editar Precios ?</td>
							<td>
								<select id="editprecio" name="editprecio" type="text" class="cajaPequena" maxlength="5">
								<? if ($editprecio=='SI') { ?>
							       <option value="SI" selected="selected">SI</option>
							       <option value="NO">NO</option>
							    <?} else {?>
							       <option value="NO" selected="selected">NO</option>
							       <option value="SI">SI</option>
							    <?}?>
							    </select>
							</td>							
						</tr>							
						<tr>
							<td>Editar Descuentos ?</td>
							<td>
								<select id="editdescuento" name="editdescuento" type="text" class="cajaPequena" maxlength="5">
								<? if ($editdescuento=='SI') { ?>
							       <option value="SI" selected="selected">SI</option>
							       <option value="NO">NO</option>
							    <?} else {?>
							       <option value="NO" selected="selected">NO</option>
							       <option value="SI">SI</option>
							    <?}?>
							    </select>
							</td>
							<td>Nombre Codigo Cliente</td>
							<td><input name="nombrerut" type="text" class="cajaPequena" id="nombrerut" size="15" maxlength="15" value="<? echo $nombrerut ?>"></td>
						</tr>			
						<?php
						$query_pais="SELECT * FROM clientes WHERE borrado=0";
						$res_pais=mysql_query($query_pais);
						?>
						<tr>
							<td>Cliente Mostrador Default</td>
							<td>
								<select id="clientemostrador" name="clientemostrador" class="cajaMedia" >
									<option value="0">Seleccione un Cliente</option>
									<?php
									$contador=0;								
									while ($contador < mysql_num_rows($res_pais)) { ?>
										<option value="<?php echo mysql_result($res_pais,$contador,"codcliente")?>"  <?php if(mysql_result($res_pais,$contador,"codcliente") == $clientemostrador) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_pais,$contador,"nombre"))?></option>
										<? $contador++;
									} ?>				
								</select>
							</td>
							<td>Layout Factura Venta</td>
							<td>
								<select id="layoutfactura" name="layoutfactura" class="cajaMedia" >
									<option value="default_factura_venta"  <?php if("default_factura_venta" == $layoutfactura) echo "selected"; ?> >Default_Factura_Venta</option>
									<option value="factura_valorunico" <?php if("factura_valorunico" == $layoutfactura) echo "selected"; ?> >Factura_ValorUnico</option>
									<option value="factura_venta_autot" <?php if("factura_venta_autot" == $layoutfactura) echo "selected"; ?> >Factura_Autotokio</option>
									<option value="ajuste_factura_venta" <?php if("ajuste_factura_venta" == $layoutfactura) echo "selected"; ?> >Ajuste_Factura_Venta</option>
									<option value="factura_venta_4r" <?php if("factura_venta_4r" == $layoutfactura) echo "selected"; ?> >Factura_venta_4r</option>
									<option value="atop_colombia" <?php if("atop_colombia" == $layoutfactura) echo "selected"; ?> >Factura_Atop_colombia</option>
									<option value="factura_chen" <?php if("factura_chen" == $layoutfactura) echo "selected"; ?> >Factura_chen</option>
								</select>
							</td>							
						</tr>
						<tr>
							<td>Categoria Cliente x Mayor</td>
							<td>
								<?php $query_cate="SELECT * FROM categorias ORDER BY nombrecategoria ASC";
                                $res_cate=mysql_query($query_cate);
                                $contador=0;
                                ?>  
                                <select id="catcliente" name="catcliente" class="cajaPequena" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<?php while ($contador < mysql_num_rows($res_cate)) { ?>
									<option value="<?php echo mysql_result($res_cate,$contador,"codcategoria")?>" <?php if ( mysql_result($res_cate,$contador,"codcategoria") == $catxmayor) echo selected?> > <?php echo mysql_result($res_cate,$contador,"nombrecategoria")?></option>
									<? $contador++;
								} ?>
								</select>  
							</td>
							<td>Forma Pago</td>
							<td>
								<?php $query_fp="SELECT * FROM formapago WHERE borrado=0";
                                $res_fp=mysql_query($query_fp);
                                $contador=0;
                                ?>  
                                <select id="formapagoc" name="formapagoc" class="cajaMedia" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<?php while ($contador < mysql_num_rows($res_fp)) { ?>
									<option value="<?php echo mysql_result($res_fp,$contador,"codformapago")?>" <?php if ( mysql_result($res_fp,$contador,"codformapago") == $codformapago) echo selected?> > <?php echo mysql_result($res_fp,$contador,"nombrefp")?></option>
									<? $contador++;
								} ?>
						    </select></td>							
						</tr>
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonsave.jpg" width="85" height="22" onClick="guardar()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botonsalir.jpg" width="85" height="22" onClick="salir()" border="1" onMouseOver="style.cursor=cursor">
					<input NAME="adireccion" type="hidden" class="cajaGrande" id="direccion" size="45" maxlength="45">
					<input NAME="acion" type="hidden" id="accion" value="alta">
					<input NAME="alocalidad" type="hidden" class="cajaGrande" id="localidad" size="35" maxlength="35">
			  </div>
			  </form>
			  </div>
		  </div>
		</div>
	</body>
</html>
