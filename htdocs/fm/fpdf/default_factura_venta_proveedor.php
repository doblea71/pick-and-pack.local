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
	$pdf->Header("default_factura_venta_proveedor.jpg",0,0,205,295);

	$codfactura=$_GET["codfactura"];
	$codproveedor=$_GET["codproveedor"];
	
	$consulta =" SELECT * FROM facturasp";
	$consulta.=" LEFT JOIN proveedores ON facturasp.codproveedor=proveedores.codproveedor";
	$consulta.=" WHERE facturasp.codfactura='$codfactura' AND facturasp.codproveedor='$codproveedor' AND facturasp.borrado=0";		
	
	$resultado = mysql_query($consulta, $conexion);
	$lafila=mysql_fetch_array($resultado);

	//$codproveedor=$lafila["codproveedor"];
	$nombrevendedor="Sin determinar";						
	
    $fecha = implota($lafila["fecha"]);
	$dia1=substr($fecha,0,2);
	$mes1=substr($fecha,3,2);
	$mes1=mes($mes1);
	$ano1=substr($fecha,6,4);
	
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(18,18,239);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','B',11);	
	
    $pdf->Ln(22);
	$pdf->Cell(150);
	$pdf->Cell(10,4,$codfactura,0,0,'L',0);
		
	$pdf->Ln(30);
	$pdf->Cell(60);
	$pdf->Cell(42,4,$CiudadActual,0,0,'L',0);
	$pdf->Cell(20,4,$dia1,0,0,'L',0);
	$pdf->Cell(55,4,$mes1,0,0,'L',0);
	$pdf->Cell(10,4,$ano1,0,0,'L',0);
	
	$pdf->Ln(8);

	$pdf->Cell(20);
    $pdf->Cell(125,4,$lafila["nombre"],0,0,'L',0);
    $fecha = implota($lafila["fecha"]);
    $pdf->Cell(35,4,$lafila["nif"],0,0,'L',0);
	$pdf->Ln(6);
    	
    //Calculamos la direccion
	$sel_direccion="SELECT * FROM proveedores WHERE codproveedor='$codproveedor'";
	$rs_dir=mysql_query($sel_direccion);
	$direccion=mysql_result($rs_dir,0,"direccion");
	$codigoprovincia=mysql_result($rs_dir,0,"codprovincia");
	$dircodpostal=mysql_result($rs_dir,0,"codpostal");
	$dirlocalidad=mysql_result($rs_dir,0,"localidad");
	$dirtelefono=mysql_result($rs_dir,0,"telefono");
	$dirmovil=mysql_result($rs_dir,0,"movil");

    //Calculamos la provincia
	$consulta="select * from provincias where codprovincia='$codigoprovincia'";
	$query=mysql_query($consulta);
	$row=mysql_fetch_array($query);
	$pdf->Cell(20);
	$pdf->Cell(125,4,$direccion,0,0,'L',0);
    $pdf->Cell(40,4,$dirlocalidad,0,0,'L',0);
    $pdf->Ln(7);		
	
	//Calculamos telefonos
    $pdf->Cell(140);
	$pdf->Cell(35,4,$dirtelefono,0,0,'L',0);
	$pdf->Ln(6);
		
	// Consultamos las condiciones de pago
	$pdf->Cell(28);
	$pdf->Cell(30,4,"",0,0,'L',0);
	$pdf->Ln(25);
	
    //ahora mostramos las lneas de la factura
				
	$consulta2 = "Select * from factulineap where codfactura='$codfactura' AND codproveedor='$codproveedor' order by numlinea";
    $resultado2 = mysql_query($consulta2, $conexion);
    
	$contador=1;
	while ($row=mysql_fetch_array($resultado2))
	{
	  $pdf->Cell(1);
	  $contador++;
	  
	  $codarticulo=mysql_result($resultado2,$lineas,"codigo");
	  
	  $pdf->Cell(25,4,mysql_result($resultado2,$lineas,"cantidad"),0,0,'C');	
	  	  
	  $sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo'";
	  $rs_articulos=mysql_query($sel_articulos);
	  	  
	  $acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
	  $pdf->Cell(112,4,$acotado,0,0,'L');
	  	  
	  $precio2= number_format(mysql_result($resultado2,$lineas,"precio"),0,",",".");	  
	  $pdf->Cell(15,4,$precio2,0,0,'R');
	  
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
	
	$pdf->SetY(235);
	$pdf->Cell(33);
	$pdf->Cell(35,4,$palabras_salto,0,0,'L',0);
	$pdf->Ln(8);
	$pdf->Cell(33);
	$pdf->Cell(35,4,$linea2,0,0,'L',0);
	
	$pdf->SetY(235);
	$pdf->Ln(19);		
	$pdf->Cell(155);
    $pdf->Cell(32,4,$importe4,0,0,'R',0);
	$pdf->Ln(8);

	$pdf->Cell(130);
	$pdf->Cell(35,4,$lafila["iva"],0,0,'L',0);
	$pdf->Cell(22,4,$impo,0,0,'R',0);	
	$pdf->Ln(8);
		
	$pdf->Cell(155);
	$pdf->Cell(32,4,$total2,0,0,'R',0);
	$pdf->Ln(3);
	
    @mysql_free_result($resultado); 
    @mysql_free_result($query);
	@mysql_free_result($resultado2); 
	@mysql_free_result($query3);

	$pdf->Output();
?> 
