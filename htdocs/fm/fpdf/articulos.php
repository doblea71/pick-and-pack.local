<?php

define('FPDF_FONTPATH','font/');
require('mysql_table.php');
include("comunes.php");
include ("../conectar.php");  

$pdf=new PDF('L');
$pdf->Open();
$pdf->AddPage();

//Nombre del Listado
$pdf->SetFillColor(255,255,255);
$pdf->SetFont('Arial','B',16);
$pdf->SetY(10);
$pdf->SetX(0);
    
$pdf->MultiCell(222,6,"Listado de Articulos",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);

	$referencia=$_GET["referencia"];
	$codproproveedor=$_GET["codproproveedor"];
	$codoriginal=$_GET["codoriginal"];
	$descripcion=$_GET["descripcion"];
	$codfamilia=$_GET["codfamilia"];
	$codsubfamilia=$_GET["codsubfamilia"];
	$codproveedor=$_GET["codproveedor"];
	$codpais=$_GET["codpais"];
	
	$cadena_busqueda=$_GET["cadena_busqueda"];	
	
	$where="1=1";
	if ($referencia <> "") { $where.=" AND articulos.referencia like '%".$referencia."%'"; }
	if ($codproproveedor <> "") { $where.=" AND articulos.descripcion_corta like '%".$codproproveedor."%'"; }
	if ($codoriginal <> "") { $where.=" AND articulos.observaciones like '%".$codoriginal."%'"; }
	if ($descripcion <> "") { $where.=" AND articulos.descripcion like '%".$descripcion."%'";  }
	if ($codfamilia <> 0) { $where.=" AND articulos.codfamilia='$codfamilia'"; }
	if ($codsubfamilia <> 0) { $where.=" AND articulos.codsubfamilia='$codsubfamilia'"; }	
	if ($codproveedor <> 0) { $where.=" AND (articulos.codproveedor1='$codproveedor' OR articulos.codproveedor2='$codproveedor')"; }
	if ($codpais <> 0) { $where.=" AND proveedores.codpais='$codpais'"; }	
	
	$where.=" ORDER BY referencia ASC";
	$busqueda="SELECT articulos.observaciones, articulos.descripcion_corta, articulos.xllegar, articulos.codarticulo, articulos.referencia, articulos.descripcion, articulos.precio_tienda, articulos.stock, articulos.stock_minimo,";
    $busqueda.=" familias.nombre as nomfam, subfamilias.nombre as nomsubfam, proveedores.nombre as nompro, proveedores.codpais as codipas, paises.nombrepais as nompaisar,";
	$busqueda.=" proveedores.nombre as nompro1";
    $busqueda.=" FROM articulos";
    $busqueda.=" LEFT JOIN familias ON articulos.codfamilia=familias.codfamilia";
    $busqueda.=" LEFT JOIN subfamilias ON articulos.codsubfamilia=subfamilias.codsubfamilia";
    $busqueda.=" LEFT JOIN proveedores ON articulos.codproveedor1=proveedores.codproveedor";
    $busqueda.=" LEFT JOIN paises ON proveedores.codpais=paises.codpais";
    $busqueda.=" Where articulos.borrado=0 AND ".$where;	
	
$header=array('Código','Descripcion','Proveedor','Cod Proveedor','Cod Original','Familia','Sub familia','P. Tienda','Stock');

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$w=array(30,50,50,30,30,20,20,20,15);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$res_resultado=mysql_query($busqueda);
$contador=0;
while ($contador < mysql_num_rows($res_resultado)) {
	$pdf->Cell($w[0],5,substr(mysql_result($res_resultado,$contador,"referencia"),0,20),'LRTB',0,'L');
	$pdf->Cell($w[1],5,substr(mysql_result($res_resultado,$contador,"descripcion"),0,30),'LRTB',0,'L');	
	$pdf->Cell($w[2],5,substr(mysql_result($res_resultado,$contador,"nompro"),0,30),'LRTB',0,'L');
	$pdf->Cell($w[3],5,substr(mysql_result($res_resultado,$contador,"descripcion_corta"),0,10),'LRTB',0,'L');
	$pdf->Cell($w[4],5,substr(mysql_result($res_resultado,$contador,"observaciones"),0,10),'LRTB',0,'L');
	$pdf->Cell($w[5],5,substr(mysql_result($res_resultado,$contador,"nomfam"),0,10),'LRTB',0,'L');
	$pdf->Cell($w[6],5,substr(mysql_result($res_resultado,$contador,"nomsubfam"),0,10),'LRTB',0,'L');
	$pdf->Cell($w[7],5,number_format(mysql_result($res_resultado,$contador,"precio_tienda"),0,'','.'),'LRTB',0,'C');
	$pdf->Cell($w[8],5,mysql_result($res_resultado,$contador,"stock"),'LRTB',0,'C');
	$pdf->Ln();
	$contador++;
};
			
$pdf->Output();
?> 
