<?php

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	include ("Numbers/Words.php");	

	$direccionempresa=$direccion;

	//===================================================
	//   	SE OBTIENEN LAS POSICIONES DE LOS CAMPOS  
	//===================================================	
	$busqueda =" SELECT * FROM dibuja_factura Where doc='GuiaST'";
	$rs_comprobar=mysql_query($busqueda);

	$contador=0;
	$ancho_lin=4; $ancho_car=4;	$lcampo_numero=11; $offset_y=20; $offset_x=50;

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

		$contador=$contador+1;
	}	
	
	//======================================
	//   	SE BUSCA LA GUIA
	//======================================
	$codalbaran=$_GET["codalbaran"];
	
	if ( $codalbaran < 0 ) {
		// SACA LA PRIMERA GUIA QUE ENCUENTRE PARA LA DEMO
		//=============================================================
		$consulta = "Select * from st_guias_despacho ORDER by id_guia DESC";
		$resultado = mysql_query($consulta);
		
		if( mysql_num_rows($resultado)>0 ) {
			$id_guia=mysql_result($resultado,0,"id_guia");
		} else { 
			$id_guia=0;
		}

		//=========================================================
		//      BUSCAMOS EL TIPO DE LOCAL, LOCAL PROPIO U OTROS
		//===========================================================
		$busqueda = " SELECT * ";
		$busqueda.= " FROM st_guias_despacho ";
		$busqueda.= " WHERE id_guia=$id_guia ";
		$rs_comprobar=mysql_query($busqueda);
		
		$fecha=mysql_result($rs_comprobar,0,"fecha");		
		$numeroguia=mysql_result($rs_comprobar,0,"numeroguia");		
		$id_tipo=mysql_result($rs_comprobar,0,"id_tipo");
		$tipo_local=mysql_result($rs_comprobar,0,"tipo_cliente");		
		$cliente=mysql_result($rs_comprobar,0,"id_cliente");		
		$localcliente=mysql_result($rs_comprobar,0,"id_local");		
		
		if ( $tipo_local==1 ) {
			$consulta = "Select * from st_guias_despacho, carga_locales ";
			$consulta.= "where ";
			$consulta.= "st_guias_despacho.id_local=carga_locales.id_local and ";
			$consulta.= "st_guias_despacho.id_guia = $id_guia ";
		}
		if ( $tipo_local==2 ) {
			$consulta = "Select * from st_guias_despacho, carga_clientes_det_local ";
			$consulta.= "where ";
			$consulta.= "st_guias_despacho.id_local=carga_clientes_det_local.id and ";
			$consulta.= "st_guias_despacho.id_guia = $id_guia ";
		}
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
		
	} else {

		//=========================================================
		//      BUSCAMOS EL TIPO DE LOCAL, LOCAL PROPIO U OTROS
		//===========================================================
		$busqueda = " SELECT * ";
		$busqueda.= " FROM st_guias_despacho ";
		$busqueda.= " WHERE id_guia=$codalbaran ";
		$rs_comprobar=mysql_query($busqueda);
		
		$fecha=mysql_result($rs_comprobar,0,"fecha");		
		$numeroguia=mysql_result($rs_comprobar,0,"numeroguia");		
		$id_tipo=mysql_result($rs_comprobar,0,"id_tipo");
		$tipo_local=mysql_result($rs_comprobar,0,"tipo_cliente");		
		$cliente=mysql_result($rs_comprobar,0,"id_cliente");		
		$localcliente=mysql_result($rs_comprobar,0,"id_local");		
		
		if ( $tipo_local==1 ) {
			$consulta = "Select * from st_guias_despacho, carga_locales ";
			$consulta.= "where ";
			$consulta.= "st_guias_despacho.id_local=carga_locales.id_local and ";
			$consulta.= "st_guias_despacho.id_guia = $codalbaran ";
		}
		if ( $tipo_local==2 ) {
			$consulta = "Select * from st_guias_despacho, carga_clientes_det_local ";
			$consulta.= "where ";
			$consulta.= "st_guias_despacho.id_local=carga_clientes_det_local.id and ";
			$consulta.= "st_guias_despacho.id_guia = $codalbaran ";
		}
		$resultado = mysql_query($consulta);
		$lafila=mysql_fetch_array($resultado);
	}

	if ( 0 < mysql_num_rows($resultado) ) {

		//===========================================
		//   	SE RECUPERA LA FECHA DE LA GUIA 
		//===========================================
		$fecha = $lafila["fecha"];
		
		$dia1=substr($fecha,8,2);
		$mes1=substr($fecha,5,2);
		$mes1=mes($mes1);
		$ano1=substr($fecha,0,4);	

		$salto=5;	
		$anchocaracter=2;	
		
		// 10 px = 0.85 mm
		//======================================
		//   	SE CONFIGURA LA PAGINA 
		//======================================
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
		$pdf->SetFont('Arial','',10);		
		
		//===========================================
		//      IMPRIME NUMERO DE GUIA
		//===========================================	
		if ( $facturai_y>0 ) { $pdf->Text( $facturai_x, $facturai_y, $numeroguiadespacho ); }	
		
		//===========================================
		//      IMPRIME FECHA DE GUIA
		//===========================================	
		if ( $diai_y>0 ) { $pdf->Text( $diai_x, $diai_y, $dia1 );} 	
		if ( $mesi_y>0 ) { $pdf->Text( $mesi_x, $mesi_y, $mes1 );} 	
		if ( $anoi_y>0 ) { $pdf->Text( $anoi_x, $anoi_y, $ano1 );} 	
		
		//===========================================
		//      IMPRIME NOMBRE DEL CLIENTE
		//===========================================	
		if ( $tipo_local==1 ) { $nombrelocal=$lafila["nombre_local"]; }
		if ( $tipo_local==2 ) { $nombrelocal=$lafila["nombre"]; }
		
		if ( $sresi_y > 0 ) { $pdf->Text( $sresi_x, $sresi_y, strtoupper($nombrelocal) ); }		
	
		//===========================================
		//      SE OBTIENE LA DIRECCION
		//===========================================	
		$id_region=$lafila["id_region"];
		$id_ciudad=$lafila["id_ciudad"];
		$id_comuna=$lafila["id_comuna"];
		$direccion=$lafila["direccion"];
		
		$sel_direccion="SELECT * FROM carga_regiones WHERE id_region=$id_region ";
		$rs_dir=mysql_query($sel_direccion);
		if ( 0 < mysql_num_rows($rs_dir) ) {
			$region=mysql_result($rs_dir,0,"nombre_region");
		} else {
			$region=$id_region;
		}

		$sel_direccion="SELECT * FROM carga_ciudades WHERE id_ciudad=$id_ciudad ";
		$rs_dir=mysql_query($sel_direccion);
		if ( 0 < mysql_num_rows($rs_dir) ) {
			$ciudad=mysql_result($rs_dir,0,"descripcion_ciudad");
		} else {
			$ciudad=$id_ciudad;
		}
		
		$sel_direccion="SELECT * FROM carga_comunas WHERE id_comuna=$id_comuna ";
		$rs_dir=mysql_query($sel_direccion);
		if ( 0 < mysql_num_rows($rs_dir) ) {
			$comuna=mysql_result($rs_dir,0,"descripcion_comuna");
		} else {
			$comuna=$id_comuna;
		}
		
		$id_vendedor = $lafila["id_vendedor"];
		$id_local = $lafila["id_local"];
		$sel_direccion="SELECT * FROM carga_vendedores WHERE codigo_vendedor=$id_vendedor and id_local=$id_local ";
		$rs_dir=mysql_query($sel_direccion);
		if ( 0 < mysql_num_rows($rs_dir) ) {
			$vendedor=mysql_result($rs_dir,0,"nombre_vendedor");
		} else {
			$vendedor=$id_vendedor;
		}
		
		if ( $direccioni_y>0 ) { $pdf->Text( $direccioni_x, $direccioni_y, strtoupper($direccion) ); }

		//===========================================
		//      IMPRIME COMUNA
		//===========================================	
		if ( $comunai_y>0 ) { $pdf->Text( $comunai_x, $comunai_y, strtoupper($comuna) ); }

		//===========================================
		//      IMPRIME CIUDAD
		//===========================================	
		if ( $ciudadi_y>0 ) { $pdf->Text( $ciudadi_x, $ciudadi_y, strtoupper($ciudad) ); }

		//===========================================
		//      IMPRIME TELEFONO
		//===========================================	
		if ( $fonoi_y>0 ) { $pdf->Text( $fonoi_x, $fonoi_y, $lafila["telefono_local"] ); }

		//======================================
		//   	IMPRIME VENDEDOR
		//======================================	
		if ( $giroi_y > 0 ) { $pdf->Text( $giroi_x, $giroi_y, strtoupper($vendedor) ); }
		
		//===========================================
		//      IMPRIME RUT
		//===========================================	
		if ( $aruti_y>0 ) { $pdf->Text( $aruti_x, $aruti_y, $lafila["nif"] ); }
		
		//===========================================
		//      IMPRIME FORMA DE PAGO
		//===========================================	
		//$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
		//$consulta="select * from formapago where codformapago='$codfpago'";
		//$query2=mysql_query($consulta);
		//$row2=mysql_fetch_array($query2);
		
		if ( $fpagoi_y>0 ) { $pdf->Text( $fpagoi_x, $fpagoi_y, "SEGUN ORDENES DE REPARACION:" ); }
		
		//===========================================
		//      IMPRIME DESCUENTO
		//===========================================
		//$pdf->SetY($salto*(12+$cabecera));
		//$pdf->Cell($anchocaracter*79,4,"",0,0,'L',0);
		//$pdf->Cell(50,4,"Dcto %",0,0,'L',0);		
		
		//===========================================
		//   IMPRIME 56 LINEAS EN PAGINA TAMAÑO CARTA
		//===========================================
		$consulta2 = "Select * from carga_ordenes where id_guia=$codalbaran ";
		$resultado2 = mysql_query($consulta2, $conexion);
		
		$contador=0; $importe=0;
		
		while ( $contador < mysql_num_rows($resultado2) )
		{
			$linea = $cantidadi_y + ( $contador * $ancho_lin ); 
			
			//===========================================
			//  IMPRIME CANTIDAD
			//===========================================		
			$laorden=mysql_result($resultado2,$contador,"id_orden");
			$guia_traslado=mysql_result($resultado2,$contador,"guia_traslado");
			
			//   SE RECUPERA EL COD ARTICULO
			//===================================
			$codigo_articulo=''; $descripcion_art=''; 
			$busqueda_cod_art = " Select * from carga_ordenes where id_orden = $laorden ";
			$resultado_cod_art = mysql_query($busqueda_cod_art);		
			if ( 0 < mysql_num_rows($resultado_cod_art) ) {
				$codigo_articulo=mysql_result($resultado_cod_art,0,"codigo_articulo");
				
				$busqueda_cod_art_des = " Select * from articulos where referencia = '$codigo_articulo' ";
				$resultado_cod_art_des = mysql_query($busqueda_cod_art_des);		
				if ( 0 < mysql_num_rows($resultado_cod_art_des) ) {
					$descripcion_art=mysql_result($resultado_cod_art_des,0,"descripcion");
				}
			}				
			
			if ( $cantidadi_y>0 ) { $pdf->Text( $cantidadi_x, $linea, $laorden ); }

			$sel_articulos="SELECT * FROM carga_ordenes_estados WHERE id_orden=$laorden and id_estado=1";
			$rs_fecha_or=mysql_query($sel_articulos);
			
			$lafecha=mysql_result($rs_fecha_or,0,"fecha");
			if ( $codigoi_y>0 ) { $pdf->Text( $codigoi_x, $linea, "(".$codigo_articulo.") GD:".$guia_traslado." Ingreso:".$lafecha ); }

			//===========================================
			//  IMPRIME DESCRIPCION
			//===========================================		
			if ( $descripcioni_y>0 ) { $pdf->Text( $descripcioni_x, $linea, strtoupper($acotado) ); }
			
			//===========================================
			//  IMPRIME PRECIO
			//===========================================		
			$columna=$ancho_car*$precio_x;
			$ivai=$lafila["iva"];
			//$psiniva=(mysql_result($resultado2,$contador,"precio")*1)/(1+($ivai/100));	
			$largo=strlen($psiniva); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $psiniva=' '.$psiniva; }
		
			if ( $precioi_y>0 ) { $pdf->Text( $precioi_x, $linea, number_format($psiniva,0,",",".") ); }
			
			//===========================================
			//  IMPRIME TOTAL
			//===========================================		
			$columna=$ancho_car*$totitem_x;
			//$importefa=mysql_result($resultado2,$contador,"importe");

			$importesiniva=($importefa*1)/(1+($ivai/100));			
			
			$pdf->SetY($linea-$ancho_lin);	$pdf->SetX($columna);
			if ( $totali_y>0 ) { $pdf->Text( $totali_x, $linea, number_format($importesiniva,0,",",".") ); }

			$contador++;
		}

		//===========================================
		//      IMPRIME TOTAL DE LA GUIA SIN IVA
		//===========================================
		$totasiniva=($importe*1)/(1+($ivai/100));	
		if ( $valornetoi_y>0 ) { $pdf->Text( $valornetoi_x, $valornetoi_y, "GUIA SOLO DE TRANSPORTE " ); }

		$descuentototal=$lafila["descuentototal"];
		$dcto=$totasiniva*($descuentototal/100);
		$subtot=$totasiniva-$dcto;	
		$subtot2=$totasiniva-$dcto;	
		$ivai=$lafila["iva"];
		$impo=$subtot*($ivai/100);	
		$preciosiniva=number_format($preciosiniva,0,",",".");		
		
		//===========================================
		//     IMPRIME % DESCUENTO y MONTO DCTO.
		//===========================================
		if ( $descuentototali_y>0 ) { $pdf->Text( $descuentototali_x, $descuentototali_y, "DCTO ".$descuentototal."%" ); }
		if ( $montodctotali_y>0 ) { $pdf->Text( $montodctotali_x, $montodctotali_y, number_format($dcto,0,",",".") ); }
		
		//===========================================
		//      		IMPRIME NETO - DCTO
		//===========================================
		if ( $montodctotali_y>0 ) { $pdf->Text( $montodctotali_x, $montodctotali_y, number_format($dcto,0,",",".") ); }
		if ( $totalsinivai_y>0 ) { $pdf->Text( $totalsinivai_x, $totalsinivai_y, number_format($subtot,0,",",".") ); }

		//===========================================
		//      		IMPRIME IVA 
		//===========================================
		if ( $etiquetaivai_y>0 ) { $pdf->Text( $etiquetaivai_x, $etiquetaivai_y, "IVA" ); }
		if ( $valorivai_y>0 ) { $pdf->Text( $valorivai_x, $valorivai_y, $lafila["iva"]."%" ); }
		if ( $imponiblei_y>0 ) { $pdf->Text( $imponiblei_x, $imponiblei_y, number_format($impo,0,",",".") ); }
		
		//===========================================
		//               TOTAL FACTURA
		//===========================================
		if ( $totalfacturai_y>0 ) { $pdf->Text( $totalfacturai_x, $totalfacturai_y, number_format($impo+$subtot,0,",",".") ); }
		
		//===========================================
		//      Calculamos de numero a palabras
		//===========================================
		$nw = new Numbers_Words();

		$palabras_salto=$nw->toWords(round($impo+$subtot,0), "es");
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
		
		$pdf->Close();	
		$pdf->Output();		
		@mysql_free_result($resultado); 
		@mysql_free_result($query);
		@mysql_free_result($resultado2); 
		@mysql_free_result($query3);

	} else {
		echo "No existe la guia indicada ...";
	}

?> 