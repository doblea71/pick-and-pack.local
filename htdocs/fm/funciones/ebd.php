<?php
	header('Content-Type: text/html; charset=UTF-8');

	include ("../conectar.php");
	$doc="";
	$sufijo='jos_';
	
	//MOSTRAMOS TODAS LAS TABLAS
	$Sql ="SHOW TABLES";
	$result = mysql_query( $Sql ) or die("No se puede ejecutar la consulta: ".mysql_error());
	while($Rs = mysql_fetch_array($result)) {

		// PARA CADA TABLA DESCRIBIMOS LOS CAMPOS
		$Sql2 ="DESCRIBE ".$Rs[0];
		$result2 = mysql_query( $Sql2 ) or die("No se puede ejecutar la consulta: ".mysql_error());
		
		if ( substr($Rs[0],0,4)<>$sufijo ) {
		
			$doc.= "CREATE TABLE IF NOT EXISTS `".$Rs[0]."` (\r\n";
			
			//MOSTRAMOS LA INFORMACION DE LOS CAMPOS
			$guardo=''; $primari='';
			while($Rs2 = mysql_fetch_array($result2)) {

				if ( $Rs2['Null']=='NO' ) { $nulo='NOT NULL'; } else { $nulo='Default NULL'; }
				if ( $Rs2['Key']=='PRI' ) { $primari=$Rs2['Field']; }
				if ( $Rs2['Default']<>'' ) { $defoult="default '".$Rs2['Default']."'"; } else { $defoult=''; }
				if ( $Rs2['Extra']<>'' ) { $Extra=$Rs2['Extra']; } else { $Extra=''; }
				
				$doc.="     `".$Rs2['Field']."` ";
				$doc.="".$Rs2['Type']." ";
				$doc.="".$nulo." ";
				$doc.="".$defoult." ";
				$doc.="".$Extra.", ";
				$doc.=""."\r\n";
				
				if ( $Extra=='auto_increment' ) { $guardo='AUTO_INCREMENT=1'; }
				
			}
			if ( $primari<>'' ) {
				$doc.= "PRIMARY KEY ( `".$primari."` )\r\n";
			}
			$doc.= ") ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='Tabla ".$Rs[0]." FactureMas' ".$guardo.";"."\r\n";
			$doc.=""."\r\n";
		
		}
	}
	
	$file="ebd.txt";
	$archivo=fopen( $file, "w" );
	fwrite($archivo,utf8_encode($doc));
	fclose($archivo);

?>

 