<?php

	header('Cache-Control: no-cache');
	header('Pragma: no-cache'); 

	include ("../conectar.php");
?>

<html>

	<head>
	</head>
	<script language="javascript">

	</script>
	<body>
		<?php

			$consulta = " TRUNCATE tipo_accion ";
			$res = mysql_query($consulta);		
		
			$busqueda.= "SELECT DISTINCT accion FROM logwf ";
			$rs_tabla = mysql_query($busqueda);

			if (mysql_num_rows($rs_tabla)>0) {	
					
				$codtipor="";
				for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
					$tipoot=mysql_result($rs_tabla,$i,accion);

					$ingresa = "INSERT INTO tipo_accion ( id, accionflujo ) VALUES ( '', '$tipoot' )";
					$res_ingresa = mysql_query($ingresa);		
				} 
				?>
				<script language="javascript">
					location.href="index.php";
				</script>				
				<?php
			}
		?>	
	</body>

</html>



