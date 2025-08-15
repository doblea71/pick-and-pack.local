<?php
	header('Content-Type: text/html; charset=UTF-8');
	
	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../funciones/fechas.php"); 
	include ("../conectar.php");	
	include ("../funciones/trae_parametros.php");		

	$pdf=new PDF (P,mm,array(216,279) );
	
	$pdf->Open();
	$pdf->AddPage();

	//==========================================================
	//   	     SE ABGREGA ENCABEZADO DE COTIZACION
	//==========================================================
	$logocotizacion=param( 'logocotizacion', 'estado' );
	if ( $logocotizacion==1 ) {
		$logocotizacionimagen=param( 'logocotizacion', 'valor' );
		$anchologocotizacion=param( 'anchologocotizacion', 'valor' );
		$altologocotizacion=param( 'altologocotizacion', 'valor' );
		$pdf->Image('../fotos/logocotizacion.jpg',5,2,$anchologocotizacion,$altologocotizacion);
	}	
	
	$codpedido=$_GET["codpedido"];
	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];	
	$id_usuario=$_GET["id_usuario"];	

	$codpedido=$registro;
	
	
	$sel_facturas = " SELECT * FROM pedidos WHERE codpedido=$codpedido";
	$rs_factura=mysql_query($sel_facturas); 
	
	if ( 0<mysql_num_rows($rs_factura) ) { 
		$codcliente = mysql_result($rs_factura,0,"codcliente");
		$fecha = mysql_result($rs_factura,0,"fecha");
		
		$sel_cli = " SELECT * FROM clientes WHERE codcliente=$codcliente ";
		$rs_cli=mysql_query($sel_cli); 
		
		if ( 0<mysql_num_rows($rs_cli) ) { 
			$rut = mysql_result($rs_cli,0,"nif");
			$nombre = mysql_result($rs_cli,0,"nombre");
		}	
	}

	$sel_lineas = " SELECT pedidolinea.*,articulos.* ";
	$sel_lineas.= " FROM pedidolinea, articulos ";
	$sel_lineas.= " WHERE ";
	$sel_lineas.= " pedidolinea.codpedido='$codpedido' AND pedidolinea.codigo=articulos.codarticulo ORDER BY pedidolinea.numlinea ASC";
	$rs_lineas=mysql_query($sel_lineas);
	$preciototal=0;
	$iva=0;
	$preciofinal=0;

	//Ttulos de las columnas
	$header_detalle=array('CODIGO','DESCRIPCION','CANTIDAD','PRECIO','TOTAL');
	$buff=array( 30, 70, 20, 30, 30 );
	
	//Ttulos de las de detalle
	$header_titulo=array('FECHA','NUMERO','CLIENTE','RUT' );
	$header_datos=array($fecha,$codpedido,$nombre,$rut );
	$w=array( 20, 30, 100, 30 );
			
	$contador=0;
	$linea=0;
	$filainicial=44;
	
	$iniciocotizacion=param( 'iniciocotizacion', 'valor' );
	if ( $iniciocotizacion<=0 ) {
		$iniciocotizacion=44;
	}		
	
	$totalneto; $totaliva; $totalconiva; $preciototal; 
	while ($contador < mysql_num_rows($rs_lineas)) {
		
		if( $contador==0 ) {

			$pdf->SetY($iniciocotizacion);
			$pdf->SetX(10);
			$pdf->Ln();    		
			
			//Colores, ancho de lnea y fuente en negrita
			$pdf->SetFillColor(200,200,200);
			$pdf->SetTextColor(0);
			$pdf->SetDrawColor(0,0,0);
			$pdf->SetLineWidth(.2);
			$pdf->SetFont('Arial','B',14);
				
			//Cabecera
			$pdf->Cell(180,7,'COTIZACION',1,0,'C',1);
			$pdf->Ln();
			$pdf->SetFont('Arial','B',8);

			for($i=0;$i<count($header_titulo);$i++) $pdf->Cell($w[$i],7,$header_titulo[$i],1,0,'L',1);
			$pdf->Ln();
			$pdf->SetFillColor(255,255,255);
			$pdf->SetFont('Arial','B',7);			
			for($i=0;$i<count($header_datos);$i++) $pdf->Cell($w[$i],7,$header_datos[$i],1,0,'L',1);
			$pdf->Ln();
			$pdf->Ln();			
			
			$pdf->SetFillColor(200,200,200);
			for($i=0;$i<count($header_detalle);$i++) { 
				if ( $i==3 or $i==4 ) { $alineacion='R'; } else { $alineacion='L'; }
				$pdf->Cell($buff[$i],7,$header_detalle[$i],1,0,$alineacion,1);
			}
			$pdf->Ln();
			$pdf->SetFillColor(255,255,255);
			$pdf->SetFont('Arial','B',7);
		}
				
		$referencia=substr(mysql_result($rs_lineas,$contador,"referencia"),0,15);
		$descripcion=mysql_result($rs_lineas,$contador,"descripcion");
		$cantidad=mysql_result($rs_lineas,$contador,"cantidad");
		$precio=mysql_result($rs_lineas,$contador,"precio");
		$importe=mysql_result($rs_lineas,$contador,"importe");
		$calculo=mysql_result($rs_lineas,$contador,"calculo");
		$glosa=mysql_result($rs_lineas,$contador,"glosa");
		
		$preciototal=$preciototal+$importe;
		
		if ( $calculo>0 ) {
			$descripcion=$descripcion.$glosa;
		}	
		
		$numero_decimales=param( 'NUMERO_DECIMALES_PDF', 'valor' );	
		
		if ( $referencia<>'glosa' ) { 
			$pdf->Cell($buff[0],5,$referencia,'LRTB',0,'L');
			$pdf->Cell($buff[1],5,utf8_decode($descripcion),'LRTB',0,'L');
			$pdf->Cell($buff[2],5,number_format($cantidad,$numero_decimales,",","."),'LRTB',0,'L');
			$pdf->Cell($buff[3],5,'$ '.number_format($precio,2,",","."),'LRTB',0,'R');
			$pdf->Cell($buff[4],5,'$ '.number_format($importe,0,",","."),'LRTB',0,'R');
		} else {
			$descripcion=mysql_result($rs_lineas,$contador,"glosa");
			$pdf->Cell($buff[0],5,'','LRTB',0,'L');
			$pdf->Cell($buff[1],5,utf8_decode($descripcion),'LRTB',0,'L');
			$pdf->Cell($buff[2],5,'','LRTB',0,'L');
			$pdf->Cell($buff[3],5,'','LRTB',0,'R');
			$pdf->Cell($buff[4],5,'','LRTB',0,'R');
		}
		
		//$totalneto=$totalneto+$preciosiniva; 
		//$totaliva=$totaliva+mysql_result($rs_lineas,$contador,"totalfactura")-$preciosiniva; 
		//$totalconiva=$totalconiva+mysql_result($rs_lineas,$contador,"totalfactura"); 
		
		$pdf->Ln();
		$contador++;
		$linea++;
		//if ( $linea==42 ) { $linea=0; 	$pdf->AddPage(); }
	}
	
	$totalneto=$preciototal;
	$totaliva=$totalneto*($ivaimp/100);
	$preciototal=$totalneto+$totaliva;
	
	$pdf->Cell($buff[0],5,'','',0,'L');
	$pdf->Cell($buff[1],5,'','',0,'L');
	$pdf->Cell($buff[2],5,'','',0,'L');
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell($buff[3],5,'NETO','LRTB',0,'R');
	$pdf->Cell($buff[4],5,'$ '.number_format($totalneto,0,",","."),'LRTB',0,'R');
	$pdf->Ln();
	
	$pdf->Cell($buff[0],5,'','',0,'L');
	$pdf->Cell($buff[1],5,'','',0,'L');
	$pdf->Cell($buff[2],5,'','',0,'L');
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell($buff[3],5,'IVA','LRTB',0,'R');
	$pdf->Cell($buff[4],5,'$ '.number_format($totaliva,0,",","."),'LRTB',0,'R');
	$pdf->Ln();

	$pdf->Cell($buff[0],5,'','',0,'L');
	$pdf->Cell($buff[1],5,'','',0,'L');
	$pdf->Cell($buff[2],5,'','',0,'L');
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell($buff[3],5,'TOTAL','LRTB',0,'R');
	$pdf->Cell($buff[4],5,'$ '.number_format($preciototal,0,",","."),'LRTB',0,'R');

	$pdf->Ln();	$pdf->Ln();	$pdf->Ln();
	
	$sel_lineas = " SELECT * FROM glosa_cotiza";
	$rs_lineas=mysql_query($sel_lineas);
	$glosa=mysql_result($rs_lineas,0,"texto");
	$glosa=utf8_decode($glosa);		
	$pdf->Write( 5, $glosa );	

	$pdf->Output();
?> 
