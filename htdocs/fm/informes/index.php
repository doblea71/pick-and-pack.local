<?php
	include ("../navegador.php");
	include ("../conectar.php");
	include ("../funciones/fechas.php");	
	require_once '../funciones/PHPPaging.lib.php'; 
	include ("../funciones/trae_parametros.php");	

	$ventas_pedidos=param( 'ventas_pedidos', 'estado' ); 
	
	$parametro=$_GET["parametro"];	
	$uj=$_GET["uj"];
	if ( isset($uj) ) { 
		include ( "../usj.php" );
	}	
	
	$local=$_GET["local"];
	if ( !isset($local) or $local==0 ) {
		$local=$local_user;
	}		
	
	if ( $local=='' ) {
		?><script>
			location.href="../../logofm.php";
		</script><?php
	}	
	
	$fecha_hoy=date("d/m/Y");
	
	//====================================================================
	//     Recepcion de parametros de busqueda y configuracion de SELECT
	//====================================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];

	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"") {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		$fpago=$array_cadena_busqueda[1];
		$fechainicio=$array_cadena_busqueda[2];
		$fechafin=$array_cadena_busqueda[3];
		$vendedor=$array_cadena_busqueda[4];
	} else {
		$fpago=0;
		$fechainicio=date("d/m/Y"); 
		$fechafin=date("d/m/Y"); 
		$vendedor=0;
	}

	$where="1=1"; $where_tot="1=1";
	if ($fpago>0) { $where.=" AND f.codformapagof=$fpago";	}
	if ($fpago>0) { $where_tot.=" AND f.codformapagof=$fpago";	}
	if ($vendedor>0) { $where.=" AND f.codvendedor=$vendedor"; }
	if ($vendedor>0) { $where_tot.=" AND f.codvendedor=$vendedor"; }
	if (($fechainicio<>"") and ($fechafin<>"")) {
		$where.=" AND fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
		$where_tot.=" AND fecha between '".explota($fechainicio)."' AND '".explota($fechafin)."'";
	} else {
		if ($fechainicio<>"") {
			$where.=" and fecha>='".explota($fechainicio)."'";
			$where_tot.=" and fecha>='".explota($fechainicio)."'";
		} else {
			if ($fechafin<>"") {
				$where.=" and fecha<='".explota($fechafin)."'";
				$where_tot.=" and fecha<='".explota($fechafin)."'";
			}
		}
	}
	
	if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) {
		$where.=" ORDER BY f.fecha DESC, f.numfacturaimpresa DESC, f.boleta DESC";

		$busqueda =" select "; 
		$busqueda.=" f.totalfactura, ";
		$busqueda.=" f.numfacturaimpresa, ";
		$busqueda.=" f.fecha, ";
		$busqueda.=" f.codformapagof, ";
		$busqueda.=" f.cuotas, ";
		$busqueda.=" f.boleta, ";
		$busqueda.=" f.tipodte, ";
		$busqueda.=" f.descuentototal, ";
		$busqueda.=" a.fechacompra, ";
		$busqueda.=" a.precio_compra, ";
		$busqueda.=" a.referencia, ";
		$busqueda.=" a.descripcion, ";
		$busqueda.=" fl.cantidad, ";
		$busqueda.=" fl.dcto, ";
		$busqueda.=" fl.precio, ";
		$busqueda.=" fl.importe, "; 
		$busqueda.=" fp.nombrefp, ";
		$busqueda.=" v.nombre ";
		$busqueda.=" from facturas f ";
		$busqueda.=" left join factulinea fl on f.codfactura=fl.codfactura ";
		$busqueda.=" left join articulos a on fl.codigo=a.codarticulo ";
		$busqueda.=" left join vendedores v on f.codvendedor=v.codvendedor ";
		$busqueda.=" left join formapago fp on f.codformapagof=fp.codformapago "; 
		//$busqueda.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ".$where;	
		$busqueda.=" WHERE f.borrado = 0 and local=$local and ".$where;	
	} else {	
		$where.=" ORDER BY f.fecha DESC, numfacturaimpresa DESC ";
		$busqueda =" SELECT f.totalfactura, ";
		$busqueda.=" f.codpedido as numfacturaimpresa, ";
		$busqueda.=" f.fecha, ";
		$busqueda.=" f.codformapagof, ";
		$busqueda.=" f.descuentototal, ";
		$busqueda.=" a.fechacompra, ";
		$busqueda.=" a.precio_compra, ";
		$busqueda.=" a.referencia, ";
		$busqueda.=" a.descripcion, ";
		$busqueda.=" fl.cantidad, ";
		$busqueda.=" fl.dcto, ";
		$busqueda.=" fl.precio, ";
		$busqueda.=" fl.importe, ";
		$busqueda.=" fp.nombrefp, ";
		$busqueda.=" v.nombre ";
		$busqueda.=" FROM pedidos f ";
		$busqueda.=" LEFT JOIN pedidolinea fl ON f.codpedido= fl.codpedido ";
		$busqueda.=" LEFT JOIN articulos a ON fl.codigo = a.codarticulo ";
		$busqueda.=" LEFT JOIN vendedores v ON f.codvendedor = v.codvendedor ";
		$busqueda.=" LEFT JOIN formapago fp ON f.codformapagof = fp.codformapago ";
		$busqueda.=" WHERE f.borrado = 0 and ".$where;
	
	}
	
	$rs_totales = mysql_query($busqueda);
	$contador=0;
	$total_efectivo = 0; $total_cheques = 0; $total_tar_cred = 0;
	$total_tar_tien = 0; $total_tar_debi = 0; $total_cred = 0;
	$total_boletas = 0;
	
	$numreg = mysql_num_rows($rs_totales);
	while ( $contador < $numreg ) {
	
		if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) {
			$codformapagof = mysql_result( $rs_totales, $contador, "codformapagof" );
			$tipodte = mysql_result( $rs_totales, $contador, "tipodte" );
		} else {
			$codformapagof = 1;
		}
		$importe = mysql_result( $rs_totales, $contador, "importe" );
		
		if ( $codformapagof==1 ) { $total_efectivo = $total_efectivo + $importe; }	
		if ( $codformapagof==2 ) { $total_cheques = $total_cheques + $importe; }	
		if ( $codformapagof==3 ) { $total_tar_cred = $total_tar_cred + $importe; }	
		if ( $codformapagof==4 ) { $total_tar_tien = $total_tar_tien + $importe; }	
		if ( $codformapagof==5 ) { $total_tar_debi = $total_tar_debi + $importe; }	
		if ( $codformapagof==99 ) { $total_cred = $total_cred + $importe; }	
		
		if ( $tipodte==39 ) { $total_boletas = $total_boletas + $importe; }	
			
		$contador++;
	}
	// QUERY TOTAL Y CANTIDAD DE BOLETAS
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_boletas from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=1";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.tipodte=39 AND f.boleta<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) {
		$total_boletas = mysql_result( $tot_efec, 0, "totalventas" ); 
		$cant_boletas = mysql_result( $tot_efec, 0, "cant_boletas" ); 
		}
	//QUERY TOTAL Y CANTIDAD DE FACTURAS	
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_facturas from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=1";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.tipodte=33 AND f.numfacturaimpresa<>0 AND f.trackid<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) {
		$total_facturas = mysql_result( $tot_efec, 0, "totalventas" ); 
		$cant_facturas = mysql_result( $tot_efec, 0, "cant_facturas" ); 
		}
	
	//QUERY TOTAL Y CANTIDAD DE OTROS DOCUMENTOS	
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_documentos from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=1";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ." AND f.tipodte <>33 AND f.tipodte <>39 ";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) {
		$total_documentos = mysql_result( $tot_efec, 0, "totalventas" ); 
		$cant_documentos = mysql_result( $tot_efec, 0, "cant_documentos" ); 
		}
	
	//TOTAL EFECTIVO FACTURA
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_fac_efec from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=1";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=1 AND f.tipodte=33 AND f.numfacturaimpresa<>0 AND f.trackid<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
		$total_efectivo = mysql_result( $tot_efec, 0, "totalventas" );
		$cantfacefectivo = mysql_result( $tot_efec, 0, "cant_fac_efec" );
	}
	
    //TOTAL EFECTIVO BOLETA
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_bol_efec from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=1";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=1 AND f.tipodte=39 AND f.boleta<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_efectivo_bol = mysql_result( $tot_efec, 0, "totalventas" );
	$cantbolefectivo = mysql_result( $tot_efec, 0, "cant_bol_efec" ); 
	}	
	$total_total_efectivo = $total_efectivo + $total_efectivo_bol;
	
	//TOTAL CHEQUE FACT
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_fac_cheques from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=2";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=2 AND f.tipodte=33 AND f.numfacturaimpresa<>0 AND f.trackid<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_cheques = mysql_result( $tot_efec, 0, "totalventas" );
	$cantfaccheque = mysql_result( $tot_efec, 0, "cant_fac_cheques" ); 
	}	

	//TOTAL CHEQUE BOL
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_bol_cheques from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=2";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=2 AND f.tipodte=39 AND f.boleta<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_cheques_bol = mysql_result( $tot_efec, 0, "totalventas" ); 
	$cantbolcheque = mysql_result( $tot_efec, 0, "cant_bol_cheques" );
	}
	$total_total_cheque = $total_cheques + $total_cheques_bol;

	//TOTAL TARJETA CRED FACT
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_fac_tcredito from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=3";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=3 AND f.tipodte=33 AND f.numfacturaimpresa<>0 AND f.trackid<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_tar_cred = mysql_result( $tot_efec, 0, "totalventas" ); 
	$cantfactcredito = mysql_result( $tot_efec, 0, "cant_fac_tcredito" ); 
	}

	//TOTAL TARJETA CRED BOL
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_bol_tcredito from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=3";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=3 AND f.tipodte=39 AND f.boleta<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_tar_cred_bol = mysql_result( $tot_efec, 0, "totalventas" ); 
	$cantboltcredito = mysql_result( $tot_efec, 0, "cant_bol_tcredito" );
	}	
	$total_total_tcred = $total_tar_cred + $total_tar_cred_bol;
	
	//TOTAL TARJETAS GRANDES TIENDAS FACT
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_fac_ttiendas from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=4";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=4 AND f.tipodte=33 AND f.numfacturaimpresa<>0 AND f.trackid<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) {
		$total_tar_tien = mysql_result( $tot_efec, 0, "totalventas" );
		$cantfacttiendas = mysql_result( $tot_efec, 0, "cant_fac_ttiendas" );
		}

	//TOTAL TARJETAS GRANDES TIENDAS BOL
	$busqueda_total =" select sum(f.totalfactura) as totalventas,  count( f.tipodte ) AS cant_bol_ttiendas from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=4";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=4 AND f.tipodte=39 AND f.boleta<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) {
		$total_tar_tien_bol = mysql_result( $tot_efec, 0, "totalventas" ); 
		$cantbolttiendas = mysql_result( $tot_efec, 0, "cant_bol_ttiendas" ); 
		}	
	$total_total_ttiendas = $total_tar_tien + $total_tar_tien_bol;

	//TOTAL TARJETA DEBITO FACT
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_fac_debito from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=5";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=5 AND f.tipodte=33 AND f.numfacturaimpresa<>0 AND f.trackid<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_tar_debi = mysql_result( $tot_efec, 0, "totalventas" );
	$cantfacdebito = mysql_result( $tot_efec, 0, "cant_fac_debito" ); 
	}	
	
	//TOTAL TARJETA DEBITO BOL
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_bol_debito from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=5";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=5 AND f.tipodte=39 AND f.boleta<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_tar_debi_bol = mysql_result( $tot_efec, 0, "totalventas" );
	$cantboldebito = mysql_result( $tot_efec, 0, "cant_bol_debito" );
	}
	$total_total_debito = $total_tar_debi + $total_tar_debi_bol;
	
	//TOTAL CREDITO FACT
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_fac_credito from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=99";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=99 AND f.tipodte=33 AND f.numfacturaimpresa<>0 AND f.trackid<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_cred = mysql_result( $tot_efec, 0, "totalventas" );
	$cantfaccredito = mysql_result( $tot_efec, 0, "cant_fac_credito" );
	}	
	
	//TOTAL CREDITO BOL
	$busqueda_total =" select sum(f.totalfactura) as totalventas, count( f.tipodte ) AS cant_bol_credito from facturas f ";
	//$busqueda_total.=" WHERE f.borrado = 0 and f.estado=2 and local=$local and ". $where_tot ."AND f.codformapagof=99";	
	$busqueda_total.=" WHERE f.borrado = 0 and local=$local and ". $where_tot ."AND f.codformapagof=99 AND f.tipodte=39 AND f.boleta<>0";	
	$tot_efec = mysql_query($busqueda_total); $numreg = mysql_num_rows($tot_efec);
	if ( $numreg > 0 ) { 
	$total_cred_bol = mysql_result( $tot_efec, 0, "totalventas" );
	$cantbolcredito = mysql_result( $tot_efec, 0, "cant_bol_credito" );
	}
	$total_total_cred = $total_cred + $total_cred_bol;
	
	//===========================================
	//     bUSCA MONTO INICIO DE CAJA
	//===========================================
	$hoy=date("Y/m/d");
	$bus_inicaja =" select * from caja WHERE fecha='$hoy' ";	
	$rs_inicaja = mysql_query($bus_inicaja);	
	if ( 0 < mysql_num_rows($rs_inicaja) ) {
		$monto_inicio = mysql_result( $rs_inicaja, 0, "monto_inicio" );
	} else {
		$monto_inicio = 0;
	}
	$totaltotal = $total_total_efectivo + $total_total_cheque + $total_total_tcred +
	$total_total_ttiendas + $total_total_debito + $total_total_cred + $monto_inicio;
	
	$total_boletas = number_format( $total_boletas ,0,",",".");
	$totaltotal = number_format( $totaltotal ,0,",",".");	
	$total_efectivo = number_format( $total_efectivo ,0,",",".");	
	$total_cheques = number_format( $total_cheques ,0,",",".");	
	$total_tar_cred = number_format( $total_tar_cred ,0,",",".");	
	$total_tar_tien = number_format( $total_tar_tien ,0,",",".");	
	$total_tar_debi = number_format( $total_tar_debi ,0,",",".");	
	$total_cred = number_format( $total_cred ,0,",",".");	
	$monto_inicio = number_format( $monto_inicio ,0,",",".");	
	
	//	echo $busqueda;
	
	if ( $numreg>0 ) {
	
		//===========================================
		//     Configuracion de parametros de paginacion
		//===========================================
		// Instanciamos el objeto
		$paging = new PHPPaging;

		// Indicamos la consulta al objeto 
		$paging->agregarConsulta($busqueda);
				
		// Poniendo 20 resultados por página 
		$paging->porPagina(9);
			
		// Personalizando el título de los links
		$paging->linkTitulo('Página %1$s: Ver registros del %2$s al %3$s (Total: %4$s)');
									
		// Cambiando el texto hacia la primera y última páginas 
		$paging->mostrarPrimera("|<", true); 
		$paging->mostrarUltima(">|", true); 
									
		// Ejecutamos la paginación
		$paging->ejecutar();  
							
		//Devuelve el número total de páginas
		$num_paginas = $paging->numTotalPaginas();

		//Devuelve el número de página actual
		$pagina_actual = $paging->numEstaPagina();

		//Devuelve el número del primer elemento mostrado en la página actual
		$primer_elemento = $paging->numPrimerRegistro();

		//Devuelve el número del último elemento mostrado en la página actual
		$ultimo_elemento = $paging->numUltimoRegistro();

		//Devuelve el número total de registros
		$total_registros = $paging->numTotalRegistros();
		
		//Devuelve el número de registros mostrados en la página actual
		$num_registros_aqui = $paging->numRegistrosMostrados();			
	}
