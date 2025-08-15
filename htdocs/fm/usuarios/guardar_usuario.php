<?
	include ("../conectar.php"); 
	include ("../funciones/val_caracteres.php"); 

	$accion=$_POST["accion"];
	$cadena_busqueda=$_POST["cadena_busqueda"];
	if (!isset($accion)) { $accion=$_GET["accion"]; }
	if (!isset($cadena_busqueda)) { $cadena_busqueda="~~"; }
	
	$puntero=$_GET["puntero"];	
	if (!isset($puntero)) { $puntero=""; }	

	$nombre=valida_caracteres($_POST["nombre"]);
	$username=valida_caracteres($_POST["username"]);	
	$email=valida_caracteres($_POST["email"]);
	$clave=$_POST["clave"];
	$clave2=$_POST["clave2"];
	$tipousuario=$_POST["tipousuario"];
	$estado=$_POST["estado"];
	$fecharegistro=$_POST["fecharegistro"];
	$grupousuario=$_POST["grupousuario"];
	$tablaid1=$_POST["tablaid1"];
	$idtabla=$_POST["idtabla"];

	$fecha_hoy=date("Y-m-d H:i:s");

	$cadena_devuelta ="~".$nombre."~".$username."~".$email."~".$tipousuario."~".$estado."~".$fecharegistro."~".$grupousuario;
	$cadena_devuelta.="~".$tablaid1."~";

	$password=md5 ($clave);	

	if ($accion=="nuevo") {
		// Validar que no se repita usuario
		$dup_user=0; $dup_nom=0; $dup_mail=0;
		
		$usernamemay=strtoupper($username);
		$query_comprobar="SELECT * FROM jos_users WHERE upper(username)='$usernamemay' ";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			$dup_user=1;
		}

		$nombremay=strtoupper($nombre);
		$query_comprobar="SELECT * FROM jos_users WHERE upper(name)='$nombremay' ";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			$dup_nom=1;
		}
		
		$emailmay=strtoupper($email);
		$query_comprobar="SELECT * FROM jos_users WHERE upper(email)='$emailmay' ";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			$dup_mail=1;
		}
		
		$resultado=$dup_user+$dup_nom+$dup_mail;
		if ( $resultado>0 ) {
			?><script>
				alert ("Este usuario ya existe...");
				location.href="editar_usuario.php?cadena_busqueda=<? echo $cadena_busqueda?>" + "&cadena_devuelta=<? echo $cadena_devuelta?>" + "&accion=nuevo";
			</script><?
		} else {

			$query_use = "SELECT max(id)+1 as proximo from jos_users";
			$rs_fact_use=mysql_query($query_use);
			$nuevo_id=mysql_result($rs_fact_use,0,"proximo");		
			
			//----------------------------------------------------------------------------------------------------------
			// Grabar en JOS_USERS
			//----------------------------------------------------------------------------------------------------------
			$inserta = " INSERT INTO jos_users ( id, name, USERNAME, EMAIL, PASSWORD, USERTYPE, REGISTERDATE, grupo_id, block ) ";
			$inserta.= " VALUES( $nuevo_id, '$nombre', '$username', '$email', '$password', '$tipousuario', '$fecha_hoy', $grupousuario, $estado )";
			$rs_tmp_ins=mysql_query($inserta);		
			
			//----------------------------------------------------------------------------------------------------------
			// Grabar en JOS_CORE_ACL_ARO
			//----------------------------------------------------------------------------------------------------------
			$inserta_aro = " INSERT INTO jos_core_acl_aro (id, SECTION_VALUE,VALUE,ORDER_VALUE,NAME,HIDDEN) ";
			$inserta_aro.= " VALUES ('','users','$nuevo_id',0,'$nombre',0)";
			$rs_aro=mysql_query($inserta_aro);
			$id_aro=mysql_insert_id();		
			
			//----------------------------------------------------------------------------------------------------------
			// Grabar en JOS_CORE_ACL_ARO
			//----------------------------------------------------------------------------------------------------------
			$inserta_group = " INSERT INTO jos_core_acl_groups_aro_map (GROUP_ID,SECTION_VALUE,ARO_ID) ";
			$inserta_group.= " VALUES (18,'$nuevo_id',$id_aro)";
			$rs_group=mysql_query($inserta_group);				
			
			//----------------------------------------------------------------------------------------------------------
			// INSERTA la RELACION USUARIO-LOCAL
			//----------------------------------------------------------------------------------------------------------
			$inserta_group = " INSERT INTO carga_usuario_local ( id, id_usuario, id_local ) ";
			$inserta_group.= " VALUES ('',$nuevo_id,$tablaid1)";
			$rs_group=mysql_query($inserta_group);				

			if ($rs_group) {
				?><script>
					alert ("El nuevo Usuario ha sido ingresado correctamente...");
					location.href='../../fm.php?p=<? echo $idtabla;?>';
				</script><?		
			}
		}
	}

	if ($accion=="modificar") {
		$id=$_POST["id"];
		
		if ( trim($clave)<>"" ) {
			$query = " UPDATE jos_users SET ";
			$query.= " name='$nombre', username='$username', email='$email', USERTYPE='$tipousuario', grupo_id='$grupousuario', ";
			$query.= " password='$password', REGISTERDATE='$fecha_hoy', block=$estado ";
			$query.= " WHERE id=$id";		
		} else {
			$query = " UPDATE jos_users SET ";
			$query.= " name='$nombre', username='$username', email='$email', USERTYPE='$tipousuario', grupo_id='$grupousuario', ";
			$query.= " REGISTERDATE='$fecha_hoy', block=$estado ";
			$query.= " WHERE id=$id";		
		}
		$rs_query=mysql_query($query);
		
		$query_comprobar="SELECT * FROM carga_usuario_local WHERE id_usuario='$id' ";
		$rs_comprobar=mysql_query($query_comprobar);
		if (mysql_num_rows($rs_comprobar) > 0 ) {
			//----------------------------------------------------------------------------------------------------------
			// ACTUALIZA LA RELACION USUARIO-LOCAL SI EXISTE
			//----------------------------------------------------------------------------------------------------------
			$inserta_group = " UPDATE carga_usuario_local SET ";
			$inserta_group.= " id_local=$tablaid1 ";
			$inserta_group.= " WHERE id_usuario=$id";		
			$rs_group=mysql_query($inserta_group);		

		} else {
			//----------------------------------------------------------------------------------------------------------
			// INSERTA la RELACION USUARIO-LOCAL SI NO EXISTE
			//----------------------------------------------------------------------------------------------------------
			$inserta_group = " INSERT INTO carga_usuario_local ( id, id_usuario, id_local ) ";
			$inserta_group.= " VALUES ('',$id,$tablaid1)";
			$rs_group=mysql_query($inserta_group);
		}		
		
		if ($rs_query) { 
			?><script>
				alert ("Los datos del Usuario han sido modificados correctamente...");
				location.href='../../fm.php?p=<? echo $idtabla;?>';
			</script><?		
		 }
	}

	if ($accion=="baja") {
		$id=$_GET["id"];
		$cadena_busqueda=$_GET["cadena_busqueda"];		
		
		//----------------------------------------------------------------------------------------------------------
		// BORRA LA RELACION USUARIO-LOCAL
		//----------------------------------------------------------------------------------------------------------
		$query="DELETE FROM carga_usuario_local WHERE id_usuario=$id ";
		$rs_query=mysql_query($query);		
		
		$query="DELETE FROM jos_users WHERE id=$id ";
		$rs_query=mysql_query($query);
		
		if ($rs_query) {
			?><script>
				alert ("El Usuario han sido eliminado correctamente...");
				location.href='../../fm.php?p=<? echo $idtabla;?>';
			</script><?		
		 }
	}
?>

<html>
	<head>
		<meta http-equiv="content-Type" content="text/html; charset=iso-8859-1" />		
	</head>
	<body>
	</body>
</html>
