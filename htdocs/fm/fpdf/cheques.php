<?php
define('FPDF_FONTPATH','font/');
require('mysql_table.php');
include("comunes.php");
include ("../conectar.php");  
include ("../funciones/fechas.php");
include ("Numbers/Words.php");

$nombre_pago=$_POST["nombre_pago"];
$paginas2=$_POST["paginas2"];

$header=array('Nombre Pago');

$pdf=new PDF();
$pdf->Open();
$pdf->AddPage();

//Nombre del Listado
$pdf->SetFillColor(255,255,255);
$pdf->SetFont('Arial','B',16);
$pdf->SetY(20);
$pdf->SetX(0);    
$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);

//Colores, ancho de lnea y fuente en negrita

$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
 	
//Cabecera
$w=array(40);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$pdf->SetY(188);
$sel_resultado="SELECT nombre,fecha,hora,tipopago,codbeneficiario,nombrebeneficiario,SUM(monto) AS stotal, SUM(comisiontotal) AS sctotal FROM cheques WHERE nombre='$nombre_pago' GROUP BY codbeneficiario";
$res_resultado=mysql_query($sel_resultado);
$contador=0;

while ($contador < mysql_num_rows($res_resultado)) {
	$pdf->Header("tipo_b.jpg",3,0,205,280);
	
	if ($paginas2==2) { 					    
		// Aqui sacamos la comision si es venta
		$total_comision=mysql_result($res_resultado,$contador,"sctotal");
		
	} else {
		// Aqui sacamos el monto si es compra
		$total_comision=mysql_result($res_resultado,$contador,"stotal");
	}
	
	$pdf->Cell(145);
	$pdf->Cell(35,4,number_format($total_comision,0,",","."),0,0,'L',0);
	$pdf->Ln(25);	
	
	$nw = new Numbers_Words();
	$palabras_salto=$nw->toWords(round($total_comision,0), "es");
	$strlenn=strlen($palabras_salto);
	if (strlen($palabras_salto)>40) {
		$YY=0;
		while ($YY<40) {
			$YY=strpos($palabras_salto," ",$YY+1);
		}
		$linea2=substr($palabras_salto,$YY+1,$strlenn);
		$palabras_salto=substr($palabras_salto,0,$YY);		
	}	
	$fecha=mysql_result($res_resultado,$contador,"fecha");
	$pdf->Cell(148);
	$pdf->Cell(35,4,$CiudadActual.", ".$fecha,0,0,'L',0);
	$pdf->Ln(0);
		
	$nombrebeneficiario=mysql_result($res_resultado,$contador,"nombrebeneficiario");
	$pdf->Cell(73);
	$pdf->Cell(35,4,$nombrebeneficiario,0,0,'L',0);
	$pdf->Ln(13);	
		
	$pdf->Cell(73);
	$pdf->Cell(35,4,$palabras_salto,0,0,'L',0);	
	$pdf->Ln(4);
	$pdf->Cell(73);
	$pdf->Cell(35,4,$linea2,0,0,'L',0);

	$contador++;	
	if ((($contador) - (mysql_num_rows($res_resultado))<>0)){
	$pdf->addPage();
	$pdf->Ln(178);	}
	
};		
$pdf->Ln(0);	
$pdf->Output();
?> 
