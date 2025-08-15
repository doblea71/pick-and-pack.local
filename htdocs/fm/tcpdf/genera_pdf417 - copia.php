<?php
	//$salida = genera_dte_pdf( 1052, 2, 33 );

	function genera_dte_pdf( $numero_folio, $separa_paginas, $tipo_dte ) {	
	
		require_once('..\tcpdf\tcpdf_include.php');
		include ("../conectar.php");	
		require_once ("../funciones/fechas.php"); 
		require_once ("../funciones/trae_parametros.php");	
		
		$direccionempresa=$direccion;

		$ancho_lin=4; $ancho_car=4;	$lcampo_numero=11; 
	
		//======================================
		//   	SE BUSCA LA FACTURA
		//======================================
		$codfactura=$numero_folio;
		
		if ( $codfactura > 0 ) {
			$consulta = "Select * from facturas, clientes where facturas.numfacturaimpresa=$codfactura and facturas.tipodte=$tipo_dte and facturas.codcliente=clientes.codcliente";
			$resultado = mysql_query($consulta);
			$lafila=mysql_fetch_array($resultado);
			$tipodte=$lafila["tipodte"];
		}

		if ( 0 < mysql_num_rows($resultado) ) {

			//======================================
			//   	SE BUSCA VENDEDOR
			//======================================	
			$codvendedor=$lafila["codvendedor"];
			if ($codvendedor<>0) {
				$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
				$res_vendedor=mysql_query($query_vendedor);
				if ( mysql_num_rows($res_vendedor) > 0 ) {
					$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
				} else {
					$nombrevendedor="Sin determinar";						
				}
			} else {
				$nombrevendedor="Sin determinar";						
			}
			
			//======================================
			//   	SE GENERA NUMERO DE FACTURA
			//======================================
			$numera=$_GET["numera"];	
			$numerofactura=$lafila["numfacturaimpresa"];	
			$boleta=$lafila["boleta"];	
			$fecha = implota($lafila["fecha"]);
			$dia1=substr($fecha,0,2);
			$mes1=substr($fecha,3,2);
			$mes1=mes($mes1);
			$ano1=substr($fecha,6,4);	

			$letra_factura_elec=param( 'letra_factura_elec', 'valor' );
			if ( $letra_factura_elec=='' ) {
				$letra_factura_elec=9;			
			}		
			
			$fechapdf = $lafila["fecha"];
			
			$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

			// remove default header/footer
			$pdf->setPrintHeader(false);
			$pdf->setPrintFooter(false);
			
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			// set margins
			$pdf->SetMargins( 10, 10, 10 );
			$pdf->SetHeaderMargin(10);
			$pdf->SetFooterMargin(10);
			$pdf->SetAutoPageBreak(False, PDF_MARGIN_BOTTOM);
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			if ( $separa_paginas==2 ) { 
				$paginas=1;
			} else {	
				$paginas=0;
			}	
			$posicion_logo_x=param( 'posicion_logo_x', 'valor' );
			$posicion_logo_y=param( 'posicion_logo_y', 'valor' );
			$nombre_logo=param( 'nombre_logo', 'valor' );
			$link_logo=param( 'link_logo', 'valor' );
			$habilita_logo_factura=param( 'habilita_logo_factura', 'estado' );
			$columna_x_emisor=param( 'columna_x_datosfactura', 'valor' );
			$fila_y_emisor=param( 'fila_y_datosfactura', 'valor' );			
			while ( $paginas<2 )  {
			
				$pdf->AddPage('P', 'LETTER');
				$pdf->SetFont('helvetica', 'B', 10);
				
				if ( $habilita_logo_factura==1 ) {
					//    Image(                 $file,            $x='',                  $y='', $w=0, $h=0,  $type='',    $link='', $align='', $resize=false, $dpi=300, $palign='', $ismask=false, $imgmask=false, $border=0, $fitbox=false, $hidden=false, $fitonpage=false )

					$pdf->Image('../img/'.$nombre_logo, $posicion_logo_x,       $posicion_logo_y,    0,    0,     'JPG',  $link_logo,        '',          true,      150,         '',         false,          false,         0,         false,         false,            false );
				}
				
				$pdf->SetFillColor(255, 255, 255);
				$columna_x = 10; $pdf->SetY( 10 );
				$pdf->Cell( 0, 260, '', 1, 0, 'C', false);

				$pdf->SetLineWidth(0.4);
				$pdf->SetFillColor(255, 255, 255);
				$pdf->SetY( 65 ); $pdf->Cell( 5 );
				$pdf->Cell( 186, 26, '', 1, 0, 'C', false);
				$pdf->SetLineWidth(1);
				
				$razon_emp=param( 'RAZONS_PDF', 'valor' );			
				$razon2_emp=param( 'RAZONS_PDF2', 'valor' );			
				$giro_emp=param( 'GIROE_PDF', 'valor' );			
				$giro2_emp=param( 'GIROE_PDF2', 'valor' );				
				$direc_emp=param( 'DIRECCION', 'valor' );			
				$ciudad_emp=param( 'CIUDADORIGEN', 'valor' );			
				$comuna_emp=param( 'COMUNAORIGEN', 'valor' );			
				$fonos_emp=param( 'TELEFONOS', 'valor' );			
				$web_emp=param( 'WEB', 'valor' );			
				$rut_emp=param( 'RUT_PDF', 'valor' );			
				$dvrut_emp=param( 'DVRUT', 'valor' );			
				$nombresucsii_emp=param( 'NOMBRE_SUCSII', 'valor' );		

				$provincia=$comuna_emp;				
				
				$pdf->SetY( $fila_y_emisor ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $razon_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 5 ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $razon2_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 10 ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $giro_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 15 ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $giro2_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 20 ); $pdf->Cell( $columna_x_emisor );
				$casamatriz=param( 'casamatriz', 'valor' );	
				$pdf->Cell( 60, 6, $casamatriz.$direc_emp.', '.$comuna_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 25 ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, 'TELÉFONO :'.$fonos_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 30 ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $web_emp, 0, 0, 'C', false);
				
				$columna_x = 126; 
				$pdf->SetY( 15 );
				$pdf->Cell( $columna_x - 5 );
				$pdf->SetFillColor(255, 255, 255);
				$pdf->SetTextColor(255, 0, 0);
				$pdf->SetDrawColor(255, 0, 0);
				$pdf->SetLineWidth(1);
				$pdf->Cell( 70, 30, '', 1, 0, 'C', 'true');
				$pdf->SetDrawColor(0, 0, 0);
				
				if ( $tipodte==33 ) {
					$pdf->SetY( 18 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'R.U.T.: '.$rut_emp.'-'.$dvrut_emp, 0, 0, 'C', false);
					$pdf->SetY( 25 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'FACTURA ELECTRÓNICA', 0, 0, 'C', false);
					$pdf->SetY( 32 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, '     N° '.$numerofactura, 0, 0, 'C', false);
				} 	
				if ( $tipodte==34 ) {
					$pdf->SetY( 18 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'R.U.T.: '.$rut_emp.'-'.$dvrut_emp, 0, 0, 'C', false);
					$pdf->SetY( 23 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'FACTURA NO AFECTA O', 0, 0, 'C', false);
					$pdf->SetY( 28 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'EXENTA  ELECTRONICA', 0, 0, 'C', false);
					$pdf->SetY( 33 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, '     N° '.$numerofactura, 0, 0, 'C', false);
				} 	

				$pdf->SetY( 46 ); $pdf->Cell( $columna_x );
				$pdf->Cell( 60, 8, $nombresucsii_emp, 0, 0, 'C', false);
				$pdf->SetTextColor(0, 0, 0);
				$pdf->SetLineWidth(0.5);					
				$pdf->SetFont('helvetica', '', 10);			
				
				//===========================================
				//      IMPRIME NOMBRE DEL CLIENTE
				//===========================================	
				$pdf->SetY( 67 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Señor(es)', 0, 0, 'L', false);
//				$pdf->Cell( 60, 8, ': '.strtoupper($lafila["nombre"]), 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($lafila["nombre"]) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME DIRECCION
				//===========================================	
				$codcliente=$lafila["codcliente"];
				$coddireccion=$lafila["coddir"];
				$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
				$rs_dir=mysql_query($sel_direccion);		
				if ( mysql_num_rows($rs_dir) > 0 ) {		
					$direccion=mysql_result($rs_dir,0,"direccion");
					$direccion=strtoupper( mb_substr( $direccion, 0, 69,'UTF-8') ) ;
					$provincia=mysql_result($rs_dir,0,"dircodprovincia");
					$provincia=strtoupper( mb_substr( $provincia, 0, 16,'UTF-8') ) ;
					$dircodpostal=mysql_result($rs_dir,0,"dircodpostal");
					$dirlocalidad=mysql_result($rs_dir,0,"dirlocalidad");
					$dirlocalidad=strtoupper( mb_substr( $dirlocalidad, 0, 16,'UTF-8') ) ;
					$dirtelefono=mysql_result($rs_dir,0,"dirtelefono");
					$dirmovil=mysql_result($rs_dir,0,"dirmovil");
				} else {
					$direccion="SinDireccion";
					$provincia="SinDireccion";
					$dircodpostal="SinDireccion";
					$dirlocalidad="SinDireccion";
					$dirtelefono="SinDireccion";
					$dirmovil="SinDireccion";
				}
				$pdf->SetY( 74 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Dirección', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($direccion) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME CIUDAD
				//===========================================	
				$pdf->SetY( 52 ); $pdf->Cell( 119 );
				$pdf->Cell( 75, 8, utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($ciudad_emp) ) ).', '.$dia1.' de '.$mes1.' de '.$ano1, 0, 0, 'C', false);
				
				//======================================
				//   	IMPRIME GIRO CLIENTE
				//======================================	
				$girocliente=$lafila["girocliente"];	
				$pdf->SetY( 81 ); $pdf->Cell( 8 );
				$pdf->Cell( 13, 8, 'Giro', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper( mb_substr($girocliente,0,55,'UTF-8')) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME TELEFONO
				//===========================================	
				$pdf->SetY( 82 ); $pdf->Cell( 146 );
				$pdf->Cell( 16, 8, 'Teléfono', 0, 0, 'L', false);
				$pdf->Cell( 30, 8, ': '.$dirtelefono, 0, 0, 'L', false);

				//===========================================
				//      IMPRIME RUT
				//===========================================	
				$pdf->SetY( 67 ); $pdf->Cell( 146 );
				$pdf->Cell( 16, 8, 'RUT', 0, 0, 'L', false);
				$pdf->Cell( 30, 8, ': '.$lafila["nif"], 0, 0, 'L', false);

				//===========================================
				//      IMPRIME COMUNA
				//===========================================	
				//$pdf->SetY( 74 ); $pdf->Cell( 133 );
				$pdf->SetY( 72 ); $pdf->Cell( 133 );
				$pdf->Cell( 16, 8, 'Comuna', 0, 0, 'L', false);
				$pdf->Cell( 40, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($dirlocalidad) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME CIUDAD
				//===========================================	
				$pdf->SetY( 77 ); $pdf->Cell( 133 );
				$pdf->Cell( 16, 8, 'Ciudad', 0, 0, 'L', false);
				$pdf->Cell( 40, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($provincia) ) ), 0, 0, 'L', false);
				
				//===========================================
				//      IMPRIME FORMA DE PAGO
				//===========================================	
				//$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
				//$consulta="select * from formapago where codformapago='$codfpago'";
				//$query2=mysql_query($consulta);
				//$row2=mysql_fetch_array($query2);
				//if ( $fpagoi_y>0 ) { $pdf->Text( $fpagoi_x, $fpagoi_y, strtoupper($row2["nombrefp"]) ); }
				
				//===========================================
				//      IMPRIME VENDEDOR
				//===========================================
				//$linea=$ancho_lin*$vendedor_y; 
				//$columna=$ancho_car*$vendedor_x;
				//if ( $linea>0 ) { $pdf->Text( $columna, $linea, $nombrevendedor );}	
				
				
				//====================================================
				//           BUSCA DETALLE DE LA FACTURA
				//====================================================
				$consulta2 = "Select * from factulinea where codfactura=".$lafila["codfactura"]." order by numlinea";
				$resultado2 = mysql_query($consulta2);
				
				$contador=0; $importe=0;
				$totpreciosconiva=0; $totsubtotal = 0; $totiva = 0; $totimpto_ben = 0;		
				$ivai=$lafila["iva"];
				$subtot_excento = 0;
				$subtot_noexcento = 0;
		
				$pdf->SetY(95);		
				$ancho_margen=5;
				$ancho_item=7;
				$ancho_codigo=30;
				  $ancho_descri=79;
				$ancho_cant=17;
				  $ancho_precio=21;
				  $ancho_dcto=11;
				$ancho_total=21;
				$alto_linea=10;
				
				$pdf->SetLineWidth(0.1);
				
				$pdf->SetFillColor(224, 224, 224);
				$pdf->MultiCell($ancho_margen, $alto_linea, '', 0, 'L', false, 0, '', '', true );
				$pdf->MultiCell($ancho_item, $alto_linea, 'N°', 1, 'L', true, 0, '', '', true );
				$pdf->MultiCell($ancho_codigo, $alto_linea, 'Código', 1, 'L', true, 0, '', '', true );				
				$pdf->MultiCell($ancho_descri, $alto_linea, 'Descripción', 1, 'L', true, 0, '', '', true );				
				$pdf->MultiCell($ancho_cant, $alto_linea, 'Cantidad', 1, 'R', true, 0, '', '', true);				
				$pdf->MultiCell($ancho_precio, $alto_linea, 'Precio', 1, 'R', true, 0, '', '', true);				
				$pdf->MultiCell($ancho_dcto, $alto_linea, 'Dcto.', 1, 'R', true, 0, '', '', true);
				$pdf->MultiCell($ancho_total, $alto_linea, 'Total', 1, 'R', true, 0, '', '', true);
				$pdf->SetFillColor(255, 255, 255);

				$cantidadi_y=97+$ancho_lin;
				$pdf->SetFontSize($letra_factura_elec);				
				
				while ( $contador < mysql_num_rows($resultado2) )
				{
					$linea = $cantidadi_y + ( $contador * $ancho_lin ); 
					
					$codarticulo=mysql_result($resultado2,$contador,"codigo");
					$codfamilia=mysql_result($resultado2,$contador,"codfamilia");		
					$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
					$rs_articulos=mysql_query($sel_articulos);
					
					if ( 0 < mysql_num_rows($rs_articulos) ) {
						$acotado = mb_substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45,'UTF-8');
						$referencia = mysql_result($rs_articulos,0,"referencia");
						$imptobencina=mysql_result($rs_articulos,0,"impuesto");	
						$excento=mysql_result($rs_articulos,0,"excento");	
					} else {
						$acotado = "No existe producto";
						$referencia = "Codigo";
						$imptobencina = 0;	
					}
					
					$precio=mysql_result($resultado2,$contador,"precio");	
					$importe=mysql_result($resultado2,$contador,"importe");

					$refemayuscula=strtoupper($referencia);
					
					//===========================================
					//  IMPRIME ITEM
					//===========================================	
					$pdf->SetY($linea);	
					$pdf->MultiCell($ancho_margen, 5, '', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell($ancho_item, 5, $contador+1, 1, 'L', 1, 0, '', '', true);
				
					//===========================================
					//  IMPRIME REFERENCIA
					//===========================================		
					if ( $refemayuscula<>'GLOSA' AND $refemayuscula<>'glosa' ) {
						$pdf->MultiCell($ancho_codigo, 5, mb_substr($referencia,0,11,'UTF-8'), 1, 'L', 1, 0, '', '', true );				
					} else {
						$pdf->MultiCell($ancho_codigo, 5, '', 1, 'L', 1, 0, '', '', true );				
					}
					
					//===========================================
					//  IMPRIME DESCRIPCION
					//===========================================		
					if ( $refemayuscula<>'GLOSA' ) {
						$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", mb_substr($acotado,0,36,'UTF-8') ) );
						$pdf->MultiCell($ancho_descri, 5, $descri, 1, 'L', 1, 0, '', '', true );				
					} else {	
						$acotado=mysql_result($resultado2,$contador,"glosa");
						$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", mb_substr($acotado,0,400,'UTF-8') ) );
						$pdf->MultiCell($ancho_descri, 5, $descri, 1, 'L', 1, 0, '', '', true );				
					}	
					
					//===========================================
					//  IMPRIME CANTIDAD
					//===========================================	
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {		
						$cant_item=mysql_result($resultado2,$contador,"cantidad");
						$pdf->MultiCell($ancho_cant, 5, number_format($cant_item,3,",","."), 1, 'R', 1, 0, '', '', true);				
					} else {
						$pdf->MultiCell($ancho_cant, 5, '', 1, 'R', 1, 0, '', '', true);				
					}
					
					//======================================
					//   CALCULAMOS VALORES DEL PRODUCTO
					//======================================
					$subtot_prod = ( $importe * 100 ) / 119;					
					$baseiva_prod = ( $subtot_prod * $ivai ) / 100;

					//===============================================
					//    SI EL PRODUCTO TIENE DEFINIDO IMPUESTO 
					//    CALCULAMOS VALOR DEL IMP COMBUSTIBLE
					//===============================================
					if ( $imptobencina>0 ) {
						$precio=mysql_result($rs_articulos,0,"precio_pvp");	
						$monto_impuesto_bencina = ( $importe/$precio ) * $imptobencina;
						$monto_impuesto_bencina = round( $monto_impuesto_bencina, 0 );
						$subtot_prod = (( $importe-$monto_impuesto_bencina ) * 100 ) / 119;
						$baseiva_prod = ( $subtot_prod * $ivai ) / 100;
						$baseiva_prod = round( $baseiva_prod, 0 );
					}
					
					//===========================================
					//  IMPRIME PRECIO
					//===========================================		
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
						$pdf->MultiCell($ancho_precio, 5, number_format($precio,2,",","."), 1, 'R', 1, 0, '', '', true);				
					} else {
						$pdf->MultiCell($ancho_precio, 5, '', 1, 'R', 1, 0, '', '', true);				
					}
					
					//===========================================
					//  IMPRIME DESCUENTO
					//===========================================		
					if ( mysql_result($resultado2,$contador,"dcto")==0 ) {
						$pdf->MultiCell($ancho_dcto, 5, '', 1, 'R', 1, 0, '', '', true); 
					} else { 
						$pdf->MultiCell($ancho_dcto, 5, mysql_result($resultado2,$contador,"dcto") . ' %', 1, 'R', 1, 0, '', '', true); 
					}
					
					//===========================================
					//  IMPRIME TOTAL
					//===========================================	
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
						$pdf->MultiCell($ancho_total, 5, number_format($importe,0,",","."), 1, 'R', 1, 0, '', '', true);
					} else {	
						$pdf->MultiCell($ancho_total, 5, '', 1, 'R', 1, 0, '', '', true);
					}
					
					if ( $excento==1 ) {
						$subtot_excento = $subtot_excento + $importe;				// Acumula el valor total sin IVA de productos excentos	
					} else {
						$subtot_noexcento = $subtot_noexcento + $importe;			// Acumula el valor total sin IVA de productos NO excentos	
					}
					$contador++;
				}
				$dcto=$lafila["descuentototal"];
				
	//==============================================================================	
				$subtot_noexcento_dcto = 0;
				$subtot_excento_dcto = 0;
		
				if ( $subtot_noexcento>0 ) {
					$subtot_noexcento_dcto = $subtot_noexcento - $dcto;
					$MontoNeto = number_format( $subtot_noexcento_dcto,0,",","");		
				}
				$totiva = $MontoNeto * ($ivai/100);
				$totiva = number_format($totiva,0,"","");			

				if ( $subtot_excento>0 ) {
					$subtot_excento_dcto = $subtot_excento;
				}	
				
				//$MontoNeto = $subtot_noexcento_dcto;	
				$MontoTotal = $MontoNeto+$totiva+$subtot_excento_dcto;	
				$ValorIVA = number_format($totiva,0,",",".");	
	//==============================================================================		
				if ( $subtot_noexcento>0 ) {
					$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
				} else {
					$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
				}
				
				//=====================================================
				//     SI EXISTE REFERENCIA A UNA GUIA DE DESPACHO
				//=====================================================
				$codguia=$lafila["guia"];	
				if ( $codguia>0 ) {
					
					$busca_factura = "Select * from guias where numdocimpreso=$codguia and borrado=0";
					$result_factura = mysql_query($busca_factura);
					$fecha_dte = mysql_result($result_factura,0,"fecha");
					$tipo_dtef = mysql_result($result_factura,0,"tipodte");
					if ( $tipo_dtef==56 ) { $nombre_dte = "Nota de debito electronica"; }
					if ( $tipo_dtef==52 ) { $nombre_dte = "Guia de despacho electronica"; }
					if ( $tipo_dtef==61 ) { $nombre_dte = "Nota de credito electronica"; }
					if ( $tipo_dtef==33 ) { $nombre_dte = "Factura electronica"; }
					if ( $tipo_dtef==34 ) { $nombre_dte = "factura excenta electronica"; }
					
					$pdf->Ln(8);
					$pdf->SetFillColor(224, 224, 224);
					$pdf->MultiCell( $ancho_margen, 5, '', 0, 'L', false, 0, '', '', true );
					$pdf->MultiCell( 186, 5, 'Referencias a otros documentos', 1, 'C', true, 0, '', '', true );
					$pdf->Ln(5);
					$pdf->MultiCell( $ancho_margen, 5, '', 0, 'L', false, 0, '', '', true );
					$pdf->MultiCell( 66, 5, 'Tipo Documento', 1, 'C', true, 0, '', '', true );				
					$pdf->MultiCell( 20, 5, 'Folio', 1, 'C', true, 0, '', '', true );				
					$pdf->MultiCell( 30, 5, 'Fecha', 1, 'C', true, 0, '', '', true );				
					$pdf->MultiCell( 70, 5, 'Razón referencia', 1, 'C', true, 0, '', '', true );	
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln(5);

					$pdf->MultiCell( $ancho_margen, 6, '', 0, 'L', false, 0, '', '', true );
					$pdf->MultiCell( 66, 6, $nombre_dte, 1, 'C', true, 0, '', '', true );				
					$pdf->MultiCell( 20, 6, $codguia, 1, 'C', true, 0, '', '', true );				
					$pdf->MultiCell( 30, 6, $fecha_dte, 1, 'C', true, 0, '', '', true );				
					$pdf->MultiCell( 70, 6, "Factura Guía de Despacho", 1, 'C', true, 0, '', '', true );	
				}
				
				//===========================================
				//            IMPRIME SUB TOTAL
				//===========================================
				if ( $dcto>0 ) {
					$pdf->Ln(8);
					$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 27, 5, 'Sub Total', 1, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( $ancho_total, 5, number_format($subtot_noexcento,0,",","."), 1, 'R', 1, 0, '', '', true);
					$pdf->Ln(5);
				} else {
					$pdf->Ln(8);
				}
					
				//===========================================
				//     IMPRIME % DESCUENTO y MONTO DCTO.
				//===========================================
				if ( $totpreciosconiva>0 ) {
					$porc_desc = ( $dcto * 100 ) / $totpreciosconiva;
				} else {	
					$porc_desc = 0;
				}
				if ( $dcto>0 ) {
					//$totsubtotal = (($totpreciosconiva-$dcto)*100)/119;		
					//$totiva=$totsubtotal*($ivai/100);	
					$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 27, 5, 'Descuento', 1, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( $ancho_total, 5, number_format($dcto,0,",","."), 1, 'R', 1, 0, '', '', true);
					$pdf->Ln(5);
				}	
				
				//===========================================
				//      		IMPRIME NETO
				//===========================================
				if ( $MontoNeto>0 ) {
					$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 27, 5, 'Monto Neto', 1, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( $ancho_total, 5, number_format($MontoNeto,0,",","."), 1, 'R', 1, 0, '', '', true);
				}			

				//===========================================
				//        IMPRIME MONTO EXCENTO SI > 0
				//===========================================
				if ( $subtot_excento>0 ) {
					$pdf->Ln(5);
					$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 27, 5, 'Monto Excento', 1, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( $ancho_total, 5, number_format($subtot_excento,0,",","."), 1, 'R', 1, 0, '', '', true);
				}			
				
				//===========================================
				//      		IMPRIME IVA 
				//===========================================
				if ( $ivai>0 and $MontoNeto>0 ) {
					$pdf->Ln(5);
					$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 27, 5, 'IVA(19%)', 1, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( $ancho_total, 5, number_format($totiva,0,",","."), 1, 'R', 1, 0, '', '', true);
				}
				
				//===========================================
				//              IMPRIME TOTAL 
				//===========================================
				$pdf->Ln(5);
				$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( 27, 5, 'Monto Total', 1, 'R', 1, 0, '', '', true);
				$pdf->MultiCell( $ancho_total, 5, number_format($MontoTotal,0,",","."), 1, 'R', 1, 0, '', '', true);
				
				//===========================================
				//   IMPRIME ORDEN DE COMPRA / OBSERVACION 
				//===========================================
				$oc_observacion=$lafila["comentario"];				
				if ( $oc_observacion<>'' ) {
					$pdf->Ln(-7);
					$pdf->MultiCell( $ancho_margen-1, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 60, 5, 'Orden de Compra / Observación :', 0, 'L', 1, 0, '', '', true);
					$pdf->Ln(4);
					$pdf->MultiCell( $ancho_margen, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 70, 10, $oc_observacion, 1, 'J', 1, 0, '', '', true);
				} else {
					$oc_observacion=$lafila["observacion"];				
					if ( $oc_observacion<>'' ) {
						$pdf->Ln(-7);
						$pdf->MultiCell( $ancho_margen-1, 5, '', 0, 'R', 1, 0, '', '', true);
						$pdf->MultiCell( 60, 5, 'Orden de Compra / Observación :', 0, 'L', 1, 0, '', '', true);
						$pdf->Ln(4);
						$pdf->MultiCell( $ancho_margen, 5, '', 0, 'R', 1, 0, '', '', true);
						$pdf->MultiCell( 70, 10, $oc_observacion, 1, 'J', 1, 0, '', '', true);
					}
				}					
			
				//===========================================
				//              IMPRIME CEDENTE 
				//===========================================
				if ( $paginas==0 ) { 
					$pdf->SetY( 222 );				
					$pdf->Cell( 100, 5, '', 0, 0, 'C', false);
					$pdf->Cell( 90, 42, '', 1, 0, 'C', false);
					$pdf->Ln(3);			
					$pdf->MultiCell( 102, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 16, 5, 'Nombre:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 69, 5, '', 'B', 'L', 1, 0, '', '', true);
					$pdf->Ln(6);
					$pdf->MultiCell( 102, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 16, 5, 'Rut:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 30, 5, '', 'B', 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 15, 5, 'Fecha:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 24, 5, '', 'B', 'L', 1, 0, '', '', true);
					$pdf->Ln(6);
					$pdf->MultiCell( 102, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 16, 5, 'Recinto:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 69, 5, '', 'B', 'L', 1, 0, '', '', true);
					$pdf->Ln(8);
					$pdf->MultiCell( 102, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 16, 5, 'Firma:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 69, 5, '', 0, 'L', 1, 0, '', '', true);

					$pdf->Ln(7);
					$pdf->SetFontSize(6);
					$pdf->MultiCell( 102, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 86, 5, 'El acuse de recibo que se declara en este acto, de acuerdo a lo dispuesto en la letra b) del Art. 4° y la letra c) del Art. 5° de la Ley 19.983, acredita que la entrega de mercaderia(s) o servicio(s) prestado(s) ha(n) sido recibido(s).', 0, 'J', 1, 0, '', '', true);
					
					$pdf->Ln(13);
					$pdf->SetFontSize(8);
					$pdf->MultiCell( 172, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->SetFont('helvetica', 'B', 10);
					$pdf->MultiCell( 95, 5, 'CEDIBLE', 0, 'L', 1, 0, '', '', true);
					$pdf->SetFont('helvetica', '', 10);
				}
				
				//===========================================
				//      IMPRIME DIRECCION EMPRESA
				//===========================================
				//if ( $dirempresai_y>0 ) { $pdf->Text( $dirempresai_x, $dirempresai_y, strtoupper($direccionempresa) ); }

				$style = array(
					'border' => false,
					'vpadding' => 'auto',
					'hpadding' => 'auto',
					'fgcolor' => array(0,0,0),
					'bgcolor' => false, //array(255,255,255)
					'module_width' => 1, // width of a single module in points
					'module_height' => 1 // height of a single module in points
				);

				//       LECTURA DE TED PARA CODIFICAR
				$fp = fopen( 'C:\xampplite\htdocs\fm\xml_dte\dte\DTE_'.$Tipo_de_DTE.'_'.$numero_folio.'_'.$fechapdf.'_TED.xml', "r" );
				$paracodificar = fread($fp, filesize( 'C:\xampplite\htdocs\fm\xml_dte\dte\DTE_'.$Tipo_de_DTE.'_'.$numero_folio.'_'.$fechapdf.'_TED.xml' ) );
				fclose($fp);
				
				$desa=param( 'AMBIENTE', 'valor' );	
				if ( $desa==1 ) {
					$NumResol=0;
					$FchResol=param( 'FECHARESCERTIFICACION', 'valor' );
				} else {		
					$NumResol=param( 'resolucion', 'valor' );			
					$FchResol=param( 'FECHARESOLUCION', 'valor' );
				}
				$columnax = 38; $columnay = 259;
				$pdf->write2DBarcode( $paracodificar, 'PDF417', $columnax-24.5, 221, 95, 39, $style, 'N', true );
				$pdf->SetFontSize(7);
				$pdf->SetY( $columnay );	$pdf->Cell( $columnax );
				$pdf->Cell( 25, 5, '           Timbre Electrónico SII                 ', 0, 0, 'C' );
				$pdf->SetY( $columnay + 2.5);	$pdf->Cell( $columnax );
				$pdf->Cell( 25, 5, 'Res. N° '.$NumResol.' del '.$FchResol.' - verifique documento: www.sii.cl', 0, 0, 'C' );
				$pdf->SetY( $columnay + 4.5);	$pdf->Cell( $columnax );
		//		$pdf->Cell( 25, 5, '                  www.sii.cl                         ', 0, 0, 'C' );

				$paginas=$paginas+1;
				
				if ( $separa_paginas==1 ) { 
					$cedente='_cedente'; 
					$paginas=99;
				} else {
					$cedente='';
				}
				
			}	
			$pdf->Output( 'C:\xampplite\htdocs\fm\xml_dte\dte\DTE_'.$Tipo_de_DTE.'_'.$numero_folio.'_'.$fechapdf.$cedente.'.pdf', 'F' );
		}	
	}	
	
?>