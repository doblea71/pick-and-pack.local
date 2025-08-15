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
	
	//$pdf=new PDF();	
	$pdf=new PDF_AutoPrint();
	$pdf->Open();
	$pdf->AddPage(P,Letter);
    $pdf->SetLeftMargin(0);
    $pdf->SetRightMargin(0);
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','',10);	
	
	//======================================
	//   	SE ABGREGA FONDO 
	//======================================
	if ($fondofac=="SI") $pdf->Image("../fpdf/logo/".$layoutfactura.".jpg",0,0,212,295);
	
	//======================================
	//   	SE BUSCA LA FACTURA
	//======================================
	$codfactura=$_GET["codfactura"];
	$consulta = " Select codfactura, fecha, iva, facturas.codcliente as codcliente, facturas.coddir as coddir, ";
	$consulta.= " facturas.codvendedor as codvendedor, estado, totalfactura, fechavencimiento, codtransportef, codformapagof, ";
	$consulta.= " descuentototal, numfacturaimpresa,  observacion, ";
	$consulta.= " nombre, nif, direccion, codprovincia, codformapagof, girocliente, localidad ";
	$consulta.= " from facturas ";
	$consulta.= " left join clientes on facturas.codcliente=clientes.codcliente";
	$consulta.= " where facturas.codfactura='$codfactura' ";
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
	if ( ($numerofactura=="" or $numerofactura==0) and $numera=="SI" ) {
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
	//      NUMERO DE FACTURA
	//===========================================	
	$pdf->SetY($salto*2); 	
	$pdf->Cell($anchocaracter*75,4,"",0,0,'L',0);
	$pdf->Cell(10,4,$numerofactura,0,0,'L',0);

	//===========================================
	//      FECHA DE FACTURA
	//===========================================	
	$pdf->SetY($salto*7.5); 	
	$pdf->Cell($anchocaracter*60,4,"",0,0,'L',0);
	$pdf->Cell(8,5,$dia1,0,0,'L',0);
	$pdf->Cell(25,4,$mes1,0,0,'R',0);
	$pdf->Cell(52,4,$ano1,0,0,'R',0);	
	
	//===========================================
	//      NOMBRE DEL CLIENTE
	//===========================================	
	$pdf->SetY($salto*8.7); 	
	$pdf->Cell($anchocaracter*18,4,"",0,0,'L',0);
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
	$pdf->SetY($salto*10.2); 	
	$pdf->Cell($anchocaracter*18,4,"",0,0,'L',0);
    $pdf->Cell(40,4,$direccion,0,0,'L',0);	

	//===========================================
	//      COMUNA
	//===========================================	
	$pdf->Cell($anchocaracter*47,4,"",0,0,'L',0);
    $pdf->Cell(40,4,$dirlocalidad,0,0,'L',0);	

	//===========================================
	//      CIUDAD
	//===========================================	
	$pdf->SetY($salto*11.3); 	
	$pdf->Cell($anchocaracter*18,4,"",0,0,'L',0);
    $pdf->Cell(42,4,$provincia,0,0,'L',0);	

	//===========================================
	//      TELEFONO
	//===========================================	
	$pdf->Cell($anchocaracter*10,4,"",0,0,'L',0);
    $pdf->Cell(40,4,$dirtelefono,0,0,'L',0);

	//======================================
	//   	GIRO CLIENTE
	//======================================	
	$pdf->SetY($salto*12.5); 	 	
	$pdf->Cell($anchocaracter*18,4,"",0,0,'L',0);	
	$girocliente=$lafila["girocliente"];	
    $pdf->Cell(60,4,$girocliente,0,0,'L',0);	
	
	//===========================================
	//      RUT
	//===========================================	
	$pdf->Cell($anchocaracter*39,4,"",0,0,'L',0);
    $pdf->Cell(20,4,$lafila["nif"],0,0,'R',0);	
	
	//===========================================
	//      FORMA DE PAGO
	//===========================================	
	$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
	$consulta="select * from formapago where codformapago='$codfpago'";
	$query2=mysql_query($consulta);
	$row2=mysql_fetch_array($query2);
	$pdf->SetY($salto*14); 	
	$pdf->Cell($anchocaracter*28,4,"",0,0,'L',0);
    $pdf->Cell(30,4,$row2["nombrefp"],0,0,'L',0);	
	
	//===========================================
	//      VENDEDOR
	//===========================================
	$pdf->SetY($salto*15);
	$pdf->Cell($anchocaracter*44,4,"",0,0,'L',0);
	$pdf->Cell(50,4,"Vendedor : ".$nombrevendedor,0,0,'L',0);	
	
	//===========================================
	//      DESCUENTO
	//===========================================
	$pdf->SetY($salto*17.5);
	$pdf->Cell($anchocaracter*71,4,"",0,0,'L',0);
	$pdf->Cell(55,4,"Dcto %",0,0,'L',0);		
	
	//===========================================
	//   56 LINEAS EN PAGINA TAMAÑO CARTA
	//===========================================
	$contador=1;
	$pdf->SetY($salto*20);
	
	$consulta2 = "Select * from factulinea where codfactura='$codfactura' order by numlinea";
    $resultado2 = mysql_query($consulta2);
    
	$contador=1;
	while ($row=mysql_fetch_array($resultado2))
	{
		//===========================================
		//  CANTIDAD
		//===========================================		
		$pdf->Cell($anchocaracter*7,4,"",0,0,'L',0);
		$pdf->Cell(8,4,mysql_result($resultado2,$lineas,"cantidad"),0,0,'R');	

		//===========================================
		//  REFERENCIA
		//===========================================		
		$codarticulo=mysql_result($resultado2,$lineas,"codigo");
		$codfamilia=mysql_result($resultado2,$lineas,"codfamilia");		
		$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo'";
		$rs_articulos=mysql_query($sel_articulos);
		$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
		$referencia = substr(mysql_result($rs_articulos,0,"referencia"), 0, 20);
		$pdf->Cell($anchocaracter*5,4,"",0,0,'L',0);
		$pdf->Cell(26,4,$referencia." - ",0,0,'L');

		//===========================================
		//  DESCRIPCION
		//===========================================		
		$pdf->Cell($anchocaracter*3,4,"",0,0,'L',0);
		$pdf->Cell(73,4,$acotado,0,0,'L');

		//===========================================
		//  DESCUENTO
		//===========================================		
		if (mysql_result($resultado2,$lineas,"dcto")==0) {
			$pdf->Cell(15,4,"0 %",0,0,'R');
		} else { 
			$pdf->Cell(15,4,mysql_result($resultado2,$lineas,"dcto") . " %",0,0,'R');
		}

		//===========================================
		//  PRECIO
		//===========================================		
		$precio2= number_format(mysql_result($resultado2,$lineas,"precio"),0,",",".");	  
		$pdf->Cell($anchocaracter*6,4,"",0,0,'L',0);
		$pdf->Cell(13,4,$precio2,0,0,'R');
		
		//===========================================
		//  TOTAL
		//===========================================		
		$importe2= number_format(mysql_result($resultado2,$lineas,"importe"),0,",",".");	  
		$pdf->Cell(24,4,$importe2,0,0,'R');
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
	
	$pdf->SetY($salto*43);
	$pdf->Cell($anchocaracter*83,4,"",0,0,'L',0);
    $pdf->Cell(20,4,"NETO",0,0,'L',0);
    $pdf->Cell(20,4,$importe4,0,0,'R',0);
	$pdf->Ln(6);

	$pdf->Cell($anchocaracter*83,4,"",0,0,'L',0);
	$pdf->Cell(12,4,"DCTO",0,0,'L',0);
	$pdf->Cell(11,4,$descuentototal."%",0,0,'L',0);
	$pdf->Cell(17,4,$dcto,0,0,'R',0);	
	$pdf->Ln(6);	
	
	$pdf->Cell($anchocaracter*83,4,"",0,0,'L',0);
    $pdf->Cell(20,4,"SUBTOTAL",0,0,'L',0);
    $pdf->Cell(20,4,$subtot,0,0,'R',0);
	$pdf->Ln(6);	
	
	$pdf->Cell($anchocaracter*83,4,"",0,0,'L',0);
	$pdf->Cell(8,4,"IVA ",0,0,'L',0);
	$pdf->Cell(10,4,$lafila["iva"]." %",0,0,'L',0);
	$pdf->Cell(22,4,$impo,0,0,'R',0);	
	$pdf->Ln(6);
		
	$pdf->Cell($anchocaracter*83,4,"",0,0,'L',0);
	$pdf->Cell(20,4,"TOTAL ",0,0,'L',0);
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
	
	$pdf->SetY($salto*46);
	$pdf->Cell($anchocaracter*30,4,"",0,0,'L',0);

	$pdf->Cell(35,4,"Son :".$palabras_salto,0,0,'L',0);
	$pdf->Ln($salto);
	$pdf->Cell($anchocaracter*30,4,"",0,0,'L',0);
	$pdf->Cell(35,4,$linea2,0,0,'L',0);	
	
    @mysql_free_result($resultado); 
    @mysql_free_result($query);
	@mysql_free_result($resultado2); 
	@mysql_free_result($query3);

	$pdf->AutoPrint();
	$pdf->Output();	
		
?> 
