<?php
	header('Content-type: text/html; charset=utf-8');
	include ("../conectar.php");
	
	$id_tabla=$_GET["id_tabla"];
	if (!isset($id_tabla)) { 
		exit;
	}
	
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM mantenedor ";
	$busqueda_param.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda_param.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda_param.= " ORDER BY orden ASC ";
	$rs_comprobar=mysql_query($busqueda_param);
	
	//=============================================================
	//     SE CREA LA SENTENCIA DE BUSQUEDA PARA EL SELECT    
	//=============================================================
	$contador=0; $ordenlista=0; $join=""; $nombre_funcion="";
	$order=" ORDER BY ";
	$sql_busqueda = "SELECT ";
	$tabla=mysql_result($rs_comprobar,$contador,"tabla");	
	
	$archivodefuncion=mysql_result($rs_comprobar,$contador,"archivodefuncion");	
	$nombrefuncion=mysql_result($rs_comprobar,$contador,"nombrefuncion");	
	
	$habilita_header=trim(mysql_result($rs_comprobar,$contador,"habilita_header"));	
	
	$descripcion=mysql_result($rs_comprobar,$contador,"descripcion");		
	$borrado_logico=mysql_result($rs_comprobar,$contador,"borrado_logico");		
	while ( $contador < mysql_num_rows($rs_comprobar) ) { 
		$listar=mysql_result($rs_comprobar,$contador,"listar");		
		$editar=mysql_result($rs_comprobar,$contador,"editar");		
		$indice=mysql_result($rs_comprobar,$contador,"indice");		
		$ordenadopor=mysql_result($rs_comprobar,$contador,"ordenadopor");	
		$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
		$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
		$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");	
		$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
		$origen=mysql_result($rs_comprobar,$contador,"origen");	
		$hijo=mysql_result($rs_comprobar,$contador,"hijo");	
		$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");	
		
		if ( $origen<>"FUNCION" ) {
			if ( $origen=="JOIN" ) { 
				$sql_busqueda.= $nombre_tabla.".".$campo_descripcion.", ";
				$join.= " LEFT JOIN ".$nombre_tabla." ON ".$nombre_tabla.".".$campo_id."=".$tabla.".".$nombre_campo;				
			} else {
				$sql_busqueda.= $tabla.".".$nombre_campo.", ";
			}			
		}	
		if ( $hijo<>"" ) { $nombre_campo_hijo=$hijo; $nombre_campo_padre=$nombre_campo; } 
		if ( $indice==1 ) { $nombre_indice=$nombre_campo; } 
		if ( $tipo=="J" ) { $join=" LEFT JOIN ".$nombre_tabla." ON ".$nombre_tabla.".".$campo_id."=".$tabla.".".$nombre_indice; } 
		if ( $tipo=="K" and $listar==1 ) { $haycheck="SI"; } 
		
		if ( $ordenadopor==1 ) { $ordenlista=1; $order.= " ".$tabla.".".$nombre_campo." ASC"; } 
		if ( $ordenadopor==2 ) { $ordenlista=1; $order.= " ".$tabla.".".$nombre_campo." DESC"; } 

		if ( $origen=="FUNCION" ) {
			$nombre_funcion=$nombre_tabla;
		}
		
		$contador++;
	} 
	$sql_busqueda = substr( $sql_busqueda, 0, strlen($sql_busqueda)-2 );
	$sql_busqueda.= " FROM ".$tabla;
	
	if ( $nombre_funcion<>"" ) { require_once $nombre_funcion.'.php'; }
	if ( $join<>"" ) { $sql_busqueda.= $join; }
	
	//=======================================================================
	//     Recepcion de parametros de busqueda y configuracion de WHERE    
	//=======================================================================
	$cadena_busqueda=$_GET["cadena_busqueda"];
	
	$where=" WHERE 1=1"; 
	if (!isset($cadena_busqueda)) { $cadena_busqueda=""; } 
	else { $cadena_busqueda=str_replace("",",",$cadena_busqueda); }
	if ($cadena_busqueda<>"" or $puntero_entrada<>"" ) {
		$array_cadena_busqueda=split("~",$cadena_busqueda);
		
		$cont_para=1; $contador=0; 
		while ( $contador < mysql_num_rows($rs_comprobar) ) { 
			$busqueda=mysql_result($rs_comprobar,$contador,"busqueda");		
			$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
			$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
			$origen=mysql_result($rs_comprobar,$contador,"origen");	
			$borrado_logico=mysql_result($rs_comprobar,$contador,"borrado_logico");	
			$nombre_tabla=mysql_result($rs_comprobar,$contador,"nombre_tabla");	
			$campo_id=mysql_result($rs_comprobar,$contador,"campo_id");	
			$indice=mysql_result($rs_comprobar,$contador,"indice");		
			$campo_descripcion=mysql_result($rs_comprobar,$contador,"campo_descripcion");		
			$puntero=mysql_result($rs_comprobar,$contador,"puntero");		
			
			if ( $indice==1 ) { $nombre_indice=$nombre_campo; } 
			if ( $puntero==1 and $puntero_entrada<>"" ) { 
				if ( $tipo=="A" or $tipo=="T" or $tipo=="D" ) {
					$where.=" AND ".$tabla.".".$nombre_campo."='".$puntero_entrada."'"; 
				} 
				if ( $tipo=="N" or $tipo=="B" ) {
					$where.=" AND ".$tabla.".".$nombre_campo."=".$puntero_entrada; 
				} 
			} 
			if ( $busqueda==1 ) {
				if ( trim($array_cadena_busqueda[$cont_para])<>"" and trim($array_cadena_busqueda[$cont_para])<>'0' ) {
					if ( $tipo=="A" or $tipo=="T" or $tipo=="K" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND upper(".$nombre_tabla.".".$campo_descripcion.") like '%".strtoupper($array_cadena_busqueda[$cont_para])."%'"; 
						} else {
							$where.=" AND upper(".$tabla.".".$nombre_campo.") like '%".strtoupper($array_cadena_busqueda[$cont_para])."%'"; 
						}						
					} 					
					if ( $tipo=="D" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND ".$nombre_tabla.".".$campo_descripcion."='$array_cadena_busqueda[$cont_para]'"; 
						} else {
							$where.=" AND ".$tabla.".".$nombre_campo."='$array_cadena_busqueda[$cont_para]'"; 
						}
					} 
					if ( $tipo=="N" or $tipo=="B" ) {
						if ( $origen=="JOIN" ) { // PARA EL JOIN
							$where.=" AND ".$nombre_tabla.".".$campo_descripcion."=".$array_cadena_busqueda[$cont_para]; 
						} else {
							$where.=" AND ".$tabla.".".$nombre_campo."=".$array_cadena_busqueda[$cont_para]; 
						}
					} 
					if ( $tipo=="J" ) {
						$where.=" AND ".$nombre_tabla.".".$campo_descripcion."=".$array_cadena_busqueda[$cont_para]; 
					} 
				}
				$cont_para++;
			}
			$contador++;
		} 		
	}

	// Funcion que realiza un filtro al Query principal
	// Se pued eincluir un query para filtrar registros en la tabla que no se requieren
	if ( $archivodefuncion<>"" ) { 
		require_once $archivodefuncion.'.php'; 
		$filtro_where = $nombrefuncion($uj, $id_tabla, $local_user, $tabla);
		$where.=$filtro_where;
	}
	
	if ( $borrado_logico==2 ) { $where.=" AND ".$tabla . ".borrado=0 "; }
	if ( $ordenlista==1 ) { $where.=$order; }
	
	$sql_busqueda.=$where;
	
	// echo $sql_busqueda;
	
	$rs_datos=mysql_query($sql_busqueda);
	
	$hoy=date("Y_m_d");
	
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=".$tabla."_".$hoy.".xls");
	header("Pragma: no-cache");
	header("Expires: 0");	

