<?php

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");
	include ("../conectar.php");	
	include ("../funciones/fechas.php"); 
	include ("Numbers/Words.php");	

	$direccionempresa=$direccion;

	$salida=$_GET["salida"];

	//==================================================
	//  	     ANCHO Y ALTO DE PAGINA  EN MILIMETROS
	//==================================================
	$ancho_pagina=203; $alto_pagina=193;
	
	//======================================
	//   	SE CONFIGURA LA PAGINA 
	//======================================
	$pdf=new PDF('P', 'mm', array( $ancho_pagina, $alto_pagina ));	
	$pdf->Open();
	$pdf->AddPage('P', 'mm', array( $ancho_pagina, $alto_pagina ));
    $pdf->SetLeftMargin(0);
    $pdf->SetRightMargin(0);
    $pdf->SetAutoPageBreak(false,0);
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(18,18,239);
    $pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.2);
    $pdf->SetFont('Arial','',10);	
	
	//======================================
	//  POSICIONES DE CAMPOS DE LA FACTURA 
	//======================================
	$ancho_lin=4;	$ancho_car=2;	$lcampo_numero=11;

	$numfac_x=0;	
	$numfac_y=0;		
	
	$fecha_fac_d_x=15;	$fecha_fac_m_x=35;	$fecha_fac_a_x=56;	
	$fecha_fac_d_y=11;	$fecha_fac_m_y=11;	$fecha_fac_a_y=11;	
	
	$cli_x=15;		$rut_x=80;
	$cli_y=12.3;	$rut_y=11;
		
	$dir_x=15;		$com_x=80;	$ciu_x=80;				
	$dir_y=13.5;	$com_y=12.3;	$ciu_y=15;						
	
	$giro_x=15;	$fono_x=80;
	$giro_y=15;	$fono_y=13.5;
	
	$fpago_x=70;	
	$fpago_y=16;
	
	$detalle_y=20;	$cant_x=6;	$refe_x=15;	$desc_x=25;	$precio_x=70;	$dctoitem_x=56;	$totitem_x=83;		

	$importe_x=83;
	$importe_y=32;
	
	$dcto_total_x=69;	$dcto_total_porc_x=75;	$dcto_total_mon_x=83;
	$dcto_total_y=33.2;	$dcto_total_porc_y=33.2;	$dcto_total_mon_y=33.2;	
	
	$tot_neto_x=0;	$tot_neto_val_x=83;					
	$tot_neto_y=0;	$tot_neto_val_y=35;					
	
	$dir_emp_x=0;	$fecha_impfac_d_x=0;	$fecha_impfac_m_x=0;	$fecha_impfac_a_x=0;	$iva_tot_glosa_x=0;	$iva_tot_porc_x=68;	$iva_tot_val_x=83;				
	$dir_emp_y=0;	$fecha_impfac_d_y=0;	$fecha_impfac_m_y=0;	$fecha_impfac_a_y=0;	$iva_tot_glosa_y=0;	$iva_tot_porc_y=37.2;	$iva_tot_val_y=37;				
	
	$sub_tot_val_x=83;
	$sub_tot_val_y=39;
	
	$tot_palabras_x=15;	$tot_palabras_l2_x=15;					
	$tot_palabras_y=33;	$tot_palabras_l2_y=36;					
	
	$fecha_firmacli_d_x=46;	$fecha_firmacli_m_x=50;	$fecha_firmacli_a_x=59;					
	$fecha_firmacli_d_y=36;	$fecha_firmacli_m_y=36;	$fecha_firmacli_a_y=36;					
	
	$vendedor_x=0;	
	$vendedor_y=0;	
		
	//======================================
	//   	SE BUSCA LA FACTURA
	//======================================
	$codfactura=$_GET["codfactura"];
	$consulta = "Select * from facturas, clientes where facturas.codfactura='$codfactura' and facturas.codcliente=clientes.codcliente";
	$resultado = mysql_query($consulta);
	$lafila=mysql_fetch_array($resultado);

	//======================================
	//   	SE BUSCA VENDEDOR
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
	//      IMPRIME NUMERO DE FACTURA
	//===========================================	
	$linea=$ancho_lin*$numfac_y; 
	$columna=$ancho_car*$numfac_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $numerofactura ); }	

	//===========================================
	//      IMPRIME FECHA DE FACTURA
	//===========================================	
	$linea=$ancho_lin*$fecha_fac_d_y; 
	$columna=$ancho_car*$fecha_fac_d_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $dia1 );} 	
	
	$linea=$ancho_lin*$fecha_fac_m_y; 
	$columna=$ancho_car*$fecha_fac_m_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $mes1 ); }	
	
	$linea=$ancho_lin*$fecha_fac_a_y; 
	$columna=$ancho_car*$fecha_fac_a_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $ano1 ); }	
	
	//===========================================
	//      IMPRIME NOMBRE DEL CLIENTE
	//===========================================	
	$linea=$ancho_lin*$cli_y; 
	$columna=$ancho_car*$cli_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $lafila["nombre"] ); }		
	
	//===========================================
	//      IMPRIME DIRECCION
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
	
	$linea=$ancho_lin*$dir_y; 
	$columna=$ancho_car*$dir_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $direccion ); 	}

	//===========================================
	//      IMPRIME COMUNA
	//===========================================	
	$linea=$ancho_lin*$com_y; 
	$columna=$ancho_car*$com_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $dirlocalidad );}	

	//===========================================
	//      IMPRIME CIUDAD
	//===========================================	
	$linea=$ancho_lin*$ciu_y; 
	$columna=$ancho_car*$ciu_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $provincia );	}	

	//===========================================
	//      IMPRIME TELEFONO
	//===========================================	
	$linea=$ancho_lin*$fono_y; 
	$columna=$ancho_car*$fono_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $dirtelefono );	}	

	//======================================
	//   	IMPRIME GIRO CLIENTE
	//======================================	
	$girocliente=$lafila["girocliente"];	
	$linea=$ancho_lin*$giro_y; 
	$columna=$ancho_car*$giro_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $girocliente );	}
	
	//===========================================
	//      IMPRIME RUT
	//===========================================	
	$linea=$ancho_lin*$rut_y; 
	$columna=$ancho_car*$rut_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $lafila["nif"] );	}
	
	//===========================================
	//      IMPRIME FORMA DE PAGO
	//===========================================	
	$codfpago=$lafila["codformapagof"]; // Esta es la forma de pago del cliente en la tabla de clientes
	$consulta="select * from formapago where codformapago='$codfpago'";
	$query2=mysql_query($consulta);
	$row2=mysql_fetch_array($query2);
	
	$linea=$ancho_lin*$fpago_y; 
	$columna=$ancho_car*$fpago_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $row2["nombrefp"] );}	
	
	//===========================================
	//      IMPRIME VENDEDOR
	//===========================================
	$linea=$ancho_lin*$vendedor_y; 
	$columna=$ancho_car*$vendedor_x;
	//if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $nombrevendedor );}	
	
	//===========================================
	//      IMPRIME DESCUENTO
	//===========================================
	//$pdf->SetY($salto*(12+$cabecera));
	//$pdf->Cell($anchocaracter*79,4,"",0,0,'L',0);
	//$pdf->Cell(50,4,"Dcto %",0,0,'L',0);		
	
	//===========================================
	//   IMPRIME 56 LINEAS EN PAGINA TAMAÑO CARTA
	//===========================================
	$consulta2 = "Select * from factulinea where codfactura='$codfactura' order by numlinea";
    $resultado2 = mysql_query($consulta2);
	
	$contador=0; $importe=0;
	while ( $contador < mysql_num_rows($resultado2) )
	{
		$linea=$ancho_lin*($detalle_y+$contador); 
		
		//===========================================
		//  IMPRIME CANTIDAD
		//===========================================		
		$columna=$ancho_car*$cant_x;
		if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, mysql_result($resultado2,$contador,"cantidad") );	}	

		//===========================================
		//  IMPRIME REFERENCIA
		//===========================================		
		$codarticulo=mysql_result($resultado2,$contador,"codigo");
		$codfamilia=mysql_result($resultado2,$contador,"codfamilia");		
		$sel_articulos="SELECT * FROM articulos WHERE codarticulo='$codarticulo' AND codfamilia='$codfamilia'";
		$rs_articulos=mysql_query($sel_articulos);
		$acotado = substr(mysql_result($rs_articulos,0,"descripcion"), 0, 45);
		$referencia = substr(mysql_result($rs_articulos,0,"referencia"), 0, 10);
		
		$columna=$ancho_car*$refe_x;
		if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $referencia );	}	

		//===========================================
		//  IMPRIME DESCRIPCION
		//===========================================		
		$columna=$ancho_car*$desc_x;
		if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $acotado );}
		
		//===========================================
		//  IMPRIME PRECIO
		//===========================================		
		$columna=$ancho_car*$precio_x;
		if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, number_format(mysql_result($resultado2,$contador,"precio"),0,"","") );}
		
		//===========================================
		//  IMPRIME DESCUENTO
		//===========================================		
		$columna=$ancho_car*$dctoitem_x;
		if (mysql_result($resultado2,$contador,"dcto")==0) {
			if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, "" );}
		} else { 
			if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, mysql_result($resultado2,$contador,"dcto") . " %" );}
		}
		
		//===========================================
		//  IMPRIME TOTAL
		//===========================================		
		$columna=$ancho_car*$totitem_x;
		$importefa=number_format(mysql_result($resultado2,$contador,"importe"),0,"","");
		$largo=strlen($importefa); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $importefa=' '.$importefa; }
		if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $importefa ); }

		//vamos acumulando el importe
		$importe=$importe + mysql_result($resultado2,$contador,"importe");

		$contador++;
	}

	//===========================================
	//      IMPRIME TOTAL DE LA FACTURA
	//===========================================
	$importe2=number_format($importe,0,",",".");	
	$linea=$ancho_lin*$importe_y; 
	$columna=$ancho_car*$importe_x;
	
	$largo=strlen($importe2); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $importe2=' '.$importe2; }
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $importe2 );}	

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
	
	//===========================================
	//      		IMPRIME DESCUENTO
	//===========================================
	$linea=$ancho_lin*$dcto_total_y; 
	$columna=$ancho_car*$dcto_total_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, "DCTO" );	}
	
	$linea=$ancho_lin*$dcto_total_porc_y; 
	$columna=$ancho_car*$dcto_total_porc_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $descuentototal."%" );}	
	
	$linea=$ancho_lin*$dcto_total_mon_y; 
	$columna=$ancho_car*$dcto_total_mon_x;

	$largo=strlen($dcto); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $dcto=' '.$dcto; }
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $dcto );	}
	
	//===========================================
	//      		IMPRIME NETO
	//===========================================
	$linea=$ancho_lin*$tot_neto_y; 
	$columna=$ancho_car*$tot_neto_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, "NETO" );}	
	
	$linea=$ancho_lin*$tot_neto_val_y; 
	$columna=$ancho_car*$tot_neto_val_x;

	$largo=strlen($preciosiniva); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $preciosiniva=' '.$preciosiniva; }
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $preciosiniva );}	

	//===========================================
	//      		IMPRIME DIRECCION
	//===========================================
	$linea=$ancho_lin*$dir_emp_y; 
	$columna=$ancho_car*$dir_emp_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $direccionempresa );}	

	//===========================================
	//      		IMPRIME FECHA ACTUAL
	//===========================================
    $fechaimpre = date("d-m-Y");
	$dia2=substr($fechaimpre,0,2);
	$mes2=substr($fechaimpre,3,2);
	$mes2=mes($mes2);	
	$ano2=substr($fechaimpre,6,4);

	$linea=$ancho_lin*$fecha_impfac_d_y; 
	$columna=$ancho_car*$fecha_impfac_d_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $dia2 );}	
	
	$linea=$ancho_lin*$fecha_impfac_m_y; 
	$columna=$ancho_car*$fecha_impfac_m_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $mes2 );	}
	
	$linea=$ancho_lin*$fecha_impfac_a_y; 
	$columna=$ancho_car*$fecha_impfac_a_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $ano2 );}	
	
	//===========================================
	//      		IMPRIME IVA y SUBTOTAL
	//===========================================
	$linea=$ancho_lin*$iva_tot_glosa_y; 
	$columna=$ancho_car*$iva_tot_glosa_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, "IVA" );	}
	
	$linea=$ancho_lin*$iva_tot_porc_y; 
	$columna=$ancho_car*$iva_tot_porc_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $lafila["iva"]." %" );	}
	
	$linea=$ancho_lin*$iva_tot_val_y; 
	$columna=$ancho_car*$iva_tot_val_x;
	$largo=strlen($impo); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $impo=' '.$impo; }
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $impo );}	
	
	$linea=$ancho_lin*$sub_tot_val_y; 
	$columna=$ancho_car*$sub_tot_val_x;
	$largo=strlen($subtot); for ($i=0; $i<$lcampo_numero-$largo; $i++ ) { $subtot=' '.$subtot; }
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $subtot );	}
	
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
	
	$linea=$ancho_lin*$tot_palabras_y; 
	$columna=$ancho_car*$tot_palabras_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $palabras_salto );	}	

	if ($linea2<>"") {
		$linea=$ancho_lin*$tot_palabras_l2_y; 
		$columna=$ancho_car*$tot_palabras_l2_x;
		if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $linea2 );	}	
	}

	//================================
	//  IMPRIME FECHA FIRMA CLIENTE
	//================================
	$linea=$ancho_lin*$fecha_firmacli_d_y; 
	$columna=$ancho_car*$fecha_firmacli_d_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $dia2 );}	
	
	$linea=$ancho_lin*$fecha_firmacli_m_y; 
	$columna=$ancho_car*$fecha_firmacli_m_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $mes2 );}	
	
	$linea=$ancho_lin*$fecha_firmacli_a_y; 
	$columna=$ancho_car*$fecha_firmacli_a_x;
	if ( $linea>0 and $columna>0 ) { $pdf->Text( $columna, $linea, $ano2 ); }		
	
	$pdf->Close();	
	$pdf->Output();		
    @mysql_free_result($resultado); 
    @mysql_free_result($query);
	@mysql_free_result($resultado2); 
	@mysql_free_result($query3);

?> 