<?php
	function param( $nombre_paramero, $campo )
	{	
	
		header('Content-type: text/html; charset=utf-8');
		include (dirname($_SERVER['DOCUMENT_ROOT'])."/fmas/conectar_ir.php");
	
		$conn_localparam = new mysqli($Servidor_f, $Usuario_f, $Password_f, $BaseDeDatos_f);

		$query_param =" SELECT * FROM parametros_fm WHERE nombre='$nombre_paramero' ";
		$rs_query_pa = $conn_localparam->query($query_param);
		
		if ( $datospar = $rs_query_pa->fetch_assoc() ) {
			$valor_parametro=$datospar[$campo];
		} else {
			$valor_parametro = 'NO EXISTE PARAMETRO :'.$nombre_paramero;
		} 

		$conn_localparam->close();
		return $valor_parametro;	
		
	}
	
?>
