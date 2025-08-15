<?php
	function genera_boleta_pdf_termica( $numero_folio, $separa_paginas, $tipo_dte ) {
	
		require_once('../tcpdf/tcpdf.php');
		include ("../conectar.php");	
		require_once ("../funciones/fechas.php"); 
		require_once ("../funciones/trae_parametros.php");	
	    include ("../funciones/enviar_ftp.php"); 
				
		$direccionempresa=$direccion;

		$ancho_lin=4; $ancho_car=4;	$lcampo_numero=11; 
	
		//======================================
		//   	SE BUSCA LA FACTURA
		//======================================
		$codfactura=$numero_folio;
		
		if ( $codfactura > 0 ) {
			$consulta = "Select *, facturas.codvendedor as codven from facturas, clientes where facturas.borrado=0 and facturas.boleta=$codfactura and facturas.tipodte=$tipo_dte and facturas.codcliente=clientes.codcliente";
			$resultado = mysql_query($consulta);
			$lafila=mysql_fetch_array($resultado);
			$tipodte=$lafila["tipodte"];
		}

		if ( 0 < mysql_num_rows($resultado) ) {

			//======================================
			//   	SE BUSCA VENDEDOR
			//======================================	
			$codvendedor=$lafila["codven"];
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
			//   	SE GENERA NUMERO DE BOLETA
			//======================================
			//$numera=$_GET["numera"];	
			//$numerofactura=$lafila["numfacturaimpresa"];	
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
			
			//===================================================
			//   ALTO Y ANCHO DE PAGINA
			//   AL ALTO SE DEBE SUMAR LA CANTIDAD DE FILAS
			//	 DE DETALLE
			//===================================================
			$ancho_pagina=76;
			$alto_pagina=220;
			
			//$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
			$pdf = new TCPDF('P', 'mm', array( $ancho_pagina, $alto_pagina ));

			// remove default header/footer
			$pdf->setPrintHeader(false);
			$pdf->setPrintFooter(false);
			
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			// set margins
			// SetMargins($left,$top,$right = -1,$keepmargins = false)
			$pdf->SetMargins( 3, 3, 1, true );
			$pdf->SetHeaderMargin(10);
			$pdf->SetFooterMargin(10);
			$pdf->SetAutoPageBreak(False, PDF_MARGIN_BOTTOM);
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
			
			$cod_fac=$lafila["codfactura"];
			$consulta_numfilas = "SELECT * FROM factulinea WHERE codfactura=$cod_fac" ;
			$res_numfilas = mysql_query($consulta_numfilas);
			$num_productos = mysql_num_rows($res_numfilas); 
			$num_productos = $num_productos + 1 ;
			
			//====================================================
			//    VALIDA SI HAY REFERENCIAS A OTROS DOCUMENTOS
			//====================================================
			$codguia=$lafila["guia"];	
			if ( $codguia>0 ) {
				$busca_factura_ref = "Select * from guias where numdocimpreso=$codguia and borrado=0";
				$result_factura_ref = mysql_query($busca_factura_ref);
				if ( 0 < mysql_num_rows($result_factura_ref) ) { $filas_adicionales=15; } else { $filas_adicionales=0; } 

			}
			$alto_pagina = 135 + $filas_adicionales + ( $num_productos * 6 );
			
			$resta_pag=0;
			
			if ( $separa_paginas==2 ) { 
				$paginas=1;
			} else {	
				$paginas=0;
			}				
			while ( $paginas<1 ) {
				
				$pdf->AddPage('P', array( $ancho_pagina, $alto_pagina ));
				$Fila_recuadro=5;
				
				$columna_x = 2; 
				$pdf->SetY( $Fila_recuadro );
				$pdf->Cell( $columna_x );
				$pdf->SetFillColor(255, 255, 255);
				$pdf->SetTextColor(255, 0, 0);
				$pdf->SetDrawColor(255, 0, 0);
				$pdf->SetLineWidth(1);
				// Ancho, Alto
				$pdf->Cell( 63, 26, '', 1, 0, 'C', 'true');
				$pdf->SetDrawColor(0, 0, 0);
					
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
					
				$pdf->SetFont('helvetica', '', 11);			
				if ( $tipodte==39 ) {
					$pdf->SetY( $Fila_recuadro+1 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'R.U.T.: '.$rut_emp.'-'.$dvrut_emp, 0, 0, 'C', false);
					$pdf->SetY( $Fila_recuadro+7 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'BOLETA ELECTRÓNICA', 0, 0, 'C', false);
					$pdf->SetY( $Fila_recuadro+13 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'N° '.$boleta, 0, 0, 'C', false);
				} 	
				if ( $tipodte==34 ) {
					$pdf->SetY( $Fila_recuadro+1 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'R.U.T.: '.$rut_emp.'-'.$dvrut_emp, 0, 0, 'C', false);
					$pdf->SetY( $Fila_recuadro+6 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'FACTURA NO AFECTA O', 0, 0, 'C', false);
					$pdf->SetY( $Fila_recuadro+11 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'EXENTA  ELECTRONICA', 0, 0, 'C', false);
					$pdf->SetY( $Fila_recuadro+16 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'N° '.$boleta, 0, 0, 'C', false);
				} 	

				$pdf->SetY( $Fila_recuadro+26 ); $pdf->Cell( $columna_x );
				$pdf->Cell( 60, 8, $nombresucsii_emp, 0, 0, 'C', false);
				$pdf->SetTextColor(0, 0, 0);
				$pdf->SetLineWidth(0.5);					
				$pdf->SetFont('helvetica', '', 10);			
				
				//==========================================================
				//                       IMPRIMIR EMISOR
				//==========================================================
				$pdf->SetFont('helvetica', 'B', 8);
				$pdf->SetFillColor(255, 255, 255);
				$pdf->SetLineWidth(0.4);
				$pdf->SetFillColor(255, 255, 255);
				$pdf->SetLineWidth(1);
				
				$pdf->Ln(6);
				$columna_x_emisor = 1; 
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 65, 6, $razon_emp, 0, 0, 'C', false);
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 65, 6, $razon2_emp, 0, 0, 'C', false);
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 65, 6, $giro_emp, 0, 0, 'C', false);
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 65, 6, $giro2_emp, 0, 0, 'C', false);
				$pdf->Ln(3);
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$casamatriz_termica=param( 'casamatriz_termica', 'valor' );	
				$pdf->Cell( 65, 6, $casamatriz_termica.$direc_emp.', '.$comuna_emp, 0, 0, 'C', false);
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 65, 6, 'TELÉFONO :'.$fonos_emp, 0, 0, 'C', false);
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 65, 6, $web_emp, 0, 0, 'C', false);

				$codcliente=$lafila["codcliente"];
				$coddireccion=$lafila["coddir"];
				$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
				$rs_dir=mysql_query($sel_direccion);		
				if ( mysql_num_rows($rs_dir) > 0 ) {		
					$direccion=mysql_result($rs_dir,0,"direccion");
					$direccion=strtoupper( substr( $direccion, 0, 69 ) ) ;
					$provincia=mysql_result($rs_dir,0,"dircodprovincia");
					$provincia=strtoupper( substr( $provincia, 0, 19 ) ) ;
					$dircodpostal=mysql_result($rs_dir,0,"dircodpostal");
					$dirlocalidad=mysql_result($rs_dir,0,"dirlocalidad");
					$dirlocalidad=strtoupper( substr( $dirlocalidad, 0, 16 ) ) ;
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
				
				//===========================================
				//      IMPRIME FECHA
				//===========================================	
				$pdf->Ln(4);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 75, 8, utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($ciudad_emp) ) ).', '.$dia1.' de '.$mes1.' de '.$ano1, 0, 0, 'L', false);
				
				//===========================================
				//      IMPRIME NOMBRE DEL CLIENTE
				//===========================================	
				/*
				$pdf->Ln(5);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 15, 8, 'Señor(es)', 0, 0, 'L', false);
				//$pdf->Cell( 60, 8, ': '.utf8_decode(strtoupper($lafila["nombre"])), 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($lafila["nombre"]) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME DIRECCION
				//===========================================	
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 15, 8, 'Dirección', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($direccion) ) ), 0, 0, 'L', false);
				
				//======================================
				//   	IMPRIME GIRO CLIENTE
				//======================================	
				$pdf->Ln(3);
				$girocliente=$lafila["girocliente"];	
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 15, 8, 'Giro', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper( substr($girocliente,0,55)) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME TELEFONO
				//===========================================	
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 15, 8, 'Teléfono', 0, 0, 'L', false);
				$pdf->Cell( 30, 8, ': '.$dirtelefono, 0, 0, 'L', false);

				//===========================================
				//      IMPRIME RUT
				//===========================================	
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 15, 8, 'RUT', 0, 0, 'L', false);
				$pdf->Cell( 30, 8, ': '.$lafila["nif"], 0, 0, 'L', false);

				//===========================================
				//      IMPRIME COMUNA
				//===========================================	
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 15, 8, 'Comuna', 0, 0, 'L', false);
				$pdf->Cell( 40, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($dirlocalidad) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME CIUDAD
				//===========================================	
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 15, 8, "Ciudad", 0, 0, 'L', false);
				$pdf->Cell( 40, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($provincia) ) ), 0, 0, 'L', false);
				
				//===========================================
				//      IMPRIME FORMA DE PAGO
				//===========================================	
				$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
				$consulta="select * from formapago where codformapago='$codfpago'";
				$query2=mysql_query($consulta);
				$row2=mysql_fetch_array($query2);
				if ( $fpagoi_y>0 ) { 
					$pdf->Ln(3);
					$pdf->Cell( $columna_x_emisor );
					$pdf->Cell( 40, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($row2["nombrefp"]) ) ), 0, 0, 'L', false);
				}
				
				//===========================================
				//      IMPRIME VENDEDOR
				//===========================================
				//$linea=$ancho_lin*$vendedor_y; 
				//$columna=$ancho_car*$vendedor_x;
				//if ( $linea>0 ) { $pdf->Text( $columna, $linea, $nombrevendedor );}	
				*/
				
				//====================================================
				//           RECUPERA DETALLE DE LA FACTURA
				//====================================================
				$consulta2 = "Select * from factulinea where codfactura=".$lafila["codfactura"]." order by numlinea";
				$resultado2 = mysql_query($consulta2);
				
				$contador=0; $importe=0;
				$totpreciosconiva=0; $totsubtotal = 0; $totiva = 0; $totimpto_ben = 0;		
				$ivai=$lafila["iva"];
				$subtot_excento = 0;
				$subtot_noexcento = 0;				
		
				$pdf->SetLineWidth(0.1);
				
				//$pdf->SetFillColor(224, 224, 224);
				//$pdf->MultiCell($ancho_margen, $alto_linea, '', 0, 'L', false, 0, '', '', true );
				//$pdf->MultiCell($ancho_item, $alto_linea, 'N°', 1, 'L', true, 0, '', '', true );
				//$pdf->MultiCell($ancho_codigo, $alto_linea, 'Código', 1, 'L', true, 0, '', '', true );				
				//$pdf->MultiCell($ancho_descri, $alto_linea, 'Descripción', 1, 'L', true, 0, '', '', true );				
				//$pdf->MultiCell($ancho_cant, $alto_linea, 'Cantidad', 1, 'R', true, 0, '', '', true);				
				//$pdf->MultiCell($ancho_precio, $alto_linea, 'Precio', 1, 'R', true, 0, '', '', true);				
				//$pdf->MultiCell($ancho_dcto, $alto_linea, 'Dcto.', 1, 'R', true, 0, '', '', true);
				//$pdf->MultiCell($ancho_total, $alto_linea, 'Total', 1, 'R', true, 0, '', '', true);
				//$pdf->SetFillColor(255, 255, 255);

				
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

					$pdf->Ln(7);
					$pdf->Cell( $columna_x_emisor );
					$pdf->Cell( 75, 8, 'DOCUMENTOS DE REFERENCIA', 0, 0, 'L', false );
					$pdf->Ln(3);
					$pdf->Cell( $columna_x_emisor );
					$pdf->Cell( 75, 8, 'Tipo Documento : '.$nombre_dte, 0, 0, 'L', false );
					$pdf->Ln(3);
					$pdf->Cell( $columna_x_emisor );
					$pdf->Cell( 75, 8, 'Folio : '.$codguia.'   Fecha : '.$fecha_dte, 0, 0, 'L', false );
					$pdf->Ln(3);
					$pdf->Cell( $columna_x_emisor );
					$pdf->Cell( 75, 8, 'Razón referencia : Factura Guía de Despacho', 0, 0, 'L', false );
					
				}
			
				//===========================================
				//      ENCABEZADOS DE DETALLE
				//===========================================	
				$pdf->Ln(7);
				//$columna_detalle=1;
				$ancho_margen=5;
				$ancho_item=7;
				$ancho_codigo=19;
				$ancho_descri=68;
				$ancho_cant=9;
				$ancho_precio=15;
				$ancho_dcto=10;
				$ancho_total=15;
				$alto_linea=10;
				$pdf->SetFontSize(7);
				
