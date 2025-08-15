<?php

define('FPDF_FONTPATH','font/');
require('mysql_table.php');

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
$pdf->MultiCell(215,6,"Listado de Sub Familias",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);


//Buscamos y listamos las familias

$codsubfamilia=$_POST["codsubfamilia"];
$nombre=$_POST["nombre"];

$where="1=1";
if ($codsubfamilia <> "") { $where.=" AND codsubfamilia='$codsubfamilia'"; }
if ($nombre <> "") { $where.=" AND nombre like '%".$nombre."%'"; }


//Ttulos de las columnas
$header=array('Cod. Familia','Familia','Cod. Sub Familia','Sub Familia');

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$pdf->SetX(16);
$w=array(30,60,30,60);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$sel_resultado="SELECT * FROM subfamilias WHERE borrado=0 AND ".$where;
$res_resultado=mysql_query($sel_resultado);
$codfamilia=mysql_result($res_resultado,0,"codfamilia");
$contador=0;
while ($contador < mysql_num_rows($res_resultado)) {
	$pdf->SetX(16);
	$pdf->Cell($w[0],5,mysql_result($res_resultado,$contador,"codfamilia"),'LRTB',0,'C');
	
//familia asociada
			$familia=mysql_result($res_resultado,$contador,"codfamilia");
				if ($familia<>0) {
						$query_familia="SELECT nombre FROM familias WHERE codfamilia='$familia'";
						$res_familia=mysql_query($query_familia);
						$nombrefamilia=mysql_result($res_familia,0,"nombre");
				} else {
						$nombrefamilia="Sin determinar";						
				}
		
	
	$pdf->Cell($w[1],5,$nombrefamilia,'LRTB',0,'C');
	$pdf->Cell($w[2],5,mysql_result($res_resultado,$contador,"codsubfamilia"),'LRTB',0,'C');
	$pdf->Cell($w[3],5,mysql_result($res_resultado,$contador,"nombre"),'LRTB',0,'C');
	$pdf->Ln();
	$contador++;
};
			
$pdf->Output();
?> 
