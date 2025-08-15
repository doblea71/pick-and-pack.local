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

			$consulta = " TRUNCATE depen_flujo";
			$res = mysql_query($consulta);		
		
			$busqueda.= "SELECT ot, ticket, tipo, fecha, hora FROM logwf order by ot, ticket, fecha, hora ";
			$rs_tabla = mysql_query($busqueda);

			if (mysql_num_rows($rs_tabla)>0) {	

				$temot=0;
				$temticket=0;
				$temtipo="";
			
				for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
				
					$numot=mysql_result($rs_tabla,$i,ot);
					$numticket=mysql_result($rs_tabla,$i,ticket);
					$tipoflu=mysql_result($rs_tabla,$i,tipo);

					if ( $numticket!=$temticket ) {
						$temticket=$numticket;
						$temtipo=$tipoflu;

						$ingresa = "SELECT codflu from depen_flujo where codflu='$tipoflu'";
						$res_ingresa = mysql_query($ingresa);	
						if (mysql_num_rows($res_ingresa)==0) {
							$ingresa = "INSERT INTO depen_flujo ( id, codflu, flujdep1, flujdep2, flujdep3, flujdep4 ) VALUES ( '', '$tipoflu', 'a', 'b', 'c', 'd' )";
							$res_ingresa = mysql_query($ingresa);	
						}			
					} else {
						$ingresa = "SELECT codflu from depen_flujo where codflu='$temtipo'";
						$res_ingresa = mysql_query($ingresa);	
						if (mysql_num_rows($res_ingresa)>0) {
							$sel_act="UPDATE depen_flujo SET flujdep1='$tipoflu' WHERE codflu='$temtipo'";
							$rs_act=mysql_query($sel_act);
						}			
					}
				} 
			}
		?>
		<script language="javascript">
			alert("Ok .......");
		</script>				
	</body>
</html>



