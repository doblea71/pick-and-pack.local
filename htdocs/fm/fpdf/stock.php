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
$pdf->SetY(15);
$pdf->SetX(0);
    
$pdf->MultiCell(290,6,"Listado de Articulos con Stock Mínimo",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);

$header=array('Diferencia', 'Stock Minimo', 'Stock', 'Familia','Código','Descripcion','P. Tienda' );

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$w=array(20,20,20, 40,30,40,20);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$sel_resultado="SELECT familias.nombre, referencia, descripcion_corta, stock, precio_tienda, stock_minimo, stock-stock_minimo as stk FROM articulos LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia WHERE articulos.borrado=0 order by stk";
$res_resultado=mysql_query($sel_resultado);
$contador=0;

while ($contador < mysql_num_rows($res_resultado)) {
	
	$menor=mysql_result($res_resultado,$contador,"stk");
	If ($menor<0 or $menor==0) {
		$pdf->Cell($w[0],5,mysql_result($res_resultado,$contador,"stk"),'LRTB',0,'R');
		$pdf->Cell($w[1],5,mysql_result($res_resultado,$contador,"stock_minimo"),'LRTB',0,'R');
		$pdf->Cell($w[2],5,mysql_result($res_resultado,$contador,"stock"),'LRTB',0,'R');
		$pdf->Cell($w[3],5,mysql_result($res_resultado,$contador,"familias.nombre"),'LRTB',0,'L');
		$pdf->Cell($w[4],5,mysql_result($res_resultado,$contador,"referencia"),'LRTB',0,'C');
		$pdf->Cell($w[5],5,mysql_result($res_resultado,$contador,"descripcion_corta"),'LRTB',0,'L');
		$pdf->Cell($w[6],5,mysql_result($res_resultado,$contador,"precio_tienda"),'LRTB',0,'R');
		$pdf->Ln();
	}
	$contador++;
};
			
$pdf->Output();
?> 
