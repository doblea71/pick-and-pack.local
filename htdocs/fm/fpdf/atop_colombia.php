<?php

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	require('pdf_js.php');
	include("comunes.php");
	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	include ("Numbers/Words.php");	

	
	//==========================================================================================
	//   	CLASE PARA IMPRIMIR AUTOMATICAMENTE CUANDO SE ABRE EL PDF, UTILIZA PDF_JS
	//==========================================================================================
	class PDF_AutoPrint extends PDF_Javascript
	{
		function AutoPrint($dialog=false)
		{
			//Embed some JavaScript to show the print dialog or start printing immediately
			$param=($dialog ? 'true' : 'false');
			$script="print($param);";
			$this->IncludeJS($script);
		}
	}	
	
	$salida=$_GET["salida"];
	
	//======================================
	//   	SE CONFIGURA LA PAGINA Y OTROS
	//======================================
	
	$pdf=new PDF();	
	//$pdf=new PDF_AutoPrint();
	
	$pdf->Open();
	$pdf->AddPage(P,Letter);
    $pdf->SetLeftMargin(0);
    $pdf->SetRightMargin(0);
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(18,18,239);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','',9);	
	
	//======================================
	//   	SE ABGREGA FONDO 
	//======================================
	if ($fondofac=="SI") $pdf->Image("../fpdf/logo/".$layoutfactura.".jpg",0,0,212,295);
	
	//======================================
	//   	SE BUSCA LA FACTURA
	//======================================
	$codfactura=$_GET["codfactura"];
	$consulta = "Select * from facturas, clientes where facturas.codfactura='$codfactura' and facturas.codcliente=clientes.codcliente";
	$resultado = mysql_query($consulta);
	$lafila=mysql_fetch_array($resultado);

	//======================================
	//   	VENDEDOR
	//======================================	
	$codvendedor=$lafila["codvendedor"];
  	if ($codvendedor<>0) {
		$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
		$res_vendedor=mysql_query($query_vendedor);
		$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
	} else {
		$nombrevendedor="Sin determinar";						
	}
	
	//======================================
	//   	SE GENERA NUMERO DE FACTURA
	//======================================
	$numera=$_GET["numera"];	
	$numerofactura=$lafila["numfacturaimpresa"];	
	if ( $numerofactura=="" and $numera=="SI") {
		$fechanum=date("Y-m-d");	
		$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('', '$fechanum', '$codfactura' )";					
		$rs_numfac=mysql_query($query_numfac);
		$numerofactura=mysql_insert_id();	

		$sel_renum="UPDATE facturas SET numfacturaimpresa='$numerofactura', estado=4 WHERE codfactura='$codfactura'";
		$rs_renum=mysql_query($sel_renum);
		
		if ($setnumfac==1) {
			$setnumfac=0;
			$sel_renum="UPDATE facturas SET numfacturaimpresa='$numeracionfactura' WHERE codfactura='$codfactura'";
			$rs_renum=mysql_query($sel_renum);

			$sel_renum="UPDATE numerofacturas SET factura='$numeracionfactura' WHERE factura='$numerofactura'";
			$rs_renum=mysql_query($sel_renum);
			
			$sel_renum="UPDATE parametros SET setnumfac=0 WHERE indice=1";
			$rs_renum=mysql_query($sel_renum);
			$numerofactura=$numeracionfactura;
		}
	}
    $fecha = implota($lafila["fecha"]);
	$dia1=substr($fecha,0,2);
	$mes1=substr($fecha,3,2);
	$mes1=mes($mes1);
	$ano1=substr($fecha,6,4);	

	$salto=5;	
	$anchocaracter=2;	
	
	//===========================================
	//      DOCUMENTO
	//===========================================	
	$pdf->SetY($salto*14); 	
	$pdf->Cell($anchocaracter*6,4,"",0,0,'L',0);
	$pdf->Cell(10,4,"FACTURA",0,0,'L',0);

	//===========================================
	//      PAGINA
	//===========================================	
	$pdf->SetY($salto*14); 	
	$pdf->Cell($anchocaracter*32,4,"",0,0,'L',0);
	$pdf->Cell(10,4,"1",0,0,'L',0);	
	
	//===========================================
	//      NUMERO DE FACTURA
	//===========================================	
	$pdf->SetY($salto*14); 	
	$pdf->Cell($anchocaracter*17,4,"",0,0,'L',0);
	$pdf->Cell(10,4,$numerofactura,0,0,'L',0);

	//===========================================
	//      FECHA DE FACTURA
	//===========================================	
	$pdf->SetY($salto*14); 	
	$pdf->Cell($anchocaracter*43,4,"",0,0,'L',0);
	$pdf->Cell(8,4,$dia1,0,0,'L',0);
	$pdf->Cell(20,4,"de ".$mes1,0,0,'L',0);
	$pdf->Cell(20,4,"de ".$ano1,0,0,'L',0);	
	
	//===========================================
	//      NOMBRE DEL CLIENTE
	//===========================================	
	$pdf->SetY($salto*8); 	
	$pdf->Cell($anchocaracter*75,4,"",0,0,'L',0);
    $pdf->Cell(40,4,$lafila["nombre"],0,0,'L',0);	
	
	//===========================================
	//      DIRECCION
	//===========================================	
	$codcliente=$lafila["codcliente"];
	$coddireccion=$lafila["coddir"];
	$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
	$rs_dir=mysql_query($sel_direccion);
	$direccion=mysql_result($rs_dir,0,"direccion");
	$provincia=mysql_result($rs_dir,0,"dircodprovincia");
	$dircodpostal=mysql_result($rs_dir,0,"dircodpostal");
	$dirlocalidad=mysql_result($rs_dir,0,"dirlocalidad");
	$dirtelefono=mysql_result($rs_dir,0,"dirtelefono");
	$dirmovil=mysql_result($rs_dir,0,"dirmovil");
	$pdf->SetY($salto*10); 	
	$pdf->Cell($anchocaracter*75,4,"",0,0,'L',0);
    $pdf->Cell(40,4,$direccion,0,0,'L',0);	

	//===========================================
	//      COMUNA
	//===========================================	
	$pdf->Cell($anchocaracter*47,4,"",0,0,'L',0);
    //$pdf->Cell(40,4,$dirlocalidad,0,0,'L',0);	

	//===========================================
	//      CIUDAD
	//===========================================	
	$pdf->SetY($salto*11); 	
	//$pdf->Cell($anchocaracter*66,4,"",0,0,'L',0);
    //$pdf->Cell(42,4,$provincia,0,0,'L',0);	

	//===========================================
	//      TELEFONO
	//===========================================	
	$pdf->Cell($anchocaracter*75,4,"",0,0,'L',0);
    $pdf->Cell(40,4,$dirtelefono,0,0,'L',0);

	//======================================
	//   	GIRO CLIENTE
	//======================================	
	$pdf->SetY($salto*9); 	 	
	//$pdf->Cell($anchocaracter*18,4,"",0,0,'L',0);	
	//$girocliente=$lafila["girocliente"];	
    //$pdf->Cell(60,4,$girocliente,0,0,'L',0);	
	
	//===========================================
	//      RUT
	//===========================================	
	$pdf->Cell($anchocaracter*70,4,"",0,0,'L',0);
    $pdf->Cell(20,4,$lafila["nif"],0,0,'R',0);	
	
	//===========================================
	//      FORMA DE PAGO
	//===========================================	
	$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
	$consulta="select * from formapago where codformapago='$codfpago'";
	$query2=mysql_query($consulta);
	$row2=mysql_fetch_array($query2);
	$pdf->SetY($salto*17); 	
	$pdf->Cell($anchocaracter*6,4,"",0,0,'L',0);
    $pdf->Cell(30,4,$row2["nombrefp"],0,0,'L',0);	
	
	//===========================================
	//      VENDEDOR
	//===========================================
	//$pdf->SetY($salto*19.2);
	//$pdf->Cell($anchocaracter*24,4,"",0,0,'L',0);
	//$pdf->Cell(50,4,"Vendedor : ".$nombrevendedor,0,0,'L',0);	
	
	//===========================================
	//      DESCUENTO
	//===========================================
	//$pdf->SetY($salto*21.2);
	//$pdf->Cell($anchocaracter*71,4,"",0,0,'L',0);
	//$pdf->Cell(50,4,"Dcto %",0,0,'L',0);		
	
	//===========================================
	//   56 LINEAS EN PAGINA TAMAÑO CARTA
	//===========================================
	$contador=1;
	$pdf->SetY($salto*21);
	
	$consulta2 = "Select * from factulinea where codfactura='$codfactura' order by numlinea";
    $resultado2 = mysql_query($consulta2);
    
	$contador=1;
	while ($row=mysql_fetch_array($resultado2))
	{
		//===========================================
		//  REFERENCIA
		//===========================================		
		$codarticulo=mysql_result($resultado2,$lineas,"codigo");
		$codfamilia=mysql_result($resultado2,$lineas,"codfamilia");		
		$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo' AND codfamilia='$codfamilia'";
		$rs_articulos=mysql_query($sel_articulos);
		$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
		$referencia = substr(mysql_result($rs_articulos,0,"referencia"), 0, 20);
		$pdf->Cell($anchocaracter*5,4,"",0,0,'L',0);
		$pdf->Cell(17,4,$referencia,0,0,'L');

		//===========================================
		//  DESCRIPCION
		//===========================================		
		$pdf->Cell($anchocaracter*5,4,"",0,0,'L',0);
		$pdf->Cell(67,4,$acotado,0,0,'L');

		//===========================================
		//  CANTIDAD
		//===========================================		
		$pdf->Cell($anchocaracter*5,4,"",0,0,'L',0);
		$pdf->Cell(8,4,mysql_result($resultado2,$lineas,"cantidad"),0,0,'R');	

		//===========================================
		//  PRECIO
		//===========================================		
		$precio2= number_format(mysql_result($resultado2,$lineas,"precio"),0,",",".");	  
		$pdf->Cell($anchocaracter*7,4,"",0,0,'L',0);
		$pdf->Cell(13,4,$precio2,0,0,'R');
		
		//===========================================
		//  DESCUENTO
		//===========================================	
		$pdf->Cell($anchocaracter*11,4,"",0,0,'L',0);		
		if (mysql_result($resultado2,$lineas,"dcto")==0) {
			$pdf->Cell(15,4,"0 %",0,0,'R');
		} else { 
			$pdf->Cell(15,4,mysql_result($resultado2,$lineas,"dcto") . " %",0,0,'R');
		}
		
		//===========================================
		//  TOTAL
		//===========================================		
		$importe2= number_format(mysql_result($resultado2,$lineas,"importe"),0,",",".");	  
		$pdf->Cell(20,4,$importe2,0,0,'R');
		$pdf->Ln($salto);	

		//vamos acumulando el importe
		$importe=$importe + mysql_result($resultado2,$lineas,"importe");
		$contador=$contador + 1;
		$lineas=$lineas + 1;	
		$contador++;
	}
	
	// Parametro global Cantidad de filas en el detalle
	while ($contador<$FilasDetalleFactura)
	{
		$pdf->Cell(25,4,"",0,0,'C');
		$pdf->Ln($salto);	
		$contador=$contador +1;
	}

	//===========================================
	//      TOTALES DE LA FACTURA
	//===========================================
    $importe4=number_format($importe,0,",",".");
	
	$descuentototal=$lafila["descuentototal"];
	$dcto=$importe*($descuentototal/100);

	$subtot=$importe-$dcto;
	$dcto=number_format($dcto,0,",",".");	

	$ivai=$lafila["iva"];
	$impo=$subtot*($ivai/100);

	$total=$subtot+$impo; 
    $subtot=number_format($subtot,0,",",".");	
	$impo=number_format($impo,0,",",".");	
	$total2= number_format($total,0,",",".");	
	
	$pdf->SetY($salto*45);
	$pdf->Cell($anchocaracter*67,4,"",0,0,'L',0);
    $pdf->Cell(20,4,$importe4,0,0,'R',0);
	$pdf->Ln(6);
	
	$pdf->SetY($salto*45);
	$pdf->Cell($anchocaracter*85,4,"",0,0,'L',0);
	$pdf->Cell(11,4,$descuentototal."%",0,0,'L',0);

	$pdf->SetY($salto*45);	
	$pdf->Cell($anchocaracter*91,4,"",0,0,'L',0);
	$pdf->Cell(22,4,$impo,0,0,'R',0);	
	$pdf->Ln(6);

	$pdf->SetY($salto*48.5);		
	$pdf->Cell($anchocaracter*92,4,"",0,0,'L',0);
	$pdf->Cell(20,4,$total2,0,0,'R',0);

	//===========================================
	//      Calculamos de numero a palabras
	//===========================================
	$nw = new Numbers_Words();

	$palabras_salto=$nw->toWords(round($total,0), "es");
	$palabras_salto.=" pesos";
	$largopalabra=strlen($palabras_salto);
	if (strlen($palabras_salto)>50) {
		$YY=-1; $sigue=true; $puntero=0;
		while ($sigue and $YY<50) {

			$YY=strpos($palabras_salto," ",$YY+1);
			if($YY===false) { $sigue=false; } else { $puntero=$YY;  }
			
		}
		$linea2=substr($palabras_salto,$puntero+1,$largopalabra);
		$palabras_salto=substr($palabras_salto,0,$puntero);
	}	
	
	$pdf->SetY($salto*47);
	$pdf->Cell($anchocaracter*10,4,"",0,0,'L',0);

	$pdf->Cell(35,4,"Son :".$palabras_salto,0,0,'L',0);
	$pdf->Ln($salto);
	$pdf->Cell($anchocaracter*10,4,"",0,0,'L',0);
	$pdf->Cell(35,4,$linea2,0,0,'L',0);	
	
    @mysql_free_result($resultado); 
    @mysql_free_result($query);
	@mysql_free_result($resultado2); 
	@mysql_free_result($query3);

	//$pdf->AutoPrint();
	$pdf->Output();	
		
?> 
