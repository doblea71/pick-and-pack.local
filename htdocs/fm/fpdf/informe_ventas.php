<?php

define('FPDF_FONTPATH','font/');
require('mysql_table.php');
include("comunes.php");
include ("../funciones/fechas.php");
include ("../conectar.php");  

$pdf=new PDF();
$pdf->Open();
$pdf->AddPage();

//Nombre del Listado
$pdf->SetFillColor(255,255,255);
$pdf->SetFont('Arial','B',16);
$pdf->SetY(40);
$pdf->SetX(0);
$pdf->MultiCell(210,6,"Informe de Ventas",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);


//Buscamos y listamos las familias

$codproveedor=$_GET["cboProveedores"];
$cadena_busqueda=$_GET["cadena_busqueda"];
$fechainicio=$_GET["fechainicio"];
if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }
$fechafin=$_GET["fechafin"];
if ($fechafin<>"") { $fechafin=explota($fechafin); }

$where="1=1";
if ($codproveedor > "0") { $where.=" AND (codproveedor1='$codproveedor')"; }
if (($fechainicio<>"") and ($fechafin<>"")) {
	$where.=" AND fecha between '".$fechainicio."' AND '".$fechafin."'";
} else {
	if ($fechainicio<>"") {
		$where.=" and fecha>='".$fechainicio."'";
	} else {
		if ($fechafin<>"") {
			$where.=" and fecha<='".$fechafin."'";
		}
	}
}

$where.=" ORDER BY articulos.codproveedor1 DESC , librodiario.fecha DESC , factulinea.codigo DESC";
$query_busqueda="SELECT count(*) as filas FROM librodiario,articulos,factulinea WHERE ".$where;

$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

//Ttulos de las columnas
$header=array('Proveedor','Fecha','Codigo','Articulo','Cantidad','Monto','Stock');

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$w=array(35,30,15,35,25,25,25);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$sel_resultado="SELECT DATE_FORMAT(fecha, '%M') AS fecha_mes,
				DATE_FORMAT( fecha, '%Y' ) AS fecha_ano, 
				factulinea.codigo,
				librodiario.fecha,				
				factulinea.cantidad,
				factulinea.importe,				
				articulos.codproveedor1, 
				articulos.referencia,	
				articulos.stock, 
				proveedores.nombre	
				FROM 
				librodiario, 
				factulinea, 
				articulos, 
				proveedores 
				WHERE 
				librodiario.tipodocumento=2 AND 
				librodiario.coddocumento=factulinea.codfactura AND 
				articulos.codarticulo=factulinea.codigo AND 
				articulos.codproveedor1=proveedores.codproveedor AND ".$where; 
						
				$res_resultado=mysql_query($sel_resultado);
				$contador=0;		
				$codprov=mysql_result($res_resultado,0,"articulos.codproveedor1");
				$codprod=mysql_result($res_resultado,0,"factulinea.codigo");
				$MM_FIRST=mysql_result($res_resultado,0,"fecha_mes");
				$YYYY_FIRST=mysql_result($res_resultado,0,"fecha_ano");
				$nomprov=mysql_result($res_resultado,0,"proveedores.nombre");
				$nomprod=mysql_result($res_resultado,0,"articulos.referencia");
							
							while ($contador < mysql_num_rows($res_resultado)) { 
								if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }

								$codproveedor2=mysql_result($res_resultado,$contador,"articulos.codproveedor1");
								$cantidad_art=mysql_result($res_resultado,$contador,"factulinea.cantidad");
								$importe_art=mysql_result($res_resultado,$contador,"factulinea.importe");
								$codarticulo=mysql_result($res_resultado,$contador,"factulinea.codigo");
								$MM=mysql_result($res_resultado,$contador,"fecha_mes");
								$YYYY=mysql_result($res_resultado,$contador,"fecha_ano");
								$referencia=mysql_result($res_resultado,$contador,"articulos.referencia");
								$nombreprov=mysql_result($res_resultado,$contador,"proveedores.nombre");
								$stock=mysql_result($res_resultado,$contador,"articulos.stock");
								
						
								if (($codprod==$codarticulo) and ($codprov==$codproveedor2) and ($MM_FIRST==$MM) and ($YYYY_FIRST==$YYYY)){ 
								
									$sumaart=$sumaart+$cantidad_art;
									$sumaimporte=$sumaimporte+$importe_art;
									$stockfinal=$stock;										
				
								} else { 
									$pdf->Cell($w[0],5,$nomprov,'LRTB',0,'C');
									$pdf->Cell($w[1],5,$MM_FIRST.", ".$YYYY_FIRST,'LRTB',0,'C');
									$pdf->Cell($w[2],5,$codprod,'LRTB',0,'C');
									$pdf->Cell($w[3],5,$nomprod,'LRTB',0,'C');
									$pdf->Cell($w[4],5,$sumaart,'LRTB',0,'C');
									$pdf->Cell($w[5],5,$sumaimporte,'LRTB',0,'C');
									$pdf->Cell($w[6],5,$stockfinal,'LRTB',0,'C');
									$pdf->Ln(5);
								
									$sumaprov=$sumaprov+$sumaart;		
									$totprov=$totprov+$sumaimporte;
															
									if (!($codprov==$codproveedor2))
									{ 	
										$pdf->Cell(80,5,"",'LRTB',0,'C');
										$pdf->Cell(35,5,"Total articulos: ",'LRTB',0,'C');
										$pdf->Cell($w[5],5,$sumaprov,'LRTB',0,'C');
										$pdf->Cell($w[6],5,$totprov,'LRTB',0,'C');
										$pdf->Ln(10);
										$sumaprov=0;
										$totprov=0;
									} 
									$sumaart=$cantidad_art;
									$sumaimporte=$importe_art;
									$codprod=$codarticulo;
									$codprov=$codproveedor2;
									$nomprov=$nombreprov;
									$nomprod=$referencia;
									$MM_FIRST=$MM;
									$YYYY_FIRST=$YYYY;
									$stockfinal=$stock;
								};
								$contador++;
							}
							$sumaprov=$sumaprov+$sumaart;
							$totprov=$totprov+$sumaimporte;
							$pdf->Cell($w[0],5,$nomprov,'LRTB',0,'C');
							$pdf->Cell($w[1],5,$MM_FIRST.", ".$YYYY_FIRST,'LRTB',0,'C');
							$pdf->Cell($w[2],5,$codprod,'LRTB',0,'C');
							$pdf->Cell($w[3],5,$nomprod,'LRTB',0,'C');
							$pdf->Cell($w[4],5,$sumaart,'LRTB',0,'C');
							$pdf->Cell($w[5],5,$sumaimporte,'LRTB',0,'C');
							$pdf->Cell($w[6],5,$stock,'LRTB',0,'C');
							$pdf->Ln(5);
						
							$pdf->Cell(80,5,"",'LRTB',0,'C');
							$pdf->Cell(35,5,"Total articulos: ",'LRTB',0,'C');
							$pdf->Cell($w[5],5,$sumaprov,'LRTB',0,'C');
							$pdf->Cell($w[6],5,$totprov,'LRTB',0,'C');							
							
							$pdf->Ln(5);
$pdf->Output();
?> 
