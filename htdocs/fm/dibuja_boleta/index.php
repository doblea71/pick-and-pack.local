<?php
	include ("../conectar.php");
	
	$documento=$_GET["documento"];
	if ( !isset($documento) ) { $documento='Boleta'; } 

	$busqueda =" SELECT * FROM dibuja_factura Where doc='$documento'";

	$rs_comprobar=mysql_query($busqueda);
	$contador=0;
	while ( mysql_num_rows($rs_comprobar) > $contador ) {

		$campo = mysql_result($rs_comprobar,$contador,"campo");			
		
		if ( $campo=='montodctotali' ) { 
			$cantidad = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totalsinivai' ) { 
			$descripcion = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='descuentototali' ) { 
			$codigo = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='valornetoi' ) { 
			$precio = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='dirempresai' ) { 
			$dcto = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='diarecepcioni' ) { 
			$total = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='mesrecepcioni' ) { 
			$fecha = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='anorecepcioni' ) { 
			$margeni = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='etiquetaivai' ) { 
			$margend = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='valorivai' ) { 
			$lineas_detalle = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='imponiblei' ) { 
			$indice_filas = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totalfacturai' ) { 
			$con_descuento = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='mpalabras1i' ) { 
			$alin_fecha = mysql_result($rs_comprobar,$contador,"x");			
		}		
	
		$contador=$contador+1;
	}	

