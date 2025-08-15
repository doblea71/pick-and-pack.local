<?php
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	include("../conectar.php");
	include("../funciones/ean13.php");
	
	$codpedido=$_GET["codpedido"];
	$ncopias=$_GET["ncopias"];
	
	$sel_facturas = " SELECT descuentototal, name";
	$sel_facturas.= " FROM pedidos ";
    $sel_facturas.= " LEFT JOIN jos_users ON pedidos.codvendedor=jos_users.id";	
	$sel_facturas.= " WHERE pedidos.codpedido='$codpedido'";
	$rs_factura=mysql_query($sel_facturas); 
	
	$usuariouser=$usuarionombre;
	
	class PDF extends FPDF
	{
	
		function EAN13($x,$y,$barcode,$h=8,$w=.56)
		{
			$this->Barcode($x,$y,$barcode,$h,$w,13);
		}

		function Barcode($x,$y,$barcode,$h,$w,$len)
		{
			$codes=array(
				'A'=>array(
					'0'=>'0001101','1'=>'0011001','2'=>'0010011','3'=>'0111101','4'=>'0100011',
					'5'=>'0110001','6'=>'0101111','7'=>'0111011','8'=>'0110111','9'=>'0001011'),
				'B'=>array(
					'0'=>'0100111','1'=>'0110011','2'=>'0011011','3'=>'0100001','4'=>'0011101',
					'5'=>'0111001','6'=>'0000101','7'=>'0010001','8'=>'0001001','9'=>'0010111'),
				'C'=>array(
					'0'=>'1110010','1'=>'1100110','2'=>'1101100','3'=>'1000010','4'=>'1011100',
					'5'=>'1001110','6'=>'1010000','7'=>'1000100','8'=>'1001000','9'=>'1110100')
			);

			$parities=array(
				'0'=>array('A','A','A','A','A','A'),
				'1'=>array('A','A','B','A','B','B'),
				'2'=>array('A','A','B','B','A','B'),
				'3'=>array('A','A','B','B','B','A'),
				'4'=>array('A','B','A','A','B','B'),
				'5'=>array('A','B','B','A','A','B'),
				'6'=>array('A','B','B','B','A','A'),
				'7'=>array('A','B','A','B','A','B'),
				'8'=>array('A','B','A','B','B','A'),
				'9'=>array('A','B','B','A','B','A')
			);
			
			$code='101';
			$p=$parities[$barcode{0}];
			for($i=1;$i<=6;$i++)
				$code.=$codes[$p[$i-1]][$barcode{$i}];
			$code.='01010';
			for($i=7;$i<=12;$i++)
				$code.=$codes['C'][$barcode{$i}];
			$code.='101';
			//Draw bars
			for($i=0;$i<strlen($code);$i++)
			{
				if($code{$i}=='1')
					$this->Rect($x+$i*$w,$y,$w,$h,'F');
			}
			//Print text uder barcode
			$this->SetFont('Arial','',5);
			$this->Text($x+1,$y+$h+6/$this->k,substr($barcode,-$len));
			//$this->Text($x+22,$y+$h+6/$this->k,"Desarrollado por www.FactureMas.com");
		}
	}
	
	$pdf=new PDF (P,mm,array(76,160) );

	$pdf->Open();
	$pdf->AddPage();

	$pdf->SetFont('Arial','',8);
	$fila=17;
	$altofila=3;
	
	$codsalida=genera_ean13($codpedido);
	$pdf->EAN13(1,1,$codsalida);

	$pdf->SetFont('Arial','',8);
	$pdf->Text(2,$fila+($altofila*0),"COTIZACION : ".$codpedido); 
	$pdf->Text(47,$fila+($altofila*0),"Fecha: ".Date("d/m/y")); 
	$pdf->Text(2,$fila+($altofila*1),"Vendedor : ".$usuariouser); 
	$pdf->Text(47,$fila+($altofila*1),"Hora  : ".Date("H:i:s a")); 

	//$pdf->Text(2,$fila+($altofila*3),$nomempresa);
	//$pdf->Text(2,$fila+($altofila*4),$giro);
	//$pdf->Text(2,$fila+($altofila*5),$giro2);
	//$pdf->Text(2,$fila+($altofila*6),$direccion.", Comuna ".$comuna);
	//$pdf->Text(2,$fila+($altofila*7),$CiudadActual);
	//$pdf->Text(56,$fila+($altofila*7),"F: ".$fonos);

	$pdf->SetY(22);	$pdf->SetX(1);
	$pdf->Cell(32,4,"ARTICULO",0,0,'L',0);	
	$pdf->Cell(15,4,"CANT",0,0,'L',0);	
	$pdf->Cell(10,4,"UNIDAD",0,0,'L',0);	
	$pdf->Cell(15,4,"VALOR",0,0,'R',0);	
	$pdf->Ln(1);
	$pdf->SetX(1);
	$pdf->Cell(80,4,"_____________________________________________",0,0,'L',0);	

	$sel_lineas = " SELECT pedidolinea.*,articulos.* ";
	$sel_lineas.= " FROM pedidolinea,articulos ";
	$sel_lineas.= " WHERE ";
	$sel_lineas.= " pedidolinea.codpedido='$codpedido' AND pedidolinea.codigo=articulos.codarticulo ORDER BY pedidolinea.numlinea ASC";
	$rs_lineas=mysql_query($sel_lineas);
	$preciototal=0;
	$iva=0;
	$preciofinal=0;

	$pdf->Ln(4);
	for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) { 	
		$referencia=mysql_result($rs_lineas,$i,"referencia");
		$descripcion=mysql_result($rs_lineas,$i,"descripcion");
		$cantidad=mysql_result($rs_lineas,$i,"cantidad");
		$precio=mysql_result($rs_lineas,$i,"precio");
		$importe=mysql_result($rs_lineas,$i,"importe");
		$preciototal=$preciototal+$importe;

		$pdf->SetX(1);
		$pdf->Cell(15,4,$referencia,0,0,'L',0);	
		$pdf->Cell(28,4,substr($descripcion,0,25),0,0,'L',0);	
		$pdf->Ln(3);
		$pdf->Cell(28,4,$cantidad,0,0,'R',0);	
		$pdf->Cell(22,4,$simbolomoneda." ".number_format($precio,0,",","."),0,0,'R',0);	
		$pdf->Cell(13,4,$simbolomoneda." ".number_format($importe,0,",","."),0,0,'R',0);	
		$pdf->Ln(3);
	}
	$descuentototal=mysql_result($rs_factura,0,"descuentototal");
	$mondesc=($preciototal*(number_format($descuentototal,0,",",".")/100));
	$subtotal=$preciototal-$mondesc; 

	$pdf->Ln(3);	
	$pdf->Cell(63,4,$simbolomoneda." ".number_format($preciototal,0,",","."),0,0,'R',0);	
	$pdf->Ln(3);
	$pdf->Cell(40,4,"TOTAL :",0,0,'R',0);	
	$pdf->Cell(23,4,$simbolomoneda." ".number_format($subtotal,0,",","."),0,0,'R',0);	
	
	$pdf->Ln(2);
	$pdf->SetX(1);
	$pdf->Cell(80,4,"_____________________________________________",0,0,'L',0);	

	$pdf->Ln(3);
	$pdf->SetX(1);
	$pdf->Cell(80,4,"Gracias por su visita",0,0,'C',0);	
	$pdf->Output($codpedido.".pdf", "F");
	
	//$comando='FoxitReader.exe '.$codpedido.'.pdf /t '.'"VENDOR THERMAL PRINTER"';
	$comando='C:\AppServ\www\fm\fpdf\fr\FoxitReader.exe '.$codpedido.'.pdf /p ';
	exec($comando); 	
	//unlink($codpedido.'.pdf');

	//  Escribir services.msc en ejecutar
	//  Localizar el servicio de apache y darle click con el botón derecho, seleccionando propiedades
	//  Irte a la pestaña Iniciar Sesión
	//  Dar click en "Permitir a los serbvicios que interactúen con el escritorio"
	//  Reiniciar apache
	//  Configura tu php.ini donde dice safe_mode= off
	//  Configura tu php.ini donde dice safe_mode_exec_dir="C:/AppServ/www/fm/fpdf/fr"
	//  Se deben utilizar comillas simples para formar el comado para que no evalue las variables
	
?>
