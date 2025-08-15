<?php

	function genera_dte_pdf( $numero_folio, $ambiente_ejecucion ) {

		include('tcpdf.php');
		include(dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");

		function implota($fecha) // bd2local
		{
			if (($fecha == "") || ($fecha == "0000-00-00"))
				return "";
			$vector_fecha = explode("-",$fecha);
			$aux = $vector_fecha[2];
			$vector_fecha[2] = $vector_fecha[0];
			$vector_fecha[0] = $aux;
			return implode("/",$vector_fecha);
		}
		
		function mes($mes) 
		{
			if ($mes == "01") return "Enero";
			if ($mes == "02") return "Febrero";
			if ($mes == "03") return "Marzo";
			if ($mes == "04") return "Abril";
			if ($mes == "05") return "Mayo";
			if ($mes == "06") return "Junio";
			if ($mes == "07") return "Julio";
			if ($mes == "08") return "Agosto";
			if ($mes == "09") return "Septiembre";
			if ($mes == "10") return "Octubre";
			if ($mes == "11") return "Noviembre";
			if ($mes == "12") return "Diciembre";
		};	

		class MYPDF extends TCPDF {
			// Función para agregar texto en diagonal y centrado
			public function addDiagonalStamp( $text, $xx, $yy ) {
				$this->SetFont('Helvetica', 'B', 48 ); // Fuente grande y en negrita
				$this->SetTextColor(255, 0, 0); // Color rojo
				$this->SetAlpha(0.2); // Transparencia
		
				// Obtener dimensiones de la página
				$pageWidth = $this->getPageWidth();
				$pageHeight = $this->getPageHeight();
		
				// Posicionar el texto en el centro
				$x = ( $pageWidth / 2 ) + $xx;
				$y = ( $pageHeight / 2 ) + $yy;

				// Aplicar rotación
				$this->StartTransform();
				$this->Rotate(45, $x, $y); // Rotación de 45 grados
				$this->SetXY($x - 50, $y); // Ajustar la posición del texto
				$this->Cell(0, 10, $text, 0, 0, 'C'); // Escribir el texto centrado
				$this->StopTransform();
		
				$this->SetAlpha(1); // Restaurar opacidad normal
			}
		}

		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$rutempresa = $_SESSION['datos_sesion']['rut_emisor'];
		$locempresa = $_SESSION['datos_sesion']['loc_emp'];	
		$directorio_pfx = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/pfx/"; 
		$directorio_52  = dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/$rutempresa/52/"; 
		
		if (strpos($_SERVER['DOCUMENT_ROOT'], 'public_html') !== false) {
			$directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: /home/usuario/public_html
		} else {
			$directorio_base = $_SERVER['DOCUMENT_ROOT']; // Ej: C:\xampp\htdocs
		}
		$directorio_ws = $directorio_base . "/dte/";

		$rut_cli = preg_replace('/[.\-]/', '', $rutempresa);
		$rut_cli = substr($rut_cli, 0, -1);
		
		if ( $locempresa>1 ) { $tab_articulos = 'articulos_'.$rut_cli.'_'.$locempresa; } else { $tab_articulos = 'articulos_'.$rut_cli; }

		$mysqli = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);
		if ($mysqli->connect_error) {
			die("Error de conexión: " . $mysqli->connect_error);
		}

		$direccionempresa=$direccion;

		$ancho_lin=4; $ancho_car=4;	$lcampo_numero=11; 
	
		//======================================
		//   	SE BUSCA LA GUIA
		//======================================
		$codfactura=$numero_folio;

		$consulta = "
			SELECT * 
			FROM guias_$rut_cli as g, clientes_$rut_cli as c 
			WHERE 
				g.numdocimpreso = $codfactura AND 
				g.codcliente = c.codcliente
		";
		if ($resultado = $mysqli->query($consulta)) {
			$lafila = $resultado->fetch_assoc();
			$tipodte = $lafila["tipodte"];
		} else {
			die("Error en la consulta: " . $mysqli->error);
		}

		if ( $resultado && $resultado->num_rows > 0 ) {
		
			//======================================
			//   	SE BUSCA VENDEDOR
			//======================================	
			$codvendedor=$lafila["codvendedor"];
			if ($codvendedor != 0) {
				$query_vendedor = "SELECT nombre FROM vendedores WHERE codvendedor = " . (int)$codvendedor;
				$res_vendedor = $mysqli->query($query_vendedor);
				$nombrevendedor = ($res_vendedor && $res_vendedor->num_rows > 0) ? $res_vendedor->fetch_assoc()['nombre'] : "Sin vendedor";
			} else {
				$nombrevendedor = "Sin vendedor";
			}
			
			//======================================
			//   	SE GENERA NUMERO DE FACTURA
			//======================================
			$numerofactura=$lafila["numdocimpreso"];	
			$boleta=$lafila["boleta"];	
			$fecha = implota($lafila["fecha"]);
			$dia1=substr($fecha,0,2);
			$mes1=substr($fecha,3,2);
			$mes1=mes($mes1);
			$ano1=substr($fecha,6,4);	

			$letra_factura_elec = paramx( "$rutempresa", $locempresa, 'letra_factura_elec', 'valor');
			if ($letra_factura_elec == '') {
				$letra_factura_elec = 9;
			}

			$fechapdf = $lafila["fecha"];
			
	        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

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

	        $posicion_logo_x = paramx( "$rutempresa", $locempresa, 'posicion_logo_x', 'valor');
	        $posicion_logo_y = paramx( "$rutempresa", $locempresa, 'posicion_logo_y', 'valor');
	        $nombre_logo = paramx( "$rutempresa", $locempresa, 'nombre_logo', 'valor');
	        $link_logo = paramx( "$rutempresa", $locempresa, 'link_logo', 'valor');
	        $habilita_logo_factura = paramx( "$rutempresa", $locempresa, 'habilita_logo_factura', 'valor');
	        $columna_x_emisor = paramx( "$rutempresa", $locempresa, 'columna_x_datosfactura', 'valor');
	        $fila_y_emisor = paramx( "$rutempresa", $locempresa, 'fila_y_datosfactura', 'valor');

	        $tamano_letra_razons = paramx( "$rutempresa", $locempresa, 'tamano_letra_razons', 'valor');

			while ( $paginas<2 )  {
			
				$pdf->AddPage('P', 'LETTER');
				$pdf->SetFont('helvetica', 'B', 10);

				if ( $ambiente_ejecucion==1 ) {
					// Agregar el sello diagonal
					$pdf->addDiagonalStamp("GUIA NO VÁLIDA", -40, 20 );
					$pdf->addDiagonalStamp("PRUEBA", 0, 40 );
					$pdf->SetTextColor(0, 0, 0);
				}

				if ( $habilita_logo_factura==1 ) {
					//    Image(            $file, $x='', $y='', $w=0, $h=0, $type='',                  $link='', $align='', $resize=false, $dpi=300, $palign='', $ismask=false, $imgmask=false, $border=0, $fitbox=false, $hidden=false, $fitonpage=false )
					$pdf->Image('../img/'.$nombre_logo, $posicion_logo_x,       $posicion_logo_y,   0,   0,    'JPG', $link_logo,        '',          true,      150,         '',         false,          false,         0,         false,         false,            false );
				}

				$pdf->SetFillColor(255, 255, 255);
				$columna_x = 10; 
				$pdf->SetY( 10 );
				$pdf->Cell( 0, 260, '', 1, 0, 'C', false);

				$pdf->SetLineWidth(0.4);
				$pdf->SetFillColor(255, 255, 255);
				$pdf->SetY( 64 ); 
				$pdf->Cell( 5 );
				$pdf->Cell( 186, 28, '', 1, 0, 'C', false);
				$pdf->SetLineWidth(1);
				
				$razon_emp=paramx( "$rutempresa", $locempresa, 'RAZONS_PDF', 'valor' );			
				$razon2_emp=paramx( "$rutempresa", $locempresa, 'RAZONS_PDF2', 'valor' );			
				$giro_emp=paramx( "$rutempresa", $locempresa, 'GIROE_PDF', 'valor' );			
				$giro2_emp=paramx( "$rutempresa", $locempresa, 'GIROE_PDF2', 'valor' );				
				$direc_emp=paramx( "$rutempresa", $locempresa, 'DIRECCION', 'valor' );			
				$ciudad_emp=paramx( "$rutempresa", $locempresa, 'CIUDADORIGEN', 'valor' );			
				$comuna_emp=paramx( "$rutempresa", $locempresa, 'COMUNAORIGEN', 'valor' );			
				$fonos_emp=paramx( "$rutempresa", $locempresa, 'TELEFONOS', 'valor' );			
				$web_emp=paramx( "$rutempresa", $locempresa, 'WEB', 'valor' );			
				$rut_emp=paramx( "$rutempresa", $locempresa, 'RUT_PDF', 'valor' );			
				$dvrut_emp=paramx( "$rutempresa", $locempresa, 'DVRUT', 'valor' );			
				$nombresucsii_emp=paramx( "$rutempresa", $locempresa, 'NOMBRE_SUCSII', 'valor' );		
				
				$RUTdelEmisor=paramx( "$rutempresa", $locempresa, 'RUT', 'valor' )."-".paramx( "$rutempresa", $locempresa, 'DVRUT', 'valor' );
				$RznSocialEmisor=paramx( "$rutempresa", $locempresa, 'RAZONSOCIAL', 'valor' );
				$GiroEmisor=paramx( "$rutempresa", $locempresa, 'GIROEMISOR', 'valor' );
				$Acteconomica=paramx( "$rutempresa", $locempresa, 'ACTIVIDADECO', 'valor' );
				$CdgSIISucursal=paramx( "$rutempresa", $locempresa, 'SUCURSALSII', 'valor' );
				$DireccionOrigen=paramx( "$rutempresa", $locempresa, 'DIRECCION', 'valor' );
				$ComunaOrigen=paramx( "$rutempresa", $locempresa, 'COMUNAORIGEN', 'valor' );
				$CiudadOrigenDoc=paramx( "$rutempresa", $locempresa, 'CIUDADORIGEN', 'valor' );
				
				$nombre_cliente=$lafila["nombre"];
				$RUTReceptor=$lafila["nif"];
				$girocliente=$lafila["girocliente"];				
				
				//=========================================================
				//      SI TIPO DE TRASLADO ES UN TRASLADO INTERNO
				//=========================================================
				//  1: Operación constituye venta 
				//  2: Ventas por efectuar 
				//  3: Consignaciones 
				//  4: Entrega gratuita 
				//  5: Traslados internos 
				//  6: Otros traslados no venta 
				//  7: Guía de devolución 
				//  8: Traslado para exportación. (no venta) 
				//  9: Venta para exportación 
			
				$TiTraslado = $lafila["codtraslado"];					// Tipo de traslado de la guia despacho
				if ( $TiTraslado==5 ) { 
					$RUTReceptor=$RUTdelEmisor;
					$nombre_cliente=$RznSocialEmisor;
					$girocliente=$GiroEmisor;					
				}		
				
	            $pdf->SetFontSize($tamano_letra_razons);

				$pdf->SetY( $fila_y_emisor ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $razon_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 5 ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $razon2_emp, 0, 0, 'C', false);

	            $pdf->SetFontSize($letra_factura_elec);

				$pdf->SetY( $fila_y_emisor + 10 ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $giro_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 15 ); $pdf->Cell( $columna_x_emisor );
				$pdf->Cell( 60, 6, $giro2_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 20 ); $pdf->Cell( $columna_x_emisor );
				$casamatriz=paramx( "$rutempresa", $locempresa, 'casamatriz', 'valor' );	
				$pdf->Cell( 60, 6, $casamatriz.$direc_emp.', '.$comuna_emp, 0, 0, 'C', false);
				$pdf->SetY( $fila_y_emisor + 25 ); $pdf->Cell( $columna_x_emisor );
				// $pdf->Cell( 60, 6, 'TELÉFONO :'.$fonos_emp, 0, 0, 'C', false);
				$pdf->Cell( 60, 6, $fonos_emp, 0, 0, 'C', false);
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
				
				if ( $tipodte==52 ) {
					$pdf->SetY( 18 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'R.U.T.: '.$rut_emp.'-'.$dvrut_emp, 0, 0, 'C', false);
					$pdf->SetY( 23 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, 'GUIA DE DESPACHO', 0, 0, 'C', false);
					$pdf->SetY( 28 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, '  ELECTRONICA', 0, 0, 'C', false);
					$pdf->SetY( 33 ); $pdf->Cell( $columna_x );
					$pdf->Cell( 60, 10, '     N° '.$numerofactura, 0, 0, 'C', false);
				} 	

				$pdf->SetY( 46 ); $pdf->Cell( $columna_x );
				$pdf->Cell( 60, 8, $nombresucsii_emp, 0, 0, 'C', false);
				$pdf->SetTextColor(0, 0, 0);
				$pdf->SetLineWidth(0.5);					
				$pdf->SetFont('helvetica', '', 10);			
				
				//===========================================
				//      IMPRIME CIUDAD
				//===========================================	
				$pdf->SetY( 52 ); $pdf->Cell( 119 );
				$pdf->Cell( 75, 8, utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($ciudad_emp) ) ).', '.$dia1.' de '.$mes1.' de '.$ano1, 0, 0, 'C', false);
				
				//===========================================
				//      IMPRIME RUT
				//===========================================	
				$pdf->SetY( 64 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'RUT', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.$lafila["nif"], 0, 0, 'L', false);

				//===========================================
				//      IMPRIME NOMBRE DEL CLIENTE
				//===========================================	
				$pdf->SetY( 68 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Señor(es)', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($lafila["nombre"]) ) ), 0, 0, 'L', false);

				//======================================
				//   	IMPRIME GIRO CLIENTE
				//======================================	
				$girocliente=$lafila["girocliente"];	
				$pdf->SetY( 72 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Giro', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper( mb_substr($girocliente,0,55,'UTF-8')) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME DIRECCION
				//===========================================	
				$codcliente=$lafila["codcliente"];
				$coddireccion=$lafila["coddir"];
				$sel_direccion = "SELECT * FROM direcciones_$rut_cli WHERE codcliente = ".(int)$codcliente." AND coddireccion = ".(int)$coddireccion;
				$rs_dir = $mysqli->query($sel_direccion);

				if ($rs_dir && $rs_dir->num_rows > 0) {
					$row = $rs_dir->fetch_assoc();
					$direccion = strtoupper(mb_substr($row['direccion'] ?? '', 0, 69, 'UTF-8'));
					$provincia = strtoupper(mb_substr($row['dircodprovincia'] ?? '', 0, 16, 'UTF-8'));
					$dircodpostal = $row['dircodpostal'] ?? '';
					$dirlocalidad = strtoupper(mb_substr($row['dirlocalidad'] ?? '', 0, 16, 'UTF-8'));
					$dirtelefono = $row['dirtelefono'] ?? '';
					$dirmovil = $row['dirmovil'] ?? '';
				} else {
					$direccion = $provincia = $dircodpostal = $dirlocalidad = $dirtelefono = $dirmovil = "SinDireccion";
				}
				$pdf->SetY( 76 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Dirección', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($direccion) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME TELEFONO
				//===========================================	
				$pdf->SetY( 84 ); $pdf->Cell( 135 );
				$pdf->Cell( 16, 8, 'Teléfono', 0, 0, 'L', false);
				$pdf->Cell( 30, 8, ': '.$dirtelefono, 0, 0, 'L', false);

				//===========================================
				//      IMPRIME COMUNA
				//===========================================	
				//$pdf->SetY( 74 ); $pdf->Cell( 133 );
				$pdf->SetY( 80 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Comuna', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($dirlocalidad) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME VENDEDOR
				//===========================================
				$pdf->SetY( 80 ); $pdf->Cell( 135 );
				$pdf->Cell( 16, 8, 'Vendedor', 0, 0, 'L', false);
				$pdf->Cell( 30, 8, ': '.$nombrevendedor, 0, 0, 'L', false);

				//===========================================
				//      IMPRIME CIUDAD
				//===========================================	
				$pdf->SetY( 84 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Ciudad', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($provincia) ) ), 0, 0, 'L', false);
				
/*				
				//===========================================
				//      IMPRIME NOMBRE DEL CLIENTE
				//===========================================	
				$pdf->SetY( 67 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Señor(es)', 0, 0, 'L', false);
				//$pdf->Cell( 60, 8, ': '.utf8_decode(strtoupper($nombre_cliente)), 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", $nombre_cliente ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME DIRECCION
				//===========================================	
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
				
				if ( $TiTraslado==5 ) { 
					$direccion=$DireccionOrigen;
					$dirtelefono=$fonos_emp;					
					$dirlocalidad=$ComunaOrigen;					
				}				
				
				//===========================================
				//      IMPRIME CIUDAD
				//===========================================	
				$pdf->SetY( 52 ); $pdf->Cell( 119 );
				$pdf->Cell( 75, 8, utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($ciudad_emp) ) ).', '.$dia1.' de '.$mes1.' de '.$ano1, 0, 0, 'C', false);

				$pdf->SetY( 74 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Dirección', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper($direccion) ) ), 0, 0, 'L', false);
				
				//======================================
				//   	IMPRIME GIRO CLIENTE
				//======================================	
				//$girocliente=$lafila["girocliente"];	
				$pdf->SetY( 81 ); $pdf->Cell( 8 );
				$pdf->Cell( 18, 8, 'Giro', 0, 0, 'L', false);
				$pdf->Cell( 60, 8, ': '.utf8_decode( iconv( "iso-8859-9", "utf-8", strtoupper( substr($girocliente,0,52)) ) ), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME TELEFONO
				//===========================================	
				$pdf->SetY( 82 ); $pdf->Cell( 146 );
				$pdf->Cell( 16, 8, 'Teléfono', 0, 0, 'L', false);
				//$pdf->Cell( 30, 8, ': '.$dirtelefono, 0, 0, 'L', false);
				$pdf->Cell( 30, 8, ': '.substr($dirtelefono,0,12), 0, 0, 'L', false);

				//===========================================
				//      IMPRIME RUT
				//===========================================	
				$pdf->SetY( 67 ); $pdf->Cell( 146 );
				$pdf->Cell( 16, 8, 'RUT', 0, 0, 'L', false);
				$pdf->Cell( 30, 8, ': '.$RUTReceptor, 0, 0, 'L', false);

				//===========================================
				//      IMPRIME COMUNA
				//===========================================	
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
				
*/				
				//====================================================
				//           BUSCA DETALLE DE LA GUIA
				//====================================================
				$consulta2 = "SELECT * FROM guias_linea_$rut_cli WHERE coddoc = ".(int)$lafila["coddoc"]." ORDER BY numlinea";
				$resultado2 = $mysqli->query($consulta2);
				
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
				
				while ( $contador < $resultado2->num_rows ) {

					$linea = $cantidadi_y + ( $contador * $ancho_lin ); 
			
					$fila = $resultado2->fetch_assoc();	
					$codarticulo=$fila['codigo'];
					$codfamilia=$fila['codfamilia'];
					$precio=$fila['precio'];
					$importe=$fila['importe'];

					$art = $mysqli->query("SELECT * FROM $tab_articulos WHERE codarticulo = ".(int)$codigo)->fetch_assoc();
					$acotado = $art ? substr($art['descripcion'], 0, 45) : "No existe producto";
					list($referencia, $imptobencina, $excento) = [$art['referencia'] ?? "Codigo", $art['impuesto'] ?? 0, $art['excento'] ?? 0];					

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
						$pdf->MultiCell($ancho_codigo, 5, substr($referencia,0,11), 1, 'L', 1, 0, '', '', true );				
					} else {
						$pdf->MultiCell($ancho_codigo, 5, '', 1, 'L', 1, 0, '', '', true );				
					}
					
					//===========================================
					//  IMPRIME DESCRIPCION
					//===========================================		
					if ( $refemayuscula<>'GLOSA' ) {
						$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", substr($acotado,0,40) ) );
						$pdf->MultiCell($ancho_descri, 5, $descri, 1, 'L', 1, 0, '', '', true );				
					} else {	
						$acotado=$fila['glosa'];  
						$descri = utf8_decode( iconv( "iso-8859-9", "utf-8", substr($acotado,0,40) ) );
						$pdf->MultiCell($ancho_descri, 5, $descri, 1, 'L', 1, 0, '', '', true );				
					}	
					
					//===========================================
					//  IMPRIME CANTIDAD
					//===========================================	
					if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
						$cant_item=$fila['cantidad'];	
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
						$precio=$art['precio_pvp'];	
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
					if ( $fila['dcto'] == 0 ) {
						$pdf->MultiCell($ancho_dcto, 5, '', 1, 'R', 1, 0, '', '', true); 
					} else { 
						$pdf->MultiCell($ancho_dcto, 5, $fila['dcto'] . ' %', 1, 'R', 1, 0, '', '', true); 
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
					
					//$totpreciosconiva = $totpreciosconiva + $importe;
					//$totsubtotal = $totsubtotal + $subtot_prod; 
					//$totiva = $totiva + $baseiva_prod; 
					//$totimpto_ben = $totimpto_ben + $monto_impuesto_bencina; 

					$contador++;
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
				$Tipo_de_DTE = '52';					// 33 Factura, 34 Factura exenta, 52 Guia de despacho, 61 Nota de credito   
				
				//===========================================
				//            IMPRIME TIPO DE TRASLADO
				//===========================================
				$pdf->Ln(8);
				$pdf->MultiCell( $ancho_margen, 5, '', 0, 'R', 1, 0, '', '', true );
				$pdf->MultiCell( 37, 5, 'Tipo de Traslado', 1, 'L', 1, 0, '', '', true );
				$pdf->MultiCell( $ancho_descri, 5, "$TiTraslado"." : ".nomtip_tras( $TiTraslado ), 1, 'L', 1, 0, '', '', true );
				
				//===========================================
				//            IMPRIME SUB TOTAL
				//===========================================
				if ( $dcto>0 ) {
					//$pdf->Ln(8);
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
				if ( $subtot_noexcento_dcto>0 ) {
					$pdf->MultiCell( 143, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 27, 5, 'Monto Neto', 1, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( $ancho_total, 5, number_format($subtot_noexcento_dcto,0,",","."), 1, 'R', 1, 0, '', '', true);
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
				if ( $ivai>0 and $subtot_noexcento_dcto>0 ) {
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
					$pdf->MultiCell( 150, 5, '', 0, 'R', 1, 0, '', '', true);
					$pdf->MultiCell( 95, 5, 'CEDIBLE CON SU FACTURA', 0, 'L', 1, 0, '', '', true);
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
				$fp = fopen( $directorio_52.'DTE_' . $Tipo_de_DTE . '_' . $numero_folio . '_' . $fechapdf . '_TED.xml', "r");
				$paracodificar = fread($fp, filesize( $directorio_52.'DTE_' . $Tipo_de_DTE . '_' . $numero_folio . '_' . $fechapdf . '_TED.xml'));
				fclose($fp);
				
				$desa=paramx( "$rutempresa", $locempresa, 'AMBIENTE', 'valor' );	
				if ( $desa==1 ) {
					$NumResol=0;
					$FchResol=paramx( "$rutempresa", $locempresa, 'FECHARESCERTIFICACION', 'valor' );
				} else {		
					$NumResol=paramx( "$rutempresa", $locempresa, 'resolucion', 'valor' );			
					$FchResol=paramx( "$rutempresa", $locempresa, 'FECHARESOLUCION', 'valor' );
				}

				$columnax = 38; $columnay = 259;
				$pdf->write2DBarcode( $paracodificar, 'PDF417', $columnax-24.5, 221, 95, 39, $style, 'N', true );
				$pdf->SetFontSize(7);
				$pdf->SetY( $columnay );	$pdf->Cell( $columnax );
				$pdf->Cell( 25, 5, '           Timbre Electrónico SII                 ', 0, 0, 'C' );
				$pdf->SetY( $columnay + 2.5);	$pdf->Cell( $columnax );
				$pdf->Cell( 25, 5, "Res. N° $NumResol del $FchResol - verifique documento: www.sii.cl", 0, 0, 'C' );
				$pdf->SetY( $columnay + 4.5);	$pdf->Cell( $columnax );
		
				$paginas=$paginas+1;
				
				if ( $separa_paginas==1 ) { 
					$cedente='_cedente'; 
					$paginas=99;
				} else {
					$cedente='';
				}		
				
			}
			$pdf->Output( $directorio_ws . $rut_cli . '_52_' . $numero_folio . '.pdf', 'F' );
			return( $directorio_ws . $rut_cli . '_52_' . $numero_folio . '.pdf' );
		}	
	}	
	
	function nomtip_tras( $cod_tip_tras ) {
		switch ($cod_tip_tras) {
			case 1: 
				$nom_tip_tras='Operación constituye venta'; break;
			case 2: 
				$nom_tip_tras='Ventas por efectuar'; break;
			case 3: 
				$nom_tip_tras='Consignaciones'; break;
			case 4: 
				$nom_tip_tras='Entrega gratuita'; break;
			case 5: 
				$nom_tip_tras='Traslados internos'; break;
			case 6: 
				$nom_tip_tras='Otros traslados no venta'; break;
			case 7: 
				$nom_tip_tras='Guía de devolución'; break;
			case 8: 
				$nom_tip_tras='Traslado para exportación. (no venta)'; break;
			case 9: 
				$nom_tip_tras='Venta para exportación'; break;
			default: 				
				$nom_tip_tras="$cod_tip_tras".': Tipo traslado no definido'; break;
		}
		return $nom_tip_tras;
	}
	
?>