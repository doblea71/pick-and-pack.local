<?php

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	//require('pdf_js.php');
	include("comunes.php");
	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	include ("Numbers/Words.php");	

	$direccionempresa=$direccion;
	
	//==========================================================================================
	//   	CLASE PARA IMPRIMIR AUTOMATICAMENTE CUANDO SE ABRE EL PDF, UTILIZA PDF_JS
	//==========================================================================================
	//class PDF_AutoPrint extends PDF_Javascript
	//{
	//	function AutoPrint($dialog=false)
	//	{
	//		//Embed some JavaScript to show the print dialog or start printing immediately
	//		$param=($dialog ? 'true' : 'false');
	//		$script="print($param);";
	//		$this->IncludeJS($script);
	//	}
	//}	
	
	$salida=$_GET["salida"];
	
	//======================================
	//   	SE CONFIGURA LA PAGINA Y OTROS
	//======================================
	
	$pdf=new PDF('P', 'mm', array(215,270));	
	//$pdf=new PDF_AutoPrint();
	$pdf->Open();
	$pdf->AddPage('P', 'mm', array(215,270));
    $pdf->SetLeftMargin(0);
    $pdf->SetRightMargin(0);
    $pdf->SetAutoPageBreak(false,0);
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(18,18,239);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','',10);	
	
	//======================================
	//   	SE ABGREGA FONDO 
	//======================================
	$cabecera=5.3;
	if ($fondofac=="SI") { 
		$pdf->Image("../fpdf/logo/".$layoutfactura.".jpg",0,0,215,270);
		$cabecera=8;
	} 
	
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
	if ( $numerofactura==0 and $numera=="SI") {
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

			$sel_renum="TRUNCATE numerofacturas";
			$rs_renum=mysql_query($sel_renum);

			$query_numfac="INSERT INTO numerofacturas (factura, fechaimpresion, codfolio) VALUES ('$numeracionfactura', '$fechanum', '$codfactura' )";					
			$rs_numfac=mysql_query($query_numfac);			
			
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
	$pdf->SetY($salto*(0+$cabecera)); 	
	$pdf->Cell($anchocaracter*65,4,"",0,0,'L',0);
	$pdf->Cell(10,4,$numerofactura,0,0,'L',0);

	//===========================================
	//      FECHA DE FACTURA
	//===========================================	
	$pdf->SetY($salto*(4+$cabecera)); 	
	$pdf->Cell($anchocaracter*52,4,"",0,0,'L',0);
	$pdf->Cell(20,4,$dia1,0,0,'L',0);
	$pdf->Cell(63,4,$mes1,0,0,'L',0);
	$pdf->Cell(20,4,$ano1,0,0,'L',0);	
	
	//===========================================
	//      NOMBRE DEL CLIENTE
	//===========================================	
	$pdf->SetY($salto*(5+$cabecera)); 	
	$pdf->Cell($anchocaracter*14,4,"",0,0,'L',0);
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
	$pdf->SetY($salto*(6+$cabecera)); 	
	$pdf->Cell($anchocaracter*14,4,"",0,0,'L',0);
    $pdf->Cell(40,4,$direccion,0,0,'L',0);	

	//===========================================
	//      COMUNA
	//===========================================	
	$pdf->Cell($anchocaracter*37,4,"",0,0,'L',0);
    $pdf->Cell(30,4,$dirlocalidad,0,0,'L',0);	

	//===========================================
	//      CIUDAD
	//===========================================	
    //$pdf->Cell(30,4,", ".$provincia,0,0,'L',0);	

	//===========================================
	//      TELEFONO
	//===========================================	
	$pdf->SetY($salto*(7+$cabecera)); 	
	$pdf->Cell($anchocaracter*70,4,"",0,0,'L',0);
    $pdf->Cell(40,4,$dirtelefono,0,0,'L',0);

	//======================================
	//   	GIRO CLIENTE
	//======================================	
	$pdf->SetY($salto*(7+$cabecera)); 	 	
	$pdf->Cell($anchocaracter*14,4,"",0,0,'L',0);	
	$girocliente=$lafila["girocliente"];	
    $pdf->Cell(60,4,$girocliente,0,0,'L',0);	
	
	//===========================================
	//      RUT
	//===========================================	
	$pdf->SetY($salto*(5+$cabecera)); 	
	$pdf->Cell($anchocaracter*70,4,"",0,0,'L',0);
    $pdf->Cell(20,4,$lafila["nif"],0,0,'L',0);	
	
	//===========================================
	//      FORMA DE PAGO
	//===========================================	
	$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
	$consulta="select * from formapago where codformapago='$codfpago'";
	$query2=mysql_query($consulta);
	$row2=mysql_fetch_array($query2);
	$pdf->SetY($salto*(8+$cabecera)); 	
	$pdf->Cell($anchocaracter*70,4,"",0,0,'L',0);
    $pdf->Cell(30,4,$row2["nombrefp"],0,0,'L',0);	
	
	//===========================================
	//      VENDEDOR
	//===========================================
	$pdf->SetY($salto*(10+$cabecera));
	$pdf->Cell($anchocaracter*34,4,"",0,0,'L',0);
	//$pdf->Cell(50,4,"Vendedor : ".$nombrevendedor,0,0,'L',0);	
	
	//===========================================
	//      DESCUENTO
	//===========================================
	$pdf->SetY($salto*(12+$cabecera));
	$pdf->Cell($anchocaracter*79,4,"",0,0,'L',0);
	//$pdf->Cell(50,4,"Dcto %",0,0,'L',0);		
	
	//===========================================
	//   56 LINEAS EN PAGINA TAMAÑO CARTA
	//===========================================
	$contador=1;
	$pdf->SetY($salto*(12.5+$cabecera));
	
	$consulta2 = "Select * from factulinea where codfactura='$codfactura' order by numlinea";
    $resultado2 = mysql_query($consulta2);
    
	$contador=1; $importe=0;
	while ($row=mysql_fetch_array($resultado2))
	{
		//===========================================
		//  CANTIDAD
		//===========================================		
		$pdf->Cell($anchocaracter*6,4,"",0,0,'L',0);
		$pdf->Cell(8,4,mysql_result($resultado2,$lineas,"cantidad"),0,0,'R');	

		//===========================================
		//  REFERENCIA
		//===========================================		
		$codarticulo=mysql_result($resultado2,$lineas,"codigo");
		$codfamilia=mysql_result($resultado2,$lineas,"codfamilia");		
		$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo' AND codfamilia='$codfamilia'";
		$rs_articulos=mysql_query($sel_articulos);
		$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
		$referencia = substr(mysql_result($rs_articulos,0,"referencia"), 0, 10);
		$pdf->Cell($anchocaracter*4,4,"",0,0,'L',0);
		$pdf->Cell(15,4,$referencia."   ",0,0,'L');

		//===========================================
		//  DESCRIPCION
		//===========================================		
		$pdf->Cell($anchocaracter*3,4,"",0,0,'L',0);
		$pdf->Cell(80,4,$acotado,0,0,'L');

		//===========================================
		//  PRECIO
		//===========================================		
		$pdf->Cell($anchocaracter*4,4,"",0,0,'L',0);
		$pdf->Cell(15,4,number_format(mysql_result($resultado2,$lineas,"precio"),0,"",""),0,0,'R');		
		
		//===========================================
		//  DESCUENTO
		//===========================================		
		if (mysql_result($resultado2,$lineas,"dcto")==0) {
			$pdf->Cell(17,4,"   ",0,0,'R');
		} else { 
			$pdf->Cell(17,4,mysql_result($resultado2,$lineas,"dcto") . " %",0,0,'R');
		}
		
		//===========================================
		//  TOTAL
		//===========================================		
		$pdf->Cell(25,4,number_format(mysql_result($resultado2,$lineas,"importe"),0,"",""),0,0,'R');
		$pdf->Ln($salto);	

		//vamos acumulando el importe
		$importe=$importe + mysql_result($resultado2,$lineas,"importe");
		$contador=$contador + 1;
		$lineas=$lineas + 1;	
		$contador++;
	}

	//===========================================
	//      TOTALES DE LA FACTURA
	//===========================================
	
	$importe2=number_format($importe,0,",",".");	
	$pdf->SetY($salto*(36+$cabecera));
	$pdf->Cell($anchocaracter*69,4,"",0,0,'L',0);
      $pdf->Cell(40,4,"",0,0,'L',0);
      $pdf->Cell(20,4,$importe2,0,0,'R',0);
	$pdf->Ln(4.9);

	$descuentototal=$lafila["descuentototal"];
	$dcto=$importe*($descuentototal/100);
	$subtot=$importe-$dcto;	
	$subtot2=$importe-$dcto;	

	$ivai=$lafila["iva"];
	$preciosiniva=($subtot*1)/(1+($ivai/100));	
	$impo=$preciosiniva*($ivai/100);	

	$impo=number_format($impo,0,",",".");		
	$preciosiniva=number_format($preciosiniva,0,",",".");		
	$dcto=number_format($dcto,0,",",".");
	$subtot=number_format($subtot,0,",",".");	

	$pdf->Cell($anchocaracter*69,4,"",0,0,'L',0);
	$pdf->Cell(16,4,"DCTO",0,0,'L',0);
	$pdf->Cell(11,4,$descuentototal."%",0,0,'R',0);
	$pdf->Cell(33,4,$dcto,0,0,'R',0);	
	$pdf->Ln(4.9);	
	
	$pdf->Cell($anchocaracter*69,4,"",0,0,'L',0);
      $pdf->Cell(40,4,"NETO",0,0,'L',0);
      $pdf->Cell(20,4,$preciosiniva,0,0,'R',0);
	$pdf->Ln(4.9);	 	

	$pdf->Cell($anchocaracter*10,4,"",0,0,'L',0);
	$pdf->Cell(8,4,$direccionempresa,0,0,'L',0);
	
    $fechaimpre = date("d-m-Y");
	$dia2=substr($fechaimpre,0,2);
	$mes2=substr($fechaimpre,3,2);
	$mes2=mes($mes2);	
	$ano2=substr($fechaimpre,6,4);

	$pdf->Cell(66,4,$dia2,0,0,'R',0);
	$pdf->Cell(22,4,$mes2,0,0,'R',0);
	$pdf->Cell(18,4,$ano2,0,0,'R',0);
	
	
	$pdf->Cell($anchocaracter*2,4,"",0,0,'L',0);
	$pdf->Cell(8,4,"IVA ",0,0,'L',0);
	$pdf->Cell(20,4,$lafila["iva"]." %",0,0,'L',0);
	$pdf->Cell(32,4,$impo,0,0,'R',0);	
	$pdf->Ln(6);
		
	$pdf->Cell($anchocaracter*69,4,"",0,0,'L',0);
	$pdf->Cell(40,4,"      ",0,0,'L',0);
	$pdf->Cell(20,4,$subtot,0,0,'R',0);

	//===========================================
	//      Calculamos de numero a palabras
	//===========================================
	$nw = new Numbers_Words();

	$palabras_salto=$nw->toWords(round($subtot2,0), "es");
	$palabras_salto.=" pesos";
	$largopalabra=strlen($palabras_salto);
	if (strlen($palabras_salto)>80) {
		$YY=-1; $sigue=true; $puntero=0;
		while ($sigue and $YY<50) {

			$YY=strpos($palabras_salto," ",$YY+1);
			if($YY===false) { $sigue=false; } else { $puntero=$YY;  }
		}
		$linea2=substr($palabras_salto,$puntero+1,$largopalabra);
		$palabras_salto=substr($palabras_salto,0,$puntero);
	}	
	
	$pdf->SetY($salto*(41.2+$cabecera));
	$pdf->Cell($anchocaracter*10,4,"",0,0,'L',0);
	$pdf->Cell(35,4,$palabras_salto,0,0,'L',0); 

	if ($linea2<>"") {
		$pdf->Ln(6);
		$pdf->Cell($anchocaracter*10,4,"",0,0,'L',0);
		$pdf->Cell(35,4,$linea2,0,0,'L',0);
	}

	$pdf->SetY($salto*(42.2+$cabecera));
	$pdf->Cell(46,4,$dia2,0,0,'R',0);
	$pdf->Cell(35,4,$mes2,0,0,'R',0);
	$pdf->Cell(80,4,$ano2,0,0,'R',0);
	
	$pdf->Close();	
	$pdf->Output();		
    @mysql_free_result($resultado); 
    @mysql_free_result($query);
	@mysql_free_result($resultado2); 
	@mysql_free_result($query3);

	//$pdf->AutoPrint();
?> 
