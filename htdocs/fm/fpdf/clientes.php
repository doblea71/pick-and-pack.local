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
$pdf->MultiCell(210,6,"Listado de Clientes",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);


//Buscamos y listamos las familias

$codcliente=$_GET["codcliente"];
$nombre=$_GET["nombre"];
$nif=$_GET["nif"];
$codprovincia=$_GET["cboProvincias"];
$localidad=$_GET["localidad"];
$telefono=$_GET["telefono"];

$where="1=1";
if ($codcliente <> "") { $where.=" AND clientes.codcliente='$codcliente'"; }
if ($nombre <> "") { $where.=" AND clientes.nombre like '%".$nombre."%'"; }
if ($nif <> "") { $where.=" AND clientes.nif like '%".$nif."%'"; }
if ($codprovincia > "0") { $where.=" AND direcciones.dircodprovincia='$codprovincia'"; }
if ($localidad <> "") { $where.=" AND direcciones.dirlocalidad like '%".$localidad."%'"; }
if ($telefono <> "") { $where.=" AND direcciones.dirtelefono like '%".$telefono."%'"; }


//Ttulos de las columnas
$header=array('Codigo','Categoria','Nombre',$nombrerut,'Contacto','Fono Contacto','Movil Contacto');

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$w=array(13,20,40,25,40,25,25);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$sel_resultado="SELECT * FROM clientes,direcciones WHERE clientes.codcliente=direcciones.codcliente AND clientes.borrado=0 AND ".$where." GROUP BY clientes.codcliente";
$res_resultado=mysql_query($sel_resultado);
$contador=0;
while ($contador < mysql_num_rows($res_resultado)) {
	$pdf->Cell($w[0],5,mysql_result($res_resultado,$contador,"clientes.codcliente"),'LRTB',0,'C');
	
	///****CATEGORIA****///
	$codcategoria=mysql_result($res_resultado,$contador,"clientes.codcategoria");
		if ($codcategoria<>0) {
			$query_cat="SELECT * FROM categorias WHERE codcategoria='$codcategoria'";
			$res_cat=mysql_query($query_cat);
			$nombrecat=mysql_result($res_cat,0,"nombrecategoria");
		} else {
			$nombrecat="Sin determinar";
		}

	$pdf->Cell($w[1],5,$nombrecat,'LRTB',0,'L');
	$pdf->Cell($w[2],5,mysql_result($res_resultado,$contador,"clientes.nombre"),'LRTB',0,'L');
	$pdf->Cell($w[3],5,mysql_result($res_resultado,$contador,"clientes.nif"),'LRTB',0,'C');
	$pdf->Cell($w[4],5,mysql_result($res_resultado,$contador,"clientes.contacto"),'LRTB',0,'L');
	$pdf->Cell($w[5],5,mysql_result($res_resultado,$contador,"clientes.telefono"),'LRTB',0,'C');
	$pdf->Cell($w[6],5,mysql_result($res_resultado,$contador,"clientes.movil"),'LRTB',0,'C');
	$pdf->Ln();
	$contador++;
};
			
$pdf->Output();
?> 
