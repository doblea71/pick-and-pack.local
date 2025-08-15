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
$pdf->MultiCell(210,6,"Informe de Cobranza",0,C,0);

$pdf->Ln();    
	
//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);


//Buscamos y listamos las familias

$hoy=date("Y/m/d");
$codvendedor=$_GET["cboVendedor"];
$codprovincia=$_GET["cboProvincias"];
$estado=$_GET["cboEstados"];
$fechainicio=$_GET["fechainicio"];
if ($fechainicio<>"") { $fechainicio=explota($fechainicio); }
$fechafin=$_POST["fechafin"];
if ($fechafin<>"") { $fechafin=explota($fechafin); }

$cadena_busqueda=$_GET["cadena_busqueda"];

$where="1=1";
if ($codprovincia > "0") { $where.=" AND direcciones.dircodprovincia='$codprovincia'"; }
if ($codvendedor > "0") { $where.=" AND vendedores.codvendedor='$codvendedor'"; }
if ($estado <> 0) { $where.=" AND estado='$estado'"; }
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
$where.=" ORDER BY vendedores.nombre ASC, clientes.nombre ASC, facturas.fecha ASC";

//Ttulos de las columnas
$header=array('Vendedor','Ciudad','Cliente','Fono','Factura','Fecha','Dias','Total');

//Colores, ancho de lnea y fuente en negrita
$pdf->SetFillColor(200,200,200);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(.2);
$pdf->SetFont('Arial','B',8);
	
//Cabecera
$w=array(35,35,35,20,15,20,10,20);
for($i=0;$i<count($header);$i++)
	$pdf->Cell($w[$i],7,$header[$i],1,0,'C',1);
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$sel_resultado="SELECT distinct  
						facturas.codfactura, 
						facturas.fecha, 
						facturas.totalfactura, 
						facturas.codvendedor, 
						facturas.estado, 
						fechavencimiento, 
						clientes.nombre, 
						clientes.codcliente 
						FROM facturas, clientes, direcciones, vendedores 
						WHERE 
						facturas.codvendedor=vendedores.codvendedor AND 
						facturas.codcliente=clientes.codcliente AND 
						direcciones.codcliente=clientes.codcliente AND 
						facturas.borrado=0 AND 
						vendedores.borrado=0 AND 
						".$where;
						
$res_resultado=mysql_query($sel_resultado);
$cvend=mysql_result($res_resultado,0,"facturas.codvendedor");
$contador=0;

while ($contador < mysql_num_rows($res_resultado)) {

$codcliente=mysql_result($res_resultado,$contador,"clientes.codcliente");
									
$codvendedor=mysql_result($res_resultado,$contador,"facturas.codvendedor");
									
$sel_nomvendedor="SELECT nombre FROM vendedores WHERE codvendedor='$codvendedor'";
$res_nomvendedor=mysql_query($sel_nomvendedor);
$nombrevendedor=mysql_result($res_nomvendedor,0,"nombre");
																
$sel_codprovincia="SELECT dircodprovincia, dirtelefono FROM direcciones WHERE codcliente='$codcliente'";
$res_codprovincia=mysql_query($sel_codprovincia);
$codprovincia=mysql_result($res_codprovincia,0,"dircodprovincia");
$fonocliente=mysql_result($res_codprovincia,0,"dirtelefono");
									
$sel_nomprovincia="SELECT nombreprovincia FROM provincias WHERE codprovincia='$codprovincia'";
$res_nomprovincia=mysql_query($sel_nomprovincia);
$nombreprovincia=mysql_result($res_nomprovincia,0,"nombreprovincia");
									
$fechavto=mysql_result($res_resultado,$contador,"fechavencimiento");
// restar fechas en YYYY/MM/DD
$f1=strtotime($hoy);
$f2=strtotime($fechavto);
$diff = $f2 - $f1;		
						
$sel_cobros="SELECT sum(importe) as aportaciones FROM cobros WHERE codfactura='".mysql_result($res_resultado,$contador,"codfactura")."'";
$rs_cobros=mysql_query($sel_cobros);
$aportaciones=mysql_result($rs_cobros,0,"aportaciones"); 
$pendiente=mysql_result($res_resultado,$contador,"facturas.totalfactura") - $aportaciones;
$sumtotal=$pendiente+$sumtotal;

if (!($cvend==$codvendedor)) {

	$pdf->Cell($w[8],5,"Total Vendedor: ".number_format($sumavendedor,1,",","."),'LRTB',0,'R');
	$pdf->Ln(6);
	$sumavendedor=0;
	$cvend=$codvendedor;
}
	$sumavendedor=$sumavendedor+$pendiente;
	$pdf->Cell($w[0],5,$nombrevendedor,'LRTB',0,'C');
	$pdf->Cell($w[1],5,trim($nombreprovincia),'LRTB',0,'C');
	$pdf->Cell($w[2],5,mysql_result($res_resultado,$contador,"nombre"),'LRTB',0,'C');
	$pdf->Cell($w[3],5,$fonocliente,'LRTB',0,'C');
	$pdf->Cell($w[4],5,mysql_result($res_resultado,$contador,"codfactura"),'LRTB',0,'C');
	$pdf->Cell($w[5],5,mysql_result($res_resultado,$contador,"fecha"),'LRTB',0,'C');
	$pdf->Cell($w[6],5,date('d',$diff),'LRTB',0,'C');
	$pdf->Cell($w[7],5,number_format($pendiente,1,",","."),'LRTB',0,'C');
	$pdf->Ln();
	$contador++;
};
	$pdf->Cell($w[8],5,"Total Vendedor: ".number_format($sumavendedor,1,",","."),'LRTB',0,'R');
	$pdf->Ln(13);

	$pdf->Cell($w[9],5,"Total General: ".number_format($sumtotal,1,",","."),'LRTB',0,'R');
	
$pdf->Output();
?> 
