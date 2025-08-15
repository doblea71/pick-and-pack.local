<?php 
	header('Content-type: text/html; charset=utf-8');
    include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$desde_compras=$_GET["desde_compras"];
	
	$query="SELECT * FROM librodiario WHERE id=$registro ";
	$rs_query=mysql_query($query);

	$tipo=mysql_result($rs_query,0,"tipo");
	
?>
<html>
	<head>
		<title>Principal</title>
		<meta charset=utf-8">				
		<script language="javascript">
				
		function inicio(tipo,registro) {
			if ( tipo=='C' ) { 
				location.href="edita_compras.php?registro=" + registro;
			}			
			if ( tipo=='V' ) { 
				location.href="edita_ventas.php?registro=" + registro;
			}			
		}			
		
		</script>
	</head>
	<body onload=inicio("<? echo $tipo;?>","<? echo $registro;?>") >
	</body>
</html>