//				$pdf->Cell( $ancho_descri, 4, 'DESCRIPCION', 0, 0, 'L', false);
//				$pdf->Ln(3);
				$pdf->Cell( $ancho_codigo, 4, 'CODIGO', 0, 0, 'L', false);
				$pdf->Cell( $ancho_cant, 4, 'CANT', 0, 0, 'C', false);
				$pdf->Cell( $ancho_precio, 4, 'PRECIO', 0, 0, 'R', false);
				$pdf->Cell( $ancho_dcto, 4, '', 0, 0, 'R', false);
				$pdf->Cell( $ancho_total, 4, 'TOTAL', 0, 0, 'R', false);
				$pdf->Ln(2);				

				//$pdf->SetFont('helvetica', '', $letra_factura_elec );				
				$cantidadi_y=97+$ancho_lin;
				$pdf->SetFontSize($letra_factura_elec);
				
				while ( $contador < mysql_num_rows($resultado2) )
				{
					$pdf->Ln(3.5);
					$linea = $cantidadi_y + ( $contador * $ancho_lin ); 
					
					$codarticulo=mysql_result($resultado2,$contador,"codigo");
					$codfamilia=mysql_result($resultado2,$contador,"codfamilia");		
					$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
					$rs_articulos=mysql_query($sel_articulos);
					
					if ( 0 < mysql_num_rows($rs_articulos) ) {
						$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
						$referencia = mysql_result($rs_articulos,0,"referencia");
						$imptobencina=mysql_result($rs_articulos,0,"impuesto");	
						$excento=mysql_result($rs_articulos,0,"excento");	
						$codembalaje=mysql_result($rs_articulos,0,"codembalaje");	
						
						$sel_codembalaje="SELECT * FROM embalajes WHERE codembalaje=$codembalaje ";
						$rs_codembalaje=mysql_query($sel_codembalaje);
						if ( 0 < mysql_num_rows($rs_codembalaje) ) {
							$nom_embalaje=mysql_result($rs_codembalaje,0,"nombre");	
						} else {
							$nom_embalaje='';	
						}
					} else {
						$acotado = "No existe producto";
						$referencia = "Codigo";
						$imptobencina = 0;	
					}
					
					$precio=mysql_result($resultado2,$contador,"pre_iva");
					$importe=mysql_result($resultado2,$contador,"importe_iva");

					if ( $excento==1 ) {
						$precio=mysql_result($resultado2,$contador,"pre_iva");	
						$importe=mysql_result($resultado2,$contador,"importe_iva");
						//$importe=$precio;
					}
					
					$refemayuscula=strtoupper($referencia);
					
					//===========================================
					//  IMPRIME ITEM
					//===========================================	
					//$pdf->SetY($linea);	
					//$pdf->MultiCell($ancho_margen, 5, '', 0, 'L', 1, 0, '', '', true);
					//$pdf->MultiCell($ancho_item, 5, $contador+1, 1, 'L', 1, 0, '', '', true);
				
					//===========================================
					//  IMPRIME DESCRIPCION
					//===========================================	
					if ( $refemayuscula<>'GLOSA' ) {
						$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper(substr($acotado,0,40)) ) );
						$pdf->Cell( $ancho_descri, 4, $descri, 0, 0, 'L', false);
						
					} else {	
						$acotado=mysql_result($resultado2,$contador,"glosa");
						$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper(substr($acotado,0,400)) ) );
						$pdf->Cell( $ancho_descri, 4, $descri, 0, 0, 'L', false);
					}
					$pdf->Ln(3);
					
					//===========================================
					//  IMPRIME REFERENCIA
					//===========================================		
					if ( $refemayuscula<>'GLOSA' AND $refemayuscula<>'glosa' ) {
						$pdf->Cell( $ancho_codigo, 4, substr($refemayuscula,0,2), 0, 0, 'L', false);
					} else {
						$pdf->Cell( $ancho_codigo, 4, '', 0, 0, 'L', false);
					}
					
					//===========================================
					//  IMPRIME CANTIDAD
					//===========================================	
					$numero_decimales=param( 'NUMERO_DECIMALES_PDF', 'valor' );	
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
						$cant_item=mysql_result($resultado2,$contador,"cantidad");
						$decimales_cant = explode( ".", $cant_item );
						if ( $decimales_cant[1] > 0 ) { $pdf->Cell( $ancho_cant-5, 4, number_format($cant_item,$numero_decimales,",","."), 0, 0, 'R', false); }
						else                          { $pdf->Cell( $ancho_cant-5, 4, number_format($cant_item,0,",","."), 0, 0, 'R', false); }
						$pdf->Cell( 5, 4, $nom_embalaje, 0, 0, 'R', false);
					} else {
						$pdf->Cell( $ancho_cant, 4, '', 0, 0, 'R', false);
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
					
						$decimales_cant = explode( ".", $precio );
						if ( $decimales_cant[1] > 0 ) { $pdf->Cell( $ancho_precio, 4, number_format($precio,2,",","."), 0, 0, 'R', false); }
						else                          { $pdf->Cell( $ancho_precio, 4, number_format($precio,0,",","."), 0, 0, 'R', false); }
						
					} else {
						$pdf->Cell( $ancho_precio, 4, '', 0, 0, 'R', false);
					}
					
					//===========================================
					//  IMPRIME DESCUENTO
					//===========================================		
					if ( mysql_result($resultado2,$contador,"dcto")==0 ) {
						$pdf->Cell( $ancho_dcto, 4, '', 0, 0, 'R', false);
					} else { 
						$pdf->Cell( $ancho_dcto, 4, mysql_result($resultado2,$contador,"dcto") . ' %', 0, 0, 'R', false);
					}
					
					//===========================================
					//  IMPRIME TOTAL
					//===========================================	
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
						$pdf->Cell( $ancho_total, 4, number_format($importe,0,",","."), 0, 0, 'R', false);
					} else {	
						$pdf->Cell( $ancho_total, 4, '', 0, 0, 'R', false);
					}
					
					if ( $excento==1 ) {
						$subtot_excento = $subtot_excento + $importe;				// Acumula el valor total sin IVA de productos excentos	
					} else {
						$subtot_noexcento = $subtot_noexcento + $importe;			// Acumula el valor total sin IVA de productos NO excentos	
					}
					
					//$totpreciosconiva = $totpreciosconiva + $importe;
					//$totsubtotal = $totsubtotal + $subtot_prod; 
					//$totiva = $totiva + $baseiva_prod; 
					//$totimpto_ben = $totimpto_ben + $monto_impuesto_bencina; 

					$contador++;
					$total=$total+$importe;
				}
				
				$dcto=$lafila["descuentototal"];
				
	//==============================================================================	
				$subtot_noexcento_dcto = 0;
				$subtot_excento_dcto = 0;
		
				if ( $subtot_noexcento>0 ) {
					$subtot_noexcento_dcto = $subtot_noexcento - $dcto;
				}
				$totiva = $subtot_noexcento_dcto*($ivai/100);
				$totiva = number_format($totiva,0,"","");			

				if ( $subtot_excento>0 ) {
					$subtot_excento_dcto = $subtot_excento;
				}	
				
				$MontoNeto = $subtot_noexcento_dcto;	
				$MontoTotal = $subtot_noexcento_dcto+$totiva+$subtot_excento_dcto;	
				$ValorIVA = number_format($totiva,0,",",".");	
	//==============================================================================		
				//if ( $subtot_noexcento>0 ) {
				//	$Tipo_de_DTE = '33';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
				//} else {
				//	$Tipo_de_DTE = '34';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
				//}
				
				$ancho_tot=$ancho_codigo+$ancho_cant+$ancho_precio+$ancho_dcto;
				$ancho_totales=$ancho_total;
				/*
				//===========================================
				//            IMPRIME SUB TOTAL
				//===========================================
				if ( $dcto>0 ) {
					$pdf->Ln(8);
					$pdf->Cell( $ancho_tot, 4, 'Sub Total :', 0, 0, 'R', false);
					$pdf->Cell( $ancho_totales, 4, number_format($subtot_noexcento,0,",","."), 0, 0, 'R', false);
					$pdf->Ln(3);
				} else {
					$pdf->Ln(5);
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
					$pdf->Cell( $ancho_tot, 4, 'Descuento :', 0, 0, 'R', false);
					$pdf->Cell( $ancho_totales, 4, number_format($dcto,0,",","."), 0, 0, 'R', false);
					$pdf->Ln(3);

					$fila_timbre = $fila_timbre + 2;
					$alto_pagina = $alto_pagina + 2;
					$resta_pag=2;
				}	
				
				//===========================================
				//      		IMPRIME NETO
				//===========================================
				if ( $subtot_noexcento_dcto>0 ) {
					$pdf->Cell( $ancho_tot, 4, 'Monto Neto :', 0, 0, 'R', false);
					$pdf->Cell( $ancho_totales, 4, number_format($subtot_noexcento_dcto,0,",","."), 0, 0, 'R', false);
				}			
*/
				//===========================================
				//        IMPRIME MONTO EXCENTO SI > 0
				//===========================================
				if ( $subtot_excento>0 ) {
					$pdf->Ln(5);
					$pdf->Cell( $ancho_tot, 4, 'Monto Excento :', 0, 0, 'R', false);
					$pdf->Cell( $ancho_totales, 4, number_format($subtot_excento,0,",","."), 0, 0, 'R', false);
					$fila_timbre = $fila_timbre + 2;
					$alto_pagina = $alto_pagina + 2;
					$resta_pag=$resta_pag+2;
				}			
				/*
				//===========================================
				//      		IMPRIME IVA 
				//===========================================
				if ( $ivai>0 and $subtot_noexcento_dcto>0 ) {
					$pdf->Ln(3);
					$pdf->Cell( $ancho_tot, 4, 'IVA(19%) :', 0, 0, 'R', false);
					$pdf->Cell( $ancho_totales, 4, number_format($totiva,0,",","."), 0, 0, 'R', false);
				}
				*/
				//===========================================
				//              IMPRIME TOTAL 
				//===========================================
				$pdf->Ln(5);
				$pdf->Cell( $ancho_tot, 4, 'Monto Total :', 0, 0, 'R', false);
				$pdf->Cell( $ancho_totales, 4, number_format($total,0,",","."), 0, 0, 'R', false);
				$pdf->Ln(4);	
				
				//===========================================
				//              IMPRIME CEDENTE 
				//===========================================
				/*
				if ( $paginas==0 ) { 
					$pdf->SetLineWidth(0.2);
					$pdf->Ln(5);			
					$pdf->Cell( 1, 5, '', 0, 0, 'C', false);
					$pdf->Cell( 64, 42, '', 1, 0, 'C', false);
					$pdf->Ln(3);			
					$pdf->MultiCell( 1, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 15, 5, 'Nombre:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 47, 5, '', 'B', 'L', 1, 0, '', '', true);
					$pdf->Ln(6);
					$pdf->MultiCell( 1, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 15, 5, 'Rut:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 22, 5, '', 'B', 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 12, 5, 'Fecha:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 13, 5, '', 'B', 'L', 1, 0, '', '', true);
					$pdf->Ln(6);
					$pdf->MultiCell( 1, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 15, 5, 'Recinto:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 47, 5, '', 'B', 'L', 1, 0, '', '', true);
					$pdf->Ln(8);
					$pdf->MultiCell( 1, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 15, 5, 'Firma:', 0, 'L', 1, 0, '', '', true);
					$pdf->MultiCell( 45, 5, '', 0, 'L', 1, 0, '', '', true);
					$pdf->Ln(7);
					$pdf->SetFontSize(6);
					$pdf->MultiCell( 1, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 64, 5, 'El acuse de recibo que se declara en este acto, de acuerdo a lo dispuesto en la letra b) del Art. 4° y la letra c) del Art. 5° de la Ley 19.983, acredita que la entrega de mercaderia(s) o servicio(s) prestado(s) ha(n) sido recibido(s).', 0, 'J', 1, 0, '', '', true);
					$pdf->Ln(9);

					//======================================================
					//    LA SEGUNDA PAGINA SE DEFINE CON EL LARGO
					//    MENOR DADO QUE NO TIENE TIMBRE CEDENTE
					//    SE LE RESTA EL ALTO DEL TIMBRE CEDENTE
					//======================================================
					$alto_pagina = $alto_pagina - 50 + $resta_pag;
					//$fila_timbre = $fila_timbre + 50 + $resta_pag;
				} else {
					//$fila_timbre = $fila_timbre - 50 + $resta_pag;
				}	
				*/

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
				$dir_doc=$_SERVER['DOCUMENT_ROOT'];
				
				//$fp = fopen( 'C:\xampplite\htdocs\fm\xml_dte\boletas\DTE_'.$tipodte.'_'.$numero_folio.'_'.$fechapdf.'_TED.xml', "r" );
				$fp = fopen( $dir_doc.'/fm/xml_dte/boletas/DTE_'.$tipodte.'_'.$numero_folio.'_'.$fechapdf.'_TED.xml', "r" );
				//$paracodificar = fread($fp, filesize( 'C:\xampplite\htdocs\fm\xml_dte\boletas\DTE_'.$tipodte.'_'.$numero_folio.'_'.$fechapdf.'_TED.xml' ) );
				$paracodificar = fread($fp, filesize( $dir_doc.'/fm/xml_dte/boletas/DTE_'.$tipodte.'_'.$numero_folio.'_'.$fechapdf.'_TED.xml' ) );
				fclose($fp);
				
				$desa=param( 'AMBIENTE', 'valor' );	
				if ( $desa==1 ) {
					$NumResol=0;
					$FchResol=param( 'FECHARESCERTIFICACION', 'valor' );
				} else {		
					$NumResol=param( 'resolucion', 'valor' );			
					$FchResol=param( 'FECHARESOLUCION', 'valor' );
				}
				$columna_timbre = 2.5; 
				$pdf->Ln(4);
				
				//$pdf->write2DBarcode( $paracodificar, 'PDF417', $columna_timbre, $fila_timbre, 72, 35, $style, 'N', true );
				$pdf->write2DBarcode( $paracodificar, 'PDF417', $columna_timbre, $pdf->GetY(), 72, 35, $style, 'N', true );
				$pdf->SetFontSize(7);
				
				$pdf->Ln(1);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 65, 5, 'Timbre Electrónico SII', 0, 0, 'C' );
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 65, 5, 'Res. N° '.$NumResol.' del '.$FchResol, 0, 0, 'C' );
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor);
				$pdf->Cell( 65, 5, 'Verifique este documento en:', 0, 0, 'C' );
				$pdf->Ln(3);
				$pdf->Cell( 65, 5, 'www.facturemas.com/fmas', 0, 0, 'C' );
				$pdf->Ln(3);
				$pdf->Cell( $columna_x_emisor );
				$pdf->Ln(1);
				/*
				if ( $paginas==0 ) { 
					$pdf->Cell( 67, 5, 'CEDIBLE', 0, 0, 'R' );
					$pdf->Ln(3);
				}
				*/
				$paginas=$paginas+1;
				
				if ( $separa_paginas==1 ) { 
					$cedente='_cedente'; 
					$paginas=99;
				} else {
					$cedente='';
				}
			}	
			
			$archivo_boleta='DTE_'.$tipodte.'_'.$numero_folio.'_'.$fechapdf.$cedente.'.pdf';
			$sel_act="UPDATE sii_consulta_boletas SET nombre_archivo='$archivo_boleta' WHERE numboleta=$numero_folio and fecha='$fechapdf' ";
			$rs_act=mysql_query($sel_act);
			
			$ambiente=param( 'ambiente', 'valor' );
			if ( $ambiente==3 ) {
				$pdf->SetFont('helvetica', 'N', 35);		
				$pdf->SetTextColor(255, 0, 0);
				$pdf->SetY( 130 );
				$pdf->SetX( 13 );
				$pdf->StartTransform();
				$pdf->Rotate(+70);
				$pdf->Cell(0,0,' PRUEBA IMPRESA ',0,1,'L',0,'');
				$pdf->StopTransform();
				$pdf->SetFont('helvetica', 'B', 10);		
				$pdf->SetTextColor(0, 0, 0);
			}			
			
			//$pdf->Output( 'C:\xampplite\htdocs\fm\xml_dte\boletas\DTE_'.$tipodte.'_'.$numero_folio.'_'.$fechapdf.$cedente.'.pdf', 'F' );
			$pdf->Output( $dir_doc.'/fm/xml_dte/boletas/DTE_'.$tipodte.'_'.$numero_folio.'_'.$fechapdf.$cedente.'.pdf', 'F' );
			
