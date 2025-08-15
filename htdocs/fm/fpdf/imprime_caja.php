<?php

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../conectar.php");  
	include ("../funciones/fechas.php");

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM mantenedor ";
	$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda_param.= " WHERE mantenedor.id=$idtabla AND man_campos.indice=1";
	$rs_comprobar=mysql_query($busqueda_param);

	if ( 0===mysql_num_rows($rs_comprobar) ) { 
		exit;
	}	
	
	$tabla=mysql_result($rs_comprobar,0,"tabla");		
	$nombre_campo=mysql_result($rs_comprobar,0,"nombre_campo");		
	
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM ".$tabla;
	$busqueda_param.= " WHERE $nombre_campo=$registro ";
	$rs_comprobar=mysql_query($busqueda_param);

	if ( 0===mysql_num_rows($rs_comprobar) ) { 
		exit;
	}
	
	$numero_caja=mysql_result($rs_comprobar,0,"id");		
	$fecha_creacion=mysql_result($rs_comprobar,0,"fecha_creacion");		
	$fecha_entrega_a_operario=mysql_result($rs_comprobar,0,"fecha_entrega_a_operario");		
	$fecha_despacho_caja_reparada=mysql_result($rs_comprobar,0,"fecha_despacho_caja_reparada");		
	$fecha_real_caja_reparada=mysql_result($rs_comprobar,0,"fecha_real_caja_reparada");		
	
	$id_operario=mysql_result($rs_comprobar,0,"id_operario");		
	
	$busqueda_oper = " SELECT * ";
	$busqueda_oper.= " FROM operarios";
	$busqueda_oper.= " WHERE id=$id_operario ";
	$rs_oper=mysql_query($busqueda_oper);

	if ( 0<mysql_num_rows($rs_oper) ) { 
		$nombre_operario=mysql_result($rs_oper,0,"nombre");		
	} else {
		$nombre_operario="Operario: ".$id_operario;		
	}	
	
	$hoy=date("d/m/Y");
	
	$pdf=new PDF();
	$pdf->Open();
	$pdf->AddPage();

	//   Nombre del Listado
	$pdf->SetFillColor(255,255,255);
	$pdf->SetFont('Arial','B',16);
	$pdf->SetY(10);
	$pdf->SetX(0);
		
	$titulo="SERVICIO TECNICO SAMSONITE";
	$pdf->MultiCell(220,6,$titulo,0,C,0);
	
	// $pdf->Cell(ancho celda, alto celda, texto, 1:con borde o 0:sin borde, 0, 'C':centrado o 'L';izquierda o 'R':derecha, 1:relleno o 0:sin relleno);
		
	//==================================
	//  Colores, ancho de lnea y fuente en negrita
	//==================================
	$pdf->SetFillColor(200,200,200);
	$pdf->SetTextColor(0);
	$pdf->SetDrawColor(0,0,0);
	$pdf->SetLineWidth(.2);
	$pdf->SetFont('Arial','B',8);

	//==================================
	//		       NUMERO CAJA
	//==================================
	$pdf->Ln();  
	$pdf->Cell( 150, 7, "", 0, 0, 'R', 0); 
	$pdf->Cell( 20, 7, "CAJA N° ", 0, 0, 'R', 0); 
	$pdf->SetFont('Arial','B',14);
	$pdf->Cell( 19, 7, $numero_caja, 1, 0, 'C', 1); 
	$pdf->SetFont('Arial','B',8);

	//==================================
	//		       INGRESO
	//==================================
	$pdf->Ln(10);  
	$pdf->Cell( 40, 7, "INGRESO", 0, 0, 'L', 0); 
	$pdf->Cell( 19, 7, $fecha_creacion, 1, 0, 'L', 1); 
	
	//==================================
	//		       DESPACHO
	//==================================
	$pdf->Cell( 91, 7, "", 0, 0, 'R', 0); 
	$pdf->Cell( 20, 7, "DESPACHO", 0, 0, 'L', 0); 
	$pdf->Cell( 19, 7, $fecha_despacho_caja_reparada, 1, 0, 'L', 1); 
	
	//==================================
	//		       OPERARIO
	//==================================
	$pdf->Ln();  
	$pdf->Cell( 40, 7, "OPERARIO", 0, 0, 'L', 0); 
	$pdf->Cell( 30, 7, $nombre_operario, 1, 0, 'L', 1); 

	//==================================
	//		       FECHA ENTREGA A OPERARIO
	//==================================
	$pdf->Ln();  
	$pdf->Cell( 40, 7, "FECHA ENTREGA A OP:", 0, 0, 'L', 0); 
	$pdf->Cell( 19, 7,  $fecha_entrega_a_operario, 1, 0, 'L', 1); 

	$pdf->Cell( 61, 7, "", 0, 0, 'R', 0); 
	$pdf->Cell( 50, 7, "FECHA DE DEVOLUCION ART:", 0, 0, 'L', 0); 
	$pdf->Cell( 19, 7,  $fecha_real_caja_reparada, 1, 0, 'L', 1); 
	
	//==================================
	//		       TITULO
	//==================================
	$pdf->Ln();  
	$pdf->Ln();  
	$header = array('U','R','E','O','OR','CODIGO','LOCAL','CLIENTE','INICIO',' FIN  ','OBSERV - REPARAC');
	$anchos = array(5,5,5,5,10,25,35,40,14,14,32);
	for($i=0;$i<count($header);$i++) { $pdf->Cell( $anchos[$i], 7, $header[$i], 1, 0, 'C', 1); }

	
	//==================================
	//    BUSCA LAS OR DE LA CAJA
	//==================================
	$busqueda_or = " SELECT * ";
	$busqueda_or.= " FROM cajas_st ";
	$busqueda_or.= " LEFT JOIN carga_ordenes ON cajas_st.id=carga_ordenes.id_caja";
	$busqueda_or.= " WHERE cajas_st.id=$registro";
	$rs_or=mysql_query($busqueda_or);

	$linea=0;
	while ( $linea<mysql_num_rows($rs_or) ) {
		$pdf->Ln();    
		
		$codigo_articulo=mysql_result($rs_or,$linea,"codigo_articulo");		
		$nombre_cliente=mysql_result($rs_or,$linea,"nombre_cliente");		
		$id_orden=mysql_result($rs_or,$linea,"id_orden");		
		$id_local=mysql_result($rs_or,$linea,"id_local");		
		
		$busqueda_local = " SELECT * ";
		$busqueda_local.= " FROM carga_locales ";
		$busqueda_local.= " WHERE id_local=$id_local";
		$rs_local=mysql_query($busqueda_local);		
		if ( 0<mysql_num_rows($rs_local) ) { 
			$nombre_local=mysql_result($rs_local,0,"nombre_local");		
		} else {
			$nombre_local="Local: ".$id_local;		
		}			
		
		//for($i=0;$i<count($header);$i++) $pdf->Cell( $anchos[$i], 7, $codigo_articulo, 1, 0, 'C', 0); 
		$pdf->Cell( $anchos[0], 7, "", 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[1], 7, "", 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[2], 7, "", 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[3], 7, "", 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[4], 7, $id_orden, 1, 0, 'C', 0); 
		$pdf->Cell( $anchos[5], 7, $codigo_articulo, 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[6], 7, substr($nombre_local,0,18), 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[7], 7, substr($nombre_cliente,0,23), 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[8], 7, "", 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[9], 7, "", 1, 0, 'L', 0); 
		$pdf->Cell( $anchos[10], 7, "", 1, 0, 'L', 0); 
		$linea++;
	}	
	
	$pdf->Ln();
	$pdf->SetFont('Arial','',8);
	$pdf->Output();
?> 
