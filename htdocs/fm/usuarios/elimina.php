<?php
	include ("../conectar.php"); 

	$idtabla=$_GET["idtabla"];
	$registro=$_GET["registro"];
	$elimina=$_GET["elimina"];
	
	$query_comprobar="SELECT * FROM jos_users WHERE id=$registro ";
	$rs_comprobar=mysql_query($query_comprobar);
	if (mysql_num_rows($rs_comprobar) > 0 ) {
		$usertype=mysql_result($rs_comprobar,0,"usertype");		
		$name=mysql_result($rs_comprobar,0,"name");		
	}

	if ( isset($elimina) ) { 
		$sql_busqueda = " DELETE FROM jos_users WHERE id=$registro";
		$rs_repetidos=mysql_query($sql_busqueda);

		?><script>
			alert ("El usuario ha sido eliminado correctamente...");
			location.href='../../fm.php?p=<? echo $idtabla;?>'; 
		</script><?			
	}
	
?> 
<html>
	<script language="javascript">

		function inicio( ) {
			if ( confirm( "Va a eliminar al usuario <? echo $name ?>, desea continuar?...") ) {
				tipousuario="<? echo $usertype?>";	
				if ( tipousuario=='Super Administrator' ) {
					alert("No puede eliminar usuarios de este tipo...");
					location.href='../../fm.php?p=<? echo $idtabla;?>'; 
				} else {
					location.href="elimina.php?idtabla=<? echo $idtabla;?>&registro=<? echo $registro;?>&elimina=SI"; 
				}
			} else {
				location.href='../../fm.php?p=<? echo $idtabla;?>'; 
			}
		}		

	</script>
	<head>
	</head>
	<body onLoad="inicio()"></body>
</html>
