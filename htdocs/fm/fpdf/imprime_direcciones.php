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
$pdf->MultiCell(220,6,"Listado de Direcciones",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);


//Buscamos y listamos las familias

$codcliente=$_GET["codcliente"];

$where="1=1";

if ($codcliente <> "") { $where.=" AND codcliente='$codcliente'"; }
$where.=" ORDER BY codcliente ASC";

//Ttulos de las columnas
$header=array('Cliente','Direccion','Cod Ciudad','Localidad','Cod Postal','Telefono','Movil');

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$w=array(20,40,35,35,20,20,22);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$sel_resultado="SELECT * FROM direcciones WHERE borrado=0 AND ".$where;
$res_resultado=mysql_query($sel_resultado);
$contador=0;
while ($contador < mysql_num_rows($res_resultado)) {
	$pdf->Cell($w[0],5,mysql_result($res_resultado,$contador,"codcliente"),'LRTB',0,'C');
	$pdf->Cell($w[1],5,mysql_result($res_resultado,$contador,"direccion"),'LRTB',0,'L');
	
		$codprovincia=mysql_result($res_resultado,$contador,"dircodprovincia");
			if ($codprovincia<>0) {
					$query_provincias="SELECT * FROM provincias WHERE codprovincia='$codprovincia'";
					$res_provincias=mysql_query($query_provincias);
					$nombreprovincia=mysql_result($res_provincias,0,"nombreprovincia");
			} else {
					$nombreprovincia="Sin determinar";
					}
	
	$pdf->Cell($w[2],5,$nombreprovincia,'LRTB',0,'L');
	$pdf->Cell($w[3],5,mysql_result($res_resultado,$contador,"dirlocalidad"),'LRTB',0,'L');
	$pdf->Cell($w[4],5,mysql_result($res_resultado,$contador,"dircodpostal"),'LRTB',0,'C');
	$pdf->Cell($w[5],5,mysql_result($res_resultado,$contador,"dirtelefono"),'LRTB',0,'C');
	$pdf->Cell($w[6],5,mysql_result($res_resultado,$contador,"dirmovil"),'LRTB',0,'C');
	$pdf->Ln();
	$contador++;
};
			
$pdf->Output();
?> 