?>
<html> 
	<head> 
		<title>Dibuja Formulario</title> 
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"> 
		<style type="text/css">
			.texto{
				font:8pt helvetica;
				margin-left:0px;				
				top:0px;
			}
		</style>		
		<script language="javascript">

			function envia() {
				document.getElementById('formulario').submit();
			}			
			
			function cambia_ancho(nombre) {
				document.getElementById(nombre+'bb').style.width=document.getElementById(nombre).value;	
			}	
			
			function cambia_alto(nombre) {
				document.getElementById(nombre+'bb').style.height=document.getElementById(nombre).value;	
			}	
			
			function mueve_ancho( e, campo ){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==13 ) {
					cambia_ancho(campo);
				}
				// IZQ
				//===============
				if ( letra==90 ) {
					var valor = parseInt(document.getElementById(campo).value);	
					valor = valor-1;
					if ( valor > 0 ) {
						document.getElementById( campo+'bb' ).style.width=parseInt(valor);
						document.getElementById(campo).value=valor;
					}	
				}
				// DER
				//===============
				if ( letra==88 ) {
					var valor = parseInt(document.getElementById(campo).value);	
					document.getElementById( campo+'bb' ).style.width=parseInt(valor+1);
					document.getElementById(campo).value=valor+1;
				}
				inicio();
			}			
			
			function mueve_alto( e, campo ){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==13 ) {
					cambia_alto(campo);
				}
				// ARRIBA
				//===============
				if ( letra==38 ) {
					var valor = parseInt(document.getElementById(campo).value);	
					document.getElementById( campo+'bb' ).style.height=parseInt(valor+1);
					document.getElementById(campo).value=valor+1;
				}
				// ABAJO
				//===============
				if ( letra==40 ) {
					var valor = parseInt(document.getElementById(campo).value);	
					valor = valor-1;
					if ( valor > 0 ) {
						document.getElementById( campo+'bb' ).style.height=parseInt(valor);
						document.getElementById(campo).value=valor;
					}	
				}
				inicio();
			}				
			
			function guardar() {
				document.getElementById('formulario').submit();
			}		
			
			function imprimir() {
				miPopup = window.open("../fpdf/imprime_boleta_html.php?codfactura=-1" );
			}		
			
			function confilas() {
				if ( document.getElementById('indice_filas').value==1 ) {
					document.getElementById('indice_filas').value=0;
					document.getElementById('numero_filas').checked=false;
				} else {
					document.getElementById('indice_filas').value=1;
					document.getElementById('numero_filas').checked=true;
				}
				guardar();
			}				
			
			function condcto() {
				if ( document.getElementById('con_descuento').value==1 ) {
					document.getElementById('con_descuento').value=0;
					document.getElementById('con_dcto').checked=false;
				} else {
					document.getElementById('con_descuento').value=1;
					document.getElementById('con_dcto').checked=true;
				}
				guardar();
			}				
			
			function alinea_fecha() {
				if ( document.getElementById('alin_fecha').value==1 ) {
					document.getElementById('alin_fecha').value=0;
					document.getElementById('ali_fecha').checked=false;
				} else {
					document.getElementById('alin_fecha').value=1;
					document.getElementById('ali_fecha').checked=true;
				}
				guardar();
			}				
			
			function inicio() {
				var valor = 0;
				var valor = valor + parseInt(document.getElementById( 'margenibb' ).style.width);
				var valor = valor + parseInt(document.getElementById( 'cantidadbb' ).style.width);
				var valor = valor + parseInt(document.getElementById( 'codigobb' ).style.width);
				var valor = valor + parseInt(document.getElementById( 'descripcionbb' ).style.width);
				var valor = valor + parseInt(document.getElementById( 'preciobb' ).style.width);
				var valor = valor + parseInt(document.getElementById( 'dctobb' ).style.width);
				var valor = valor + parseInt(document.getElementById( 'totalbb' ).style.width);
				var valor = valor + parseInt(document.getElementById( 'margendbb' ).style.width);
				document.getElementById( 'ancho_pag' ).value=valor;
				document.getElementById( 'pagina' ).style.width=valor;
				
				if ( document.getElementById('indice_filas').value==1 ) {
					document.getElementById('numero_filas').checked=true;
				} else {
					document.getElementById('numero_filas').checked=false;
				}
				if ( document.getElementById('con_descuento').value==1 ) {
					document.getElementById('con_dcto').checked=true;
				} else {
					document.getElementById('con_dcto').checked=false;
				}
				if ( document.getElementById('alin_fecha').value==1 ) {
					document.getElementById('ali_fecha').checked=true;
				} else {
					document.getElementById('ali_fecha').checked=false;
				}
			}	
			
			
			function ayuda() {
				miPopup = window.open( "../manual/manual.html#dibuja_boleta", "miwin","width=900,height=400,scrollbars=yes");
			}				
		
		</script> 	
	</head> 
	<body  onLoad="inicio();" >	 
			
		<div id="botonera" style="position:relative; left:60px; top:10px; width:800px; height:120px; z-index:12;" >
			<form id="formulario" name="formulario" method="post" action="guarda_layout.php">
				<BR>
					
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
					<tr>
					  <td width="1%"></td>
					  <td width="31%" align="right">ANCHO (px) :
				      <input  name="ancho_pag" id="ancho_pag" value="<? echo $ancho_pag; ?>" size="3" maxlength="4" type="text" style="background:#FFD700" ></td>
					  <td width="17%" align="right"><label>
					    CON FILAS  <input type="checkbox" onChange="confilas();" name="numero_filas" id="numero_filas">
					  </label></td>
					  <td width="2%" align="left">&nbsp;</td>
					  <td width="17%"><input onClick="envia();" type="button" value="Guardar Formato" ></td>
					  <td width="2%">&nbsp;</td>
					  <td width="5%" align="right"><input name="manual" type="button" onClick="ayuda();" value="Ayuda" ></td>
					  <td width="23%">                      </td>
						  <td width="1%"></td>
						  <td width="1%"></td>
				  </tr>
						<tr>
						  <td></td>
						  <td align="right">FILAS DETALLE :
                            <input  name="lineas_detalle" id="lineas_detalle" value="<? echo $lineas_detalle; ?>" size="3" maxlength="4" type="text" style="background:#FFD700" ></td>
						  <td align="right">CON DCTO
                            <input type="checkbox" onChange="condcto();" name="con_dcto" id="con_dcto">						  </td>
						  <td align="left">&nbsp;</td>
						  <td><input onClick="imprimir();" type="button" value="Imprimir HTML" ></td>
						  <td>&nbsp;</td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
					  </tr>
						<tr>
						  <td></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						</tr>	
						<tr>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						  <td></td>
						</tr>	
					</table>
				<input type="hidden" id="documento" name="documento" value="<? echo $documento; ?>" >			
				<input type="hidden" id="indice_filas" name="indice_filas" value="<? echo $indice_filas; ?>" >			
				<input type="hidden" id="con_descuento" name="con_descuento" value="<? echo $con_descuento; ?>" >			
				<input type="hidden" id="alin_fecha" name="alin_fecha" value="<? echo $alin_fecha; ?>" >			
		</div> 
	
		<div id="pagina" style="position:relative; left:50px; top:5px; width:880px; height:400px; z-index:14; background-color: #00CCFF; layer-background-color: #00CCFF; border: 1px none #000000;" onMouseOver="style.cursor=cursor" >

				<table border="1" class="texto"  id="dos">
			
					<col id="margenibb" style="width: <? echo $margeni;?>px;" align="left" />
					<col id="cantidadbb" style="width: <? echo $cantidad;?>px;" align="left" />
					<col id="codigobb" style="width: <? echo $codigo;?>px;" align="left" />
					<col id="descripcionbb" style="width: <? echo $descripcion;?>px;" align="left" />
					<col id="preciobb" style="width: <? echo $precio;?>px;" align="right" />
					<col id="dctobb" style="width: <? echo $dcto;?>px;" align="right" />
					<col id="totalbb" style="width: <? echo $total;?>px;" align="right" />
					<col id="margendbb" style="width: <? echo $margend;?>px;" align="right" />
					
					<tr valign="bottom">
						<td><? if ( $indice_filas==1 ) { echo "1"; } else { echo "&nbsp;"; } ?></td>
                        <td align="center">
                        <input type="checkbox" onChange="alinea_fecha();" name="ali_fecha" id="ali_fecha">
                        </td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
					</tr>
					<tr id="fechabb" valign="bottom" style="height: <? echo $fecha;?>px;" >
						<td><? if ( $indice_filas==1 ) { echo "2"; } else { echo "&nbsp;"; } ?></td>
						<td colspan="6" <? if ( $alin_fecha==1 ) { echo 'align="left"'; } else { echo 'align="right"'; } ?> >FECHA: DIA  MES  AÑO				    </td>
					  <td><input onKeyUp="mueve_alto( event, 'fecha' );" name="fecha" id="fecha" value="<? echo $fecha?>" size="1" maxlength="3" type="text" style="background:#FFD700" ></td>
					</tr>
					<tr valign="bottom">
						<td><? if ( $indice_filas==1 ) { echo "3"; } else { echo "&nbsp;"; } ?></td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
					</tr>
					<tr valign="bottom">
						<td>M</td>
						<td>CAN</td>
						<td>COD</td>
						<td>DES</td>
						<td  align="right">$</td>
						<td  align="right"><? if ( $con_descuento==1 ) { echo "DCTO"; } else { echo "&nbsp;"; } ?></td>
						<td  align="right">TOT</td>
						<td>M</td>
					</tr>
					<tr valign="bottom">
						<td>
							<input onKeyUp="mueve_ancho( event, 'margeni' );" name="margeni" id="margeni" value="<? echo $margeni?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<input onKeyUp="mueve_ancho( event, 'cantidad' );" name="cantidad" id="cantidad" value="<? echo $cantidad?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<input onKeyUp="mueve_ancho( event, 'codigo' );" name="codigo" id="codigo" value="<? echo $codigo?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<input onKeyUp="mueve_ancho( event, 'descripcion' );" name="descripcion" id="descripcion" value="<? echo $descripcion?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<input onKeyUp="mueve_ancho( event, 'precio' );" name="precio" id="precio" value="<? echo $precio?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<? if ( $con_descuento==1 ) { ?>
								<input onKeyUp="mueve_ancho( event, 'dcto' );" name="dcto" id="dcto" value="<? echo $dcto?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
							<? } else { 
								echo "&nbsp;";
							} ?>
						</td>
						<td>
							<input onKeyUp="mueve_ancho( event, 'total' );" name="total" id="total" value="<? echo $total?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<input onKeyUp="mueve_ancho( event, 'margend' );" name="margend" id="margend" value="<? echo $margend?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
					</tr>
					<?
					$contador=2;
					while (  $contador<=$lineas_detalle ) { ?> 
						<tr valign="bottom">
							<td><? if ( $indice_filas==1 ) { echo $contador+4; } else { echo "&nbsp;"; } ?> </td>
							<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
						</tr> <?
						$contador++; 
					} ?>
					
					<? if ( $con_descuento==1 ) { ?>					
						<tr valign="bottom">
							<td><? if ( $indice_filas==1 ) { echo $contador+5; } else { echo "&nbsp;"; } ?> </td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td  align="right">SUB-TOTAL</td>
							<td>&nbsp;</td>
						</tr>				
						<tr valign="bottom">
							<td><? if ( $indice_filas==1 ) { echo $contador+6; } else { echo "&nbsp;"; } ?> </td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td  align="right">DCTO</td>
							<td  align="right">10 %</td>
							<td  align="right">- VALOR</td>
							<td>&nbsp;</td>
						</tr>					
						<tr valign="bottom">
							<td><? if ( $indice_filas==1 ) { echo $contador+7; } else { echo "&nbsp;"; } ?> </td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td  align="right">SUB-TOTAL</td>
							<td>&nbsp;</td>
						</tr>				
						<tr valign="bottom">
							<td><? if ( $indice_filas==1 ) { echo $contador+8; } else { echo "&nbsp;"; } ?> </td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td  align="right">IVA</td>
							<td  align="right">19 %</td>
							<td  align="right">+ VALOR</td>
							<td>&nbsp;</td>
						</tr>					
					<? } ?>
					<tr valign="bottom">
						<td><? if ( $indice_filas==1 ) { echo $contador+9; } else { echo "&nbsp;"; } ?> </td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
						<td  align="right">TOTAL</td>
						<td>&nbsp;</td>
					</tr>
					
				</table>
			</form>  
		
		</div> 
		<div id="dumy">
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>
		</div>	
				
	</body>
</html> 

