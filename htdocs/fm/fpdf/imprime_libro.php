<?php
	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../funciones/fechas.php"); 
	include ("../conectar.php");	

	$pdf=new PDF (P,mm,array(216,279) );
	
	$pdf->Open();
	$pdf->AddPage();

	$fechainicio=$_GET["fechainicio"];
	$fechafin=$_GET["fechafin"];
	$local=$_GET["local"];

	$where="1=1";
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND f.fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and f.fecha>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and f.fecha<='".explota($fechafin)."'";
			}
		}
	}

	$where.=" ORDER BY fecha DESC";
	$busqueda =" SELECT f.fecha as fecha, numfacturaimpresa, c.nombre, c.nif, totalfactura, f.local ";
    $busqueda.=" FROM facturas f";
    $busqueda.=" LEFT JOIN clientes c ON f.codcliente=c.codcliente";
    $busqueda.=" WHERE f.borrado=0 AND observacion<>'boleta' AND f.local=$local AND ".$where;	
	$res_resultado=mysql_query($busqueda);

	//Ttulos de las columnas
	$header=array('DIA','FACTURA','CLIENTE','RUT','NETO','IVA','TOTAL');

	$contador=0;
	$linea=0;
	$totalneto; $totaliva; $totalconiva; 
	while ($contador < mysql_num_rows($res_resultado)) {
		
		if( $linea==0 ) {
			$pdf->SetFillColor(255,255,255);
			$pdf->SetFont('Arial','B',7);

			$pdf->SetY(10);
			$pdf->SetX(10);
			//$pdf->MultiCell(210,6,strtoupper($nomempresa),0,L,0);

			$pdf->SetY(13);
			$pdf->SetX(10);
			//$pdf->MultiCell(210,6,strtoupper($rutempresa),0,L,0);

			$pdf->SetY(16);
			$pdf->SetX(10);
			//$pdf->MultiCell(210,6,strtoupper($giro),0,L,0);
			
			$pdf->SetY(19);
			$pdf->SetX(10);
			//$pdf->MultiCell(210,6,"DIRECCION: ".strtoupper($direccion).', '.strtoupper($comuna).', '.strtoupper($CiudadActual),0,L,0);
			
			$pdf->SetY(22);
			$pdf->SetX(10);
			//$pdf->MultiCell(210,6,"FONO: ".$fonos,0,L,0);
			$pdf->Ln();    		
			
			//Colores, ancho de lnea y fuente en negrita
			$pdf->SetFillColor(200,200,200);
			$pdf->SetTextColor(0);
			$pdf->SetDrawColor(0,0,0);
			$pdf->SetLineWidth(.2);
			$pdf->SetFont('Arial','B',8);
				
			//Cabecera
			$pdf->Cell(186,7,'VENTAS CON FACTURAS IVA SEPARADO'.'   ( Local:'.$local.' )',1,0,'C',1);
			$pdf->Ln();
			$w=array( 18, 18, 70, 20, 20, 20, 20 );
			for($i=0;$i<count($header);$i++) $pdf->Cell($w[$i],7,$header[$i],1,0,'L',1);
			$pdf->Ln();
			$pdf->SetFillColor(255,255,255);
			$pdf->SetFont('Arial','B',7);
		}
		
		$preciosiniva=(mysql_result($res_resultado,$contador,"totalfactura")*1)/(1+($ivaimp/100));
		
		$pdf->Cell($w[0],5,mysql_result($res_resultado,$contador,"fecha"),'LRTB',0,'L');
		$pdf->Cell($w[1],5,mysql_result($res_resultado,$contador,"numfacturaimpresa"),'LRTB',0,'L');
		$pdf->Cell($w[2],5,strtoupper(mysql_result($res_resultado,$contador,"nombre")),'LRTB',0,'L');
		$pdf->Cell($w[3],5,mysql_result($res_resultado,$contador,"nif"),'LRTB',0,'L');
		$pdf->Cell($w[4],5,number_format($preciosiniva,0,",","."),'LRTB',0,'L');
		$pdf->Cell($w[5],5,number_format(mysql_result($res_resultado,$contador,"totalfactura")-$preciosiniva,0,",","."),'LRTB',0,'L');
		$pdf->Cell($w[6],5,number_format(mysql_result($res_resultado,$contador,"totalfactura"),0,",","."),'LRTB',0,'L');

		$totalneto=$totalneto+$preciosiniva; 
		$totaliva=$totaliva+mysql_result($res_resultado,$contador,"totalfactura")-$preciosiniva; 
		$totalconiva=$totalconiva+mysql_result($res_resultado,$contador,"totalfactura"); 
		
		$pdf->Ln();
		$contador++;
		$linea++;
		if ( $linea==42 ) { $linea=0; 	$pdf->AddPage(); }
	}
	$pdf->Ln();
	$r=array( 50, 20, 20, 20 );	
	$pdf->Cell($r[0],5,'RESUMEN LIBRO DE VENTAS','LRTB',0,'L');
	$pdf->Cell($r[1],5,'NETO','LRTB',0,'L');
	$pdf->Cell($r[2],5,'IVA','LRTB',0,'L');
	$pdf->Cell($r[3],5,'TOTAL','LRTB',0,'L');
	$pdf->Ln();
	$pdf->Cell($r[0],5,'FACTURAS EMITIDAS: ('.$contador.')','LRTB',0,'L');
	$pdf->Cell($r[1],5,'$ '.number_format($totalneto,0,",","."),'LRTB',0,'L');
	$pdf->Cell($r[2],5,'$ '.number_format($totaliva,0,",","."),'LRTB',0,'L');
	$pdf->Cell($r[3],5,'$ '.number_format($totalconiva,0,",","."),'LRTB',0,'L');

	$pdf->Output();
?> 
