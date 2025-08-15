<?php

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../conectar.php");
	include ("../funciones/fechas.php"); 
	include ("Numbers/Words.php");	
	
	$pdf=new PDF();
	$pdf->Open();
	$pdf->AddPage();
	if ($fondofac=="SI") $pdf->Header($layoutfactura.".jpg",0,0,205,295);

	$codfactura=$_GET["codfactura"];
	  
	$consulta = "Select * from facturas, clientes where facturas.codfactura='$codfactura' and facturas.codcliente=clientes.codcliente";
	$resultado = mysql_query($consulta, $conexion);
	$lafila=mysql_fetch_array($resultado);

	$codcliente=$lafila["codcliente"];

	$sel_vendedor="SELECT * FROM clientes WHERE codcliente='$codcliente'";
	$rs_dir2=mysql_query($sel_vendedor);
	$codvendedor=mysql_result($rs_dir2,0,"codvendedor");
	$giro=mysql_result($rs_dir2,0,"girocliente");
  	if ($codvendedor<>0) {
		$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
		$res_vendedor=mysql_query($query_vendedor);
		$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
	} else {
		$nombrevendedor="Sin determinar";						
	}

	// Se genera el numero de la factura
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
	
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(18,18,239);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','',8);	
	
    $pdf->Ln(38);
	$pdf->Cell(115);
	$pdf->Cell(10,4,$numerofactura,0,0,'L',0);
		
	$pdf->Ln(22);
	$pdf->Cell(40);
	$pdf->Cell(20,4,$dia1,0,0,'L',0);
	$pdf->Cell(35,4,$mes1,0,0,'L',0);
	$pdf->Cell(10,4,$ano1,0,0,'L',0);
 	
    //Calculamos la direccion
	$codcliente=$lafila["codcliente"];
	$coddireccion=$lafila["coddir"];
	$sel_direccion="SELECT * FROM direcciones WHERE codcliente='$codcliente' AND coddireccion='$coddireccion' ";
	$rs_dir=mysql_query($sel_direccion);
	$direccion=mysql_result($rs_dir,0,"direccion");
	$codigoprovincia=mysql_result($rs_dir,0,"dircodprovincia");
	$dircodpostal=mysql_result($rs_dir,0,"dircodpostal");
	$dirlocalidad=mysql_result($rs_dir,0,"dirlocalidad");
	$dirtelefono=mysql_result($rs_dir,0,"dirtelefono");
	$dirmovil=mysql_result($rs_dir,0,"dirmovil");

    //Calculamos la provincia
	$consulta="select * from provincias where codprovincia='$codigoprovincia'";
	$query=mysql_query($consulta);
	$row=mysql_fetch_array($query);
	
	$pdf->Cell(62,4,$dirlocalidad,0,0,'R',0);	
	$pdf->Ln(5);
	$pdf->Cell(42);
    $pdf->Cell(105,4,$lafila["nombre"],0,0,'L',0);	
	
	//Calculamos telefonos
	$pdf->Cell(35,4,$dirtelefono . " - " . $dirmovil,0,0,'L',0);	
	$pdf->Ln(5);	
	$pdf->Cell(38);	
    $pdf->Cell(35,4,$lafila["nif"],0,0,'L',0);

    $pdf->Ln(4);	
	$pdf->Cell(38);
	$pdf->Cell(125,4,$giro,0,0,'L',0);
	
    $pdf->Ln(4);	
	$pdf->Cell(45);
	$pdf->Cell(78,4,$direccion,0,0,'L',0);
		
	// Consultamos las condiciones de pago
	$codfpago=$lafila["codformapago"]; // Esta es la forma de pago del cliente en la tabla de clientes
	$consulta="select * from formapago where codformapago='$codfpago'";
	$query2=mysql_query($consulta, $conexion);
	$row2=mysql_fetch_array($query2);
	$pdf->Cell(33);
	$pdf->Cell(30,4,$row2["nombrefp"],0,0,'L',0);

	$pdf->Ln(13);
	$pdf->Ln(9);
	
    //ahora mostramos las lneas de la factura
				
	$consulta2 = "Select * from factulinea where codfactura='$codfactura' order by numlinea";
    $resultado2 = mysql_query($consulta2, $conexion);
    
	$contador=1;
	while ($row=mysql_fetch_array($resultado2))
	{
	  $pdf->Cell(17);
	  $contador++;
	  
	  $codarticulo=mysql_result($resultado2,$lineas,"codigo");
	  $codfamilia=mysql_result($resultado2,$lineas,"codfamilia");

	  $pdf->Cell(12);	  
	  $pdf->Cell(22,4,mysql_result($resultado2,$lineas,"cantidad"),0,0,'L');	
	  	  
	  $sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo' AND codfamilia='$codfamilia'";
	  $rs_articulos=mysql_query($sel_articulos);
	  	  
	  $acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
	  $pdf->Cell(80,4,$acotado,0,0,'L');
	  	  
	  $precio2= number_format(mysql_result($resultado2,$lineas,"precio"),0,",",".");	  
	  $pdf->Cell(15,4,$precio2,0,0,'L');
	  
	  if (mysql_result($resultado2,$lineas,"dcto")==0) 
	  {
	  $pdf->Cell(15,4,"",0,0,'C');
	  } 
	  else 
	   { 
		$pdf->Cell(15,4,mysql_result($resultado2,$lineas,"dcto") . " %",0,0,'C');
	   }
	  
	  $importe2= number_format(mysql_result($resultado2,$lineas,"importe"),0,",",".");	  
	  
	  $pdf->Cell(20,4,$importe2,0,0,'R');
	  $pdf->Ln(5);	

	  //vamos acumulando el importe
	  $importe=$importe + mysql_result($resultado2,$lineas,"importe");
	  $contador=$contador + 1;
	  $lineas=$lineas + 1;	  
	};
	
	// Parametro global Cantidad de filas en el detalle
	while ($contador<$FilasDetalleFactura)
	{
	  $pdf->Cell(1);
      $pdf->Cell(25,4,"",0,0,'C');
      $pdf->Ln(5);	
	  $contador=$contador +1;
	}
		  
	//Calculamos los valores del final de la factura
    $importe4=number_format($importe,0,",",".");	

	$ivai=$lafila["iva"];
	$impo=$importe*($ivai/100);
	$impo=sprintf("%01.2f", $impo); 
	$total=$importe+$impo; 
	$total=sprintf("%01.2f", $total);
	$impo=number_format($impo,0,",",".");	

    $total=sprintf("%01.2f", $total);
	$total2= number_format($total,0,",",".");	

	//Calculamos de numero a palabras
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
	
	$pdf->SetY(231); $pdf->Cell(33);
	$pdf->Cell(35,4,"Son: ".$palabras_salto,0,0,'L',0);
	
	$pdf->Ln(8);
	$pdf->Cell(33);	$pdf->Cell(35,4,$linea2,0,0,'L',0);
	
	$pdf->SetY(235); $pdf->Ln(15);		
	$pdf->Cell(123); $pdf->Cell(23,4,$importe4,0,0,'L',0); $pdf->Cell(26,4,"(%".$lafila["iva"].") ".$impo,0,0,'L',0); $pdf->Cell(22,4,$total2,0,0,'L',0);
	
	$pdf->Ln(3);
	$pdf->SetY(220);
	$pdf->SetX(35);
	$pdf->Cell(50,4,"Vendedor:".$nombrevendedor,0,0,'L',0);
	
    @mysql_free_result($resultado); 
    @mysql_free_result($query);
	@mysql_free_result($resultado2); 
	@mysql_free_result($query3);

	$pdf->Output();
?> 
