<?php


define('FPDF_FONTPATH','font/');
require('mysql_table.php');
include ("../funciones/fechas.php");
include("comunes.php");
include ("../conectar.php");  

$pdf=new PDF();
$pdf->Open();
$pdf->AddPage();

//Nombre del Listado
$pdf->SetFillColor(255,255,255);
$pdf->SetFont('Arial','B',16);
$pdf->SetY(40);
$pdf->SetX(0);
$pdf->MultiCell(220,6,"Impresion de Cheques",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);


//Buscamos y listamos las familias

$nombre=$_GET["nombre"];
$fechainicio=$_GET["fechainicio"];
if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }

$where="1=1";
if ($nombre <> "") { $where.=" AND nombre like '%".$nombre."%'"; }
if ($fechainicio<>"") {	$where.=" and fecha = '".$fechainicio."'";}

//Ttulos de las columnas
$header=array('Nombre','Fecha','Hora','Monto');

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$pdf->SetX(35);
$w=array(50,30,30,30);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$sel_resultado="SELECT nombre, fecha, Hora, SUM(monto) AS stotal FROM cheques WHERE borrado=0 AND ".$where." GROUP BY nombre,fecha,hora";
$res_resultado=mysql_query($sel_resultado);
$contador=0;
while ($contador < mysql_num_rows($res_resultado)) {
	$pdf->SetX(35);
	$pdf->Cell($w[0],5,mysql_result($res_resultado,$contador,"nombre"),'LRTB',0,'C');
	$pdf->Cell($w[1],5,mysql_result($res_resultado,$contador,"fecha"),'LRTB',0,'C');
	$pdf->Cell($w[1],5,mysql_result($res_resultado,$contador,"hora"),'LRTB',0,'C');
	
	$suma_redondeada=mysql_result($res_resultado,$contador,"stotal");
	
	$pdf->Cell($w[1],5,number_format($suma_redondeada,1,",","."),'LRTB',0,'C');
	$pdf->Ln();
	$contador++;
};
			
$pdf->Output();
?> 
