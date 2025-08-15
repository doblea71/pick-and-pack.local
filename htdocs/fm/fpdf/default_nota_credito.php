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
	
//	$pdf=new PDF();
	$pdf=new PDF_AutoPrint();
	$pdf->Open();
    $pdf->AddPage(P,Letter);
	
	if ($fondofac=="SI") $pdf->Header($layoutnotac.".jpg",0,0,210,295);

	$codfactura=$_GET["codfactura"];
	  
	$consulta = "Select * from nc_facturas, clientes where nc_facturas.codfactura='$codfactura' and nc_facturas.codcliente=clientes.codcliente";
	$resultado = mysql_query($consulta, $conexion);
	$lafila=mysql_fetch_array($resultado);

	$codcliente=$lafila["codcliente"];
	$observacion=$lafila["observacion"];
	
	$sel_vendedor="SELECT * FROM clientes WHERE codcliente='$codcliente'";
	$rs_dir2=mysql_query($sel_vendedor);
	$codvendedor=mysql_result($rs_dir2,0,"codvendedor");
	$girocliente=mysql_result($rs_dir2,0,"girocliente");
	
  	if ($codvendedor<>0) {
		$query_vendedor="SELECT * FROM vendedores WHERE codvendedor='$codvendedor'";
		$res_vendedor=mysql_query($query_vendedor);
		$nombrevendedor=mysql_result($res_vendedor,0,"nombre");
	} else {
		$nombrevendedor="Sin determinar";						
	}

	// Se genera el numero de la nota de credito y se registra en las devoluciones
	$numerofactura=$lafila["numfacturaimpresa"];	
	if ( $numerofactura=="" or $numerofactura==0 ) {
		$fechanum=date("Y-m-d");	
		$query_numfac="INSERT INTO numeronotac (notac, fechaimpresion, codfolio) VALUES ('', '$fechanum', '$codfactura' )";					
		$rs_numfac=mysql_query($query_numfac);
		$numerofactura=mysql_insert_id();	

		$sel_renum="UPDATE nc_facturas SET numfacturaimpresa='$numerofactura', estado=4 WHERE codfactura='$codfactura'";
		$rs_renum=mysql_query($sel_renum);
		
		if ($setnumnot==1) {
			$setnumnot=0;
			$sel_renum="UPDATE nc_facturas SET numfacturaimpresa='$numeracionnotac' WHERE codfactura='$codfactura'";
			$rs_renum=mysql_query($sel_renum);

			$sel_renum="UPDATE numeronotac SET notac='$numeracionnotac' WHERE notac='$numerofactura'";
			$rs_renum=mysql_query($sel_renum);
			
			$sel_renum="UPDATE parametros SET inicionumeronc=0 WHERE indice=1";
			$rs_renum=mysql_query($sel_renum);
			$numerofactura=$numeracionnotac;
		}

		// Se registra numero nota de credito solo para las devoluciones ingresadas por el modulo de devoluciones
		$tiponotacredito=$lafila["tiponc"];
		if ( $tiponotacredito==1 ) {
			$sel_dev="UPDATE dev_facturas SET numnota='$numerofactura' WHERE folionota='$codfactura'";
			$rs_dev=mysql_query($sel_dev);
		}
	}
	
    $fecha = implota($lafila["fecha"]);
	$dia1=substr($fecha,0,2);
	$mes1=substr($fecha,3,2);
	$mes1=mes($mes1);
	$ano1=substr($fecha,6,4);
	
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','',10);	
	
    $pdf->Ln(0.1);
    
	$pdf->Cell(150);
      $pdf->Cell(10,4,$numerofactura,0,0,'L',0);
		
	$pdf->Ln(41);
	$pdf->Cell(128);
	$pdf->Cell(12,4,$dia1."    de        ",0,0,'L',0);
	$pdf->Cell(30,4,$mes1."      de ",0,0,'R',0);
	$pdf->Cell(10,4,$ano1,0,0,'L',0);
	
	$pdf->Ln(5);
	
	$pdf->Cell(22);
    $pdf->Cell(125,5,$lafila["nombre"],0,0,'L',0);
	$pdf->Ln(1);
	$pdf->Cell(22);
    $fecha = implota($lafila["fecha"]);
	$pdf->Ln(5);
    	
    //Consultamos la direccion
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

	
    //Consultamos la provincia
	$consulta="select * from provincias where codprovincia='$codigoprovincia'";
	$query=mysql_query($consulta);
	$row=mysql_fetch_array($query);
	$pdf->Cell(22);
	$pdf->Cell(140,4, $direccion . " - " . $row["nombreprovincia"] . "Fono: " . $dirtelefono . " - " . "Cel: " . $dirmovil ,0,0,'L',0);
    $pdf->Cell(40,4,$dirlocalidad,0,0,'L',0);
    $pdf->Ln(6);		
	
	// Mostramos el Giro Cliente
	$pdf->Cell(22);
	$pdf->Cell(140,4,$girocliente,0,0,'L',0);
	
	//Imprimimos el rut
	$pdf->Cell(35,4,$lafila["nif"],0,0,'L',0);
	$pdf->Ln(27);
	
    //ahora mostramos las lneas de la nota de credito
	$consulta2 = "Select * from nc_factulinea where codfactura='$codfactura' order by numlinea";
    $resultado2 = mysql_query($consulta2, $conexion);
    
	$contador=1;
	while ($row=mysql_fetch_array($resultado2))
	{
		$pdf->Cell(1);
		$contador++;
		  
		$codarticulo=mysql_result($resultado2,$lineas,"codigo");
		$fechaitem=implota(mysql_result($resultado2,$lineas,"fechaitem"));

		$pdf->Cell(30,4,mysql_result($resultado2,$lineas,"factura"),0,0,'C');		
		$pdf->Cell(29,4,$fechaitem,0,0,'C');	
			  
		$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo'";
		$rs_articulos=mysql_query($sel_articulos);
			  
		$referencia = substr(mysql_result($rs_articulos,0,"referencia"), 0, 45);
		$pdf->Cell(20,4,$referencia,0,0,'L');
		
		$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 22);
		$pdf->Cell(55,4,$acotado,0,0,'L');

		$pdf->Cell(15,4,mysql_result($resultado2,$lineas,"cantidad"),0,0,'L');	
		
		if (mysql_result($resultado2,$lineas,"dcto")==0) {
			$pdf->Cell(5,4,"",0,0,'C');
		} else { 
			$pdf->Cell(5,4,mysql_result($resultado2,$lineas,"dcto") . " %",0,0,'L');
		}

		$precio2= number_format(mysql_result($resultado2,$lineas,"precio"),0,",",".");	  
		$pdf->Cell(16,4,$precio2,0,0,'R');
		
		$importe2= number_format(mysql_result($resultado2,$lineas,"importe"),0,",",".");	  
		$pdf->Cell(15,4,$importe2,0,0,'R');
		$pdf->Ln(5);	

		//vamos acumulando el importe
		$importe=$importe + mysql_result($resultado2,$lineas,"importe");
		$contador=$contador + 1;
		$lineas=$lineas + 1;	  
	}
	$tiponc=$lafila["tiponc"];
	if ($tiponc==1) { $tiponota="Devolucion"; } 
	if ($tiponc==2) { $tiponota="Diferencia de Precio"; } 
	if ($tiponc==3) { $tiponota="Error en Despacho"; } 
	if ($tiponc==4) { $tiponota="Error en Glosa"; } 
	if ($tiponc==5) { $tiponota="Stock Agotado"; }
	$pdf->Ln(5);	
	
	if ($tiponc==1 or $tiponc==2 or $tiponc==5) { 
		$pdf->Cell(10);
		$pdf->Cell(106,4,"Motivo: ".$tiponota,0,0,'R');
	}
	
	// Parametro global Cantidad de filas en el detalle
	while ($contador<10)
	{
		$pdf->Cell(26,4,"",0,0,'C');
		$pdf->Ln(1);	
		$contador=$contador +1;
	}
		  
	//Calculamos los valores del final de la nota de credito
    $importe4=number_format($importe,0,",",".");	

	$ivai=$lafila["iva"];
	$impo=$importe*($ivai/100);
	$impo=sprintf("%01.2f", $impo); 
	$total=$importe+$impo; 
	$total=sprintf("%01.2f", $total);
	$impo=number_format($impo,0,",",".");	

    $total=sprintf("%01.2f", $total);
	$total2= number_format($total,0,",",".");	

	 /*//Se imprime la observacion
	$largoobs=strlen($observacion);
	if (strlen($observacion)>50) {
		$YY=-1; $sigue=true; $puntero=0;
		while ($sigue and $YY<50) {

			$YY=strpos($observacion," ",$YY+1);
			if($YY===false) { $sigue=false; } else { $puntero=$YY;  }
			
		}
		$linea2=substr($observacion,$puntero+1,$largoobs);
		$observacion=substr($observacion,0,$puntero);
	}
	$pdf->SetY(160);
	$pdf->Cell(10);
	$pdf->Cell(35,4,$observacion,0,0,'L',0);
	$pdf->Ln(8);
	$pdf->Cell(10);
	$pdf->Cell(35,4,$linea2,0,0,'L',0);	*/
	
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
	
	$pdf->SetY(180);
	$pdf->Cell(50);
	$pdf->Cell(35,4,"Son: ".$palabras_salto,0,0,'L',0);
	$pdf->Ln(8);
	$pdf->Cell(20);
	$pdf->Cell(35,4,$linea2,0,0,'L',0);
	
	$pdf->SetY(155);
	$pdf->Ln(19);		
	$pdf->Cell(150);
    $pdf->Cell(36,4,$importe4,0,0,'R',0);
	$pdf->Ln(5);

	$pdf->Cell(144);
	$pdf->Cell(24,4,"IVA :".$lafila["iva"]."%",0,0,'L',0);
	$pdf->Cell(18,4,$impo,0,0,'R',0);	
	$pdf->Ln(5);
		
	$pdf->Cell(150);
	$pdf->Cell(36,4,$total2,0,0,'R',0);
	
	$pdf->SetY(230);
	$pdf->SetX(20);
	//$pdf->Cell(50,4,"Vendedor: ".$nombrevendedor,0,0,'L',0);
	
	
    @mysql_free_result($resultado); 
    @mysql_free_result($query);
	@mysql_free_result($resultado2); 
	@mysql_free_result($query3);

	$pdf->AutoPrint();	
	$pdf->Output();
?>