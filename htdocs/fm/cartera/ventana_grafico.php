<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conectar.php");

// connect to database
mysql_connect($Servidor, $Usuario, $Password)
or die ('Unable to connect to server.');
 
mysql_select_db($BaseDeDatos)
or die ('Unable to select database.');
 
// select last 20 entries
$query = "SELECT codvendedor, count(codvendedor) as contador FROM clientes WHERE borrado=0 GROUP by codvendedor order by contador DESC ";
$res = mysql_query($query);
 
// put all the data inside an array
$arr = array();
while($obj = mysql_fetch_object($res)){
  $arr[] = $obj;
}

// echo series
$doc ="";
for ($i = sizeof($arr)-1; $i >= 0; $i--) {

  $codvendedor=$arr[$i]->codvendedor;
  $query = "SELECT nombre FROM vendedores WHERE codvendedor='$codvendedor'";
  $res = mysql_query($query);
  $nomvendedor = mysql_result($res,0,"nombre");
  $contador = $arr[$i]->contador;
  $doc.="".$nomvendedor.";".$contador."\r\n";
}

$file=$dir."cartera.cvs";
$archivo=fopen($file,"w");
fwrite($archivo,utf8_encode($doc));
fclose($archivo);

?>

<html>
	<head>
		<title>Grafico</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">

	<script language="javascript">
		ventanaX = 600;
		ventanaY = 550; 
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
	<div id="tituloFormGrafico" class="header" align="center" >Clientes por Vendedor</div>
		
	<script language="javascript" type="text/javascript" src="../../ampie/swfobject.js"></script>

	<div id="flashcontent1" align="center">
		<strong>You need to upgrade your Flash Player</strong>
	</div>
		
	<script type="text/javascript">
		var so = new SWFObject("../../ampie/ampie.swf", "ampie", "520", "400", "8", "#FFFFFF");
		so.addVariable("path", "../../ampie/");
		so.addVariable("settings_file", encodeURIComponent("../../graficos/cartera.xml"));
		so.addVariable("data_file", encodeURIComponent("cartera.cvs"));
		so.write("flashcontent1");
	</script>
		
    <div id="formulariografico" align="center">
		<form id="formulario" name="formulario" method="post" action="index.php" target="frame_datos">
	    <div align="center">
			<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor">
		</div>
		</form>
    </div>
    
</body>

</html>
