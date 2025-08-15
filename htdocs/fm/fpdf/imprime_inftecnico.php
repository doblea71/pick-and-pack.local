<?php
	include ("../conectar.php");  
	include ("../funciones/fechas.php");
	
	$id_orden=$_GET["id_orden"];
	
	//===================================================
	//	        VALIDA QUE EXISTA EL INF TECNICO
	//===================================================
	$valida_inf = " SELECT * FROM st_informe_tecnico WHERE id_or=$id_orden ";
	$rs_inf_t=mysql_query($valida_inf);
	if ( 0==mysql_num_rows($rs_inf_t) ) {
		?><script>
			alert ( "No existe Informe Tecnico para esta OR ..." );
			window.close();
		</script><?
	}	

	define('FPDF_FONTPATH','font/');
	require('mysql_table.php');
	include("comunes.php");	
	
	$hoy=date("d/m/Y");
	
	$pdf=new PDF();
	$pdf->Open();
	$pdf->AddPage( "P", "Letter");
	
	$margen=10;
	$salto=3;
	
	$busqueda_param = " SELECT * ";
	$busqueda_param.= " FROM carga_ordenes ";
	$busqueda_param.= " WHERE id_orden=$id_orden ";
	$rs_comprobar=mysql_query($busqueda_param);
	
	if ( 0<mysql_num_rows($rs_comprobar) ) { 
	
		$id_orden = mysql_result($rs_comprobar,0,"id_orden");	
		$id_local = mysql_result($rs_comprobar,0,"id_local");	
		$id_vendedor = mysql_result($rs_comprobar,0,"id_vendedor");	
		$codigo_articulo = mysql_result($rs_comprobar,0,"codigo_articulo");
		$fecha_ingreso = mysql_result($rs_comprobar,0,"fecha_ingreso");
		$estado_art = mysql_result($rs_comprobar,0,"estado_art");
		$nombre_cliente = mysql_result($rs_comprobar,0,"nombre_cliente");
		$tipo_doc_origen = mysql_result($rs_comprobar,0,"tipo_doc_origen");
		$num_doc_origen = mysql_result($rs_comprobar,0,"num_doc_origen");
		$guia_traslado = mysql_result($rs_comprobar,0,"guia_traslado");

		$codigo=$codigo_articulo;

		if ( $tipo_doc_origen<>2 ) { 
			$num_doc_origen = "";
		}
	
		$busqueda_param = " SELECT descripcion ";
		$busqueda_param.= " FROM articulos ";
		$busqueda_param.= " WHERE referencia='$codigo_articulo' ";
		$rs_comprobar=mysql_query($busqueda_param);
		if ( 0<mysql_num_rows($rs_comprobar) ) { 
			$descr_articulo = mysql_result($rs_comprobar,0,"descripcion");
		} else {
			$descr_articulo = "";
		}

		$busqueda_param = " SELECT nombre_local ";
		$busqueda_param.= " FROM carga_locales ";
		$busqueda_param.= " WHERE id_local=$id_local ";
		$rs_comprobar=mysql_query($busqueda_param);
		if ( 0<mysql_num_rows($rs_comprobar) ) { 
			$nombre_local = mysql_result($rs_comprobar,0,"nombre_local");
		} else {
			$nombre_local = "";
		}
			
		$busqueda_param = " SELECT * ";
		$busqueda_param.= " FROM st_informe_tecnico ";
		$busqueda_param.= " WHERE id_or=$id_orden ";
		$rs_comprobar=mysql_query($busqueda_param);
		if ( 0<mysql_num_rows($rs_comprobar) ) { 
			$marca = mysql_result($rs_comprobar,0,"marca");
			$articulo = mysql_result($rs_comprobar,0,"articulo");
			$modelo = mysql_result($rs_comprobar,0,"modelo");
			$serie = mysql_result($rs_comprobar,0,"serie");
			$color = mysql_result($rs_comprobar,0,"color");
			$estado = mysql_result($rs_comprobar,0,"estado");
			$tela = mysql_result($rs_comprobar,0,"tela");
			$trolley = mysql_result($rs_comprobar,0,"trolley");
			$ruedas = mysql_result($rs_comprobar,0,"ruedas");
			$cierres = mysql_result($rs_comprobar,0,"cierres");
			$costuras = mysql_result($rs_comprobar,0,"costuras");
			$bordes = mysql_result($rs_comprobar,0,"bordes");
			$estructura = mysql_result($rs_comprobar,0,"estructura");
			$infosuge = mysql_result($rs_comprobar,0,"infosuge");
			$conclu = mysql_result($rs_comprobar,0,"conclu");
			
			$largo=strlen($infosuge);
			$t=true;
			$u=false;
			$v=false;
			$w=false;
			$x=false;
			$y=false;
			$sugerencias1=""; $sugerencias2=""; $sugerencias3=""; $i=0;
			while ( $i < $largo ) { 
				if ( $t==true ) {
					$sugerencias1 = $sugerencias1.$infosuge[$i];
					if ( $i>110 and $infosuge[$i]==' ' ) { $u=true; $t=false; }
				}
				if ( $u==true ) {
					$sugerencias2 = $sugerencias2.$infosuge[$i];
					if ( $i>230 and $infosuge[$i]==' ' ) { $v=true; $u=false; }
				}
				if ( $v==true ) {
					$sugerencias3 = $sugerencias3.$infosuge[$i];
					if ( $i>350 and $infosuge[$i]==' ' ) { $w=true; $v=false; }
				}				
				if ( $w==true ) {
					$sugerencias4 = $sugerencias4.$infosuge[$i];
					if ( $i>470 and $infosuge[$i]==' ' ) { $x=true; $w=false; }
				}				
				if ( $x==true ) {
					$sugerencias5 = $sugerencias5.$infosuge[$i];
					if ( $i>590 and $infosuge[$i]==' ' ) { $y=true; $x=false; }
				}				
				if ( $y==true ) {
					$sugerencias6 = $sugerencias6.$infosuge[$i];
				}
				$i++;
			}
			
			$largo=strlen($conclu);
			$t=true;
			$u=false;
			$v=false;
			$w=false;
			$x=false;
			$y=false;
			$conclusion1=""; $conclusion2=""; $conclusion3=""; $conclusion4=""; $conclusion5=""; $conclusion6=""; $i=0;
			while ( $i < $largo ) { 
				if ( $t==true ) {
					$conclusion1 = $conclusion1.$conclu[$i];
					if ( $i>110 and $conclu[$i]==' ' ) { $u=true; $t=false; }
				}
				if ( $u==true ) {
					$conclusion2 = $conclusion2.$conclu[$i];
					if ( $i>230 and $conclu[$i]==' ' ) { $v=true; $u=false; }
				}
				if ( $v==true ) {
					$conclusion3 = $conclusion3.$conclu[$i];
					if ( $i>350 and $conclu[$i]==' ' ) { $w=true; $v=false; }
				}				
				if ( $w==true ) {
					$conclusion4 = $conclusion4.$conclu[$i];
					if ( $i>470 and $conclu[$i]==' ' ) { $x=true; $w=false; }
				}				
				if ( $x==true ) {
					$conclusion5 = $conclusion5.$conclu[$i];
					if ( $i>590 and $conclu[$i]==' ' ) { $y=true; $x=false; }
				}				
				if ( $y==true ) {
					$conclusion6 = $conclusion6.$conclu[$i];
				}
				$i++;
			}			
			
			
		} else {
			$marca="SAMSONITE";
			$articulo="";
			$modelo="";
			$serie="";
			$color="";
			$codigo="";
			$estado="";
			$tela="";
			$trolley="";
			$ruedas="";
			$cierres="";
			$costuras="";
			$bordes="";
			$estructura="";
			
			$sugerencias1="";
			$sugerencias2="";
			$sugerencias3="";
			$sugerencias4="";
			$sugerencias5="";
			$sugerencias6="";
			
			$conclusion1="";
			$conclusion2="";
			$conclusion3="";		
			$conclusion4="";		
			$conclusion5="";		
			$conclusion6="";		
		}
	}	

	if ( $marca=="SAMSONITE" ) { 
		$garantias1="Este producto cuenta con la exclusiva Garantía SAMSONITE contra defectos de fabricación y materiales a partir de la fecha ";
	}
	if ( $marca=="SAXOLINE" ) { 
		$garantias1="Este producto cuenta con la exclusiva Garantía SAXOLINE contra defectos de fabricación y materiales a partir de la fecha ";
	}
	$garantias2="de compra, Esta Garantía no cubre daños ocasionados por mal uso del producto, El que podría producir daños prematuros no ";
	$garantias3="cubiertos por la Garantía tampoco cubre el desgaste normal de este.";

	//========================================	
	//	       VARIABLES A IMPRIMIR
	//========================================	
	$senor=$nombre_cliente;
	$idor=$id_orden;
	$guiad=$guia_traslado;
	$local=$nombre_local;
	
	//================================
	//             TITULO
	//================================
	$pdf->SetFillColor(255,255,255);
	$pdf->SetFont('Arial','B',22);
	$titulo='SAMSONITE CHILE S.A.';
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(100,12,$titulo,0, 0, 'L',0);
	
	//================================
	//             FECHA
	//================================
	$hoy=date("d-m-Y");
	$dia=substr($hoy,0,2);
	$mes=substr($hoy,3,2);
	$ano=substr($hoy,6,4);
	$pdf->SetFont('Arial','B',8);
	$pdf->SetLineWidth(.2);	
	
	$pdf->Ln(15); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(40,7,"Santiago, ".$dia."-".$mes."-".$ano,0, 0, 'L',0);
	
	$pdf->Ln(10); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(40,7,"Sr.(a)",0, 0, 'L',0);
	$pdf->Cell(40,7,$senor,0, 0, 'L',0);
	
	$pdf->Ln($salto); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(40,7,"OR",0, 0, 'L',0);
	$pdf->Cell(40,7,$idor,0, 0, 'L',0);

	$pdf->Ln($salto); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(40,7,"GUIA DESPACHO",0, 0, 'L',0);
	$pdf->Cell(40,7,$guiad,0, 0, 'L',0);

	$pdf->Ln($salto); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(40,7,"Local de Origen",0, 0, 'L',0);
	$pdf->Cell(40,7,$local,0, 0, 'L',0);

	$pdf->Ln($salto*3); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(40,7,"INFORME TÉCNICO:",0, 0, 'L',0);

	$pdf->Ln($salto*3); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(200,7,"Estimado Cliente, a continuación detallamos informe técnico de daños y soluciones para su producto:",0, 0, 'L',0);

	$pdf->Ln($salto*3); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(60,7,"IDENTIFICACIÓN DEL ARTÍCULO",0, 0, 'L',0);

	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(20,6,"Marca",1, 0, 'L',0);
	$pdf->Cell(50,6,$marca,1, 0, 'L',0);

	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(20,6,"Artículo",1, 0, 'L',0);
	$pdf->Cell(50,6,$articulo,1, 0, 'L',0);

	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(20,6,"Modelo",1, 0, 'L',0);
	$pdf->Cell(50,6,$modelo,1, 0, 'L',0);

	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(20,6,"Serie",1, 0, 'L',0);
	$pdf->Cell(50,6,$serie,1, 0, 'L',0);

	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(20,6,"Código",1, 0, 'L',0);
	$pdf->Cell(50,6,$codigo,1, 0, 'L',0);
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(20,6,"Color",1, 0, 'L',0);
	$pdf->Cell(50,6,$color,1, 0, 'L',0);
	
	$pdf->Ln($salto*3); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(60,7,"INSPECCIÓN TÉCNICA:",0, 0, 'L',0);
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(30,6,"Estado General",1, 0, 'L',0);
	$pdf->Cell(80,6,$estado,1, 0, 'L',0);
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(30,6,"Tela",1, 0, 'L',0);
	$pdf->Cell(80,6,$tela,1, 0, 'L',0);	
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(30,6,"Trolley",1, 0, 'L',0);
	$pdf->Cell(80,6,$trolley,1, 0, 'L',0);	
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(30,6,"Ruedas",1, 0, 'L',0);
	$pdf->Cell(80,6,$ruedas,1, 0, 'L',0);	
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(30,6,"Cierres",1, 0, 'L',0);
	$pdf->Cell(80,6,$cierres,1, 0, 'L',0);	
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(30,6,"Costuras",1, 0, 'L',0);
	$pdf->Cell(80,6,$costuras,1, 0, 'L',0);	
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(30,6,"Bordes",1, 0, 'L',0);
	$pdf->Cell(80,6,$bordes,1, 0, 'L',0);	
	
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,6,"",0, 0, 'L',0);
	$pdf->Cell(30,6,"Estructura",1, 0, 'L',0);
	$pdf->Cell(80,6,$estructura,1, 0, 'L',0);	
	
	
	$pdf->Ln($salto*3); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(60,7,"Garantías:",0, 0, 'L',0);
	
	if ( $garantias1<>"" ) {
		$pdf->Ln($salto*2); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$garantias1,0, 0, 'L',0);
	}
	if ( $garantias2<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$garantias2,0, 0, 'L',0);
	}
	if ( $garantias3<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$garantias3,0, 0, 'L',0);
	}
	
	
	$pdf->Ln($salto*3); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(60,7,"Información y Sugerencias:",0, 0, 'L',0);
	
	if ( $sugerencias1<>"" ) {
		$pdf->Ln($salto*2); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$sugerencias1,0, 0, 'L',0);
	}
	if ( $sugerencias2<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$sugerencias2,0, 0, 'L',0);
	}
	if ( $sugerencias3<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$sugerencias3,0, 0, 'L',0);
	}	
	if ( $sugerencias4<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$sugerencias4,0, 0, 'L',0);
	}	
	if ( $sugerencias5<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$sugerencias5,0, 0, 'L',0);
	}	
	if ( $sugerencias6<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$sugerencias6,0, 0, 'L',0);
	}	

	$pdf->Ln($salto*3); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell(60,7,"Conclusión:",0, 0, 'L',0);
	
	if ( $conclusion1<>"" ) {
		$pdf->Ln($salto*2); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$conclusion1,0, 0, 'L',0);
	}
	if ( $conclusion2<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$conclusion2,0, 0, 'L',0);
	}
	if ( $conclusion3<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$conclusion3,0, 0, 'L',0);
	}	
	if ( $conclusion4<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$conclusion4,0, 0, 'L',0);
	}	
	if ( $conclusion5<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$conclusion5,0, 0, 'L',0);
	}	
	if ( $conclusion6<>"" ) {
		$pdf->Ln($salto); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(60,7,$conclusion6,0, 0, 'L',0);
	}		
	
	// $pdf->Cell(ancho celda, alto celda, texto, 1:con borde o 0:sin borde, 0, 'C':centrado o 'L';izquierda o 'R':derecha, 1:relleno o 0:sin relleno);
		
	//==================================
	//  Colores, ancho de lnea y fuente en negrita
	//==================================
	$pdf->SetFillColor(200,200,200);
	$pdf->SetTextColor(0);
	$pdf->SetDrawColor(0,0,0);
	$pdf->SetLineWidth(.2);

	$pdf->SetFont('Arial','B',9);
	$pdf->SetX(0); $pdf->SetY(240);
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell( 19, 7, "SERVICIO TÉCNICO", 0, 0, 'L', 0); 
	$pdf->Ln($salto*2); 
	$pdf->Cell($margen,7,"",0, 0, 'L',0);
	$pdf->Cell( 19, 7, "SAMSONITE CHILE S.A.", 0, 0, 'L', 0); 
	
	$pdf->Image( "logo/footer_informe_tecnico.jpg", 35, 260, 150, 25 );
	
	$nombre_foto="foto_".$id_orden."_1.jpg";		


	//==================================
	//      NUEVA PAGINA FOTO 1
	//==================================
	if( file_exists("../fotos/$nombre_foto") ) {
	
		$pdf->AddPage( "P", "Letter");

		//================================
		//             TITULO
		//================================
		$pdf->SetFillColor(255,255,255);
		$pdf->SetFont('Arial','B',22);
		$titulo='SAMSONITE CHILE S.A.';
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(100,12,$titulo,0, 0, 'L',0);
		
		//================================
		//             FECHA
		//================================
		$hoy=date("d-m-Y");
		$dia=substr($hoy,0,2);
		$mes=substr($hoy,3,2);
		$ano=substr($hoy,6,4);
		$pdf->SetFont('Arial','B',8);
		$pdf->SetLineWidth(.2);	
		
		$pdf->Ln(15); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(40,7,"Santiago, ".$dia."-".$mes."-".$ano,0, 0, 'L',0);
		
		$pdf->SetFont('Arial','B',20);
		$pdf->Ln($salto*3); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(20,7,"OR :",0, 0, 'L',0);
		$pdf->Cell(20,7,$idor,0, 0, 'L',0);

		$pdf->Image( "../fotos/".$nombre_foto, $margen, 70, 150, 100 );
		
		$pdf->SetFont('Arial','B',9);
		$pdf->SetX(0); $pdf->SetY(240);
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell( 19, 7, "SERVICIO TÉCNICO", 0, 0, 'L', 0); 
		$pdf->Ln($salto*2); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell( 19, 7, "SAMSONITE CHILE S.A.", 0, 0, 'L', 0); 
		$pdf->Image( "logo/footer_informe_tecnico.jpg", 35, 260, 150, 25 );
		
	}	
	
	//==================================
	//      NUEVA PAGINA FOTO 2
	//==================================
	$nombre_foto="foto_".$id_orden."_2.jpg";		
	if( file_exists("../fotos/$nombre_foto") ) {

		$pdf->AddPage( "P", "Letter");

		//================================
		//             TITULO
		//================================
		$pdf->SetFillColor(255,255,255);
		$pdf->SetFont('Arial','B',22);
		$titulo='SAMSONITE CHILE S.A.';
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(100,12,$titulo,0, 0, 'L',0);
		
		//================================
		//             FECHA
		//================================
		$hoy=date("d-m-Y");
		$dia=substr($hoy,0,2);
		$mes=substr($hoy,3,2);
		$ano=substr($hoy,6,4);
		$pdf->SetFont('Arial','B',8);
		$pdf->SetLineWidth(.2);	
		
		$pdf->Ln(15); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(40,7,"Santiago, ".$dia."-".$mes."-".$ano,0, 0, 'L',0);
		
		$pdf->SetFont('Arial','B',20);
		$pdf->Ln($salto*3); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(20,7,"OR :",0, 0, 'L',0);
		$pdf->Cell(20,7,$idor,0, 0, 'L',0);

		$pdf->Image( "../fotos/".$nombre_foto, $margen, 70, 150, 100 );
		
		$pdf->SetFont('Arial','B',9);
		$pdf->SetX(0); $pdf->SetY(240);
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell( 19, 7, "SERVICIO TÉCNICO", 0, 0, 'L', 0); 
		$pdf->Ln($salto*2); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell( 19, 7, "SAMSONITE CHILE S.A.", 0, 0, 'L', 0); 
		$pdf->Image( "logo/footer_informe_tecnico.jpg", 35, 260, 150, 25 );
		
	}		
	
	//==================================
	//      NUEVA PAGINA FOTO 3
	//==================================
	$nombre_foto="foto_".$id_orden."_3.jpg";		
	if( file_exists("../fotos/$nombre_foto") ) {

		$pdf->AddPage( "P", "Letter");

		//================================
		//             TITULO
		//================================
		$pdf->SetFillColor(255,255,255);
		$pdf->SetFont('Arial','B',22);
		$titulo='SAMSONITE CHILE S.A.';
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(100,12,$titulo,0, 0, 'L',0);
		
		//================================
		//             FECHA
		//================================
		$hoy=date("d-m-Y");
		$dia=substr($hoy,0,2);
		$mes=substr($hoy,3,2);
		$ano=substr($hoy,6,4);
		$pdf->SetFont('Arial','B',8);
		$pdf->SetLineWidth(.2);	
		
		$pdf->Ln(15); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(40,7,"Santiago, ".$dia."-".$mes."-".$ano,0, 0, 'L',0);
		
		$pdf->SetFont('Arial','B',20);
		$pdf->Ln($salto*3); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(20,7,"OR :",0, 0, 'L',0);
		$pdf->Cell(20,7,$idor,0, 0, 'L',0);

		$pdf->Image( "../fotos/".$nombre_foto, $margen, 70, 150, 100 );
		
		$pdf->SetFont('Arial','B',9);
		$pdf->SetX(0); $pdf->SetY(240);
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell( 19, 7, "SERVICIO TÉCNICO", 0, 0, 'L', 0); 
		$pdf->Ln($salto*2); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell( 19, 7, "SAMSONITE CHILE S.A.", 0, 0, 'L', 0); 
		$pdf->Image( "logo/footer_informe_tecnico.jpg", 35, 260, 150, 25 );
		
	}			
	
	//==================================
	//      NUEVA PAGINA FOTO 4
	//==================================
	$nombre_foto="foto_".$id_orden."_4.jpg";		
	if( file_exists("../fotos/$nombre_foto") ) {

		$pdf->AddPage( "P", "Letter");

		//================================
		//             TITULO
		//================================
		$pdf->SetFillColor(255,255,255);
		$pdf->SetFont('Arial','B',22);
		$titulo='SAMSONITE CHILE S.A.';
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(100,12,$titulo,0, 0, 'L',0);
		
		//================================
		//             FECHA
		//================================
		$hoy=date("d-m-Y");
		$dia=substr($hoy,0,2);
		$mes=substr($hoy,3,2);
		$ano=substr($hoy,6,4);
		$pdf->SetFont('Arial','B',8);
		$pdf->SetLineWidth(.2);	
		
		$pdf->Ln(15); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(40,7,"Santiago, ".$dia."-".$mes."-".$ano,0, 0, 'L',0);
		
		$pdf->SetFont('Arial','B',20);
		$pdf->Ln($salto*3); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell(20,7,"OR :",0, 0, 'L',0);
		$pdf->Cell(20,7,$idor,0, 0, 'L',0);

		$pdf->Image( "../fotos/".$nombre_foto, $margen, 70, 150, 100 );
		
		$pdf->SetFont('Arial','B',9);
		$pdf->SetX(0); $pdf->SetY(240);
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell( 19, 7, "SERVICIO TÉCNICO", 0, 0, 'L', 0); 
		$pdf->Ln($salto*2); 
		$pdf->Cell($margen,7,"",0, 0, 'L',0);
		$pdf->Cell( 19, 7, "SAMSONITE CHILE S.A.", 0, 0, 'L', 0); 
		$pdf->Image( "logo/footer_informe_tecnico.jpg", 35, 260, 150, 25 );
		
	}		
	
	$pdf->Output();
?> 