?>
<html>
	<head>
		<title>Cheques</title>
		<link href="../estilos/estilosfm.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<meta charset=utf-8">			
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script type="text/javascript" language="javascript" src="../funciones/valrut2.js"></script>		
		<script language="javascript">
		
			var cursor;
			if (document.all) {
				// Está utilizando EXPLORER
				cursor='hand';
			} else {
				// Está utilizando MOZILLA/NETSCAPE
				cursor='pointer';
			}
			
			//  =======================================
			//  Llamadas a validaciones locales
			//  =======================================
			function limpiar() {
				document.getElementById("fpago").value=0;
				document.getElementById("vendedor").value=0;
				document.getElementById("fechainicio").value=document.getElementById("fecha_hoy").value;
				document.getElementById("fechafin").value=document.getElementById("fecha_hoy").value;
				buscar();
			}

			function hacer_cadena_busqueda() {
				var fpago=document.getElementById("fpago").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				var vendedor=document.getElementById("vendedor").value;
				var cadena="";
				cadena="~"+fpago+"~"+fechainicio+"~"+fechafin+"~"+vendedor+"~";
				return cadena;
			}
			
			function buscar() {
				cadena_busqueda=hacer_cadena_busqueda();
				document.getElementById("cadena_busqueda").value=cadena_busqueda;
				local=document.getElementById("local").value;
				location.href="index.php?cadena_busqueda="+cadena_busqueda;
				location.href = "../../fm.php?p=93&local="+local+"&cadena_busqueda="+cadena_busqueda;
			}			
						
			function inicio() {
				//document.getElementById("cboEstados").focus();
			}			
		
			function CambiaColor(esto,fondo,texto)
			{
				colorfondo=esto.style.background;
				esto.style.background=fondo;
				esto.style.color=texto;
				return colorfondo;
			}

			function CambiaColor2(esto,texto)
			{
				esto.style.background=colorfondo;
				esto.style.color=texto;
			}		

			function isNumber(e) {
				k = (document.all) ? e.keyCode : e.which;
				if (k==8 || k==0) return true;
				patron =/^[\s-\w]*$/;
				n = String.fromCharCode(k);
				return patron.test(n);
			}			

			function excel() {
				var fpago=document.getElementById("fpago").value;
				var fechainicio=document.getElementById("fechainicio").value;
				var fechafin=document.getElementById("fechafin").value;
				var vendedor=document.getElementById("vendedor").value;
				var local=document.getElementById("local").value;
				window.open("ventas.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&fpago="+fpago+"&vendedor="+vendedor+"&local="+local);
			} 			
						
		</script>
	</head>
	<body onLoad="inicio()">
		<div id="wrapper">
			<div id="titulobusqueda" class="header">VENTAS POR FECHA - <? echo "U:".$usuarionombre." G:".$grupo_nombre?></div>
			<form id="formulario2r" name="formulario2r" method="post" action="buscar()" >
				<div id="frmBusqueda">	
					<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=0>

					<!--
					<tr>
							<td width="2%">&nbsp;</td>
							<td width="14%">&nbsp;</td>
							<td width="12%">&nbsp;</td>
							<td width="14%">&nbsp;</td>
							<td width="13%">&nbsp;</td>
							<td width="11%">&nbsp;</td>
							<td width="19%">&nbsp;</td>
							<td width="1%">&nbsp;</td>
							<td width="12%">&nbsp;</td>
							<td width="2%">&nbsp;</td>
					</tr>
					-->
						
						<tr>
							<td>&nbsp;</td>
							<td>TOTAL BOLETAS</td>
							<td valign="middle"><input id="boletas" type="text" value="<? echo $total_boletas?>" class="cajaPequena" name="boletas" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>TOTAL FECTIVO</td>
							<td valign="middle">Fact.<input id="efectivo" type="text" value="<? echo $total_efectivo?>" class="cajaPequena" name="efectivo" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Bol.<input id="efectivoBol" type="text" value="<? echo number_format($total_efectivo_bol,0,'','.');?>" class="cajaPequena" name="efectivoBol" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Total<input id="totalefectivo" type="text" value="<? echo number_format($total_total_efectivo,0,'','.');?>" class="cajaPequena" name="totalefectivo" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Cant. Fact.<input id="cantfacefectivo" type="text" value="<? echo number_format($cantfacefectivo,0,'','.');?>" class="cajaPequena" name="cantfacefectivo" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Cant. Bol.<input id="cantbolefectivo" type="text" value="<? echo number_format($cantbolefectivo,0,'','.');?>" class="cajaPequena" name="cantbolefectivo" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>INICIO CAJA</td>
							<td>&nbsp;</td>
							<td>Fecha de Inicio</td>
							<td width="19%"><input id="fechainicio" type="text" class="cajaPequena" name="fechainicio" maxlength="10" value="<? echo $fechainicio?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
                            <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario">
								<script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechainicio",
											ifFormat   : "%d/%m/%Y",
											button     : "Image1"
										}
									);
								</script>							
							
							</td>
							
							<td width="1%">&nbsp;</td>
						  <td width="12%"></td>
													<?php
					  	$query_familias="SELECT * FROM clientes where borrado=0 ORDER BY nombre ASC";
						$res_familias=mysql_query($query_familias);
						$contador=0;
					    ?>
							<td>&nbsp;</td>
						</tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>CANT. BOLETAS</td>
						  <td valign="middle"><input id="cant_boletas" type="text" value="<? echo number_format($cant_boletas,0,'','.');?>" class="cajaPequena" name="cant_boletas" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td>TOTAL DEBITO</td>
						  <td valign="middle">Fact.<input id="debito" value="<? echo $total_tar_debi?>" type="text" class="cajaPequena" name="debito" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Bol.<input id="debitoBol" value="<? echo number_format($total_tar_debi_bol,0,'','.');?>" type="text" class="cajaPequena" name="debitoBol" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Total<input id="totaldebito" type="text" value="<? echo number_format($total_total_debito,0,'','.');?>" class="cajaPequena" name="totaldebito" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Cant. Fact.<input id="cantfacdebito" type="text" value="<? echo number_format($cantfacdebito,0,'','.');?>" class="cajaPequena" name="cantfacdebito" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Cant. Bol.<input id="cantboldebito" type="text" value="<? echo number_format($cantboldebito,0,'','.');?>" class="cajaPequena" name="cantboldebito" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td><input name="iniciocaja" type="text" class="cajaPequena" id="iniciocaja" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" value="<? echo $monto_inicio?>" maxlength="10" readonly="readonly" ></td>
						  <td>&nbsp;</td>
						  <td>Fecha de Fin</td>
						  <td><input id="fechafin" type="text" class="cajaPequena" name="fechafin" maxlength="10" value="<? echo $fechafin?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';">
                          <img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0" onMouseOver="this.style.cursor='pointer'" title="Calendario"2>
                          <script type="text/javascript">
									Calendar.setup(
										{
											inputField : "fechafin",
											ifFormat   : "%d/%m/%Y",
											button     : "Image2"
										}
									);
								</script>
                          </td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>TOTAL FACTURAS</td>
						  <td valign="middle"><input id="facturas" type="text" value="<? echo number_format($total_facturas,0,'','.');?>" class="cajaPequena" name="facturas" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td>TOTAL T. CREDITO</td>
						  <td valign="middle">Fact.<input id="tcredito" value="<? echo $total_tar_cred?>" type="text" class="cajaPequena" name="tcredito" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Bol.<input id="tcreditoBol" value="<? echo number_format($total_tar_cred_bol,0,'','.');?>" type="text" class="cajaPequena" name="tcreditoBol" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Total<input id="totaltcred" type="text" value="<? echo number_format($total_total_tcred,0,'','.');?>" class="cajaPequena" name="totaltcred" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Cant. Fact.<input id="cantfactcredito" type="text" value="<? echo number_format($cantfactcredito,0,'','.');?>" class="cajaPequena" name="cantfactcredito" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Cant. Bol.<input id="cantboltcredito" type="text" value="<? echo number_format($cantboltcredito,0,'','.');?>" class="cajaPequena" name="cantboltcredito" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>Forma de Pago</td>
						  <td><select id="fpago" name="fpago" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						    <option value=0 >Forma de Pago</option>
						    <option value=1 <? if ( $fpago==1 ) { echo 'selected';  } ?> >Efectivo</option>
						    <option value=5 <? if ( $fpago==5 ) { echo 'selected';  } ?> >Tarjeta Debito</option>
						    <option value=2 <? if ( $fpago==2 ) { echo 'selected';  } ?> >Cheque</option>
						    <option value=3 <? if ( $fpago==3 ) { echo 'selected';  } ?> >Tarjeta de Credito</option>
						    <option value=4 <? if ( $fpago==4 ) { echo 'selected';  } ?> >Tarjeta Grandes Tiendas</option>
						    <option value=99 <? if ( $fpago==99 ) { echo 'selected';  } ?> >Credito</option>
					      </select></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>CANT. FACTURAS</td>
						  <td valign="middle"><input id="cant_facturas" type="text" value="<? echo number_format($cant_facturas,0,'','.');?>" class="cajaPequena" name="cant_facturas" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td>TOTAL T.G.TIENDAS</td>
						  <td valign="middle">Fact.<input id="ttiendas" value="<? echo $total_tar_tien?>" type="text" class="cajaPequena" name="ttiendas" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Bol.<input id="ttiendasBol" value="<? echo number_format($total_tar_tien_bol,0,'','.');?>" type="text" class="cajaPequena" name="ttiendasBol" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Total<input id="totalttiendas" type="text" value="<? echo number_format($total_total_ttiendas,0,'','.');?>" class="cajaPequena" name="totalttiendas" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Cant. Fact.<input id="cantfacttiendas" type="text" value="<? echo number_format($cantfacttiendas,0,'','.');?>" class="cajaPequena" name="cantfacttiendas" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td valign="middle">Cant. Bol.<input id="cantbolttiendas" type="text" value="<? echo number_format($cantbolttiendas,0,'','.');?>" class="cajaPequena" name="cantbolttiendas" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
						  <td>TOTAL</td>
						  <td>&nbsp;</td>
						  <td>Vendedor</td>
							<?php
								$query_vend="SELECT * FROM vendedores WHERE borrado=0 ORDER BY nombre ASC";
								$res_vend=mysql_query($query_vend);
								$contador=0;
							?>
						  <td><select id="vendedor" name="vendedor" class="cajaMediana" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
							  <option value="0">Seleccione vendedor</option>
							  <?php
								while ($contador < mysql_num_rows($res_vend)) { ?>
							  <option value="<?php echo mysql_result($res_vend,$contador,"codvendedor")?>" <?php if ( mysql_result($res_vend,$contador,"codvendedor") == $vendedor) echo selected?> > <?php echo mysql_result($res_vend,$contador,"nombre")?></option>
							  <? $contador++;
								} ?>					     
								</select></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
							<td>&nbsp;</td>
							<td>TOTAL OTROS DOC.</td>
						    <td valign="middle"><input id="otros_doc" type="text" value="<? echo number_format($total_documentos,0,'','.');?>" class="cajaPequena" name="otros_doc" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>TOTAL CHEQUES</td>
							<td valign="middle">Fact.<input id="cheques" value="<? echo $total_cheques?>" type="text" class="cajaPequena" name="cheques" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Bol.<input id="chequesBol" value="<? echo number_format($total_cheques_bol,0,'','.');?>" type="text" class="cajaPequena" name="chequesBol" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Total<input id="totalcheques" type="text" value="<? echo number_format($total_total_cheque,0,'','.');?>" class="cajaPequena" name="totalcheques" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Cant. Fact.<input id="cantfaccheque" type="text" value="<? echo number_format($cantfaccheque,0,'','.');?>" class="cajaPequena" name="cantfaccheque" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Cant. Bol.<input id="cantbolcheque" type="text" value="<? echo number_format($cantbolcheque,0,'','.');?>" class="cajaPequena" name="cantbolcheque" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td><input id="total" type="text" class="cajaPequena" name="total" maxlength="10" value="<? echo $totaltotal;?>" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>Local</td>
							<td>
								<select id="local" class="cajaMediana" name="local" onchange="buscar();" >
								<?php
									$busca_bodega = " SELECT * FROM locales_usuarios ";
									$busca_bodega.= " LEFT JOIN locales ON locales_usuarios.local=locales.codlocal ";
									$busca_bodega.= " WHERE locales_usuarios.usuario=$uj AND locales.borrado=0 ";
									$rs_bodega=mysql_query($busca_bodega);
									$contador_sel=0;
									while ( $contador_sel < mysql_num_rows($rs_bodega) ) {  ?>
										<option value="<?php echo mysql_result($rs_bodega,$contador_sel,"local"); ?>" <?php if ( mysql_result($rs_bodega,$contador_sel,"local")==$local ) { echo "selected"; } ?> ><?php echo "(".mysql_result($rs_bodega,$contador_sel,"local").") ".mysql_result($rs_bodega,$contador_sel,"nombre"); ?></option>
										<? $contador_sel++;
									} ?>
								</select>
                            </td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>CANTIDAD OTROS DOC.</td>
						    <td valign="middle"><input id="cant_otros_doc" type="text" value="<? echo $cant_documentos?>" class="cajaPequena" name="cant_otros_doc" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>TOTAL CREDITO</td>
							<td valign="middle">Fact.<input id="credito" value="<? echo $total_cred?>" type="text" class="cajaPequena" name="credito" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Bol.<input id="creditoBol" value="<? echo number_format($total_cred_bol,0,'','.');?>" type="text" class="cajaPequena" name="creditoBol" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Total<input id="totalcredito" type="text" value="<? echo number_format($total_total_cred,0,'','.');?>" class="cajaPequena" name="totalcheques" maxlength="10" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Cant. Fact.<input id="cantfaccredito" type="text" value="<? echo number_format($cantfaccredito,0,'','.');?>" class="cajaPequena" name="cantfaccredito" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td valign="middle">Cant. Bol.<input id="cantbolcredito" type="text" value="<? echo number_format($cantbolcredito,0,'','.');?>" class="cajaPequena" name="cantbolcredito" maxlength="15" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<? if ( trim($usuariogrupo)!='vendedores' and trim($usuariogrupo)!='consultas'  ) { ?>
								<td>&nbsp;</td>
							<? } ?>					
						</tr>						
					</table>
