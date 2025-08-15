<?php
		
	function lmovimientos() {	
		
		$bandera1='../copias/chen.txt';
		$bandera2='../copias/ok.txt';

		if (file_exists($bandera1)) {
		
			if (!file_exists($bandera2)) { 
				
				//  LIMPIA LAS GUIAS DE DESPACHO
				//  ==============================	
				$consulta = "Truncate  albalinea";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  albalineap";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  albalineaptmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  albalineatmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  albaranes";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  albaranesp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  albaranesptmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  albaranestmp";
				$rs_tabla = mysql_query($consulta);

				//  LIMPIA LAS TABLAS DE STOCK
				//  ==============================	
				
				$consulta = "Truncate  c1";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  c2";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  c3";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  c4";
				$rs_tabla = mysql_query($consulta);

				//  LIMPIA LOS CHEQUES Y COBROS
				//  ==============================	
				
				$consulta = "Truncate  cheques";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  cobros";
				$rs_tabla = mysql_query($consulta);

				//  LIMPIA LAS DEVOLUCIONES
				//  ==============================	
				
				$consulta = "Truncate  dev_factulinea";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  dev_factulineatmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  dev_facturas";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  dev_facturastmp";
				$rs_tabla = mysql_query($consulta);

				//  LIMPIA LAS FACTURAS
				//  ===================	
				
				$consulta = "Truncate  factulinea";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  factulineap";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  factulineaptmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  factulineatmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  facturas";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  facturasp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  facturasptmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  facturastmp";
				$rs_tabla = mysql_query($consulta);

				//  LIMPIA LIBRO DIARIO
				//  ===================	
				
				$consulta = "Truncate  librodiario";
				$rs_tabla = mysql_query($consulta);

				//  LIMPIA LAS NOTAS DE CREDITO
				//  ===========================	
				
				$consulta = "Truncate  nc_factulinea";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  nc_factulineatmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  nc_facturas";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  nc_facturastmp";
				$rs_tabla = mysql_query($consulta);

				//  LIMPIA LAS ORDENES DE COMPRA
				//  ============================	
				
				$consulta = "Truncate  oc_albalineap";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  oc_albalineaptmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  oc_albaranesp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  oc_albaranesptmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  pagos";
				$rs_tabla = mysql_query($consulta);

				//  LIMPIA LOS PEDIDOS
				//  ==================	
				
				$consulta = "Truncate  pedidolinea";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  pedidos";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  pedidoslineatmp";
				$rs_tabla = mysql_query($consulta);

				$consulta = "Truncate  pedidostmp";
				$rs_tabla = mysql_query($consulta);	
				

				// SE CREA BANDERA INDICADORA
				// ===============================
				$doc='ok';

				$file='../copias/ok.txt';
				$archivo=fopen($file,"w");
				fwrite($archivo,utf8_encode($doc));
				fclose($archivo);
				
			}
		}	
		return;
	}
?>

