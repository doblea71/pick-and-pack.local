<?php
	include ("../conectar.php");
	
	$documento=$_GET["documento"];

	if ( !isset($documento) ) { $documento='Factura'; } 
	
	//=============================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT    
	//=============================================================

	$busqueda =" SELECT * FROM dibuja_factura Where doc='$documento'";

	$rs_comprobar=mysql_query($busqueda);
	$contador=0;
	while ( mysql_num_rows($rs_comprobar) > $contador ) {

		$campo = mysql_result($rs_comprobar,$contador,"campo");			
		
		if ( $campo=='facturai' ) { 
			$facturai_x = mysql_result($rs_comprobar,$contador,"x");			
			$facturai_y = mysql_result($rs_comprobar,$contador,"y");			
			$facturab = mysql_result($rs_comprobar,$contador,"estado");			
		}		
		if ( $campo=='sresi' ) { 
			$sresi_x = mysql_result($rs_comprobar,$contador,"x");			
			$sresi_y = mysql_result($rs_comprobar,$contador,"y");			
			$sresb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='direccioni' ) { 
			$direccioni_x = mysql_result($rs_comprobar,$contador,"x");			
			$direccioni_y = mysql_result($rs_comprobar,$contador,"y");			
			$direccionb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='giroi' ) { 
			$giroi_x = mysql_result($rs_comprobar,$contador,"x");			
			$giroi_y = mysql_result($rs_comprobar,$contador,"y");			
			$girob = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='diai' ) { 
			$diai_x = mysql_result($rs_comprobar,$contador,"x");			
			$diai_y = mysql_result($rs_comprobar,$contador,"y");			
			$diab = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='mesi' ) { 
			$mesi_x = mysql_result($rs_comprobar,$contador,"x");			
			$mesi_y = mysql_result($rs_comprobar,$contador,"y");			
			$mesb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='anoi' ) { 
			$anoi_x = mysql_result($rs_comprobar,$contador,"x");			
			$anoi_y = mysql_result($rs_comprobar,$contador,"y");			
			$anob = mysql_result($rs_comprobar,$contador,"estado");			
		}		
		if ( $campo=='aruti' ) { 
			$aruti_x = mysql_result($rs_comprobar,$contador,"x");			
			$aruti_y = mysql_result($rs_comprobar,$contador,"y");			
			$arutb = mysql_result($rs_comprobar,$contador,"estado");			
		}	
		if ( $campo=='comunai' ) { 
			$comunai_x = mysql_result($rs_comprobar,$contador,"x");			
			$comunai_y = mysql_result($rs_comprobar,$contador,"y");			
			$comunab = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='fonoi' ) { 
			$fonoi_x = mysql_result($rs_comprobar,$contador,"x");			
			$fonoi_y = mysql_result($rs_comprobar,$contador,"y");			
			$fonob = mysql_result($rs_comprobar,$contador,"estado");			
		}		
		if ( $campo=='ciudadi' ) { 
			$ciudadi_x = mysql_result($rs_comprobar,$contador,"x");			
			$ciudadi_y = mysql_result($rs_comprobar,$contador,"y");			
			$ciudadb = mysql_result($rs_comprobar,$contador,"estado");			
		}		
		if ( $campo=='fpagoi' ) { 
			$fpagoi_x = mysql_result($rs_comprobar,$contador,"x");			
			$fpagoi_y = mysql_result($rs_comprobar,$contador,"y");			
			$fpagob = mysql_result($rs_comprobar,$contador,"estado");			
		}
		
		if ( $campo=='cantidadi' ) { 
			$cantidadi_x = mysql_result($rs_comprobar,$contador,"x");			
			$cantidadi_y = mysql_result($rs_comprobar,$contador,"y");			
			$cantidadb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='codigoi' ) { 
			$codigoi_x = mysql_result($rs_comprobar,$contador,"x");			
			$codigoi_y = mysql_result($rs_comprobar,$contador,"y");			
			$codigob = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='descripcioni' ) { 
			$descripcioni_x = mysql_result($rs_comprobar,$contador,"x");			
			$descripcioni_y = mysql_result($rs_comprobar,$contador,"y");			
			$descripcionb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='precioi' ) { 
			$precioi_x = mysql_result($rs_comprobar,$contador,"x");			
			$precioi_y = mysql_result($rs_comprobar,$contador,"y");			
			$preciob = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='dctoi' ) { 
			$dctoi_x = mysql_result($rs_comprobar,$contador,"x");			
			$dctoi_y = mysql_result($rs_comprobar,$contador,"y");			
			$dctob = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='totali' ) { 
			$totali_x = mysql_result($rs_comprobar,$contador,"x");			
			$totali_y = mysql_result($rs_comprobar,$contador,"y");			
			$totalb = mysql_result($rs_comprobar,$contador,"estado");			
		}

		if ( $campo=='totalsinivai' ) { 
			$totalsinivai_x = mysql_result($rs_comprobar,$contador,"x");			
			$totalsinivai_y = mysql_result($rs_comprobar,$contador,"y");			
			$totalsinivab = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='descuentototali' ) { 
			$descuentototali_x = mysql_result($rs_comprobar,$contador,"x");			
			$descuentototali_y = mysql_result($rs_comprobar,$contador,"y");			
			$descuentototalb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='valornetoi' ) { 
			$valornetoi_x = mysql_result($rs_comprobar,$contador,"x");			
			$valornetoi_y = mysql_result($rs_comprobar,$contador,"y");			
			$valornetob = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='dirempresai' ) { 
			$dirempresai_x = mysql_result($rs_comprobar,$contador,"x");			
			$dirempresai_y = mysql_result($rs_comprobar,$contador,"y");			
			$dirempresab = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='diarecepcioni' ) { 
			$diarecepcioni_x = mysql_result($rs_comprobar,$contador,"x");			
			$diarecepcioni_y = mysql_result($rs_comprobar,$contador,"y");			
			$diarecepcionb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='mesrecepcioni' ) { 
			$mesrecepcioni_x = mysql_result($rs_comprobar,$contador,"x");			
			$mesrecepcioni_y = mysql_result($rs_comprobar,$contador,"y");			
			$mesrecepcionb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='anorecepcioni' ) { 
			$anorecepcioni_x = mysql_result($rs_comprobar,$contador,"x");			
			$anorecepcioni_y = mysql_result($rs_comprobar,$contador,"y");			
			$anorecepcionb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='etiquetaivai' ) { 
			$etiquetaivai_x = mysql_result($rs_comprobar,$contador,"x");			
			$etiquetaivai_y = mysql_result($rs_comprobar,$contador,"y");			
			$etiquetaivab = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='valorivai' ) { 
			$valorivai_x = mysql_result($rs_comprobar,$contador,"x");			
			$valorivai_y = mysql_result($rs_comprobar,$contador,"y");			
			$valorivab = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='imponiblei' ) { 
			$imponiblei_x = mysql_result($rs_comprobar,$contador,"x");			
			$imponiblei_y = mysql_result($rs_comprobar,$contador,"y");			
			$imponibleb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='totalfacturai' ) { 
			$totalfacturai_x = mysql_result($rs_comprobar,$contador,"x");			
			$totalfacturai_y = mysql_result($rs_comprobar,$contador,"y");			
			$totalfacturab = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='mpalabras1i' ) { 
			$mpalabras1i_x = mysql_result($rs_comprobar,$contador,"x");			
			$mpalabras1i_y = mysql_result($rs_comprobar,$contador,"y");			
			$mpalabras1b = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='mpalabras2i' ) { 
			$mpalabras2i_x = mysql_result($rs_comprobar,$contador,"x");			
			$mpalabras2i_y = mysql_result($rs_comprobar,$contador,"y");			
			$mpalabras2b = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='montodctotali' ) { 
			$montodctotali_x = mysql_result($rs_comprobar,$contador,"x");			
			$montodctotali_y = mysql_result($rs_comprobar,$contador,"y");			
			$montodctotalb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='tamano_pagina' ) { 
			$ancho_pag = mysql_result($rs_comprobar,$contador,"x");			
			$alto_pag = mysql_result($rs_comprobar,$contador,"y");			
		}
		
		if ( $campo=='dia_finali' ) { 
			$dia_finali_x = mysql_result($rs_comprobar,$contador,"x");			
			$dia_finali_y = mysql_result($rs_comprobar,$contador,"y");			
			$dia_finalb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='mes_finali' ) { 
			$mes_finali_x = mysql_result($rs_comprobar,$contador,"x");			
			$mes_finali_y = mysql_result($rs_comprobar,$contador,"y");			
			$mes_finalb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		if ( $campo=='ano_finali' ) { 
			$ano_finali_x = mysql_result($rs_comprobar,$contador,"x");			
			$ano_finali_y = mysql_result($rs_comprobar,$contador,"y");			
			$ano_finalb = mysql_result($rs_comprobar,$contador,"estado");			
		}
		
		$contador=$contador+1;
	}

?>
<html> 
	<head> 
		<title>Dibuja Formulario</title> 
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"> 
		<script language="javascript">
		
			function selecciona(cualcapa, campo){
				if ( document.getElementById('okclick').value==1 ) { 
					document.getElementById('okclick').value=0; 
					document.getElementById(cualcapa).style.border="1px none #000000";
				} else {
					document.getElementById('okclick').value=1; 
					document.getElementById(cualcapa).style.border="2px solid black";
				}
				document.getElementById('cual').value=cualcapa;
				document.getElementById('cualcampo').value=campo;
				return true;
			}			
			
			function mueve( event ) {
			
				var ev=(!event)?window.event:event;  //Moz:IE
	
				if ( document.getElementById('okclick').value==1 ) { 
					cualmuevo=document.getElementById('cual').value;
					cualcampo=document.getElementById('cualcampo').value;
					
					coord_x = (parseInt(ev.pageX)); 
					coord_y = (parseInt(ev.pageY));
					
					entero_x = ( parseInt(coord_x) - 100 );
					entero_y = ( parseInt(coord_y) - 135 );

					if ( entero_x>=0 && entero_y>=0 ) {
						document.getElementById(cualmuevo).style.left = parseInt(ev.pageX)-100;
						document.getElementById(cualmuevo).style.top  = parseInt(ev.pageY)-135;
						document.getElementById(cualcampo).value = entero_x+','+entero_y;
					}
				}
				return true;
			}		
		
			function guardar() {
				document.getElementById('facturai').value = parseInt( document.getElementById('factura').style.left ) +','+parseInt( document.getElementById('factura').style.top );
				document.getElementById('sresi').value = parseInt( document.getElementById('sres').style.left ) +','+parseInt( document.getElementById('sres').style.top );
				document.getElementById('direccioni').value = parseInt( document.getElementById('direccion').style.left ) +','+parseInt( document.getElementById('direccion').style.top );
				document.getElementById('giroi').value = parseInt( document.getElementById('giro').style.left ) +','+parseInt( document.getElementById('giro').style.top );
				document.getElementById('diai').value = parseInt( document.getElementById('dia').style.left ) +','+parseInt( document.getElementById('dia').style.top );
				document.getElementById('mesi').value = parseInt( document.getElementById('mes').style.left ) +','+parseInt( document.getElementById('mes').style.top );
				document.getElementById('anoi').value = parseInt( document.getElementById('ano').style.left ) +','+parseInt( document.getElementById('ano').style.top );
				document.getElementById('aruti').value = parseInt( document.getElementById('arut').style.left ) +','+parseInt( document.getElementById('arut').style.top );
				document.getElementById('comunai').value = parseInt( document.getElementById('comuna').style.left ) +','+parseInt( document.getElementById('comuna').style.top );
				document.getElementById('fonoi').value = parseInt( document.getElementById('fono').style.left ) +','+parseInt( document.getElementById('fono').style.top );
				document.getElementById('ciudadi').value = parseInt( document.getElementById('ciudad').style.left ) +','+parseInt( document.getElementById('ciudad').style.top );
				document.getElementById('fpagoi').value = parseInt( document.getElementById('fpago').style.left ) +','+parseInt( document.getElementById('fpago').style.top );
				document.getElementById('totalsinivai').value = parseInt( document.getElementById('totalsiniva').style.left ) +','+parseInt( document.getElementById('totalsiniva').style.top );
				document.getElementById('descuentototali').value = parseInt( document.getElementById('descuentototal').style.left ) +','+parseInt( document.getElementById('descuentototal').style.top );
				document.getElementById('valornetoi').value = parseInt( document.getElementById('valorneto').style.left ) +','+parseInt( document.getElementById('valorneto').style.top );
				document.getElementById('dirempresai').value = parseInt( document.getElementById('dirempresa').style.left ) +','+parseInt( document.getElementById('dirempresa').style.top );
				document.getElementById('diarecepcioni').value = parseInt( document.getElementById('diarecepcion').style.left ) +','+parseInt( document.getElementById('diarecepcion').style.top );
				document.getElementById('mesrecepcioni').value = parseInt( document.getElementById('mesrecepcion').style.left ) +','+parseInt( document.getElementById('mesrecepcion').style.top );
				document.getElementById('anorecepcioni').value = parseInt( document.getElementById('anorecepcion').style.left ) +','+parseInt( document.getElementById('anorecepcion').style.top );
				document.getElementById('etiquetaivai').value = parseInt( document.getElementById('etiquetaiva').style.left ) +','+parseInt( document.getElementById('etiquetaiva').style.top );
				document.getElementById('valorivai').value = parseInt( document.getElementById('valoriva').style.left ) +','+parseInt( document.getElementById('valoriva').style.top );
				document.getElementById('imponiblei').value = parseInt( document.getElementById('imponible').style.left ) +','+parseInt( document.getElementById('imponible').style.top );
				document.getElementById('totalfacturai').value = parseInt( document.getElementById('totalfactura').style.left ) +','+parseInt( document.getElementById('totalfactura').style.top );
				document.getElementById('mpalabras1i').value = parseInt( document.getElementById('mpalabras1').style.left ) +','+parseInt( document.getElementById('mpalabras1').style.top );
				document.getElementById('mpalabras2i').value = parseInt( document.getElementById('mpalabras2').style.left ) +','+parseInt( document.getElementById('mpalabras2').style.top );
				document.getElementById('cantidadi').value = parseInt( document.getElementById('cantidad').style.left ) +','+parseInt( document.getElementById('cantidad').style.top );
				document.getElementById('codigoi').value = parseInt( document.getElementById('codigo').style.left ) +','+parseInt( document.getElementById('codigo').style.top );
				document.getElementById('descripcioni').value = parseInt( document.getElementById('descripcion').style.left ) +','+parseInt( document.getElementById('descripcion').style.top );
				document.getElementById('precioi').value = parseInt( document.getElementById('precio').style.left ) +','+parseInt( document.getElementById('precio').style.top );
				document.getElementById('dctoi').value = parseInt( document.getElementById('dcto').style.left ) +','+parseInt( document.getElementById('dcto').style.top );
				document.getElementById('totali').value = parseInt( document.getElementById('total').style.left ) +','+parseInt( document.getElementById('total').style.top );
				document.getElementById('montodctotali').value = parseInt( document.getElementById('montodctotal').style.left ) +','+parseInt( document.getElementById('montodctotal').style.top );

				document.getElementById('dia_finali').value = parseInt( document.getElementById('dia_final').style.left ) +','+parseInt( document.getElementById('dia_final').style.top );
				document.getElementById('mes_finali').value = parseInt( document.getElementById('mes_final').style.left ) +','+parseInt( document.getElementById('mes_final').style.top );
				document.getElementById('ano_finali').value = parseInt( document.getElementById('ano_final').style.left ) +','+parseInt( document.getElementById('ano_final').style.top );

				document.getElementById('formulario').submit();
			}		
			
			function imprimir() {
				cualdoc=document.getElementById('cual_doc').value;
				if ( cualdoc=='Factura' ) {
					miPopup = window.open("../fpdf/default_factura_venta.php?numera=SI"+"&codfactura=-1" );
				}
				if ( cualdoc=='Boleta' ) {
					miPopup = window.open("../fpdf/imprime_boleta_html.php?numera=SI"+"&codfactura=-1" );
				}
				if ( cualdoc=='Guia' ) {
					miPopup = window.open("../fpdf/default_guia_despacho.php?numera=SI"+"&codalbaran=-1" );
				}				
				if ( cualdoc=='GuiaST' ) {
					miPopup = window.open("../fpdf/default_guia_despacho_st.php?numera=SI"+"&codalbaran=-1" );
				}
			}	
			
			function cambia_tamano( event, objeto, campo ) {
				nombre=objeto+'_'+campo;
				valor=document.getElementById(nombre).value;
				if ( campo=='a' ) { document.getElementById(objeto).style.width=redondeo( valor * 4.074 ); }
				if ( campo=='l' ) { document.getElementById(objeto).style.height=redondeo( valor * 4.074 ); }
			}
			
			function inicio() {
			
				document.getElementById('repisa1').style.left=10; 
				document.getElementById('repisa1').style.top=10;
				document.getElementById('repisa1').style.width=redondeo( 197 * 4.074 );
				document.getElementById('repisa1').style.height=redondeo( 3 * 4.074 );

				document.getElementById('repisa2').style.left=10; 
				document.getElementById('repisa2').style.top=redondeo( 47 * 4.074 );
				document.getElementById('repisa2').style.width=redondeo( 197 * 4.074 );
				document.getElementById('repisa2').style.height=redondeo( 3 * 4.074 );

				
				tamano_pag();

				coordenadas=document.getElementById('facturai').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('factura').style.left=x; document.getElementById('factura').style.top=y;
				}				
				
				coordenadas=document.getElementById('sresi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('sres').style.left=x; document.getElementById('sres').style.top=y;
				}		
				
				coordenadas=document.getElementById('direccioni').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('direccion').style.left=x; document.getElementById('direccion').style.top=y;
				}		
				
				coordenadas=document.getElementById('giroi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('giro').style.left=x; document.getElementById('giro').style.top=y;
				}	
				
				coordenadas=document.getElementById('diai').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('dia').style.left=x; document.getElementById('dia').style.top=y;
				}	
				
				coordenadas=document.getElementById('mesi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('mes').style.left=x; document.getElementById('mes').style.top=y;
				}	
				
				coordenadas=document.getElementById('anoi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('ano').style.left=x; document.getElementById('ano').style.top=y;
				}	
				
				coordenadas=document.getElementById('aruti').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('arut').style.left=x; document.getElementById('arut').style.top=y;
				}	
				
				coordenadas=document.getElementById('comunai').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('comuna').style.left=x; document.getElementById('comuna').style.top=y;
				}	
				
				coordenadas=document.getElementById('fonoi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('fono').style.left=x; document.getElementById('fono').style.top=y;
				}		
				
				coordenadas=document.getElementById('ciudadi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('ciudad').style.left=x; document.getElementById('ciudad').style.top=y;
				}		
				
				coordenadas=document.getElementById('fpagoi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('fpago').style.left=x; document.getElementById('fpago').style.top=y;
				}	
				
				coordenadas=document.getElementById('cantidadi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('cantidad').style.left=x; document.getElementById('cantidad').style.top=y;
				}	
							
				coordenadas=document.getElementById('codigoi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('codigo').style.left=x; document.getElementById('codigo').style.top=y;
				}	
							
				coordenadas=document.getElementById('descripcioni').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('descripcion').style.left=x; document.getElementById('descripcion').style.top=y;
				}	
								
				coordenadas=document.getElementById('precioi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('precio').style.left=x; document.getElementById('precio').style.top=y;
				}	
								
				coordenadas=document.getElementById('dctoi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('dcto').style.left=x; document.getElementById('dcto').style.top=y;
				}	
								
				coordenadas=document.getElementById('totali').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('total').style.left=x; document.getElementById('total').style.top=y;
				}	
				
				coordenadas=document.getElementById('mpalabras2i').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('mpalabras2').style.left=x; document.getElementById('mpalabras2').style.top=y;
				}	
				
				coordenadas=document.getElementById('mpalabras1i').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('mpalabras1').style.left=x; document.getElementById('mpalabras1').style.top=y;
				}	
				
				coordenadas=document.getElementById('totalfacturai').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('totalfactura').style.left=x; document.getElementById('totalfactura').style.top=y;
				}	
				
				coordenadas=document.getElementById('imponiblei').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('imponible').style.left=x; document.getElementById('imponible').style.top=y;
				}	
				
				coordenadas=document.getElementById('valorivai').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('valoriva').style.left=x; document.getElementById('valoriva').style.top=y;
				}	
				
				coordenadas=document.getElementById('etiquetaivai').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('etiquetaiva').style.left=x; document.getElementById('etiquetaiva').style.top=y;
				}	
				
				coordenadas=document.getElementById('anorecepcioni').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('anorecepcion').style.left=x; document.getElementById('anorecepcion').style.top=y;
				}	
				
				coordenadas=document.getElementById('mesrecepcioni').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('mesrecepcion').style.left=x; document.getElementById('mesrecepcion').style.top=y;
				}	
				
				coordenadas=document.getElementById('diarecepcioni').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('diarecepcion').style.left=x; document.getElementById('diarecepcion').style.top=y;
				}	
				
				coordenadas=document.getElementById('dirempresai').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('dirempresa').style.left=x; document.getElementById('dirempresa').style.top=y;
				}	
				
				coordenadas=document.getElementById('valornetoi').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('valorneto').style.left=x; document.getElementById('valorneto').style.top=y;
				}	
				
				coordenadas=document.getElementById('descuentototali').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('descuentototal').style.left=x; document.getElementById('descuentototal').style.top=y;
				}	
				
				coordenadas=document.getElementById('totalsinivai').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('totalsiniva').style.left=x; document.getElementById('totalsiniva').style.top=y;
				}	
						
				coordenadas=document.getElementById('montodctotali').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('montodctotal').style.left=x; document.getElementById('montodctotal').style.top=y;
				}	
				
				coordenadas=document.getElementById('dia_finali').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('dia_final').style.left=x; document.getElementById('dia_final').style.top=y;
				}	
				
				coordenadas=document.getElementById('mes_finali').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('mes_final').style.left=x; document.getElementById('mes_final').style.top=y;
				}	
				
				coordenadas=document.getElementById('ano_finali').value;
				pos = coordenadas.indexOf(",");
				if ( pos>0 ) { 
					x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
					document.getElementById('ano_final').style.left=x; document.getElementById('ano_final').style.top=y;
				}	

			}		
			
			function lee_coordenadas(e, campo, campo2){
				var e=window.event || e;
				var letra = e.keyCode;
							
				if (letra==13 ) {
					coordenadas=document.getElementById(campo2).value;
					pos = coordenadas.indexOf(",");
					x=coordenadas.substr(0,pos); 
					y=coordenadas.substr(pos+1);
					if ( pos>=0 && x>=0 && y>=0 ) { 
						x=coordenadas.substr(0,pos); y=coordenadas.substr(pos+1);
						document.getElementById(campo).style.left=x; 
						document.getElementById(campo).style.top=y;
						document.getElementById(campo2).value = parseInt( document.getElementById(campo).style.left ) + ',' + parseInt( document.getElementById(campo).style.top );
					}				
				}
				// ARRIBA
				//===============
				if ( letra==38 ) {
					if ( parseInt(document.getElementById(campo).style.top) >0 ) {
						document.getElementById(campo).style.top = parseInt(document.getElementById(campo).style.top) - 1 ;
					}	
					document.getElementById(campo2).value = parseInt( document.getElementById(campo).style.left ) + ',' + parseInt( document.getElementById(campo).style.top );
				}
				// ABAJO
				//===============
				if ( letra==40 ) {
					document.getElementById(campo).style.top = parseInt(document.getElementById(campo).style.top) + 1 ;
					document.getElementById(campo2).value = parseInt( document.getElementById(campo).style.left ) + ',' + parseInt( document.getElementById(campo).style.top );
				}
				// IZQ
				//===============
				if ( letra==90 ) {
					if ( parseInt(document.getElementById(campo).style.left) >0 ) {
						document.getElementById(campo).style.left = parseInt(document.getElementById(campo).style.left) - 1 ;
					}	
					document.getElementById(campo2).value = parseInt( document.getElementById(campo).style.left ) + ',' + parseInt( document.getElementById(campo).style.top );
				}
				// DER
				//===============
				if ( letra==88 ) {
					document.getElementById(campo).style.left = parseInt(document.getElementById(campo).style.left) + 1 ;
					document.getElementById(campo2).value = parseInt( document.getElementById(campo).style.left ) + ',' + parseInt( document.getElementById(campo).style.top );
				}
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
			
			function tamano_pag(){
				x=document.getElementById('ancho_pag').value;
				y=document.getElementById('alto_pag').value;
				if ( x>0 && y>0 ) { 
					document.getElementById('pagina').style.width=x; 
					document.getElementById('pagina').style.height=y;
					
					document.getElementById('ancho_mm').value= redondeo( x/4.074 );
					document.getElementById('alto_mm').value= redondeo( y/4.074 );
			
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
			
			function ayuda() {
				miPopup = window.open( "../manual/manual.html#dibuja_factura", "miwin","width=900,height=400,scrollbars=yes");
			}			
		
		</script> 
	</head> 
	<body OnMouseMove="mueve(event);" onLoad="inicio();" >	 
			
		<div id="botonera" style="position:relative; left:60px; top:10px; width:800px; height:120px; z-index:12;" >
			<form id="formulario" name="formulario" method="post" action="guarda_layout.php">
				<BR>
					
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>
					<tr>
					  <td width="1%"></td>
					  <td width="21%" align="right">ANCHO(px) :
				      <input onKeyUp="dim_pag( );" name="ancho_pag" id="ancho_pag" value="<? echo $ancho_pag; ?>" size="3" maxlength="4" type="text" style="background:#FFD700" ></td>
					  <td width="1%">&nbsp;</td>
					  <td width="19%" align="right">ALTO(px) :
                      <input onKeyUp="dim_pag( );" name="alto_pag" id="alto_pag" value="<? echo $alto_pag; ?>" size="3" maxlength="4" type="text" style="background:#FFD700" ></td>
					  <td width="1%"></td>
					  <td width="18%"><input type="button" value="Guardar Formato" onClick="guardar(); "></td>
					  <td width="15%" align="right">Documento :</td>
					  <td width="10%">
                       		<select id="cual_doc" name="cual_doc" onChange="cual_documento();" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
									<?php 
									$query_cat =" SELECT DISTINCT doc FROM `dibuja_factura`";
									$query_cat.=" WHERE doc<>'Boleta' and doc<>'facturahtml' and doc<>'guiahtml' and doc<>'ncredhtml'";
									$res_cat=mysql_query($query_cat);					  
									$contador=0;	
									while ($contador < mysql_num_rows($res_cat)) { ?>
										<option value="<?php echo mysql_result($res_cat,$contador,"doc")?>"  <?php if(mysql_result($res_cat,$contador,"doc") == $documento) echo "selected"; ?> ><?php echo strtoupper(mysql_result($res_cat,$contador,"doc"))?></option>
									<? $contador++;
									} ?>
						</select>
                      </td>
						  <td width="12%" align="right"><input name="manual" type="button" onClick="ayuda();" value="Ayuda"></td>
						  <td width="4%"></td>
				  </tr>
						<tr>
						  <td></td>
						  <td align="right">(mm) :
                          <input onKeyUp="dim_pag_mm( );" name="ancho_mm" id="ancho_mm" value="<? echo $ancho_pag; ?>" size="3" maxlength="4" type="text" style="background:#FFD700" ></td>
						  <td>&nbsp;</td>
						  <td align="right">(mm) :
                          <input onKeyUp="dim_pag_mm( );" name="alto_mm" id="alto_mm" value="<? echo $alto_pag; ?>" size="3" maxlength="4" type="text" style="background:#FFD700" ></td>
						  <td></td>
						  <td><input type="button" value="Imprimir PDF" onClick="imprimir(); "></td>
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
				<input type="hidden" id="okclick" name="okclick" value=0 >			
                <input type="hidden" id="cual" name="cual" value='' >			
                <input type="hidden" id="cualcampo" name="cualcampo" value='' >			
                <input type="hidden" id="documento" name="documento" value="<? echo $documento; ?>" >			
				<BR>
					
		</div> 
	
		Largo tablero :<input onKeyUp="cambia_tamano( event, 'tablero', 'l' );" name="tablero_l" id="tablero_l" value="102" size="4" maxlength="7" type="text" style="background:#FFD700" >
		Ancho tablero :<input onKeyUp="cambia_tamano( event, 'tablero', 'a' );" name="tablero_a" id="tablero_a" value="244" size="4" maxlength="7" type="text" style="background:#FFD700" >
	
		Largo repisa1 :<input onKeyUp="cambia_tamano( event, 'repisa1', 'l' );" name="repisa1_l" id="repisa1_l" value="34" size="4" maxlength="7" type="text" style="background:#FFD700" >
		Ancho repisa1 :<input onKeyUp="cambia_tamano( event, 'repisa1', 'a' );" name="repisa1_a" id="repisa1_a" value="197" size="4" maxlength="7" type="text" style="background:#FFD700" >
	
		<div id="pagina" style="position:relative; left:50px; top:5px; width:880px; height:1300px; z-index:14; background-color: #00CCFF; layer-background-color: #00CCFF; border: 1px none #000000;" onMouseOver="style.cursor=cursor" >
				
		<div id="tablero"  style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
	
			<div id="repisa1" style="position:absolute; z-index:3; background-color: #0077FF; layer-background-color: #0066FF; border: 1px none #000000;">
			</div>
			
			<div id="repisa2" style="position:absolute; z-index:3; background-color: #0077FF; layer-background-color: #0066FF; border: 1px none #000000;">
			</div>
		
		</div>


		
		<div id="factura"  onDblClick="selecciona('factura', 'facturai')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="facturab" type="checkbox" <? if ( $facturab=='on' ) { echo "checked"; } ?> >
			FAC:<input  onKeyUp="lee_coordenadas( event, 'factura', 'facturai' );" name="facturai" id="facturai" value="<? echo $facturai_x.','.$facturai_y?>" size="4" maxlength="7" type="text" style="background:#FFD700" >
		</div>

		<div id="sres" onDblClick="selecciona('sres', 'sresi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="sresb" type="checkbox" <? if ( $sresb=='on' ) { echo "checked"; } ?> >
			SEÑ:<input  onKeyUp="lee_coordenadas( event, 'sres', 'sresi' );" name="sresi" id="sresi" value="<? echo $sresi_x.','.$sresi_y?>" size="4" maxlength="7" type="text" style="background:#FFD700" >
		</div> 
        
		<div id="direccion" onDblClick="selecciona('direccion', 'direccioni')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="direccionb" type="checkbox" <? if ( $direccionb=='on' ) { echo "checked"; } ?> >
			DIR:<input  onKeyUp="lee_coordenadas( event, 'direccion', 'direccioni' );" name="direccioni" id="direccioni" value="<? echo $direccioni_x.','.$direccioni_y?>" size="4" maxlength="7" type="text" style="background:#FFD700" >
		</div>         

		<div id="giro" onDblClick="selecciona('giro', 'giroi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="girob" type="checkbox" <? if ( $girob=='on' ) { echo "checked"; } ?> >
			GIR:<input  onKeyUp="lee_coordenadas( event, 'giro', 'giroi' );" name="giroi" id="giroi" value="<? echo $giroi_x.','.$giroi_y?>" size="4" maxlength="7" type="text" style="background:#FFD700" >
		</div>   

		<div id="dia" onDblClick="selecciona('dia', 'diai')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="diab" type="checkbox" <? if ( $diab=='on' ) { echo "checked"; } ?> >
			DIA:<input  onKeyUp="lee_coordenadas( event, 'dia', 'diai' );" name="diai" id="diai" value="<? echo $diai_x.','.$diai_y?>" size="4" maxlength="7" type="text" style="background:#FFD700" >
		</div> 

		<div id="mes" onDblClick="selecciona('mes', 'mesi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="mesb" type="checkbox" <? if ( $mesb=='on' ) { echo "checked"; } ?> >
			MES:<input  onKeyUp="lee_coordenadas( event, 'mes', 'mesi' );" name="mesi" id="mesi" value="<? echo $mesi_x.','.$mesi_y?>" size="4" maxlength="7" type="text" style="background:#FFD700" >
		</div> 
		
		<div id="ano" onDblClick="selecciona('ano', 'anoi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="anob" type="checkbox" <? if ( $anob=='on' ) { echo "checked"; } ?> >
			AÑO:<input  onKeyUp="lee_coordenadas( event, 'ano', 'anoi' );" name="anoi" id="anoi" value="<? echo $anoi_x.','.$anoi_y?>" size="4" maxlength="7" type="text" style="background:#FFD700" >
		</div> 
       
        <div id="arut" onDblClick="selecciona('arut', 'aruti')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="arutb" type="checkbox" <? if ( $arutb=='on' ) { echo "checked"; } ?> >
			RUT:<input  onKeyUp="lee_coordenadas( event, 'arut', 'aruti' );" id="aruti" type="text" value="<? echo $aruti_x.','.$aruti_y?>" class="cajaPequena" name="aruti" size="4" maxlength="7" style="background:#FFD700"  >
		</div> 
        
		<div id="comuna" onDblClick="selecciona('comuna', 'comunai')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="comunab" type="checkbox" <? if ( $comunab=='on' ) { echo "checked"; } ?> >
			COM:<input  onKeyUp="lee_coordenadas( event, 'comuna', 'comunai' );" name="comunai" id="comunai" value="<? echo $comunai_x.','.$comunai_y?>" size="4" maxlength="7" type="text" style="background:#FFD700" >
		</div>       
        
		<div id="fono" onDblClick="selecciona('fono', 'fonoi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="fonob" type="checkbox" <? if ( $fonob=='on' ) { echo "checked"; } ?> >
			FON:<input  onKeyUp="lee_coordenadas( event, 'fono', 'fonoi' );" id="fonoi" type="text" value="<? echo $fonoi_x.','.$fonoi_y?>" class="cajaPequena" name="fonoi" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
		</div>   
		
		<div id="ciudad" onDblClick="selecciona('ciudad', 'ciudadi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000;">
			<input name="ciudadb" type="checkbox" <? if ( $ciudadb=='on' ) { echo "checked"; } ?> >
			CIU:<input  onKeyUp="lee_coordenadas( event, 'ciudad', 'ciudadi' );" id="ciudadi" type="text" value="<? echo $ciudadi_x.','.$ciudadi_y?>" class="cajaPequena" name="ciudadi" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
		</div> 		
		
		<div id="fpago" onDblClick="selecciona('fpago', 'fpagoi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="fpagob" type="checkbox" <? if ( $fpagob=='on' ) { echo "checked"; } ?> >
			FPA:<input  onKeyUp="lee_coordenadas( event, 'fpago', 'fpagoi' );" id="fpagoi" type="text" value="<? echo $fpagoi_x.','.$fpagoi_y?>" class="cajaPequena" name="fpagoi" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 

		<div id="cantidad" onDblClick="selecciona('cantidad', 'cantidadi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="cantidadb" type="checkbox" <? if ( $cantidadb=='on' ) { echo "checked"; } ?> >
			CAN:<input  onKeyUp="lee_coordenadas( event, 'cantidad', 'cantidadi' );" id="cantidadi" type="text" value="<? echo $cantidadi_x.','.$cantidadi_y?>" class="cajaPequena" name="cantidadi" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 

		<div id="codigo" onDblClick="selecciona('codigo', 'codigoi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="codigob" type="checkbox" <? if ( $codigob=='on' ) { echo "checked"; } ?> >
			COD:<input  onKeyUp="lee_coordenadas( event, 'codigo', 'codigoi' );" id="codigoi" type="text" value="<? echo $codigoi_x.','.$codigoi_y?>" class="cajaPequena" name="codigoi" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 

		<div id="descripcion" onDblClick="selecciona('descripcion', 'descripcioni')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="descripcionb" type="checkbox" <? if ( $descripcionb=='on' ) { echo "checked"; } ?> >
			DES:<input  onKeyUp="lee_coordenadas( event, 'descripcion', 'descripcioni' );" id="descripcioni" type="text" value="<? echo $descripcioni_x.','.$descripcioni_y?>" class="cajaPequena" name="descripcioni" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 

		<div id="precio" onDblClick="selecciona('precio', 'precioi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="preciob" type="checkbox" <? if ( $preciob=='on' ) { echo "checked"; } ?> >
			PRE:<input  onKeyUp="lee_coordenadas( event, 'precio', 'precioi' );" id="precioi" type="text" value="<? echo $precioi_x.','.$precioi_y?>" class="cajaPequena" name="precioi" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 

		<div id="dcto" onDblClick="selecciona('dcto', 'dctoi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="dctob" type="checkbox" <? if ( $dctob=='on' ) { echo "checked"; } ?> >
			DCT:<input  onKeyUp="lee_coordenadas( event, 'dcto', 'dctoi' );" id="dctoi" type="text" value="<? echo $dctoi_x.','.$dctoi_y?>" class="cajaPequena" name="dctoi" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 

		<div id="total" onDblClick="selecciona('total', 'totali')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="totalb" type="checkbox" <? if ( $totalb=='on' ) { echo "checked"; } ?> >
			TOT:<input  onKeyUp="lee_coordenadas( event, 'total', 'totali' );" id="totali" type="text" value="<? echo $totali_x.','.$totali_y?>" class="cajaPequena" name="totali" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		

		<div id="totalsiniva" onDblClick="selecciona('totalsiniva', 'totalsinivai')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="totalsinivab" type="checkbox" <? if ( $totalsinivab=='on' ) { echo "checked"; } ?> >
			TSI:<input  onKeyUp="lee_coordenadas( event, 'totalsiniva', 'totalsinivai' );" id="totalsinivai" type="text" value="<? echo $totalsinivai_x.','.$totalsinivai_y?>" class="cajaPequena" name="totalsinivai" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="descuentototal" onDblClick="selecciona('descuentototal', 'descuentototali')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="descuentototalb" type="checkbox" <? if ( $descuentototalb=='on' ) { echo "checked"; } ?> >
			DCT:<input  onKeyUp="lee_coordenadas( event, 'descuentototal', 'descuentototali' );" id="descuentototali" type="text" value="<? echo $descuentototali_x.','.$descuentototali_y?>" class="cajaPequena" name="descuentototali" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="valorneto" onDblClick="selecciona('valorneto', 'valornetoi')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="valornetob" type="checkbox" <? if ( $valornetob=='on' ) { echo "checked"; } ?> >
			NET:<input  onKeyUp="lee_coordenadas( event, 'valorneto', 'valornetoi' );" id="valornetoi" type="text" value="<? echo $valornetoi_x.','.$valornetoi_y?>" class="cajaPequena" name="valornetoi" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="dirempresa" onDblClick="selecciona('dirempresa', 'dirempresai')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="dirempresab" type="checkbox" <? if ( $dirempresab=='on' ) { echo "checked"; } ?> >
			DIR:<input  onKeyUp="lee_coordenadas( event, 'dirempresa', 'dirempresai' );" id="dirempresai" type="text" value="<? echo $dirempresai_x.','.$dirempresai_y?>" class="cajaPequena" name="dirempresai" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="diarecepcion" onDblClick="selecciona('diarecepcion', 'diarecepcioni')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="diarecepcionb" type="checkbox" <? if ( $diarecepcionb=='on' ) { echo "checked"; } ?> >
			DIA:<input  onKeyUp="lee_coordenadas( event, 'diarecepcion', 'diarecepcioni' );" id="diarecepcioni" type="text" value="<? echo $diarecepcioni_x.','.$diarecepcioni_y?>" class="cajaPequena" name="diarecepcioni" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="mesrecepcion" onDblClick="selecciona('mesrecepcion', 'mesrecepcioni')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="mesrecepcionb" type="checkbox" <? if ( $mesrecepcionb=='on' ) { echo "checked"; } ?> >
			MES:<input  onKeyUp="lee_coordenadas( event, 'mesrecepcion', 'mesrecepcioni' );" id="mesrecepcioni" type="text" value="<? echo $mesrecepcioni_x.','.$mesrecepcioni_y?>" class="cajaPequena" name="mesrecepcioni" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="anorecepcion" onDblClick="selecciona('anorecepcion', 'anorecepcioni')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="anorecepcionb" type="checkbox" <? if ( $anorecepcionb=='on' ) { echo "checked"; } ?> >
			ANO:<input  onKeyUp="lee_coordenadas( event, 'anorecepcion', 'anorecepcioni' );" id="anorecepcioni" type="text" value="<? echo $anorecepcioni_x.','.$anorecepcioni_y?>" class="cajaPequena" name="anorecepcioni" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="etiquetaiva" onDblClick="selecciona('etiquetaiva', 'etiquetaivai')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="etiquetaivab" type="checkbox" <? if ( $etiquetaivab=='on' ) { echo "checked"; } ?> >
			IVA:<input  onKeyUp="lee_coordenadas( event, 'etiquetaiva', 'etiquetaivai' );" id="etiquetaivai" type="text" value="<? echo $etiquetaivai_x.','.$etiquetaivai_y?>" class="cajaPequena" name="etiquetaivai" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="valoriva" onDblClick="selecciona('valoriva', 'valorivai')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="valorivab" type="checkbox" <? if ( $valorivab=='on' ) { echo "checked"; } ?> >
			IVA:<input  onKeyUp="lee_coordenadas( event, 'valoriva', 'valorivai' );" id="valorivai" type="text" value="<? echo $valorivai_x.','.$valorivai_y?>" class="cajaPequena" name="valorivai" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="imponible" onDblClick="selecciona('imponible', 'imponiblei')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="imponibleb" type="checkbox" <? if ( $imponibleb=='on' ) { echo "checked"; } ?> >
			IMP:<input  onKeyUp="lee_coordenadas( event, 'imponible', 'imponiblei' );" id="imponiblei" type="text" value="<? echo $imponiblei_x.','.$imponiblei_y?>" class="cajaPequena" name="imponiblei" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="totalfactura" onDblClick="selecciona('totalfactura', 'totalfacturai')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="totalfacturab" type="checkbox" <? if ( $totalfacturab=='on' ) { echo "checked"; } ?> >
			TOT:<input  onKeyUp="lee_coordenadas( event, 'totalfactura', 'totalfacturai' );" id="totalfacturai" type="text" value="<? echo $totalfacturai_x.','.$totalfacturai_y?>" class="cajaPequena" name="totalfacturai" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="mpalabras1" onDblClick="selecciona('mpalabras1', 'mpalabras1i')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="mpalabras1b" type="checkbox" <? if ( $mpalabras1b=='on' ) { echo "checked"; } ?> >
			PAL:<input  onKeyUp="lee_coordenadas( event, 'mpalabras1', 'mpalabras1i' );" id="mpalabras1i" type="text" value="<? echo $mpalabras1i_x.','.$mpalabras1i_y?>" class="cajaPequena" name="mpalabras1i" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="mpalabras2" onDblClick="selecciona('mpalabras2', 'mpalabras2i')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="mpalabras2b" type="checkbox" <? if ( $mpalabras2b=='on' ) { echo "checked"; } ?> >
			PAL:<input  onKeyUp="lee_coordenadas( event, 'mpalabras2', 'mpalabras2i' );" id="mpalabras2i" type="text" value="<? echo $mpalabras2i_x.','.$mpalabras2i_y?>" class="cajaPequena" name="mpalabras2i" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		<div id="montodctotal" onDblClick="selecciona('montodctotal', 'montodctotali')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="montodctotalb" type="checkbox" <? if ( $montodctotalb=='on' ) { echo "checked"; } ?> >
			MON:<input  onKeyUp="lee_coordenadas( event, 'montodctotal', 'montodctotali' );" id="montodctotali" type="text" value="<? echo $montodctotali_x.','.$montodctotali_y?>" class="cajaPequena" name="montodctotali" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 		
		
		<div id="dia_final" onDblClick="selecciona('dia_final', 'dia_finali')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="dia_finalb" type="checkbox" <? if ( $dia_finalb=='on' ) { echo "checked"; } ?> >
			DIAF:<input  onKeyUp="lee_coordenadas( event, 'dia_final', 'dia_finali' );" id="dia_finali" type="text" value="<? echo $dia_finali_x.','.$dia_finali_y?>" class="cajaPequena" name="dia_finali" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 		
		
		<div id="mes_final" onDblClick="selecciona('mes_final', 'mes_finali')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="mes_finalb" type="checkbox" <? if ( $mes_finalb=='on' ) { echo "checked"; } ?> >
			MESF:<input  onKeyUp="lee_coordenadas( event, 'mes_final', 'mes_finali' );" id="mes_finali" type="text" value="<? echo $mes_finali_x.','.$mes_finali_y?>" class="cajaPequena" name="mes_finali" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 		
		
		<div id="ano_final" onDblClick="selecciona('ano_final', 'ano_finali')" style="position:absolute; z-index:3; background-color: #0066FF; layer-background-color: #0066FF; border: 1px none #000000; left: 115px; top: 508px;">
			<input name="ano_finalb" type="checkbox" <? if ( $ano_finalb=='on' ) { echo "checked"; } ?> >
			ANOF:<input  onKeyUp="lee_coordenadas( event, 'ano_final', 'ano_finali' );" id="ano_finali" type="text" value="<? echo $ano_finali_x.','.$ano_finali_y?>" class="cajaPequena" name="ano_finali" size="4" maxlength="7" style="background:#FFD700" onMouseOver="style.cursor=cursor" >
        </div> 
		
		</form>  
		
		</div> 
		<div id="dumy">
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>
		</div>	
				
	</body>
</html> 

