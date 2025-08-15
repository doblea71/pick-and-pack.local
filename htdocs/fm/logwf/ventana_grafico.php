<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conectar.php");
include ("../funciones/fechas.php");	

// connect to database
mysql_connect($Servidor, $Usuario, $Password)
or die ('Unable to connect to server.');
 
mysql_select_db($BaseDeDatos)
or die ('Unable to select database.');
 
$filtrosql=$_GET["filtrosql"];

?>

<html>
	<head>
		<title>Grafico</title>
		<link href="../estilos/estiloslog.css" type="text/css" rel="stylesheet">

	<script language="javascript">
		ventanaX = 700;
		ventanaY = 800; 
		self.resizeTo(ventanaX,ventanaY);
	
	var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}

	</script>
</head>

<body Scroll="NO">
	<div id="tituloFormGrafico" class="header" align="center" >REINTENTOS EN EL PERIODO</div>
		
	<script language="javascript" type="text/javascript" src="../../ampie/swfobject.js"></script>

	<div id="flashcontent1" align="center">
		<strong>You need to upgrade your Flash Player</strong>
	</div>
		
	<script type="text/javascript">
		var so = new SWFObject("../../ampie/ampie.swf", "ampie", "750", "700", "8", "#FFFFFF");
		so.addVariable("path", "../../ampie/");
		so.addVariable("settings_file", encodeURIComponent("../../graficos/cartera.xml"));
		so.addVariable("data_file", encodeURIComponent("cartera.cvs"));
		so.write("flashcontent1");
	</script>
		
 </body>

</html>
