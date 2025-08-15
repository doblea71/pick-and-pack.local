<?
	header('Content-type: text/html; charset=utf-8');

	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php"); 
	
	$hoy=date("Y-m-d H:i:s");

	$id=$_POST["id"];
	if (!isset($id)) { $id=$_GET["id"]; }

	$id_tabla=$_POST["id_tabla"];
	if (!isset($id_tabla)) { $id_tabla=$_GET["id_tabla"]; }
	
	$accion=$_POST["accion"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }

	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($cadena_busqueda)) { $cadena_busqueda=$_GET["cadena_busqueda"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }
	
	$busqueda = " SELECT * ";
	$busqueda.= " FROM mantenedor ";
	$busqueda.= " LEFT JOIN man_campos ON mantenedor.id=man_campos.id_tabla";
	$busqueda.= " WHERE mantenedor.id=$id_tabla ";
	$busqueda.= " ORDER BY orden ASC ";
	$rs_comprobar=mysql_query($busqueda);
	
	if ($accion=="modificar") {
		//=============================================================
		//           SE CREA LA SENTENCIA PARA EL UPDATE    
		//=============================================================
		$contador=0;  $error_vacio=false; $cadena_devuelta="~"; $error_repetido=false; $busca_repetidos=0;
		$tabla=mysql_result($rs_comprobar,0,"tabla");
		$sql_busqueda = "UPDATE ".$tabla." SET";
		$sql_repetidos = " SELECT * FROM ".$tabla. " WHERE ";
		while ( $contador < mysql_num_rows($rs_comprobar) ) { 
			
			$editar=mysql_result($rs_comprobar,$contador,"editar");		
			$indice=mysql_result($rs_comprobar,$contador,"indice");		
			$obligatorio=mysql_result($rs_comprobar,$contador,"obligatorio");		
			$repetido_modificar=mysql_result($rs_comprobar,$contador,"repetido_modificar");		
			$origen=mysql_result($rs_comprobar,$contador,"origen");		
			$borrado_logico=mysql_result($rs_comprobar,$contador,"borrado_logico");		
			if ( $editar==1 and $indice==0 ) {
				$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
				$datocampo = $_POST["$nombre_campo"];
				$datocampo = valida_caracteres($datocampo);
				$sql_busqueda.= " ".$nombre_campo."='".$datocampo."', ";
				$cadena_devuelta.= $datocampo."~";
				
				if ( $obligatorio==1 ) { 
					if ( $origen=='TABLA') {
						if ( trim($datocampo)=='0' ) {
							$error_vacio=true;
						}					
					} else {
						if ( trim($datocampo)=="" ) {
							$error_vacio=true;
						}
					}
				}					
			}
			if ( $indice==1 ) {	
				$nombreindice=mysql_result($rs_comprobar,$contador,"nombre_campo"); 
			}			
			
			//=====================================================================
			// SE CREA EL SQL PARA VALIDAR QUE NO ESTE REPETIDO EL CAMPO MODIFICADO
			//=====================================================================
			if ( $repetido_modificar==1 ) {	
			
				if ( $busca_repetidos==1 ) { $sql_repetidos.= " AND "; }
				
				$sql_repetidos.= " ".$nombre_campo."=";
				
				$datocampo_rep = $_POST["$nombre_campo"];
				$datocampo_rep = valida_caracteres($datocampo_rep);
				if ( $tipo<>'N') {
					$sql_valor_repetido = "'".$datocampo_rep."'";
				} else {
					$sql_valor_repetido = $datocampo_rep;
				}			
				$sql_repetidos.= $sql_valor_repetido;
				$busca_repetidos=1;
			}
			
			$contador++;
		} 
		$sql_busqueda = substr( $sql_busqueda, 0, strlen($sql_busqueda)-2 );
		$sql_busqueda.= " WHERE ".$nombreindice."='".$id."'";
		
		?><script>
			//alert ("<? echo $sql_busqueda?>");
		</script><?				
		
		if ( $busca_repetidos==1 ) {
			$sql_repetidos.= " AND ".$nombreindice."<>'".$id."'";
			if ( $borrado_logico==2 ) { $sql_repetidos.= " AND borrado=0 "; }
			$rs_repetidos=mysql_query($sql_repetidos);
			if ( 0 < mysql_num_rows($rs_repetidos) ) { 
				$error_repetido=true;
			}
		}		
		
		?><script>
			//alert ("<? echo $sql_repetidos?>");
		</script><?	
		
		if ( $error_vacio===false ) {
			if ( $error_repetido===false ) {
				$rs_graba=mysql_query($sql_busqueda);
				if ($rs_graba) {
					?><script>
						alert ("El registro fue actualizado correctamente...");
						location.href="../../fm.php?p=<? echo $id_tabla?>&cadena_busqueda=<? echo $cadena_busqueda?>";
					</script><?				
				} else {
					?><script>
						alert ("NO se pudo actualizar el registro...");
						location.href="../../fm.php?p=<? echo $id_tabla?>&cadena_busqueda=<? echo $cadena_busqueda?>";
					</script><?				
				}		
			} else {
				?><script>
					alert ("El dato ingresado ya existe en la tabla, modifiquelo...");
					location.href="editar.php?cadena_busqueda=<? echo $cadena_busqueda?>&cadena_devuelta=<? echo $cadena_devuelta?>&id=<? echo $id?>&id_tabla=<? echo $id_tabla?>&accion=modificar";
				</script><?	
			}
		} else {
			?><script>
				alert ("Ingrese los campos obligatorios...");
				location.href="editar.php?cadena_busqueda=<? echo $cadena_busqueda?>&cadena_devuelta=<? echo $cadena_devuelta?>&id=<? echo $id?>&id_tabla=<? echo $id_tabla?>&accion=modificar";
			</script><?	
		}	
	}

	if ($accion=="nuevo") {
		//=============================================================
		//           SE CREA LA SENTENCIA PARA EL INSERT    
		//=============================================================
		$contador=0; $cadena_devuelta="~"; $error_vacio=false; $error_repetido=false; $busca_repetidos=0;
		$tabla=mysql_result($rs_comprobar,0,"tabla");
		$sql_repetidos = " SELECT * FROM ".$tabla. " WHERE ";
		$sql_busqueda = " INSERT INTO ".$tabla. " (";
		$sql_valores = " VALUES (";
		while ( $contador < mysql_num_rows($rs_comprobar) ) { 
			$editar=mysql_result($rs_comprobar,$contador,"editar");		
			$indice=mysql_result($rs_comprobar,$contador,"indice");		
			$tipo=mysql_result($rs_comprobar,$contador,"tipo");		
			$origen=mysql_result($rs_comprobar,$contador,"origen");		
			$obligatorio=mysql_result($rs_comprobar,$contador,"obligatorio");		
			$repetido=mysql_result($rs_comprobar,$contador,"repetido");		
			$nombre_campo=mysql_result($rs_comprobar,$contador,"nombre_campo");	
			$borrado_logico=mysql_result($rs_comprobar,$contador,"borrado_logico");	
			
			if ( $editar==1 and $indice==0 ) {
				$datocampo = $_POST["$nombre_campo"];
				$datocampo = valida_caracteres($datocampo);
				$cadena_devuelta.= $datocampo."~";
				$sql_busqueda.= " ".$nombre_campo.", ";
				if ( $tipo<>'N') {
					$sql_valores.= " '".$datocampo."', ";
				} else {
					$sql_valores.= $datocampo.", ";
				}
				if ( $obligatorio==1 ) { 
					if ( $origen=='TABLA') {
						if ( trim($datocampo)=='0' ) {
							$error_vacio=true;
						}					
					} else {
						if ( trim($datocampo)=="" ) {
							$error_vacio=true;
						}
					}
				}					
			}
			if ( $editar==1 and $indice==1 ) {	
				$sql_busqueda.= " ".$nombre_campo.", "; 
				$sql_valores.= " '', ";
			}			
			
			//=====================================================================
			// SE CREA EL SQL PARA VALIDAR QUE NO ESTE REPETIDO EL NUEVO REGISTRO
			//=====================================================================
			if ( $repetido==1 ) {	
			
				if ( $busca_repetidos==1 ) { $sql_repetidos.= " AND "; }
				
				$sql_repetidos.= " ".$nombre_campo."=";
				
				$datocampo_rep = $_POST["$nombre_campo"];
				$datocampo_rep = valida_caracteres($datocampo_rep);
				if ( $tipo<>'N') {
					$sql_valor_repetido = "'".$datocampo_rep."'";
				} else {
					$sql_valor_repetido = $datocampo_rep;
				}			
				$sql_repetidos.= $sql_valor_repetido;
				$busca_repetidos=1;
			}
			
			$contador++;
		} 
		$sql_busqueda = substr( $sql_busqueda, 0, strlen($sql_busqueda)-2 );
		$sql_busqueda.= " )";
		$sql_valores = substr( $sql_valores, 0, strlen($sql_valores)-2 );
		$sql_valores.= " )";
		$sql_busqueda.= $sql_valores;
		
		if ( $busca_repetidos==1 ) {
			if ( $borrado_logico==2 ) { $sql_repetidos.= " AND borrado=0 "; }

			?><script>
				//alert ("<? echo $sql_repetidos?>");
			</script><?	

			$rs_repetidos=mysql_query($sql_repetidos);
			if ( 0 < mysql_num_rows($rs_repetidos) ) { 
				$error_repetido=true;
			}
		}
		
		if ( $error_vacio===false ) {
			if ( $error_repetido===false ) {
				$rs_graba=mysql_query($sql_busqueda);
				if ($rs_graba) {
					?><script>
						alert ("El registro fue ingresado correctamente...");
						location.href="../../fm.php?p=<? echo $id_tabla?>&cadena_busqueda=<? echo $cadena_busqueda?>";
					</script><?				
				} else {
					?><script>
						alert ("NO se pudo ingresar el registro...");
						location.href="../../fm.php?p=<? echo $id_tabla?>&cadena_busqueda=<? echo $cadena_busqueda?>";
					</script><?				
				}		
			} else {
				?><script>
					alert ("No puede ingresar este registro puesto que ya existe en la tabla ...");
					location.href="editar.php?cadena_busqueda=<? echo $cadena_busqueda?>&cadena_devuelta=<? echo $cadena_devuelta?>&id=<? echo $id?>&id_tabla=<? echo $id_tabla?>&accion=nuevo";
				</script><?	
			}
		} else {
			?><script>
				alert ("Ingrese los campos obligatorios...");
				location.href="editar.php?cadena_busqueda=<? echo $cadena_busqueda?>&cadena_devuelta=<? echo $cadena_devuelta?>&id=<? echo $id?>&id_tabla=<? echo $id_tabla?>&accion=nuevo";
			</script><?	
		}	
	}

	if ($accion=="baja") {
		//-------------------------------
		// BORRA EL REGISTRO ID
		//-------------------------------
		$contador=0;
		$tabla=mysql_result($rs_comprobar,0,"tabla");
		$borrado_logico=mysql_result($rs_comprobar,0,"borrado_logico");
		
		if ( $borrado_logico==1 ) {
			$sql_busqueda = "DELETE FROM ".$tabla;
			while ( $contador < mysql_num_rows($rs_comprobar) ) { 
				$indice=mysql_result($rs_comprobar,$contador,"indice");		
				if ( $indice==1 ) {	
					$nombreindice=mysql_result($rs_comprobar,$contador,"nombre_campo"); 
				}			
				$contador++;
			} 
			$sql_busqueda.= " WHERE ".$nombreindice."='".$id."'";
		} else {
			$sql_busqueda = "UPDATE ".$tabla." SET borrado=1 ";
			while ( $contador < mysql_num_rows($rs_comprobar) ) { 
				$indice=mysql_result($rs_comprobar,$contador,"indice");		
				if ( $indice==1 ) {	
					$nombreindice=mysql_result($rs_comprobar,$contador,"nombre_campo"); 
				}			
				$contador++;
			} 
			$sql_busqueda.= " WHERE ".$nombreindice."='".$id."'";
		}
			
		$rs_graba=mysql_query($sql_busqueda);
	
		if ($rs_graba) {
			?><script>
				alert ("El registro fue eliminado correctamente...");
				location.href="../../fm.php?p=<? echo $id_tabla?>&cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?				
		} else {
			?><script>
				alert ("NO se pudo eliminar el registro...");
				location.href="../../fm.php?p=<? echo $id_tabla?>&cadena_busqueda=<? echo $cadena_busqueda?>";
			</script><?				
		}
	}
?>

<html>
	<head>
		<meta charset=utf-8">		
	</head>
	<body>
	</body>
</html>
