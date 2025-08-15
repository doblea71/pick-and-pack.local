<?php
	$archivo=$_GET["archivo"];
	$file = '../../manuales/'.$archivo;
	header("Content-Type: application/force-download");
	header("Content-Disposition: attachment; filename=$file");
	header("Content-Transfer-Encoding: binary");
	readfile($file);
?>
<html>
	<head></head>
	<body></body>
</html>			
