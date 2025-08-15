<?php
	if (file_exists('descargafirefox.php')){
		$archivofire="descargafirefox.php";
	} else {
		$archivofire="../descargafirefox.php";
	}
	?><script>
		var nombreNav = navigator.userAgent.toLowerCase() ;
		pat = /firefox/;
		if( !pat.test(nombreNav) ){
			alert("\n\nPor seguridad el Sistema se utiliza solo con FIREFOX ... \n\nDescarguelo en forma gratuita desde la siguiente pantalla ...\n\n");
			location.href="<? echo $archivofire?>";
		}
	</script><?		
?>

<html>
	<head></head>
	<body></body>
</html>
