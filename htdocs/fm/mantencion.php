<?php
	include ("conectar.php");
	include ("funciones/respaldo.php"); 
	//include ("funciones/enviar_ftp.php"); 
	//include ("funciones/limpiamov.php"); 
	include ("funciones/enviar_mail.php"); 	
	include ("funciones/trae_parametros.php");	
	include ("funciones/limpia_dtes.php");	

	$hoy=date("Y-m-d");

	// SE LIMPIAN LOS BLANCOS EN EL NOMBRE DE LA EMPRESA	
	$nomempresaok="";
	for($i=0; $i<strlen($nomempresa); $i++) {
		$caracter=$nomempresa[$i];
		if ($caracter<>' ' and  $caracter<>'.') { $nomempresaok=$nomempresaok.$caracter; }
	}	
	
	$respaldo_de_hoy="copias/fm_".$nomempresaok."_".$hoy.".sql";
	$respaldo_de_hoy2="copias/fm_".$nomempresaok."_".$hoy.".zip";
	//$archivo_destino="fm_".$nomempresaok."_".$hoy.".zip";
		
	if (!file_exists($respaldo_de_hoy2)) { 
	
		// SE LIMPIAN LAS TABLAS DE TRABAJO
		// ====================================

		// GUIAS DE VENTAS		
		$sel_tmp="SELECT codalbaran FROM albaranestmp WHERE datediff('$hoy',fecha) > 2";
		$rs_tmp=mysql_query($sel_tmp);
		$contador=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codalbaran=mysql_result($rs_tmp,$contador,"codalbaran");
			$sel_borrar="DELETE FROM albalineatmp WHERE codalbaran='$codalbaran'";
			$rs_borrar=mysql_query($sel_borrar);
			$contador++;
		}
		$sel_borrar="DELETE FROM albaranestmp WHERE datediff('$hoy',fecha) > 2";
		$rs_borrar=mysql_query($sel_borrar);

		// GUIAS DE COMPRAS		
		$sel_tmp="SELECT codalbaran FROM albaranesptmp WHERE datediff('$hoy',fecha) > 2";
		$rs_tmp=mysql_query($sel_tmp);
		$contador=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codalbaran=mysql_result($rs_tmp,$contador,"codalbaran");
			$sel_borrar="DELETE FROM albalineaptmp WHERE codalbaran='$codalbaran'";
			$rs_borrar=mysql_query($sel_borrar);
			$contador++;
		}
		$sel_borrar="DELETE FROM albaranesptmp WHERE datediff('$hoy',fecha) > 2";
		$rs_borrar=mysql_query($sel_borrar);

		// FACTURAS DE VENTAS
		// Borra las lineas de detalle de facturas de ventas que tengan una antiguedad de mas de 2 dias
		$sel_tmp="SELECT codfactura FROM facturastmp WHERE datediff('$hoy',fecha) > 2";
		$rs_tmp=mysql_query($sel_tmp);
		$contador=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfactura=mysql_result($rs_tmp,$contador,"codfactura");
			$sel_borrar="DELETE FROM factulineatmp WHERE codfactura='$codfactura'";
			$rs_borrar=mysql_query($sel_borrar);
			$contador++;
		}
		// Borra las facturas de ventas que tengan una antiguedad de mas de 2 dias
		$sel_borrar="DELETE FROM facturastmp WHERE datediff('$hoy',fecha) > 2";
		$rs_borrar=mysql_query($sel_borrar);

		// FACTURAS DE COMPRAS
		// Borra las lineas de detalle de facturas de compras que tengan una antiguedad de mas de 2 dias
		$sel_tmp="SELECT codfactura FROM facturasptmp WHERE datediff('$hoy',fecha) > 2";
		$rs_tmp=mysql_query($sel_tmp);
		$contador=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfactura=mysql_result($rs_tmp,$contador,"codfactura");
			$sel_borrar="DELETE FROM factulineaptmp WHERE codfactura='$codfactura'";
			$rs_borrar=mysql_query($sel_borrar);
			$contador++;
		}
		// Borra las facturas de compras que tengan una antiguedad de mas de 2 dias
		$sel_borrar="DELETE FROM facturasptmp WHERE datediff('$hoy',fecha) > 2";
		$rs_borrar=mysql_query($sel_borrar);

		//=====================================================================================
		//=====================================================================================
		// PEDIDOS
		// Borra las lineas de detalle de PEDIDOS que tengan una antiguedad de mas de 3 dias
		//=====================================================================================
		//=====================================================================================
		$hoy_pedi=date("Y-m-d");
		$sel_tmp="SELECT codpedido FROM pedidostmp WHERE ( datediff('$hoy_pedi',fecha) >= 3 ) or ( fecha='0000-00-00' ) ";
		$rs_tmp=mysql_query($sel_tmp);
		$contador=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codpedido=mysql_result($rs_tmp,$contador,"codpedido");
			$sel_borrar="DELETE FROM pedidoslineatmp WHERE codpedido='$codpedido'";
			$rs_borrar=mysql_query($sel_borrar);
			$contador++;
		}
		$sel_borrar="DELETE FROM pedidostmp WHERE ( datediff('$hoy_pedi',fecha) >= 3 ) or ( fecha='0000-00-00' )";
		$rs_borrar=mysql_query($sel_borrar);		
		//=====================================================================================
		//=====================================================================================
		
		// NOTAS DE CREDITO
		$sel_tmp="SELECT codfactura FROM nc_facturastmp WHERE datediff('$hoy',fecha) > 2";
		$rs_tmp=mysql_query($sel_tmp);
		$contador=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfactura=mysql_result($rs_tmp,$contador,"codfactura");
			$sel_borrar="DELETE FROM nc_factulineatmp WHERE codfactura='$codfactura'";
			$rs_borrar=mysql_query($sel_borrar);
			$contador++;
		}
		$sel_borrar="DELETE FROM nc_facturastmp WHERE datediff('$hoy',fecha) > 2";
		$rs_borrar=mysql_query($sel_borrar);		

		// ORDENES DE COMPRA
		$sel_tmp="SELECT codoc FROM oc_albaranesptmp WHERE datediff('$hoy',fecha) > 2";
		$rs_tmp=mysql_query($sel_tmp);
		$contador=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codoc=mysql_result($rs_tmp,$contador,"codoc");
			$sel_borrar="DELETE FROM oc_albalineaptmp WHERE codoc='$codoc'";
			$rs_borrar=mysql_query($sel_borrar);
			$contador++;
		}
		$sel_borrar="DELETE FROM oc_albaranesptmp WHERE datediff('$hoy',fecha) > 2";
		$rs_borrar=mysql_query($sel_borrar);
		
		// DEVOLUCIONES
		$sel_tmp="SELECT codfactura FROM dev_facturastmp WHERE datediff('$hoy',fecha) > 2";
		$rs_tmp=mysql_query($sel_tmp);
		$contador=0;
		while ($contador < mysql_num_rows($rs_tmp)) {
			$codfactura=mysql_result($rs_tmp,$contador,"codfactura");
			$sel_borrar="DELETE FROM dev_factulineatmp WHERE codfactura='$codfactura'";
			$rs_borrar=mysql_query($sel_borrar);
			$contador++;
		}
		$sel_borrar="DELETE FROM dev_facturastmp WHERE datediff('$hoy',fecha) > 2";
		$rs_borrar=mysql_query($sel_borrar);		
		
		respalda_datos($respaldo_de_hoy);

		//===========================================================
		// Elimina archivos pdf de toma de pedidos de dias anteriores 
		//===========================================================
		$comando='del C:\xampplite\htdocs\fm\fpdf\*.pdf';
		exec($comando); 		
		
		$comando='del C:\xampplite\htdocs\fm\tp\*.pdf';
		exec($comando); 		
		
		$comando='del C:\xampplite\htdocs\fm\tomar_pedido\*.pdf';
		exec($comando); 		

		$comando='del C:\xampplite\htdocs\fm\ventas_mostrador\*.pdf';
		exec($comando); 		
	
		//================================================
		//  	   LIMPIA ARCHIVOS XML DE TRABAJO
		//================================================
		limpia_dte_dir();

		//////lmovimientos();
		
		?>
		<script language="javascript">
			opener.document.getElementById("imagenl").src = 'fm/img/Logo Facturacion v4.jpg';
			//opener.document.getElementById("menmantencion").style.visibility = "visible";	
			//opener.document.getElementById("firefox").innerHTML="OK ...";				
		</script>				
		<?php			

		$texto = 'Cliente se conecto el '.$hoy;
		
		$nomempresa = param( 'nomempresa', 'valor' );
		
		$mailrespaldo = param( 'respaldo', 'valor' );
		$estadorespaldo = param( 'respaldo', 'estado' );
		if ( $estadorespaldo == 1 ) { 
			//envia_mail( 'www.facturemas.com', 'oscar.pizarro@facturemas.com', 'qqqqq', 'revisa@licencias.com', 'ClienteFM - '.$nomempresa, 'oscar.pizarro@facturemas.com', 'RespaldoFM', $texto, $respaldo_de_hoy2, $mailrespaldo );
		  //envia_mail( $host               , $usermail                     , $userpass, $desde              ,  $nombredesde, $destino                     , $tema      , $texto, $adjunto, $copia )
		}
	
	} else {
		?> <script language="javascript">
			opener.document.getElementById("imagenl").src = 'fm/img/Logo Facturacion v4.jpg';
			//opener.document.getElementById("menmantencion").style.visibility = "visible";	
			//opener.document.getElementById("firefox").innerHTML="OK ...";				
		</script>				
		<?php	
	}
?>