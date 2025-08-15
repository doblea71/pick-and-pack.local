<?php
	include ("../conectar.php");		
		
	//  LIMPIA LAS GUIAS DE DESPACHO
	//  ==============================	
	$consulta = "Truncate  ncred";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  ncred_linea";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  ncred_lineatmp";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  ncred_lineatmp_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  ncred_linea_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  ncred_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  ncred_tmp";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  ncred_tmp_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  guias";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  guias_linea";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  guias_lineatmp";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  guias_lineatmp_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  guias_linea_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  guias_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  guias_tmp";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  guias_tmp_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  fact_prov";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  fact_prov_linea";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  fact_prov_lineatmp";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  fact_prov_tmp";
	$rs_tabla = mysql_query($consulta);
	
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

	//  LIMPIA LAS NOTAS DE DEBITO
	//  ===========================	
				
	$consulta = "Truncate  ndebito";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  ndebito_tmp";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate  ndebito_linea";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  ndebito_lineatmp";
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
	
	
	//  BORRA REGISTROS CON BORRADO=1
	//  ===============================	

	$consulta = "DELETE FROM articulos WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	
	
	$consulta = "DELETE FROM clientes WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM direcciones WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM proveedores WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM entidades WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM transporte WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM familias WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM subfamilias WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM embalajes WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM monedas WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM locales WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM ubicaciones WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	

	$consulta = "DELETE FROM ubicaciones WHERE borrado=1";
	$rs_tabla = mysql_query($consulta);	
	
	$consulta = "Truncate  sii_envio";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  sii_envio_libro_guias";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  sii_envio_ventas";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  sii_envio_compras";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  sii_recepcion";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  libro_guias";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate sii_envio_boletas";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate sii_envio_folios";
	$rs_tabla = mysql_query($consulta);
	
	$consulta = "Truncate sii_folios";
	//$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate  sii_envio";
	$rs_tabla = mysql_query($consulta);

	$consulta = "Truncate pagos_saldos";
	$rs_tabla = mysql_query($consulta);

	
?>