</div>
				<div id="botonBusqueda"></div>
				<div id="lineaResultado">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=1 border=0>
						<tr>
						  
						  <td width="24%" align="left" valign="middle">Registros encontrados
					      <input id="filas" type="text" class="cajaPequena" name="filas" maxlength="5" readonly value="<? echo $total_registros?>"></td>
						  <td width="3%" align="left">&nbsp;</td>
						  <td width="72%" align="right">
							<img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">&nbsp;
							<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">&nbsp;
							<? if ( trim($usuariogrupo)!='vendedores' and trim($usuariogrupo)!='consultas'  ) { ?>
								<img src="../img/botonexcel.jpg" width="79" height="22" border="1" onClick="excel()" onMouseOver="style.cursor=cursor">
							<? } ?>					
						</td>
							
						</tr>
					</table>
        </div>
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda" value="<?php echo $cadena_busqueda ?>">
				<input type="hidden" id="fecha_hoy" name="fecha_hoy" value="<?php echo $fecha_hoy ?>">
			</form>			
			<div id="cabecera" class="header">ARTICULOS VENDIDOS</div>	
            <div id="HeaderResultados">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
					<tr class="cabeceraTabla">
						<td width="6%">FECHA</td>
						<? if ( $ventas_pedidos==0 or $ventas_pedidos=='' ) { ?>						
							<td width="7%">FACTURA</td>
						<? } else { ?>						
							<td width="7%">PEDIDO</td>
						<? } ?>						
						<td width="6%">BOLETA</td>
						<td width="6%">TOTAL</td>
						<td width="6%">DCTO$</td>
						<td width="12%">CODIGO</td>
						<td width="20%">DESCRIPCION</td>
						<td width="4%">CANT</td>
						<td width="7%">PRECIO</td>
						<td width="6%">DCTO%</td>
						<td width="7%">TOTAL</td>
						<td width="13%">VENDEDOR</td>
					</tr>
				</table>					
            </div>
            <div id="Resultados" style="overflow:auto" name="text">
              <table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 id="Table2">
                <?php	
				
					if ( $numreg>0 ) {

						$contador=0;
						while($datos = $paging->fetchResultado()) { 
							if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }
							
							if ( $codformapagof==3 or $codformapagof==4 ) { $cuot=$datos['cuotas']; }
							else { $cuot=''; }					

							$numfac=$datos['numfacturaimpresa'];
							$boleta=$datos['boleta'];
							if( $numfac==0 ) {
								if( $boleta>0 ) { $numfac=$boleta; }
							}	
							
							?>
					<tr class="<?php echo $fondolinea ?>" onMouseOver="CambiaColor(this,'#1374A5','#ffffff')" onMouseOut="CambiaColor2(this,'#000000')" >
					  <td width="6%"><div align="center"><? echo implota($datos['fecha'])?></div></td>
					  <td width="7%"><div align="center"><? echo $datos['numfacturaimpresa']?></div></td>
					  <td width="6%"><div align="center"><? echo $datos['boleta']?></div></td>
					  <td width="6%"><div align="center"><? echo $datos['totalfactura']?></div></td>
					  <td width="6%"><div align="center"><? echo $datos['descuentototal']?></div></td>
					  <td width="12%"><div align="left"><? echo $datos['referencia']?></div></td>
					  <td width="20%"><div align="left"><? echo $datos['descripcion'] ?></div></td>
					  <td width="4%"><div align="center"><? echo $datos['cantidad']?></div></td>
					  <td width="7%"><div align="left"><? echo number_format($datos['precio'],0,",",".") ?></div></td>
					  <td width="6%"><div align="left"><? echo number_format($datos['dcto'],0,",",".") ?></div></td>
					  <td width="7%"><div align="left"><? echo number_format($datos['importe'],0,",",".") ?></div></td>
					  <td width="13%"><div align="left"><? echo substr($datos['nombre'],0,24) ?></div></td>
				  </tr>
					<?php $contador++;
						} 
					}	?>
              </table>
            </div>
            <?php echo "<br><br>"; ?>
			<div class="navigation" >
				<?php if ( $numreg>0 ) { echo $paging->fetchNavegacion(); } ?>
			</div>
			
			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>

		</div>
	</body>
</html>
