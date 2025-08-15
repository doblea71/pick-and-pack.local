<?php
	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>
<html>
	<head>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
	</head>
	<script language="javascript">

	</script>
	<body>
		<script languaje="javascript">
			largo=window.opener.document.formulario_lineas.cajas.length;
			largo=largo*1;
			opcion2=new Option(largo+1,largo+1);
			window.opener.document.formulario_lineas.cajas.options[largo]=opcion2;
			window.opener.document.formulario_lineas.cajas.options[largo].selected = true;
		</script>
	</body>
</html>
