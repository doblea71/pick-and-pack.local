<?
	include ("../conectar.php"); 

	$documento=$_POST["documento"];
	
	$facturai=$_POST["facturai"];
	$sresi=$_POST["sresi"];
	$direccioni=$_POST["direccioni"];
	$giroi=$_POST["giroi"];
	$diai=$_POST["diai"];
	$mesi=$_POST["mesi"];
	$anoi=$_POST["anoi"];
	$aruti=$_POST["aruti"];
	$comunai=$_POST["comunai"];
	$fonoi=$_POST["fonoi"];
	$ciudadi=$_POST["ciudadi"];
	$fpagoi=$_POST["fpagoi"];
	$fpagob=$_POST["fpagob"];
	$cantidadi=$_POST["cantidadi"];
	$codigoi=$_POST["codigoi"];
	$descripcioni=$_POST["descripcioni"];
	$precioi=$_POST["precioi"];
	$dctoi=$_POST["dctoi"];
	$totali=$_POST["totali"];
	$totalsinivai=$_POST["totalsinivai"];
	$descuentototali=$_POST["descuentototali"];
	$valornetoi=$_POST["valornetoi"];
	$dirempresai=$_POST["dirempresai"];
	$diarecepcioni=$_POST["diarecepcioni"];
	$mesrecepcioni=$_POST["mesrecepcioni"];
	$anorecepcioni=$_POST["anorecepcioni"];
	$etiquetaivai=$_POST["etiquetaivai"];
	$valorivai=$_POST["valorivai"];
	$imponiblei=$_POST["imponiblei"];
	$totalfacturai=$_POST["totalfacturai"];
	$mpalabras1i=$_POST["mpalabras1i"];
	$mpalabras2i=$_POST["mpalabras2i"];
	$montodctotali=$_POST["montodctotali"];
	
	$dia_finali=$_POST["dia_finali"];
	$mes_finali=$_POST["mes_finali"];
	$ano_finali=$_POST["ano_finali"];
	
	$ancho_pag=$_POST["ancho_pag"];
	$alto_pag=$_POST["alto_pag"];
	
	
	$dia_finalb=$_POST["dia_finalb"];
	$mes_finalb=$_POST["mes_finalb"];
	$ano_finalb=$_POST["ano_finalb"];
	
	$facturab=$_POST["facturab"];
	$sresb=$_POST["sresb"];
	$direccionb=$_POST["direccionb"];
	$girob=$_POST["girob"];
	$diab=$_POST["diab"];
	$mesb=$_POST["mesb"];
	$anob=$_POST["anob"];
	$arutb=$_POST["arutb"];
	$comunab=$_POST["comunab"];
	$fonob=$_POST["fonob"];
	$ciudadb=$_POST["ciudadb"];
	$fpagob=$_POST["fpagob"];
	$cantidadb=$_POST["cantidadb"];
	$codigob=$_POST["codigob"];
	$descripcionb=$_POST["descripcionb"];
	$preciob=$_POST["preciob"];
	$dctob=$_POST["dctob"];
	$totalb=$_POST["totalb"];
	$totalsinivab=$_POST["totalsinivab"];
	$descuentototalb=$_POST["descuentototalb"];
	$valornetob=$_POST["valornetob"];
	$dirempresab=$_POST["dirempresab"];
	$diarecepcionb=$_POST["diarecepcionb"];
	$mesrecepcionb=$_POST["mesrecepcionb"];
	$anorecepcionb=$_POST["anorecepcionb"];
	$etiquetaivab=$_POST["etiquetaivab"];
	$valorivab=$_POST["valorivab"];
	$imponibleb=$_POST["imponibleb"];
	$totalfacturab=$_POST["totalfacturab"];
	$mpalabras1b=$_POST["mpalabras1b"];
	$mpalabras2b=$_POST["mpalabras2b"];
	$montodctotalb=$_POST["montodctotalb"];
	
	$array_dia_finali = split(",",$dia_finali); $dia_finali_x=$array_dia_finali[0]; $dia_finali_y=$array_dia_finali[1];
	$array_mes_finali = split(",",$mes_finali); $mes_finali_x=$array_mes_finali[0]; $mes_finali_y=$array_mes_finali[1];
	$array_ano_finali = split(",",$ano_finali); $ano_finali_x=$array_ano_finali[0]; $ano_finali_y=$array_ano_finali[1];
	
	$array_totalsinivai = split(",",$totalsinivai); $totalsinivai_x=$array_totalsinivai[0]; $totalsinivai_y=$array_totalsinivai[1];
	$array_descuentototali = split(",",$descuentototali); $descuentototali_x=$array_descuentototali[0]; $descuentototali_y=$array_descuentototali[1];
	$array_valornetoi = split(",",$valornetoi); $valornetoi_x=$array_valornetoi[0]; $valornetoi_y=$array_valornetoi[1];
	$array_dirempresai = split(",",$dirempresai); $dirempresai_x=$array_dirempresai[0]; $dirempresai_y=$array_dirempresai[1];
	$array_diarecepcioni = split(",",$diarecepcioni); $diarecepcioni_x=$array_diarecepcioni[0]; $diarecepcioni_y=$array_diarecepcioni[1];
	$array_mesrecepcioni = split(",",$mesrecepcioni); $mesrecepcioni_x=$array_mesrecepcioni[0]; $mesrecepcioni_y=$array_mesrecepcioni[1];
	$array_anorecepcioni = split(",",$anorecepcioni); $anorecepcioni_x=$array_anorecepcioni[0]; $anorecepcioni_y=$array_anorecepcioni[1];
	$array_etiquetaivai = split(",",$etiquetaivai); $etiquetaivai_x=$array_etiquetaivai[0]; $etiquetaivai_y=$array_etiquetaivai[1];
	$array_valorivai = split(",",$valorivai); $valorivai_x=$array_valorivai[0]; $valorivai_y=$array_valorivai[1];
	$array_imponiblei = split(",",$imponiblei); $imponiblei_x=$array_imponiblei[0]; $imponiblei_y=$array_imponiblei[1];
	$array_totalfacturai = split(",",$totalfacturai); $totalfacturai_x=$array_totalfacturai[0]; $totalfacturai_y=$array_totalfacturai[1];
	$array_mpalabras1i = split(",",$mpalabras1i); $mpalabras1i_x=$array_mpalabras1i[0]; $mpalabras1i_y=$array_mpalabras1i[1];
	$array_mpalabras2i = split(",",$mpalabras2i); $mpalabras2i_x=$array_mpalabras2i[0]; $mpalabras2i_y=$array_mpalabras2i[1];
	
	$array_facturai = split(",",$facturai); $facturai_x=$array_facturai[0]; $facturai_y=$array_facturai[1];
	$array_sresi = split(",",$sresi); $sresi_x=$array_sresi[0]; $sresi_y=$array_sresi[1];
	$array_direccioni = split(",",$direccioni); $direccioni_x=$array_direccioni[0]; $direccioni_y=$array_direccioni[1];
	$array_giroi = split(",",$giroi); $giroi_x=$array_giroi[0]; $giroi_y=$array_giroi[1];
	$array_diai = split(",",$diai); $diai_x=$array_diai[0]; $diai_y=$array_diai[1];
	$array_mesi = split(",",$mesi); $mesi_x=$array_mesi[0]; $mesi_y=$array_mesi[1];
	$array_anoi = split(",",$anoi); $anoi_x=$array_anoi[0]; $anoi_y=$array_anoi[1];
	$array_aruti = split(",",$aruti); $aruti_x=$array_aruti[0]; $aruti_y=$array_aruti[1];
	$array_comunai = split(",",$comunai); $comunai_x=$array_comunai[0]; $comunai_y=$array_comunai[1];
	$array_fonoi = split(",",$fonoi); $fonoi_x=$array_fonoi[0]; $fonoi_y=$array_fonoi[1];
	$array_ciudadi = split(",",$ciudadi); $ciudadi_x=$array_ciudadi[0]; $ciudadi_y=$array_ciudadi[1];
	$array_fpagoi = split(",",$fpagoi); $fpagoi_x=$array_fpagoi[0]; $fpagoi_y=$array_fpagoi[1];
	$array_cantidadi = split(",",$cantidadi); $cantidadi_x=$array_cantidadi[0]; $cantidadi_y=$array_cantidadi[1];
	$array_codigoi = split(",",$codigoi); $codigoi_x=$array_codigoi[0]; $codigoi_y=$array_codigoi[1];
	$array_descripcioni = split(",",$descripcioni); $descripcioni_x=$array_descripcioni[0]; $descripcioni_y=$array_descripcioni[1];
	$array_precioi = split(",",$precioi); $precioi_x=$array_precioi[0]; $precioi_y=$array_precioi[1];
	$array_dctoi = split(",",$dctoi); $dctoi_x=$array_dctoi[0]; $dctoi_y=$array_dctoi[1];
	$array_totali = split(",",$totali); $totali_x=$array_totali[0]; $totali_y=$array_totali[1];
	$array_montodctotali = split(",",$montodctotali); $montodctotali_x=$array_montodctotali[0]; $montodctotali_y=$array_montodctotali[1];
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$ancho_pag, ";
	$query.= " y=$alto_pag ";
	$query.= " WHERE doc='$documento' AND campo='tamano_pagina'";
	
	$rs_query=mysql_query($query);	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$montodctotalb', ";
	$query.= " x=$montodctotali_x, ";
	$query.= " y=$montodctotali_y ";
	$query.= " WHERE doc='$documento' AND campo='montodctotali'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$totalsinivab', ";
	$query.= " x=$totalsinivai_x, ";
	$query.= " y=$totalsinivai_y ";
	$query.= " WHERE doc='$documento' AND campo='totalsinivai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$descuentototalb', ";
	$query.= " x=$descuentototali_x, ";
	$query.= " y=$descuentototali_y ";
	$query.= " WHERE doc='$documento' AND campo='descuentototali'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$valornetob', ";
	$query.= " x=$valornetoi_x, ";
	$query.= " y=$valornetoi_y ";
	$query.= " WHERE doc='$documento' AND campo='valornetoi'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$dirempresab', ";
	$query.= " x=$dirempresai_x, ";
	$query.= " y=$dirempresai_y ";
	$query.= " WHERE doc='$documento' AND campo='dirempresai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$diarecepcionb', ";
	$query.= " x=$diarecepcioni_x, ";
	$query.= " y=$diarecepcioni_y ";
	$query.= " WHERE doc='$documento' AND campo='diarecepcioni'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$mesrecepcionb', ";
	$query.= " x=$mesrecepcioni_x, ";
	$query.= " y=$mesrecepcioni_y ";
	$query.= " WHERE doc='$documento' AND campo='mesrecepcioni'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$anorecepcionb', ";
	$query.= " x=$anorecepcioni_x, ";
	$query.= " y=$anorecepcioni_y ";
	$query.= " WHERE doc='$documento' AND campo='anorecepcioni'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$etiquetaivab', ";
	$query.= " x=$etiquetaivai_x, ";
	$query.= " y=$etiquetaivai_y ";
	$query.= " WHERE doc='$documento' AND campo='etiquetaivai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$valorivab', ";
	$query.= " x=$valorivai_x, ";
	$query.= " y=$valorivai_y ";
	$query.= " WHERE doc='$documento' AND campo='valorivai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$imponibleb', ";
	$query.= " x=$imponiblei_x, ";
	$query.= " y=$imponiblei_y ";
	$query.= " WHERE doc='$documento' AND campo='imponiblei'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$totalfacturab', ";
	$query.= " x=$totalfacturai_x, ";
	$query.= " y=$totalfacturai_y ";
	$query.= " WHERE doc='$documento' AND campo='totalfacturai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$mpalabras1b', ";
	$query.= " x=$mpalabras1i_x, ";
	$query.= " y=$mpalabras1i_y ";
	$query.= " WHERE doc='$documento' AND campo='mpalabras1i'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$mpalabras2b', ";
	$query.= " x=$mpalabras2i_x, ";
	$query.= " y=$mpalabras2i_y ";
	$query.= " WHERE doc='$documento' AND campo='mpalabras2i'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$fpagob', ";
	$query.= " x=$fpagoi_x, ";
	$query.= " y=$fpagoi_y ";
	$query.= " WHERE doc='$documento' AND campo='fpagoi'";
	$rs_query=mysql_query($query);		
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$ciudadb', ";
	$query.= " x=$ciudadi_x, ";
	$query.= " y=$ciudadi_y ";
	$query.= " WHERE doc='$documento' AND campo='ciudadi'";
	$rs_query=mysql_query($query);		
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$facturab', ";
	$query.= " x=$facturai_x, ";
	$query.= " y=$facturai_y ";
	$query.= " WHERE doc='$documento' AND campo='facturai'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$sresb', ";
	$query.= " x=$sresi_x, ";
	$query.= " y=$sresi_y ";
	$query.= " WHERE doc='$documento' AND campo='sresi'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$direccionb', ";
	$query.= " x=$direccioni_x, ";
	$query.= " y=$direccioni_y ";
	$query.= " WHERE doc='$documento' AND campo='direccioni'";
	$rs_query=mysql_query($query);		
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$girob', ";
	$query.= " x=$giroi_x, ";
	$query.= " y=$giroi_y ";
	$query.= " WHERE doc='$documento' AND campo='giroi'";
	$rs_query=mysql_query($query);		
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$diab', ";
	$query.= " x=$diai_x, ";
	$query.= " y=$diai_y ";
	$query.= " WHERE doc='$documento' AND campo='diai'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$mesb', ";
	$query.= " x=$mesi_x, ";
	$query.= " y=$mesi_y ";
	$query.= " WHERE doc='$documento' AND campo='mesi'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$anob', ";
	$query.= " x=$anoi_x, ";
	$query.= " y=$anoi_y ";
	$query.= " WHERE doc='$documento' AND campo='anoi'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$arutb', ";
	$query.= " x=$aruti_x, ";
	$query.= " y=$aruti_y ";
	$query.= " WHERE doc='$documento' AND campo='aruti'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$comunab', ";
	$query.= " x=$comunai_x, ";
	$query.= " y=$comunai_y ";
	$query.= " WHERE doc='$documento' AND campo='comunai'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$fonob', ";
	$query.= " x=$fonoi_x, ";
	$query.= " y=$fonoi_y ";
	$query.= " WHERE doc='$documento' AND campo='fonoi'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$cantidadb', ";
	$query.= " x=$cantidadi_x, ";
	$query.= " y=$cantidadi_y ";
	$query.= " WHERE doc='$documento' AND campo='cantidadi'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$codigob', ";
	$query.= " x=$codigoi_x, ";
	$query.= " y=$codigoi_y ";
	$query.= " WHERE doc='$documento' AND campo='codigoi'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$descripcionb', ";
	$query.= " x=$descripcioni_x, ";
	$query.= " y=$descripcioni_y ";
	$query.= " WHERE doc='$documento' AND campo='descripcioni'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$preciob', ";
	$query.= " x=$precioi_x, ";
	$query.= " y=$precioi_y ";
	$query.= " WHERE doc='$documento' AND campo='precioi'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$dctob', ";
	$query.= " x=$dctoi_x, ";
	$query.= " y=$dctoi_y ";
	$query.= " WHERE doc='$documento' AND campo='dctoi'";
	$rs_query=mysql_query($query);	
		
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$totalb', ";
	$query.= " x=$totali_x, ";
	$query.= " y=$totali_y ";
	$query.= " WHERE doc='$documento' AND campo='totali'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$dia_finalb', ";
	$query.= " x=$dia_finali_x, ";
	$query.= " y=$dia_finali_y ";
	$query.= " WHERE doc='$documento' AND campo='dia_finali'";
	$rs_query=mysql_query($query);		

	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$mes_finalb', ";
	$query.= " x=$mes_finali_x, ";
	$query.= " y=$mes_finali_y ";
	$query.= " WHERE doc='$documento' AND campo='mes_finali'";
	$rs_query=mysql_query($query);		
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " estado='$ano_finalb', ";
	$query.= " x=$ano_finali_x, ";
	$query.= " y=$ano_finali_y ";
	$query.= " WHERE doc='$documento' AND campo='ano_finali'";
	$rs_query=mysql_query($query);	
	
	?><script>
		//alert ("Hola desde guardar <?php echo $facturai; ?>-(<?php echo $facturai_x; ?>,<?php echo $facturai_y; ?>)...");
		location.href="index.php?documento=<? echo $documento; ?>";
	</script><?

?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
