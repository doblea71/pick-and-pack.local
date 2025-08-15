<?
	include ("../conectar.php"); 

	$documento=$_POST["documento"];

	$linea1=$_POST["linea1"];
	$linea2=$_POST["linea2"];
	$linea4=$_POST["linea4"];
	$nfactura=$_POST["nfactura"];
	$dia=$_POST["dia"];
	$mes=$_POST["mes"];
	$ano=$_POST["ano"];
	$camp1=$_POST["camp1"];
	$camp2=$_POST["camp2"];
	$camp3=$_POST["camp3"];
	
	$margeni=$_POST["margeni"];
	$cantidad=$_POST["cantidad"];
	$codigo=$_POST["codigo"];
	$descripcion=$_POST["descripcion"];
	$precio=$_POST["precio"];
	$dcto=$_POST["dcto"];
	$total=$_POST["total"];
	$margend=$_POST["margend"];
	
	$campo1=$_POST["campo1"];
	$campo2=$_POST["campo2"];
	$campo3=$_POST["campo3"];
	$campo4=$_POST["campo4"];
	$campo5=$_POST["campo5"];
	$campo6=$_POST["campo6"];
	$campo7=$_POST["campo7"];
	$campo8=$_POST["campo8"];
	$campo9=$_POST["campo9"];
	$campo10=$_POST["campo10"];
	$campo11=$_POST["campo11"];
	$campo12=$_POST["campo12"];
	
	$margi=$_POST["margi"];
	
	$lineast1=$_POST["lineast1"];
	$dctotot=$_POST["dctotot"];
	$subtt2=$_POST["subtt2"];
	$ivatot=$_POST["ivatot"];
	$tottot=$_POST["tottot"];
	
	$maritot=$_POST["maritot"];
	$margpali=$_POST["margpali"];
	$margpal2i=$_POST["margpal2i"];
	$altopal=$_POST["altopal"];
	$altopal2=$_POST["altopal2"];
	
	$totpal1=$_POST["totpal1"];
	$totpal2=$_POST["totpal2"];
	$totpal3=$_POST["totpal3"];
	$totpal4=$_POST["totpal4"];
	$totpal5=$_POST["totpal5"];
	$totpal6=$_POST["totpal6"];
	$totpal7=$_POST["totpal7"];
	
	$altocabec1=$_POST["altocabec1"];
	$altocabec2=$_POST["altocabec2"];
	$altocabec3=$_POST["altocabec3"];
	$altocabec4=$_POST["altocabec4"];
	
	$maritot=$_POST["maritot"];
	$col2tot=$_POST["col2tot"];
	$col3tot=$_POST["col3tot"];
	$col4tot=$_POST["col4tot"];
	$col5tot=$_POST["col5tot"];
	
	$alto_pag=$_POST["alto_pag"];
	$ancho_pag=$_POST["ancho_pag"];
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$alto_pag ";
	$query.= " WHERE doc='$documento' AND campo='alto_pag'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$ancho_pag ";
	$query.= " WHERE doc='$documento' AND campo='ancho_pag'";
	$rs_query=mysql_query($query);	

	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$maritot ";
	$query.= " WHERE doc='$documento' AND campo='maritot'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$col2tot ";
	$query.= " WHERE doc='$documento' AND campo='col2tot'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$col3tot ";
	$query.= " WHERE doc='$documento' AND campo='col3tot'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$col4tot ";
	$query.= " WHERE doc='$documento' AND campo='col4tot'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$col5tot ";
	$query.= " WHERE doc='$documento' AND campo='col5tot'";
	$rs_query=mysql_query($query);	

	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$altocabec1 ";
	$query.= " WHERE doc='$documento' AND campo='altocabec1'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$altocabec2 ";
	$query.= " WHERE doc='$documento' AND campo='altocabec2'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$altocabec3 ";
	$query.= " WHERE doc='$documento' AND campo='altocabec3'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$altocabec4 ";
	$query.= " WHERE doc='$documento' AND campo='altocabec4'";
	$rs_query=mysql_query($query);	
	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$totpal1 ";
	$query.= " WHERE doc='$documento' AND campo='totpal1'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$totpal2 ";
	$query.= " WHERE doc='$documento' AND campo='totpal2'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$totpal3 ";
	$query.= " WHERE doc='$documento' AND campo='totpal3'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$totpal4 ";
	$query.= " WHERE doc='$documento' AND campo='totpal4'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$totpal5 ";
	$query.= " WHERE doc='$documento' AND campo='totpal5'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$totpal6 ";
	$query.= " WHERE doc='$documento' AND campo='totpal6'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$totpal7 ";
	$query.= " WHERE doc='$documento' AND campo='totpal7'";
	$rs_query=mysql_query($query);	

	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$margpali ";
	$query.= " WHERE doc='$documento' AND campo='margpali'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$margpal2i ";
	$query.= " WHERE doc='$documento' AND campo='margpal2i'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$altopal ";
	$query.= " WHERE doc='$documento' AND campo='altopal'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$altopal2 ";
	$query.= " WHERE doc='$documento' AND campo='altopal2'";
	$rs_query=mysql_query($query);	
	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$maritot ";
	$query.= " WHERE doc='$documento' AND campo='maritot'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$lineast1 ";
	$query.= " WHERE doc='$documento' AND campo='lineast1'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$dctotot ";
	$query.= " WHERE doc='$documento' AND campo='dctotot'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$subtt2 ";
	$query.= " WHERE doc='$documento' AND campo='subtt2'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$ivatot ";
	$query.= " WHERE doc='$documento' AND campo='ivatot'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$tottot ";
	$query.= " WHERE doc='$documento' AND campo='tottot'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo1 ";
	$query.= " WHERE doc='$documento' AND campo='campo1'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo2 ";
	$query.= " WHERE doc='$documento' AND campo='campo2'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo3 ";
	$query.= " WHERE doc='$documento' AND campo='campo3'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo4 ";
	$query.= " WHERE doc='$documento' AND campo='campo4'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo5 ";
	$query.= " WHERE doc='$documento' AND campo='campo5'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo6 ";
	$query.= " WHERE doc='$documento' AND campo='campo6'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo7 ";
	$query.= " WHERE doc='$documento' AND campo='campo7'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo8 ";
	$query.= " WHERE doc='$documento' AND campo='campo8'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo9 ";
	$query.= " WHERE doc='$documento' AND campo='campo9'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo10 ";
	$query.= " WHERE doc='$documento' AND campo='campo10'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo11 ";
	$query.= " WHERE doc='$documento' AND campo='campo11'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$campo12 ";
	$query.= " WHERE doc='$documento' AND campo='campo12'";
	$rs_query=mysql_query($query);	
	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$linea1 ";
	$query.= " WHERE doc='$documento' AND campo='linea1'";
	$rs_query=mysql_query($query);	

	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$linea2 ";
	$query.= " WHERE doc='$documento' AND campo='linea2'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " y=$linea4 ";
	$query.= " WHERE doc='$documento' AND campo='linea4'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$nfactura ";
	$query.= " WHERE doc='$documento' AND campo='nfactura'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$dia ";
	$query.= " WHERE doc='$documento' AND campo='dia'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$mes ";
	$query.= " WHERE doc='$documento' AND campo='mes'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$ano ";
	$query.= " WHERE doc='$documento' AND campo='ano'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$camp1 ";
	$query.= " WHERE doc='$documento' AND campo='camp1'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$camp2 ";
	$query.= " WHERE doc='$documento' AND campo='camp2'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$camp3 ";
	$query.= " WHERE doc='$documento' AND campo='camp3'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$margeni ";
	$query.= " WHERE doc='$documento' AND campo='margeni'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$cantidad ";
	$query.= " WHERE doc='$documento' AND campo='cantidad'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$codigo ";
	$query.= " WHERE doc='$documento' AND campo='codigo'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$descripcion ";
	$query.= " WHERE doc='$documento' AND campo='descripcion'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$precio ";
	$query.= " WHERE doc='$documento' AND campo='precio'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$dcto ";
	$query.= " WHERE doc='$documento' AND campo='dcto'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$total ";
	$query.= " WHERE doc='$documento' AND campo='total'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$margend ";
	$query.= " WHERE doc='$documento' AND campo='margend'";
	$rs_query=mysql_query($query);	
	
	$query = " UPDATE dibuja_factura SET ";
	$query.= " x=$margi ";
	$query.= " WHERE doc='$documento' AND campo='margi'";
	$rs_query=mysql_query($query);	

	?><script>
		location.href="index.php?documento=<? echo $documento; ?>";
	</script><?

?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body></body>
</html>
