<?php 
	include ("../conectar.php"); 

	$parametro=$_GET["parametro"];
	
	if ( $parametro=='MODIFICAR' ) {
		$codsubfam=$_GET["codsubfam"];

		$busqueda = " SELECT n3.cod_familia_n3, n3.codfamilia as cfn3, n3.codsubfamilia as csfn3, n3.nombre, f.nombre as nf, sf.nombre as nsf ";
		$busqueda.= " FROM familia_n3 n3";
		$busqueda.= " LEFT JOIN familias f on f.codfamilia=n3.codfamilia ";
		$busqueda.= " LEFT JOIN subfamilias sf on sf.codsubfamilia=n3.codsubfamilia ";
		$busqueda.= " WHERE n3.borrado=0 and n3.cod_familia_n3=$codsubfam ";			

		$rs_tabla = mysql_query($busqueda);
		if (mysql_num_rows($rs_tabla)>0) {		
			$nombre=mysql_result($rs_tabla,0,"nombre");
			$listafamilias=mysql_result($rs_tabla,0,"cfn3");
			$subfamilia=mysql_result($rs_tabla,0,"csfn3");
		}
	}

?>
<html>
	<head>
		<title>Principal</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		function cancelar() {
			location.href="index.php";
		}
		
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function limpiar() {
			document.getElementById("formulario").reset();
		}
		
		function buscasubfamilia(){
			var listafamilias=document.getElementById("listafamilias").value;
			miPopup = window.open("busca_subfamilia.php?familia="+listafamilias,"frame_datos","width=700,height=80,scrollbars=yes");
		}		
		
		function grabar( codsubfam, parametro ){
			var nombre=document.getElementById("nombre").value;
			var listafamilias=document.getElementById("listafamilias").value;
			var subfamilia=document.getElementById("subfamilia").value;
			
			if ( nombre!='' && listafamilias>0 && subfamilia>0 ) { 
				miPopup = window.open("guardar_subfamilia.php?nombre="+nombre+"&codsubfam="+codsubfam+"&parametro="+parametro+"&listafamilias="+listafamilias+"&subfamilia="+subfamilia,"frame_datos","width=700,height=80,scrollbars=yes");
			} else {
				alert( 'Ingrese nombre, familia y sub-familia ...' );
			}
		}	
			
		</script>
	</head>
	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<? 	if ( $parametro=='MODIFICAR' ) { ?>
					<div id="tituloForm" class="header">MODIFICAR SUB FAMILIA NIVEL 3</div>
				<? 	} else { ?>
					<div id="tituloForm" class="header">INSERTAR NUEVA SUB FAMILIA NIVEL 3</div>
				<? 	} ?>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_subfamilia.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td width="44%" rowspan="6" align="left" valign="top"><ul id="lista-errores2"></ul></td>
					  </tr>
						<tr>
						  <td width="3%">&nbsp;</td>
						  <td width="9%">Nombre</td>
						  <td width="44%"><input name="nombre" type="text" value="<? echo $nombre?>" class="cajaGrande" id="nombre" size="45" maxlength="45" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" ></td>
					  </tr>
					  	<?php
					  	$query_familia="SELECT * FROM familias WHERE borrado=0 ORDER BY nombre ASC";
						$res_familia=mysql_query($query_familia);
						$contador=0;
						?>
						<tr>
						  <td>&nbsp;</td>
						  <td>Familia</td>
						  <td><select id="listafamilias" name="listafamilias" class="comboGrande" onChange="buscasubfamilia()" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						    <option value=0 >Seleccione una familia</option>
						    <?php
								while ($contador < mysql_num_rows($res_familia)) { ?>
						    <option value="<?php echo mysql_result($res_familia,$contador,"codfamilia")?>"  <?php if ( mysql_result($res_familia,$contador,"codfamilia") == $listafamilias) echo selected?>  ><?php echo mysql_result($res_familia,$contador,"nombre")?></option>
						    <? $contador++;
								} ?>
					      </select></td>
					  </tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>Sub-Familia</td>
						  <td><select id="subfamilia" name="subfamilia" class="comboGrande" onFocus="javascript:style.background='#FFD700';" onBlur="javascript:style.background='#FFFFFF';" >
						    <option value="0">Seleccione la Sub-Familia</option>
							<? 	if ( $parametro=='MODIFICAR' ) { 
									$query_familia="SELECT * FROM subfamilias WHERE borrado=0 and codfamilia=$listafamilias ";
									$res_familia=mysql_query($query_familia);
									$contador=0;
									while ($contador < mysql_num_rows($res_familia)) { ?>
										<option value="<?php echo mysql_result($res_familia,$contador,"codsubfamilia")?>"  <?php if ( mysql_result($res_familia,$contador,"codsubfamilia") == $subfamilia) echo selected?>  ><?php echo mysql_result($res_familia,$contador,"nombre")?></option>
										<? $contador++;
									} 
						 	} ?>
					      </select></td>
					  </tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
				      </tr>						
					</table>
			  </div>
				<div id="botonBusqueda">
					<img src="../img/botonaceptar.jpg" width="85" height="22" onClick="grabar('<? echo $codsubfam ?>','<? echo $parametro ?>')" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botonlimpiar.jpg" width="69" height="22" onClick="limpiar()" border="1" onMouseOver="style.cursor=cursor">
					<img src="../img/botoncancelar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
					<input id="accion" name="accion" value="alta" type="hidden">
					<input id="id" name="id" value="" type="hidden">
			  </div>
			  </form>
			 </div>
		  </div>
		  			<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
				<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
			</iframe>
		</div>
		
	</body>
</html>
