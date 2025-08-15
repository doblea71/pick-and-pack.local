<?php

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../conectar.php");	
	
	$pdf=new PDF('P', 'mm', array(215,270));	
	$pdf->Open();
	$pdf->AddPage('P', 'mm', array(215,270));
    $pdf->SetLeftMargin(0);
    $pdf->SetRightMargin(0);
    $pdf->SetAutoPageBreak(false,0);
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','',11);	

	//======================================
	//   	SE ABGREGA FONDO 
	//======================================
	if ($fondofac=="SI") $pdf->Image("../fpdf/logo/".$layoutfactura.".jpg",0,0,212,295);
	
	//===========================================
	//   56 LINEAS EN PAGINA TAMAÑO CARTA
	//===========================================
	$contador=1;
	$salto=5;
	$pdf->SetY(0);
	while ($contador<58)
	{
		$pdf->SetX(0);
		//=================================
		//   96      CARACTERES DE ANCHO
		//=================================
		if($contador<10) { $numero="0".$contador; } else { $numero=$contador; }
		$pdf->Cell(100,4,$numero."-345678901234567890123456789012345678901234567890123456789012345678901234567890123456789012345-",0,0,'L');	
		$pdf->Ln($salto);
		
		//=================================
		//   EL SALTO DE LINEA ES DE 5
		//=================================		
		$contador++;
	};
	
	$pdf->Output();
?> 
