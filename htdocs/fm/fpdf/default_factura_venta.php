<?php
	header('Content-Type: text/html; charset=UTF-8');
	
	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	include ("Numbers/Words.php");	
	include ("../funciones/trae_parametros.php");	

	$direccionempresa=$direccion;

	//===================================================
	//   	SE OBTIENEN LAS POSICIONES DE LOS CAMPOS  
	//===================================================	
	$busqueda =" SELECT * FROM dibuja_factura Where doc='Factura'";
	$rs_comprobar=mysql_query($busqueda);

	$contador=0;
	$ancho_lin=4; $ancho_car=4;	$lcampo_numero=11; 
	
	//  AJUSTE DE LINEA
	//$offset_y=20; $offset_x=50;
	$offset_y=-12; $offset_x=-2;

	while ( mysql_num_rows($rs_comprobar) > $contador ) {

		$campo = mysql_result($rs_comprobar,$contador,"campo");			
		
		if ( $campo=='facturai' ) { 
			$facturai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;	
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$facturai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;
			} else {
				$facturai_y = 0;
			}
		}		
		if ( $campo=='sresi' ) { 
			$sresi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$sresi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$sresi_y = 0;
			}
		}
		if ( $campo=='direccioni' ) { 
			$direccioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$direccioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$direccioni_y = 0;
			}
		}
		if ( $campo=='giroi' ) { 
			$giroi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$giroi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$giroi_y = 0;
			}
		}
		if ( $campo=='diai' ) { 
			$diai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$diai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$diai_y = 0;
			}
		}
		if ( $campo=='mesi' ) { 
			$mesi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mesi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mesi_y = 0;
			}
		}
		if ( $campo=='anoi' ) { 
			$anoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$anoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$anoi_y = 0;
			}
		}		
		if ( $campo=='aruti' ) { 
			$aruti_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$aruti_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$aruti_y = 0;
			}
		}	
		if ( $campo=='comunai' ) { 
			$comunai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$comunai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$comunai_y = 0;
			}
		}
		if ( $campo=='fonoi' ) { 
			$fonoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$fonoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$fonoi_y = 0;
			}
		}		
		if ( $campo=='fpagoi' ) { 
			$fpagoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$fpagoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$fpagoi_y = 0;
			}
		}		
		if ( $campo=='ciudadi' ) { 
			$ciudadi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$ciudadi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$ciudadi_y = 0;
			}
		}		
		if ( $campo=='cantidadi' ) { 
			$cantidadi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$cantidadi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$cantidadi_y = 0;
			}
		}
		if ( $campo=='codigoi' ) { 
			$codigoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$codigoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$codigoi_y = 0;
			}
		}
		if ( $campo=='descripcioni' ) { 
			$descripcioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$descripcioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$descripcioni_y = 0;
			}
		}
		if ( $campo=='precioi' ) { 
			$precioi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$precioi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$precioi_y = 0;
			}
		}
		if ( $campo=='dctoi' ) { 
			$dctoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$dctoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$dctoi_y = 0;
			}
		}
		if ( $campo=='totali' ) { 
			$totali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$totali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$totali_y = 0;
			}
		}
		if ( $campo=='totalsinivai' ) { 
			$totalsinivai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$totalsinivai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$totalsinivai_y = 0;
			}
		}
		if ( $campo=='descuentototali' ) { 
			$descuentototali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$descuentototali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$descuentototali_y = 0;
			}
		}
		if ( $campo=='valornetoi' ) { 
			$valornetoi_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$valornetoi_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$valornetoi_y = 0;
			}
		}
		if ( $campo=='dirempresai' ) { 
			$dirempresai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$dirempresai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$dirempresai_y = 0;
			}
		}
		if ( $campo=='diarecepcioni' ) { 
			$diarecepcioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$diarecepcioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$diarecepcioni_y = 0;
			}
		}
		if ( $campo=='mesrecepcioni' ) { 
			$mesrecepcioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mesrecepcioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mesrecepcioni_y = 0;
			}
		}
		if ( $campo=='anorecepcioni' ) { 
			$anorecepcioni_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$anorecepcioni_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$anorecepcioni_y = 0;
			}
		}
		if ( $campo=='etiquetaivai' ) { 
			$etiquetaivai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$etiquetaivai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$etiquetaivai_y = 0;
			}
		}
		if ( $campo=='valorivai' ) { 
			$valorivai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$valorivai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$valorivai_y = 0;
			}
		}
		if ( $campo=='imponiblei' ) { 
			$imponiblei_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$imponiblei_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$imponiblei_y = 0;
			}
		}
		if ( $campo=='totalfacturai' ) { 
			$totalfacturai_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$totalfacturai_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$totalfacturai_y = 0;
			}
		}
		if ( $campo=='mpalabras1i' ) { 
			$mpalabras1i_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mpalabras1i_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mpalabras1i_y = 0;
			}
		}
		if ( $campo=='mpalabras2i' ) { 
			$mpalabras2i_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mpalabras2i_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mpalabras2i_y = 0;
			}
		}
		if ( $campo=='montodctotali' ) { 
			$montodctotali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$montodctotali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$montodctotali_y = 0;
			}
		}		
		if ( $campo=='tamano_pagina' ) { 
			$ancho_pagina =  mysql_result($rs_comprobar,$contador,"x") / 4.074 ;			
			$alto_pagina =  mysql_result($rs_comprobar,$contador,"y") / 4.074 ;			
		}
		
		if ( $campo=='dia_finali' ) { 
			$dia_finali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$dia_finali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$dia_finali_y = 0;
			}
		}			
		if ( $campo=='mes_finali' ) { 
			$mes_finali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$mes_finali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$mes_finali_y = 0;
			}
		}			
		if ( $campo=='ano_finali' ) { 
			$ano_finali_x = ( mysql_result($rs_comprobar,$contador,"x")-$offset_x)/$ancho_car;			
			if ( mysql_result($rs_comprobar,$contador,"estado")== 'on' ) {	
				$ano_finali_y = ( mysql_result($rs_comprobar,$contador,"y")-$offset_y)/$ancho_lin;			
			} else {
				$ano_finali_y = 0;
			}
		}			

		$contador=$contador+1;
	}	
	
	//======================================
	//   	SE BUSCA LA FACTURA
	//======================================
	$codfactura=$_GET["codfactura"];
	
	if ( $codfactura < 0 ) {
		// SACA LA PRIMERA FACTURA QUE ENCUENTRE PARA LA DEMO
		//=============================================================
		$consulta = "Select * from facturas, clientes where facturas.codcliente=clientes.codcliente and facturas.borrado=0 ORDER by facturas.codfactura DESC";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
		$codfactura=$lafila["codfactura"];		
	} else {
		$consulta = "Select * from facturas, clientes where facturas.codfactura='$codfactura' and facturas.codcliente=clientes.codcliente";
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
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
		
		if ( $numerofactura==0 and $numera=="SI" and $boleta==0 ) {
		
			$fechanum=date("Y-m-d");	
			$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('', '$fechanum', '$codfactura' )";					
			$rs_numfac=mysql_query($query_numfac);
			$numerofactura=mysql_insert_id();	

			//$sel_renum="UPDATE facturas SET numfacturaimpresa='$numerofactura', estado=4 WHERE codfactura='$codfactura'";
			$sel_renum="UPDATE facturas SET numfacturaimpresa='$numerofactura' WHERE codfactura='$codfactura'";
			$rs_renum=mysql_query($sel_renum);
			
			if ( $setnumfac==1 ) {
				$setnumfac=0;
				$sel_renum="UPDATE facturas SET numfacturaimpresa='$numeracionfactura' WHERE codfactura='$codfactura'";
				$rs_renum=mysql_query($sel_renum);

				$sel_renum="TRUNCATE numerofacturas";
				$rs_renum=mysql_query($sel_renum);

				$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('$numeracionfactura', '$fechanum', '$codfactura' )";					
				$rs_numfac=mysql_query($query_numfac);			
				
				$sel_renum="UPDATE parametros SET setnumfac=0 WHERE indice=1";
				$rs_renum=mysql_query($sel_renum);
				$numerofactura=$numeracionfactura;
			}
			
		}
		
		$fecha = implota($lafila["fecha"]);
		$dia1=substr($fecha,0,2);
		$mes1=substr($fecha,3,2);
		$mes1=mes($mes1);
		$ano1=substr($fecha,6,4);	

		$salto=5;	
		$anchocaracter=2;	
		
		// 110 caracteres de ancho
		//$pdf->Text( 0, 4, '01234567890123456789012345678901234567890123456789012345678901234567890123456789012345678901234567890123456789' ); 	
		//$pdf->Text( 2, 8, '01234567890123456789012345678901234567890123456789012345678901234567890123456789012345678901234567890123456789' ); 	
		//$pdf->Text( 4, 12, '01234567890123456789012345678901234567890123456789012345678901234567890123456789012345678901234567890123456789' ); 	

		// 10 px = 0.85 mm
		//======================================
		//   	SE CONFIGURA LA PAGINA 
		//======================================
		$tamanoletra=param( 'letrafactura', 'valor' );
		if ( $tamanoletra=='' ) {
			$tamanoletra=9;			
		}		
		
		//$pdf=new PDF('P', 'mm', array(216,286));	
		$pdf=new PDF('P', 'mm', array($ancho_pagina,$alto_pagina));	
		$pdf->Open();
		$pdf->AddPage('P', 'mm', array($ancho_pagina,$alto_pagina));
		$pdf->SetLeftMargin(0);
		$pdf->SetRightMargin(0);
		$pdf->SetAutoPageBreak(false,0);
		$pdf->SetFillColor(255,255,255);
		$pdf->SetTextColor(18,18,239);
		$pdf->SetDrawColor(0,0,0);
		$pdf->SetLineWidth(.2);
		$pdf->SetFont( 'Arial', '', $tamanoletra );		
		
		//==========================================================
		//   	SE ABGREGA FONDO SI PARAMETRO ESTA HABILITADO
		//==========================================================
		$imagenfactura=param( 'imagenfactura', 'estado' );
		if ( $imagenfactura==1 ) {
			$imagenfacturafoto=param( 'imagenfactura', 'valor' );
			$anchoimagenfactura=param( 'anchoimagenfactura', 'valor' );
			$altoimagenfactura=param( 'altoimagenfactura', 'valor' );
			$pdf->Image($imagenfacturafoto,0,0,$anchoimagenfactura,$altoimagenfactura);
		}
		
		//===========================================
		//      IMPRIME NUMERO DE FACTURA
		//===========================================	
		if ( $facturai_y>0 ) { $pdf->Text( $facturai_x, $facturai_y, $numerofactura ); }	
		
		//===========================================
		//      IMPRIME FECHA DE FACTURA
		//===========================================	
		if ( $diai_y>0 ) { $pdf->Text( $diai_x, $diai_y, $dia1 );} 	
		if ( $mesi_y>0 ) { $pdf->Text( $mesi_x, $mesi_y, $mes1 );} 	
		if ( $anoi_y>0 ) { $pdf->Text( $anoi_x, $anoi_y, $ano1 );} 	
		
		//===========================================
		//      IMPRIME NOMBRE DEL CLIENTE
		//===========================================	
		if ( $sresi_y>0 ) { $pdf->Text( $sresi_x, $sresi_y, utf8_decode(strtoupper($lafila["nombre"])) ); }		
		
		//===========================================
		//      IMPRIME DIRECCION
		//===========================================	
		$codcliente=$lafila["codcliente"];
		$coddireccion=$lafila["coddir"];

		$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
		$rs_dir=mysql_query($sel_direccion);		
		if ( mysql_num_rows($rs_dir) > 0 ) {		
			$direccion=mysql_result($rs_dir,0,"direccion");
			$provincia=mysql_result($rs_dir,0,"dircodprovincia");
			$dircodpostal=mysql_result($rs_dir,0,"dircodpostal");
			$dirlocalidad=mysql_result($rs_dir,0,"dirlocalidad");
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
		if ( $direccioni_y>0 ) { $pdf->Text( $direccioni_x, $direccioni_y, utf8_decode(strtoupper($direccion)) ); }

		//===========================================
		//      IMPRIME COMUNA
		//===========================================	
		if ( $comunai_y>0 ) { $pdf->Text( $comunai_x, $comunai_y, utf8_decode(strtoupper($dirlocalidad)) ); }

		//===========================================
		//      IMPRIME CIUDAD
		//===========================================	
		if ( $ciudadi_y>0 ) { $pdf->Text( $ciudadi_x, $ciudadi_y, utf8_decode(strtoupper($provincia)) ); }

		//===========================================
		//      IMPRIME TELEFONO
		//===========================================	
		if ( $fonoi_y>0 ) { $pdf->Text( $fonoi_x, $fonoi_y, strtoupper($dirtelefono) ); }

		//======================================
		//   	IMPRIME GIRO CLIENTE
		//======================================	
		$girocliente=$lafila["girocliente"];	
		if ( $giroi_y>0 ) { $pdf->Text( $giroi_x, $giroi_y, utf8_decode(strtoupper($girocliente)) ); }
		
		//===========================================
		//      IMPRIME RUT
		//===========================================	
		if ( $aruti_y>0 ) { $pdf->Text( $aruti_x, $aruti_y, $lafila["nif"] ); }
		
		//===========================================
		//      IMPRIME FORMA DE PAGO
		//===========================================	
		$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
		$consulta="select * from formapago where codformapago='$codfpago'";
		$query2=mysql_query($consulta);
		$row2=mysql_fetch_array($query2);
		
		if ( $fpagoi_y>0 ) { $pdf->Text( $fpagoi_x, $fpagoi_y, strtoupper($row2["nombrefp"]) ); }
		
		//===========================================
		//      IMPRIME VENDEDOR
		//===========================================
		$linea=$ancho_lin*$vendedor_y; 
		$columna=$ancho_car*$vendedor_x;
		//if ( $linea>0 ) { $pdf->Text( $columna, $linea, $nombrevendedor );}	
		
		//===========================================
		//      IMPRIME DESCUENTO
		//===========================================
		//$pdf->SetY($salto*(12+$cabecera));
		//$pdf->Cell($anchocaracter*79,4,"",0,0,'L',0);
		//$pdf->Cell(50,4,"Dcto %",0,0,'L',0);		
		
		//===========================================
		//   IMPRIME 56 LINEAS EN PAGINA TAMAÑO CARTA
		//===========================================
		$cantidaddigitos=param( 'comprimefactura', 'valor' );
		$comprimefactura=param( 'comprimefactura', 'estado' );
		if ( $comprimefactura==1 ) {		
			$consulta2 = " SELECT fl.codigo, fl.codfamilia, fl.precio, sum(fl.importe) as importe, sum(fl.cantidad) as cantidad, fl.glosa, fl.dcto, substr(ar.referencia,1,$cantidaddigitos) as ref";
			$consulta2.= " FROM factulinea fl";
			$consulta2.= " LEFT JOIN articulos ar on fl.codigo=ar.codarticulo";
			$consulta2.= " WHERE fl.codfactura=$codfactura";
			$consulta2.= " GROUP BY ref";
			$consulta2.= " ORDER BY fl.numlinea";
		} else {	
			$consulta2 = "Select * from factulinea where codfactura=$codfactura order by numlinea";
		}
		$resultado2 = mysql_query($consulta2);
		
		$contador=0; $importe=0;
		$totpreciosconiva=0; $totsubtotal = 0; $totiva = 0; $totimpto_ben = 0;		
		$ivai=$lafila["iva"];
		
		while ( $contador < mysql_num_rows($resultado2) )
		{
			$linea = $cantidadi_y + ( $contador * $ancho_lin ); 
			
			$codarticulo=mysql_result($resultado2,$contador,"codigo");
			$codfamilia=mysql_result($resultado2,$contador,"codfamilia");		
			$sel_articulos="SELECT * FROM articulos WHERE codarticulo=$codarticulo ";
			$rs_articulos=mysql_query($sel_articulos);
			
			if ( 0 < mysql_num_rows($rs_articulos) ) {
				$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
				$referencia = mysql_result($rs_articulos,0,"referencia");
				$imptobencina=mysql_result($rs_articulos,0,"impuesto");	
			} else {
				$acotado = "No existe producto";
				$referencia = "Codigo";
				$imptobencina = 0;	
			}
			
			$precio=mysql_result($resultado2,$contador,"precio");	
			$importe=mysql_result($resultado2,$contador,"importe");

			$refemayuscula=strtoupper($referencia);
			
			//===========================================
			//  IMPRIME CANTIDAD
			//===========================================	
			if ( $refemayuscula<>'GLOSA' or ( $refemayuscula=='GLOSA' AND $precio>0 ) ) {			
				if ( $cantidadi_y>0 ) { $pdf->Text( $cantidadi_x, $linea, mysql_result($resultado2,$contador,"cantidad") ); }
			}
			
			//===========================================
			//  IMPRIME REFERENCIA
			//===========================================		
			if ( $refemayuscula<>'GLOSA' ) {
				if ( $codigoi_y>0 ) { $pdf->Text( $codigoi_x, $linea, $refemayuscula ); }
			}
				
			//===========================================
			//  IMPRIME DESCRIPCION
			//===========================================		
			if ( $refemayuscula<>'GLOSA' ) {
				if ( $descripcioni_y>0 ) { $pdf->Text( $descripcioni_x, $linea, utf8_decode(strtoupper($acotado)) ); }
			} else {	
				$acotado=mysql_result($resultado2,$contador,"glosa");
				if ( $descripcioni_y>0 ) { $pdf->Text( $descripcioni_x, $linea, utf8_decode(strtoupper($acotado)) ); }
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
			//$largo=strlen($precio); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $precio=' '.$precio; }
			//if ( $precioi_y>0 and $precio>0 ) { $pdf->Text( $precioi_x, $linea, number_format($precio,0,",",".") ); }

			$pdf->SetY($linea-$ancho_lin);	
			if ( $precioi_y>0 and $precio>0 ) {
				$pdf->Cell($precioi_x-20);
				$pdf->Cell( 25, 5, number_format($precio,0,",","."),0,0,'R',1);
			}	
			
			//===========================================
			//  IMPRIME DESCUENTO
			//===========================================		
			if (mysql_result($resultado2,$contador,"dcto")==0) {
				if ( $dctoi_y>0 ) { $pdf->Text( $dctoi_x, $linea, "" ); }
			} else { 
				if ( $dctoi_y>0 ) { $pdf->Text( $dctoi_x, $linea, mysql_result($resultado2,$contador,"dcto") . " %" ); }
			}
			
			//===========================================
			//  IMPRIME TOTAL
			//===========================================		
			//$importesiniva=($importe*1)/(1+($ivai/100));			
			$pdf->SetY($linea-$ancho_lin);	
			//if ( $totali_y>0 and $importe>0 ) { $pdf->Text( $totali_x, $linea, number_format($importe,0,",",".") ); }
			if ( $totali_y>0 and $importe>0 ) {
				$pdf->Cell($totali_x-20);
				$pdf->Cell( 25, 5, number_format($importe,0,",","."),0,0,'R',1);
			}	
			
			$totpreciosconiva = $totpreciosconiva + $importe;
			$totsubtotal = $totsubtotal + $subtot_prod; 
			$totiva = $totiva + $baseiva_prod; 
			$totimpto_ben = $totimpto_ben + $monto_impuesto_bencina; 

			$contador++;
		}

		//===========================================
		//              IMPRIME TOTAL 
		//===========================================
		//if ( $valornetoi_y>0 ) { $pdf->Text( $valornetoi_x, $valornetoi_y, number_format($totpreciosconiva,0,",",".") ); }
		$pdf->SetY($valornetoi_y-$ancho_lin);	
		if ( $valornetoi_y>0 ) {
			$pdf->Cell($valornetoi_x-20);
			$pdf->Cell( 25, 5, number_format($totpreciosconiva,0,",","."),0,0,'R',1);
		}		
	
		//===========================================
		//     IMPRIME % DESCUENTO y MONTO DCTO.
		//===========================================
		$dcto=$lafila["descuentototal"];
		if ( $totpreciosconiva>0 ) {
			$porc_desc = ( $dcto * 100 ) / $totpreciosconiva;
		} else {	
			$porc_desc = 0;
		}
		if ( $dcto>0 ) {
			$totsubtotal = (($totpreciosconiva-$dcto)*100)/119;		
			$totiva=$totsubtotal*($ivai/100);	
			if ( $descuentototali_y>0 ) { $pdf->Text( $descuentototali_x, $descuentototali_y, "DCTO ".number_format($porc_desc,0,",",".")."%" ); }
			//if ( $montodctotali_y>0 ) { $pdf->Text( $montodctotali_x, $montodctotali_y, number_format($dcto,0,",",".") ); }
			$pdf->SetY($montodctotali_y-$ancho_lin);	
			if ( $montodctotali_y>0 ) {
				$pdf->Cell($montodctotali_x-20);
				$pdf->Cell( 25, 5, number_format($dcto,0,",","."),0,0,'R',1);
			}		
		}		
		
		//===========================================
		//      		IMPRIME IMPUESTO
		//===========================================
		if ( $totimpto_ben>0 ) {
			if ( $totalsinivai_y>0 ) { $pdf->Text( $totalsinivai_x-40, $totalsinivai_y-6, "Impuesto Combustibles" ); }		
			if ( $totalsinivai_y>0 ) { $pdf->Text( $totalsinivai_x, $totalsinivai_y-6, number_format($totimpto_ben,0,",",".") ); }
		}
			
		//===========================================
		//      		IMPRIME NETO
		//===========================================
		//$totsubtotal = $totpreciosconiva-$dcto;
		if ( $ivai>0 ) {
			//if ( $totalsinivai_y>0 ) { $pdf->Text( $totalsinivai_x, $totalsinivai_y, number_format($totsubtotal,0,",",".") ); }
			$pdf->SetY($totalsinivai_y-$ancho_lin);	
			if ( $totalsinivai_y>0 ) {
				$pdf->Cell($totalsinivai_x-20);
				$pdf->Cell( 25, 5, number_format($totsubtotal,0,",","."),0,0,'R',1);
			}		
		}
		
		//===========================================
		//      		IMPRIME IVA 
		//===========================================
		if ( $ivai>0 ) {
			if ( $etiquetaivai_y>0 ) { $pdf->Text( $etiquetaivai_x, $etiquetaivai_y, "IVA" ); }
			if ( $valorivai_y>0 ) { $pdf->Text( $valorivai_x, $valorivai_y, $lafila["iva"]."%" ); }
			//if ( $imponiblei_y>0 ) { $pdf->Text( $imponiblei_x, $imponiblei_y, number_format($totiva,0,",",".") ); }
			$pdf->SetY($imponiblei_y-$ancho_lin);	
			if ( $imponiblei_y>0 ) {
				$pdf->Cell($imponiblei_x-20);
				$pdf->Cell( 25, 5, number_format($totiva,0,",","."),0,0,'R',1);
			}		
		}
			
		//===========================================
		//               TOTAL FACTURA
		//===========================================
		//if ( $totalfacturai_y>0 ) { $pdf->Text( $totalfacturai_x, $totalfacturai_y, number_format($totpreciosconiva-$dcto,0,",",".") ); }
		if ( $totalfacturai_y>0 ) { 
			$pdf->SetY($totalfacturai_y-$ancho_lin);	
			$pdf->Cell($totalfacturai_x-20);
			$pdf->Cell( 25, 5, number_format($totpreciosconiva-$dcto,0,",","."),0,0,'R',1);
		}		
		
		//===========================================
		//      Calculamos de numero a palabras
		//===========================================
		$nw = new Numbers_Words();

		$palabras_salto=$nw->toWords(round($totpreciosconiva-$dcto,0), "es");
		$palabras_salto.=" pesos";
		$largopalabra=strlen($palabras_salto);
		if (strlen($palabras_salto)>50) {
			$YY=-1; $sigue=true; $puntero=0;
			while ($sigue and $YY<50) {

				$YY=strpos($palabras_salto," ",$YY+1);
				if($YY===false) { $sigue=false; } else { $puntero=$YY;  }
			}
			$linea2=substr($palabras_salto,$puntero+1,$largopalabra);
			$palabras_salto=substr($palabras_salto,0,$puntero);
		}	
		if ( $mpalabras1i_y>0 ) { $pdf->Text( $mpalabras1i_x, $mpalabras1i_y, "SON : ".strtoupper($palabras_salto) ); }

		if ($linea2<>"") {
			if ( $mpalabras2i_y>0 ) { $pdf->Text( $mpalabras2i_x, $mpalabras2i_y, strtoupper($linea2) ); }
		}

		//===========================================
		//      IMPRIME DIRECCION EMPRESA
		//===========================================
		if ( $dirempresai_y>0 ) { $pdf->Text( $dirempresai_x, $dirempresai_y, strtoupper($direccionempresa) ); }

		//===========================================
		//      		IMPRIME FECHA ACTUAL
		//===========================================
		$fechaimpre = date("d-m-Y");
		$dia2=substr($fechaimpre,0,2);
		$mes2=substr($fechaimpre,3,2);
		$mes2=mes($mes2);	
		$ano2=substr($fechaimpre,6,4);

		if ( $diarecepcioni_y>0 ) { $pdf->Text( $diarecepcioni_x, $diarecepcioni_y, $dia2 ); }
		if ( $mesrecepcioni_y>0 ) { $pdf->Text( $mesrecepcioni_x, $mesrecepcioni_y, $mes2 ); }
		if ( $anorecepcioni_y>0 ) { $pdf->Text( $anorecepcioni_x, $anorecepcioni_y, $ano2 ); }
		
		if ( $dia_finali_y>0 ) { $pdf->Text( $dia_finali_x, $dia_finali_y, $dia2 ); }
		if ( $mes_finali_y>0 ) { $pdf->Text( $mes_finali_x, $mes_finali_y, $mes2 ); }
		if ( $ano_finali_y>0 ) { $pdf->Text( $ano_finali_x, $ano_finali_y, $ano2 ); }
		
		
		//$imprime_unclick=1; 
		//if ( $imprime_unclick==0 ) { 
			$pdf->Close();	
			$pdf->Output();		
		//} else {
		//	$pdf->Output($numerofactura.".pdf", "F");
		//	$comando = 'C:\xampplite\htdocs\fm\fpdf\fr\FoxitReader.exe ';
		//	$comando.= "C:\\xampplite\\htdocs\\fm\\fpdf\\".$numerofactura;
		//	$comando.= '.pdf /t "IMPRESORA TERMICA"';
		
			
			//echo $comando;
		//	exec($comando); 
		//}	
			
		@mysql_free_result($resultado); 
		@mysql_free_result($query);
		@mysql_free_result($resultado2); 
		@mysql_free_result($query3);

	} else {
		echo "No existe la factura indicada ...";
	}

?> 
<html>
	<head>
		<meta charset=utf-8">			
	</head>
	<body></body>
</html>