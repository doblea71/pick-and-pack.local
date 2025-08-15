<?php
	include ("../conectar.php");
	include ("../funciones/trae_parametros.php");
	
	$FilasDetalleFactura=param( 'FilasDetalleFactura', 'valor' );
	if ( $FilasDetalleFactura=='' ) {
		$FilasDetalleFactura=15;			
	}		
	
	$documento=$_GET["documento"];
	if ( !isset($documento) ) { $documento='facturahtml'; } 

	$busqueda =" SELECT * FROM dibuja_factura Where doc='$documento'";

	$rs_comprobar=mysql_query($busqueda);
	$contador=0;
	while ( mysql_num_rows($rs_comprobar) > $contador ) {

		$campo = mysql_result($rs_comprobar,$contador,"campo");			
		
		if ( $campo=='alto_pag' ) { 
			$alto_pag = mysql_result($rs_comprobar,$contador,"x");			
		}	
		if ( $campo=='ancho_pag' ) { 
			$ancho_pag = mysql_result($rs_comprobar,$contador,"x");			
		}	
		
		if ( $campo=='linea1' ) { 
			$linea1 = mysql_result($rs_comprobar,$contador,"y");			
		}	
		if ( $campo=='linea2' ) { 
			$linea2 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='linea4' ) { 
			$linea4 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='nfactura' ) { 
			$nfactura = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='dia' ) { 
			$dia = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='mes' ) { 
			$mes = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='ano' ) { 
			$ano = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='camp1' ) { 
			$camp1 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='camp2' ) { 
			$camp2 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='camp3' ) { 
			$camp3 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='margeni' ) { 
			$margeni = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='cantidad' ) { 
			$cantidad = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='codigo' ) { 
			$codigo = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='descripcion' ) { 
			$descripcion = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='precio' ) { 
			$precio = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='dcto' ) { 
			$dcto = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='total' ) { 
			$total = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='margend' ) { 
			$margend = mysql_result($rs_comprobar,$contador,"x");			
		}	
		
		if ( $campo=='campo1' ) { 
			$campo1 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo2' ) { 
			$campo2 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo3' ) { 
			$campo3 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo4' ) { 
			$campo4 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo5' ) { 
			$campo5 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo6' ) { 
			$campo6 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo7' ) { 
			$campo7 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo8' ) { 
			$campo8 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo9' ) { 
			$campo9 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo10' ) { 
			$campo10 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo11' ) { 
			$campo11 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='campo12' ) { 
			$campo12 = mysql_result($rs_comprobar,$contador,"x");			
		}	
		
		if ( $campo=='margi' ) { 
			$margi = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='lineast1' ) { 
			$lineast1 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='dctotot' ) { 
			$dctotot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='subtt2' ) { 
			$subtt2 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='ivatot' ) { 
			$ivatot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='tottot' ) { 
			$tottot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='maritot' ) { 
			$maritot = mysql_result($rs_comprobar,$contador,"x");			
		}		

		if ( $campo=='margpali' ) { 
			$margpali = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='margpal2i' ) { 
			$margpal2i = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='altopal' ) { 
			$altopal = mysql_result($rs_comprobar,$contador,"y");			
		}		
		
		if ( $campo=='altopal2' ) { 
			$altopal2 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		
		if ( $campo=='totpal1' ) { 
			$totpal1 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal2' ) { 
			$totpal2 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal3' ) { 
			$totpal3 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal4' ) { 
			$totpal4 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal5' ) { 
			$totpal5 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal6' ) { 
			$totpal6 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='totpal7' ) { 
			$totpal7 = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		if ( $campo=='altocabec1' ) { 
			$altocabec1 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='altocabec2' ) { 
			$altocabec2 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='altocabec3' ) { 
			$altocabec3 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		if ( $campo=='altocabec4' ) { 
			$altocabec4 = mysql_result($rs_comprobar,$contador,"y");			
		}		
		
		if ( $campo=='maritot' ) { 
			$maritot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='col2tot' ) { 
			$col2tot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='col3tot' ) { 
			$col3tot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='col4tot' ) { 
			$col4tot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		if ( $campo=='col5tot' ) { 
			$col5tot = mysql_result($rs_comprobar,$contador,"x");			
		}		
		
		$contador=$contador+1;
	}	

?>
<html> 
	<head> 
		<title>Dibuja Factura HTML</title> 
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
			
			function cambia_alto(nombre) {
				document.getElementById(nombre+'bb').style.height=document.getElementById(nombre).value;	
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
				miPopup = window.open("../fpdf/imprime_factura_html.php?codfactura=-1" );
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
			
			function inicio() {
				var valordetalle = 0;
				var valordetalle = valordetalle + parseInt(document.getElementById( 'margenibb' ).style.width);
				var valordetalle = valordetalle + parseInt(document.getElementById( 'cantidadbb' ).style.width);
				var valordetalle = valordetalle + parseInt(document.getElementById( 'codigobb' ).style.width);
				var valordetalle = valordetalle + parseInt(document.getElementById( 'descripcionbb' ).style.width);
				var valordetalle = valordetalle + parseInt(document.getElementById( 'preciobb' ).style.width);
				var valordetalle = valordetalle + parseInt(document.getElementById( 'dctobb' ).style.width);
				var valordetalle = valordetalle + parseInt(document.getElementById( 'totalbb' ).style.width);
				var valordetalle = valordetalle + parseInt(document.getElementById( 'margendbb' ).style.width);
				
				var valorcabecera = 0;
				var valorcabecera = valorcabecera + parseInt(document.getElementById( 'margibb' ).style.width);
				var valorcabecera = valorcabecera + parseInt(document.getElementById( 'camp1bb' ).style.width);
				var valorcabecera = valorcabecera + parseInt(document.getElementById( 'camp2bb' ).style.width);
				var valorcabecera = valorcabecera + parseInt(document.getElementById( 'camp3bb' ).style.width);
				var valorcabecera = valorcabecera + parseInt(document.getElementById( 'paraalto' ).style.width);

				var valortotales = 0;
				var valortotales = valortotales + parseInt(document.getElementById( 'maritotbb' ).style.width);
				var valortotales = valortotales + parseInt(document.getElementById( 'col2totbb' ).style.width);
				var valortotales = valortotales + parseInt(document.getElementById( 'col4totbb' ).style.width);
				var valortotales = valortotales + parseInt(document.getElementById( 'col5totbb' ).style.width);
				var valortotales = valortotales + parseInt(document.getElementById( 'colmargalt' ).style.width);
			
				var valorfinal = 0;
				if ( valordetalle>valorcabecera ) { 
					if ( valordetalle>valortotales ) { 
						valorfinal=valordetalle; 
					} else {
						valorfinal=valortotales; 
					}
				} else {
					if ( valorcabecera>valortotales ) { 
						valorfinal=valorcabecera; 
					} else {
						valorfinal=valortotales; 
					}	
				} 
				
				document.getElementById( 'ancho_pag' ).value=valorfinal;
				dim_pag();
			
			}	
			
			function ayuda() {
				miPopup = window.open( "../manual/manual.html#dibuja_boleta", "miwin","width=900,height=400,scrollbars=yes");
			}				
			
			function dim_pag(){
				x=document.getElementById('ancho_pag').value;
				y=document.getElementById('alto_pag').value;
				if ( x>0 && y>0 ) { 
					document.getElementById('pagina').style.width=x; 
					document.getElementById('pagina').style.height=y;
					document.getElementById('ancho_mm').value= redondeo( x/4.074 );
					document.getElementById('alto_mm').value= redondeo( y/4.074 );
				}				
			}			
			
			function dim_pag_mm(){
				x=document.getElementById('ancho_mm').value;
				y=document.getElementById('alto_mm').value;
				if ( x>0 && y>0 ) { 
					document.getElementById('pagina').style.width=redondeo( x * 4.074 );
					document.getElementById('pagina').style.height=redondeo( y * 4.074 );
				
					document.getElementById('ancho_pag').value=redondeo( x * 4.074 );
					document.getElementById('alto_pag').value=redondeo( y * 4.074 );
					
				}				
			}			
			
			function redondeo(numero) {
				var original=parseFloat(numero);
				var result=Math.round(original*1)/1 ;
				return result;
			}
			
			function cual_documento() {
				cualdoc=document.getElementById('cual_doc').value;
				location.href="index.php?documento="+cualdoc;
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
					  <td width="31%" align="right">ANCHO(px):
						<input onKeyUp="dim_pag( );" name="ancho_pag" id="ancho_pag" value="<? echo $ancho_pag; ?>" size="3" maxlength="4" type="text" style="background:#FFD700" >
					  </td>
					  <td width="20%" align="right">ALTO(px):
						<input onKeyUp="dim_pag( );" name="alto_pag" id="alto_pag" value="<? echo $alto_pag; ?>" size="3" maxlength="4" type="text" style="background:#FFD700" >
					  </td>
					  <td width="2%" align="left">&nbsp;</td>
					  <td width="20%"><input onClick="envia();" type="button" value="Guardar Formato" ></td>
					  <td width="15%">Documento:</td>
					  <td width="20%" align="right">
						<select id="cual_doc" name="cual_doc" onChange="cual_documento();" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							<?php 
							$query_cat =" SELECT DISTINCT doc FROM `dibuja_factura`";
							$query_cat.=" WHERE doc<>'Boleta' and doc<>'factura' and doc<>'guia' and doc<>'notcredito'";
							$res_cat=mysql_query($query_cat);					  
							$contador=0;	
							while ($contador < mysql_num_rows($res_cat)) { ?>
								<option value="<?php echo mysql_result($res_cat,$contador,"doc")?>"  <?php if(mysql_result($res_cat,$contador,"doc") == $documento) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_cat,$contador,"doc"))?></option>
								<? $contador++;
							} ?>
						</select>
					  </td>
					  <td width="23%"><input name="manual" type="button" onClick="ayuda();" value="Ayuda" ></td>
					  <td width="1%"></td>
					  <td width="1%"></td>
					</tr>
						<tr>
						  <td></td>
						  
						  <td width="31%" align="right">(mm) :
						    <input onKeyUp="dim_pag_mm( );" name="ancho_mm" id="ancho_mm" size="3" maxlength="4" type="text" style="background:#FFD700" >
						  </td>
						 <td width="17%"  align="right">(mm) :
							<input onKeyUp="dim_pag_mm( );" name="alto_mm" id="alto_mm" size="3" maxlength="4" type="text" style="background:#FFD700" >
						  
						  </td>
						 			  
						  <td align="left">&nbsp;</td>
						  <td><input onClick="imprimir();" type="button" value="Imprimir HTML" ></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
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
				<input type="hidden" id="con_descuento" name="con_descuento" value="<? echo $con_descuento; ?>" >			
				<input type="hidden" id="alin_fecha" name="alin_fecha" value="<? echo $alin_fecha; ?>" >			
		</div> 
	
		<div id="pagina" style="position:relative; left:50px; top:5px; width:880px; height:1137px; z-index:14; background-color: #00CCFF; layer-background-color: #00CCFF; border: 1px none #000000;"  >
				
				<!------------------------->
				<!-- NUMERO DE   FACTURA -->
				<!------------------------->
				<table border="1" class="texto"  id="cabecera">
					<col id="nfacturabb" valign="bottom" style="width: <? echo $nfactura;?>px;" />
					<tr id="linea1bb" valign="bottom" style="height: <? echo $linea1;?>px;" >
						<td colspan="6" align="right" valign="bottom">N° Factura <input onKeyUp="mueve_ancho( event, 'nfactura' );" name="nfactura" id="nfactura" value="<? echo $nfactura?>" size="1" maxlength="4" type="text" style="background:#FFD700" ></td>
						<td valign="bottom"><input onKeyUp="mueve_alto( event, 'linea1' );" name="linea1" id="linea1" value="<? echo $linea1?>" size="1" maxlength="4" type="text" style="background:#FFD700" ></td>
					</tr>
				</table>
				
				<!------------------------->
				<!-- FECHA DE LA FACTURA -->
				<!------------------------->
				<table border="1" class="texto"  id="cabecera">
					<col id="diabb" valign="bottom" style="width: <? echo $dia;?>px;" />
					<col id="mesbb" valign="bottom" style="width: <? echo $mes;?>px;" />
					<col id="anobb" valign="bottom" style="width: <? echo $ano;?>px;" />
					<tr id="linea2bb" valign="bottom" style="height: <? echo $linea2;?>px;" >
						<td align="right" valign="bottom">dia <input onKeyUp="mueve_ancho( event, 'dia' );" name="dia" id="dia" value="<? echo $dia?>" size="1" maxlength="3" type="text" style="background:#FFD700" ></td>
						<td align="right" valign="bottom">mes <input onKeyUp="mueve_ancho( event, 'mes' );" name="mes" id="mes" value="<? echo $mes?>" size="1" maxlength="3" type="text" style="background:#FFD700" ></td>
						<td align="right" valign="bottom">año <input onKeyUp="mueve_ancho( event, 'ano' );" name="ano" id="ano" value="<? echo $ano?>" size="1" maxlength="3" type="text" style="background:#FFD700" ></td>
						<td valign="bottom"><input onKeyUp="mueve_alto( event, 'linea2' );" name="linea2" id="linea2" value="<? echo $linea2?>" size="1" maxlength="4" type="text" style="background:#FFD700" ></td>
					</tr>
				</table>
		
				<!------------------------->
				<!-- CABECERA DE FACTURA -->
				<!------------------------->
				<table border="1" class="texto" id="cabecera">
					<col id="margibb" valign="middle" style="width: <? echo $margi;?>px;" />
					<col id="camp1bb" valign="middle" style="width: <? echo $camp1;?>px;" />
					<col id="camp2bb" valign="middle" style="width: <? echo $camp2;?>px;" />
					<col id="camp3bb" valign="middle" style="width: <? echo $camp3;?>px;" />
					<col id="paraalto" valign="middle"style="width: 40px;" />
					<tr id="altocabec1bb" valign="bottom" style="height: <? echo $altocabec1;?>px;" >
						<td>
							<input onKeyUp="mueve_ancho( event, 'margi' );" name="margi" id="margi" value="<? echo $margi?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td align="left" valign="bottom">
							<select id="campo1" name="campo1" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo1==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo1==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo1==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo1==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo1==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo1==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo1==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo1==8 ) { echo 'selected'; } ?> >FPa</option>
							</select>
							<input onKeyUp="mueve_ancho( event, 'camp1' );" name="camp1" id="camp1" value="<? echo $camp1?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td align="left" valign="bottom">
							<select id="campo2" name="campo2" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo2==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo2==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo2==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo2==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo2==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo2==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo2==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo2==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
							<input onKeyUp="mueve_ancho( event, 'camp2' );" name="camp2" id="camp2" value="<? echo $camp2?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td align="left" valign="bottom">
							<select id="campo3" name="campo3" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo3==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo3==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo3==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo3==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo3==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo3==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo3==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo3==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
							<input onKeyUp="mueve_ancho( event, 'camp3' );" name="camp3" id="camp3" value="<? echo $camp3?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td valign="bottom">
							<input onKeyUp="mueve_alto( event, 'altocabec1' );" name="altocabec1" id="altocabec1" value="<? echo $altocabec1?>" size="1" maxlength="4" type="text" style="background:#FFD700" >
						</td>
					</tr>
					
					<tr id="altocabec2bb" valign="bottom" style="height: <? echo $altocabec2;?>px;" >
						<td>&nbsp;</td>
						<td align="left" valign="bottom">
							<select id="campo4" name="campo4" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo4==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo4==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo4==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo4==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo4==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo4==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo4==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo4==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
						</td>
						<td align="left" valign="bottom">
							<select id="campo5" name="campo5" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo5==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo5==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo5==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo5==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo5==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo5==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo5==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo5==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
						</td>
						<td align="left" valign="bottom">
							<select id="campo6" name="campo6" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo6==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo6==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo6==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo6==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo6==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo6==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo6==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo6==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
						</td>
						<td valign="bottom">
							<input onKeyUp="mueve_alto( event, 'altocabec2' );" name="altocabec2" id="altocabec2" value="<? echo $altocabec2?>" size="1" maxlength="4" type="text" style="background:#FFD700" >
						</td>
					</tr>

					<tr id="altocabec3bb" valign="bottom" style="height: <? echo $altocabec3;?>px;" >
						<td>&nbsp;</td>
						<td align="left" valign="bottom">
							<select id="campo7" name="campo7" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo7==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo7==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo7==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo7==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo7==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo7==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo7==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo7==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
						</td>
						<td align="left" valign="bottom">
							<select id="campo8" name="campo8" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo8==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo8==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo8==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo8==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo8==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo8==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo8==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo8==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
						</td>
						<td align="left" valign="bottom">
							<select id="campo9" name="campo9" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo9==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo9==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo9==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo9==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo9==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo9==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo9==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo9==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
						</td>
						<td valign="bottom">
							<input onKeyUp="mueve_alto( event, 'altocabec3' );" name="altocabec3" id="altocabec3" value="<? echo $altocabec3?>" size="1" maxlength="4" type="text" style="background:#FFD700" >
						</td>
					</tr>

					<tr id="altocabec4bb" valign="bottom" style="height: <? echo $altocabec4;?>px;" >
						<td>&nbsp;</td>
						<td align="left" valign="bottom">
							<select id="campo10" name="campo10" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo10==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo10==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo10==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo10==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo10==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo10==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo10==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo10==8 ) { echo 'selected'; } ?> >FPa</option>						</select>
						</td>
						<td align="left" valign="bottom">
							<select id="campo11" name="campo11" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo11==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo11==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo11==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo11==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo11==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo11==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo11==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo11==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
						</td>
						<td align="left" valign="bottom">
							<select id="campo12" name="campo12" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $campo12==1 ) { echo 'selected'; } ?> >Nom</option>
								<option value="2" <? if ( $campo12==2 ) { echo 'selected'; } ?> >RUT</option>
								<option value="3" <? if ( $campo12==3 ) { echo 'selected'; } ?> >Dir</option>
								<option value="4" <? if ( $campo12==4 ) { echo 'selected'; } ?> >Com</option>
								<option value="5" <? if ( $campo12==5 ) { echo 'selected'; } ?> >Ciu</option>
								<option value="6" <? if ( $campo12==6 ) { echo 'selected'; } ?> >Fon</option>
								<option value="7" <? if ( $campo12==7 ) { echo 'selected'; } ?> >Gir</option>
								<option value="8" <? if ( $campo12==8 ) { echo 'selected'; } ?> >FPa</option>							</select>
						</td>
						<td valign="bottom">
							<input onKeyUp="mueve_alto( event, 'altocabec4' );" name="altocabec4" id="altocabec4" value="<? echo $altocabec4?>" size="1" maxlength="4" type="text" style="background:#FFD700" >
						</td>
					</tr>
					
				</table>
				
				<!------------------------->
				<!-- LINEA 4             -->
				<!------------------------->
				<table border="1" class="texto"  id="tlinea4">
					<tr id="linea4bb" valign="bottom" style="height: <? echo $linea4;?>px;" >
						<td align="left" valign="middle" style="width:100%" >&nbsp;</td>
						<td align="left" valign="middle">Alto</td>
						<td valign="middle"><input onKeyUp="mueve_alto( event, 'linea4' );" name="linea4" id="linea4" value="<? echo $linea4?>" size="1" maxlength="4" type="text" style="background:#FFD700" ></td>
					</tr>
				</table>				
				
				<!------------------------->
				<!-- DETALLE DE  FACTURA -->
				<!------------------------->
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
						<td>M</td>
						<td>CAN</td>
						<td>COD</td>
						<td>DES</td>
						<td align="right">$</td>
						<td align="right">DCTO</td>
						<td align="right">TOT</td>
						<td align="right">M</td>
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
						<td align="right">
							<input onKeyUp="mueve_ancho( event, 'precio' );" name="precio" id="precio" value="<? echo $precio?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td align="right">
							<input onKeyUp="mueve_ancho( event, 'dcto' );" name="dcto" id="dcto" value="<? echo $dcto?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td align="right">
							<input onKeyUp="mueve_ancho( event, 'total' );" name="total" id="total" value="<? echo $total?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td align="right">
							<input onKeyUp="mueve_ancho( event, 'margend' );" name="margend" id="margend" value="<? echo $margend?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
					</tr>
					<?
					$contador=2;
					while (  $contador<=$FilasDetalleFactura ) { ?> 
						<tr valign="bottom">
							<td>&nbsp;</td>
							<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
						</tr> <?
						$contador++; 
					} ?>
				</table>
					
				<!------------------------->
				<!-- TOTALES DE  FACTURA -->
				<!------------------------->
				<table border="1" class="texto"  id="dos">
			
					<col id="maritotbb" style="width: <? echo $maritot;?>px;" align="left" />
					<col id="col2totbb" style="width: <? echo $col2tot;?>px;" align="left" />
					<col id="col4totbb" style="width: <? echo $col4tot;?>px;" align="left" />
					<col id="col5totbb" style="width: <? echo $col5tot;?>px;" align="right" />
					<col id="colmargalt" style="width: 40px;" align="right" />
					
					<tr id="lineast1bb" valign="bottom" style="height: <? echo $lineast1;?>px;" >
						<td>
							<input onKeyUp="mueve_ancho( event, 'maritot' );" name="maritot" id="maritot" value="<? echo $maritot?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<select id="totpal1" name="totpal1" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $totpal1==1 ) { echo 'selected'; } ?> >Total en palabras 1</option>
								<option value="2" <? if ( $totpal1==2 ) { echo 'selected'; } ?> >Total en palabras 2</option>
							</select>
							<input onKeyUp="mueve_ancho( event, 'col2tot' );" name="col2tot" id="col2tot" value="<? echo $col2tot?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td align="right">
							<input onKeyUp="mueve_ancho( event, 'col4tot' );" name="col4tot" id="col4tot" value="<? echo $col4tot?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td align="right">
							<input onKeyUp="mueve_ancho( event, 'col5tot' );" name="col5tot" id="col5tot" value="<? echo $col5tot?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						STOT
						</td>
						<td align="right">
							<input onKeyUp="mueve_alto( event, 'lineast1' );" name="lineast1" id="lineast1" value="<? echo $lineast1?>" size="1" maxlength="4" type="text" style="background:#FFD700" >
						</td>
					</tr>				
					
					<tr id="dctototbb" valign="bottom" style="height: <? echo $dctotot;?>px;" >
						<td>&nbsp;</td>
						<td>
							<select id="totpal2" name="totpal2" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $totpal2==1 ) { echo 'selected'; } ?> >Total en palabras 1</option>
								<option value="2" <? if ( $totpal2==2 ) { echo 'selected'; } ?> >Total en palabras 2</option>
							</select>
						</td>
						<td  align="right">DCTO</td>
						<td  align="right">- VALOR</td>
						<td align="right"><input onKeyUp="mueve_alto( event, 'dctotot' );" name="dctotot" id="dctotot" value="<? echo $dctotot?>" size="1" maxlength="4" type="text" style="background:#FFD700" ></td>
					</tr>					
					<tr id="subtt2bb" valign="bottom" style="height: <? echo $subtt2;?>px;" >
						<td>&nbsp;</td>
						<td>
							<select id="totpal3" name="totpal3" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $totpal3==1 ) { echo 'selected'; } ?> >Total en palabras 1</option>
								<option value="2" <? if ( $totpal3==2 ) { echo 'selected'; } ?> >Total en palabras 2</option>
							</select>
						</td>
						<td>&nbsp;</td>
						<td  align="right">STOT</td>
						<td align="right"><input onKeyUp="mueve_alto( event, 'subtt2' );" name="subtt2" id="subtt2" value="<? echo $subtt2?>" size="1" maxlength="4" type="text" style="background:#FFD700" ></td>
					</tr>				
					<tr id="ivatotbb" valign="bottom" style="height: <? echo $ivatot;?>px;" >
						<td>&nbsp;</td>
						<td>
							<select id="totpal4" name="totpal4" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $totpal4==1 ) { echo 'selected'; } ?> >Total en palabras 1</option>
								<option value="2" <? if ( $totpal4==2 ) { echo 'selected'; } ?> >Total en palabras 2</option>
							</select>
						</td>
						<td  align="right">IVA 19%</td>
						<td  align="right">+ VALOR</td>
						<td align="right"><input onKeyUp="mueve_alto( event, 'ivatot' );" name="ivatot" id="ivatot" value="<? echo $ivatot?>" size="1" maxlength="4" type="text" style="background:#FFD700" ></td>
					</tr>					
					<tr id="tottotbb" valign="bottom" style="height: <? echo $tottot;?>px;" >
						<td>&nbsp;</td>
						<td>
							<select id="totpal5" name="totpal5" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $totpal5==1 ) { echo 'selected'; } ?> >Total en palabras 1</option>
								<option value="2" <? if ( $totpal5==2 ) { echo 'selected'; } ?> >Total en palabras 2</option>
							</select>
						</td>
						<td>&nbsp;</td>
						<td align="right">TOTAL</td>
						<td align="right"><input onKeyUp="mueve_alto( event, 'tottot' );" name="tottot" id="tottot" value="<? echo $tottot?>" size="1" maxlength="4" type="text" style="background:#FFD700" ></td>
					</tr>
					
				</table>
				
				<!------------------------->
				<!-- TOTAL EN PALABRAS   -->
				<!------------------------->
				<table border="1" class="texto"  id="dos">
					<col id="margpalibb" style="width: <? echo $margpali;?>px;" align="left" />
					<col id="colum2" align="left" />
					<col id="colum3" align="left" />
					<tr id="altopalbb" valign="bottom" style="height: <? echo $altopal;?>px;" >
						<td>
							<input onKeyUp="mueve_ancho( event, 'margpali' );" name="margpali" id="margpali" value="<? echo $margpali?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<select id="totpal6" name="totpal6" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $totpal6==1 ) { echo 'selected'; } ?> >Total en palabras 1</option>
								<option value="2" <? if ( $totpal6==2 ) { echo 'selected'; } ?> >Total en palabras 2</option>
							</select>
						</td>
						<td align="right">
							<input onKeyUp="mueve_alto( event, 'altopal' );" name="altopal" id="altopal" value="<? echo $altopal?>" size="1" maxlength="4" type="text" style="background:#FFD700" >
						</td>
					</tr>				
				</table>
				
				<table border="1" class="texto"  id="dos">
					<col id="margpal2ibb" style="width: <? echo $margpal2i;?>px;" align="left" />
					<col id="columaa" align="left" />
					<col id="columbb" align="left" />
					<tr id="altopal2bb" valign="bottom" style="height: <? echo $altopal2;?>px;" >
						<td>
							<input onKeyUp="mueve_ancho( event, 'margpal2i' );" name="margpal2i" id="margpal2i" value="<? echo $margpal2i?>" size="1" maxlength="3" type="text" style="background:#FFD700" >
						</td>
						<td>
							<select id="totpal7" name="totpal7" class="cajaGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
								<option value="0">Sel</option>
								<option value="1" <? if ( $totpal7==1 ) { echo 'selected'; } ?> >Total en palabras 1</option>
								<option value="2" <? if ( $totpal7==2 ) { echo 'selected'; } ?> >Total en palabras 2</option>
							</select>
						</td>
						<td align="right">
							<input onKeyUp="mueve_alto( event, 'altopal2' );" name="altopal2" id="altopal2" value="<? echo $altopal2?>" size="1" maxlength="4" type="text" style="background:#FFD700" >
						</td>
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