?>
<html>
	<head>
		<title>Exportar a Excel</title>
		<meta charset=utf-8">		
	    <style type="text/css">
        </style>
	</head>

	<body>	
		<table class="fuente8" cellspacing=0 cellpadding=3 border=1 ID="Table1">						
			<tr>
				<? $contador=0; 
				while ( $contador < mysql_num_rows($rs_comprobar) ) { 
					$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo"); 
					$tipo=mysql_result($rs_comprobar,$contador,"tipo");	
					if ( $tipo<>"J" ) { ?>
						<td bgcolor="#FFCC6F" font color="#000000" ><? echo $nombre_campo;?></td>							
					<? }
					$contador++;
				} ?>		
			</tr>
			
			<? $contador_fila=0; 
			while ( $contador_fila < mysql_num_rows($rs_datos) ) { 
			
				?> <tr> <?
				$contador_columna=0; 
				while ( $contador_columna < mysql_num_rows($rs_comprobar) ) { 
					$nombre_campo=mysql_result($rs_comprobar,$contador_columna,"nombre_campo");	
					$tipo=mysql_result($rs_comprobar,$contador_columna,"tipo");	
					$origen=mysql_result($rs_comprobar,$contador_columna,"origen");	
					$nombre_tabla=mysql_result($rs_comprobar,$contador_columna,"nombre_tabla");	
					$campo_descripcion=mysql_result($rs_comprobar,$contador_columna,"campo_descripcion");		
					$campo_id=mysql_result($rs_comprobar,$contador_columna,"campo_id");
					
					if ( $tipo<>"J" ) { 
						if ( $origen=="JOIN" ) {
							$nombre_campo=$nombre_tabla.".".$campo_descripcion;
						} else {
							$nombre_campo=$tabla.".".$nombre_campo;
						}
						
						if ( $origen=="FUNCION" ) { 
							$valor = $campo_descripcion("$campo_id");
						} else {		
							$valor=mysql_result($rs_datos,$contador_fila,$nombre_campo); 
						} ?>
						
						<td><? echo $valor;?></td>							
					<? } 
					$contador_columna++;
				}
				?> </tr> <?
				
				$contador_fila++;
			} ?>				
			
		</table>					
	</body>
</html>
