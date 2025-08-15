<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 
?>

<html>

	<head>
	</head>
	<script language="javascript">

	</script>
	<body>
		<?php
			$flujoa=$_GET["flujoa"];
			copy('Graphviz2263/bin/ejemplo4.png','diagramas/'.$flujoa.'.png');
		?>
		
		<script language="javascript">
			alert("Diagrama asociado correctamente ...");
		</script>
	</body>
</html>



