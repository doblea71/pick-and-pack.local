<?
	include ("../conectar.php");

	$id=$_POST["id"];
	$grupo=$_POST["listagrupo"];
	$GrupoOpciones1=$_POST["GrupoOpciones1"];
	$promotor=$_POST["listagrupo2"];
	$usuario=$_POST["usuario"];

	// SE PREGUNTA SI ES AGREGAR O ELIMINAR 
	if ( $GrupoOpciones1 == 0 ) {
		// SE VALIDA QUE EL USUARIO NO ESTE PREVIEMENTE EN EL GRUPO
		$busqueda = " SELECT groups_id ";
		$busqueda.= " FROM jos_docman_groups ";
		$busqueda.= " WHERE groups_id=$grupo AND INSTR(jos_docman_groups.groups_members, '$id' )>0";
		$rs_guias=mysql_query($busqueda);
		if (mysql_num_rows($rs_guias) > 0 ) {
			?><script>
				alert ("El usuario ya existe en el grupo ...");
			</script><?				
		} else {
			// SE ACTUALIZAN LOS DATOS
			$busqueda =" UPDATE jos_docman_groups ";
			$busqueda.=" SET groups_members=concat(groups_members,',','$id')";
			$busqueda.=" WHERE groups_id=$grupo ";
			$rs_guias=mysql_query($busqueda);

			if ( $rs_guias ) {
				?><script>
					alert ("Se ha agregado el usuario correctamente al grupo ...");
				</script><?				
			}
		}	
		// SE ASOCIA EL USUARIO JOOMLA CON UN VENDEDOR
		$busqueda =" UPDATE vendedores ";
		$busqueda.=" SET userj='$id'";
		$busqueda.=" WHERE codvendedor=$promotor ";
		$rs_guias=mysql_query($busqueda);

	} else {
		// ELIMINAR USUARIO DE GRUPO 
		$busqueda = " SELECT groups_id, groups_members ";
		$busqueda.= " FROM jos_docman_groups ";
		$busqueda.= " WHERE groups_id=$grupo AND INSTR(jos_docman_groups.groups_members, '$id' )>0";
		$rs_guias=mysql_query($busqueda);
		if (mysql_num_rows($rs_guias) > 0 ) {
			$groups_members=mysql_result($rs_guias,0,"groups_members");
			$arregloids=explode(',', $groups_members);
			
			$groups_members2=""; $c=0;
			for($i=0; $i<strlen($arregloids); $i++) {
				if ($arregloids[$i]<>$id) {
					if ($c>0) { $groups_members2=$groups_members2.","; }
					$groups_members2=$groups_members2.$arregloids[$i];
					$c=$c+1;
				}
			}		
				
			$busqueda =" UPDATE jos_docman_groups ";
			$busqueda.=" SET groups_members='$groups_members2'";
			$busqueda.=" WHERE groups_id=$grupo ";
			$rs_guias=mysql_query($busqueda);	
			if ( $rs_guias ) {
				?><script>
					alert ("Se ha eliminado el usuario correctamente del grupo indicado...");
				</script><?				
			}
	
		} else {
			?><script>
				alert ("No existe el usuario en el grupo indicado ...");
			</script><?			
		}
	}
?>
<html>
	<head>
	</head>
	<body>
	</body>
</html>