/*			
			
			//=======================================================
			//        REGISTRA LA BOLETA EN TABLA DE CONSULTA
			//     LA TABLA ESTA EN BD HOSTING WWW.FACTUREMAS.COM
			//=======================================================
			$Usuario="facturem_root";  
			$Password="mp5252";
			$Servidor="www.facturemas.com"; 
			$BaseDeDatos="facturem_boletas";
			$conexion_hosting=mysql_connect($Servidor,$Usuario,$Password);
			
			if ( $conexion_hosting==true ) {
				$descriptor=mysql_select_db($BaseDeDatos,$conexion_hosting);
				
				$rut_empre= $rut_emp.'-'.$dvrut_emp;
				
				$archivo_boleta='DTE_'.$tipodte.'_'.$numero_folio.'_'.$fechapdf.$cedente.'.pdf';
				$sel_act="UPDATE sii_consulta_boletas SET nombre_archivo='$archivo_boleta' WHERE rut='$rut_empre' and numboleta=$numero_folio and fecha='$fechapdf' ";
				$rs_act=mysql_query($sel_act,$conexion_hosting);
				mysql_close($conexion_hosting);
			
				//=======================================================
				//   ENVIA ARCHIVO BOLETA PDF A FTP WWW.FACTUREMAS.COM
				//=======================================================
				//enviar_archivo( 'www.facturemas.com', 'boletas@facturemas.com', 'mp5252', $dir_doc.'/fm/xml_dte/boletas//', '', $archivo_boleta, $archivo_boleta );
			}
*/
			
		}	
	}	
	
?>