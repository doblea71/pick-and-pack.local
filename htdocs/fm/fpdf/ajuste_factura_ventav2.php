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

	$ancho_lin=4;	
	$ancho_car=2;	
	
	$contador=1; $lin=0;
	
	while ($contador<68)
	{
		$linea=$ancho_lin*$contador; $car=0; 
		for( $i = 1; $i <= 106; $columna=$i*$ancho_car ) {
			$columna=$ancho_car*$i;
			
			if ( $i==1 ) { $pdf->Text( $columna, $linea, $lin ); }
			else { $pdf->Text( $columna, $linea, $car ); }
			
			if ( $car==9 ) { $car=0; } else { $car++; } 
			$i++;
		}
		if ( $lin==9 ) { $lin=0; } else { $lin++; } 
		$contador++;
	};
	
	$pdf->Output();
?> 
