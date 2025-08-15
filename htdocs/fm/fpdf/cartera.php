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
$pdf->MultiCell(210,6,"Nomina de Clientes",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);


//Buscamos y listamos las familias

$codcliente=$_GET["codcliente"];
$nombre=$_GET["nombre"];
$nombrevendedor=$_GET["nombrevendedor"];
$codprovincia=$_GET["cboProvincias"];

$where="1=1";
if ($codcliente <> "") { $where.=" AND clientes.codcliente='$codcliente'"; }
if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
if ($nombrevendedor <> "") { $where.=" AND vendedores.nombre like '%".$nombrevendedor."%'"; }
if ($codprovincia > "0") { $where.=" AND direcciones.dircodprovincia='$codprovincia'"; }


//Ttulos de las columnas
$header=array('Codigo Cliente','Nombre Cliente','Codigo Vendedor','Nombre Vendedor');

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$w=array(30,65,30,65);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$sel_resultado="SELECT DISTINCT clientes.codcliente,clientes.nombre,clientes.codvendedor,vendedores.nombre FROM clientes,vendedores,direcciones WHERE clientes.codvendedor=vendedores.codvendedor AND clientes.codcliente=direcciones.codcliente AND clientes.borrado=0 AND vendedores.borrado=0 AND direcciones.borrado=0 AND ".$where." GROUP BY clientes.codcliente";
$res_resultado=mysql_query($sel_resultado);
$contador=0;
while ($contador < mysql_num_rows($res_resultado)) {
	$pdf->Cell($w[0],5,mysql_result($res_resultado,$contador,"clientes.codcliente"),'LRTB',0,'C');
	$pdf->Cell($w[1],5,mysql_result($res_resultado,$contador,"clientes.nombre"),'LRTB',0,'C');
	$pdf->Cell($w[2],5,mysql_result($res_resultado,$contador,"clientes.codvendedor"),'LRTB',0,'C');
	
///****VENDEDOR****///
				$codvendedor=mysql_result($res_resultado,$contador,"clientes.codvendedor");
				if ($codvendedor<>0) {
						$query_vendedor="SELECT nombre FROM vendedores WHERE codvendedor='$codvendedor'";
						$res_vendedor=mysql_query($query_vendedor);
						$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
				} else {
						$nombrevendedor="Sin determinar";
				}

	
	$pdf->Cell($w[3],5,$nombrevendedor,'LRTB',0,'C');
	$pdf->Ln();
	$contador++;
};
			
$pdf->Output();
?> 
