<?php

	function tomar_folio( $codigo_de_factura, $tipodte ) {
	
		$folio=0;
		$query_recuperados = " SELECT * FROM sii_folios_recuperados WHERE tipodte=$tipodte and utilizado=0 ORDER by folio ASC";
		if ( $tipodte==39 ) {
			$rs_recuperados=mysql_query($query_recuperados);
			if ( mysql_num_rows($rs_recuperados) > 0 ) {
				$folio = mysql_result($rs_recuperados,0,"folio");
			}
		}
		if ( $tipodte==33 OR $tipodte==34 ) {
			$rs_recuperados=mysql_query($query_recuperados);
			if ( mysql_num_rows($rs_recuperados) > 0 ) {
				$folio = mysql_result($rs_recuperados,0,"folio");
			}
		}
		if ( $tipodte==52 ) {
			$rs_recuperados=mysql_query($query_recuperados);
			if ( mysql_num_rows($rs_recuperados) > 0 ) {
				$folio = mysql_result($rs_recuperados,0,"folio");
			}
		}
		if ( $tipodte==61 ) {
			$rs_recuperados=mysql_query($query_recuperados);
			if ( mysql_num_rows($rs_recuperados) > 0 ) {
				$folio = mysql_result($rs_recuperados,0,"folio");
			}
		}
		if ( $tipodte==56 ) {
			$rs_recuperados=mysql_query($query_recuperados);
			if ( mysql_num_rows($rs_recuperados) > 0 ) {
				$folio = mysql_result($rs_recuperados,0,"folio");
			}
		}
	
		if ( $folio==0 ) {
	
			$query_tmp = " SELECT * FROM sii_folios WHERE tipodte=$tipodte and vigentes=1 ";
			if ( $tipodte==39 ) {
				$rs_consulta=mysql_query($query_tmp);
				if ( mysql_num_rows($rs_consulta) > 0 ) {
					$folio = mysql_result($rs_consulta,0,"actual");
					$fin = mysql_result($rs_consulta,0,"fin");
					//============================================================
					$rango1 = mysql_result($rs_consulta,0,"rango1");
					$rango2 = mysql_result($rs_consulta,0,"rango2");
					$rango3 = mysql_result($rs_consulta,0,"rango3");
					$query_local = " SELECT valor FROM parametros_fm WHERE nombre='numerodelocal' ";
					$rs_query_local=mysql_query($query_local);
					if ( mysql_num_rows($rs_query_local) > 0 ) { 
						$numerodelocal=mysql_result($rs_query_local,0,"valor"); 
					} else {
						$numerodelocal=1; 
					}
					$rango=0;
					if ( $numerodelocal==1 ) { $rango=$rango1; }
					if ( $numerodelocal==2 ) { $rango=$rango2; }
					if ( $numerodelocal==3 ) { $rango=$rango3; }
					if ( $rango>0 ) { $fin=$rango; }
					//============================================================
					if ( $folio<$fin ) {
						$query_tmp = "UPDATE sii_folios SET actual=actual+1 Where tipodte=$tipodte and vigentes=1";
						$rs_tmp=mysql_query($query_tmp);
						if ( $rs_tmp==true ) { 
							$folio=$folio+1; 
							$sel_renum = " UPDATE facturas SET boleta=$folio, estado='0' WHERE codfactura=$codigo_de_factura ";
							$rs_renum=mysql_query($sel_renum);
						} else { 
							$folio = -3; // No se pudo actualizar registro de folios
							?><script>
								alert( "No se pudo actualizar registro de folios..." );
							</script><?	
						}	
					} else {
						$folio = -1; // Se acavaron los folios
						?><script>
							alert( "Se acavaron los folios..." );
						</script><?	
					}
				} else {
					$folio = -2; // No hay definicion de folios para este tipo de DTE	
					?><script>
						alert( "No hay definicion de folios para este tipo de DTE..." );
					</script><?	
				}
				return $folio;
			}		
			
			if ( $tipodte==33 OR $tipodte==34 ) {
				$rs_consulta=mysql_query($query_tmp);
				if ( mysql_num_rows($rs_consulta) > 0 ) {
					$folio = mysql_result($rs_consulta,0,"actual");
					$fin = mysql_result($rs_consulta,0,"fin");
					//============================================================
					$rango1 = mysql_result($rs_consulta,0,"rango1");
					$rango2 = mysql_result($rs_consulta,0,"rango2");
					$rango3 = mysql_result($rs_consulta,0,"rango3");
					$query_local = " SELECT valor FROM parametros_fm WHERE nombre='numerodelocal' ";
					$rs_query_local=mysql_query($query_local);
					if ( mysql_num_rows($rs_query_local) > 0 ) { 
						$numerodelocal=mysql_result($rs_query_local,0,"valor"); 
					} else {
						$numerodelocal=1; 
					}
					$rango=0;
					if ( $numerodelocal==1 ) { $rango=$rango1; }
					if ( $numerodelocal==2 ) { $rango=$rango2; }
					if ( $numerodelocal==3 ) { $rango=$rango3; }
					if ( $rango>0 ) { $fin=$rango; }
					//============================================================
					if ( $folio<$fin ) {
						$query_tmp = "UPDATE sii_folios SET actual=actual+1 Where tipodte=$tipodte and vigentes=1";
						$rs_tmp=mysql_query($query_tmp);
						if ( $rs_tmp==true ) { 
							$folio=$folio+1; 
							$sel_renum = " UPDATE facturas SET numfacturaimpresa=$folio, estado='0' WHERE codfactura=$codigo_de_factura ";
							$rs_renum=mysql_query($sel_renum);
						} else { 
							$folio = -3; // No se pudo actualizar registro de folios
							?><script>
								alert( "No se pudo actualizar registro de folios..." );
							</script><?	
						}	
					} else {
						$folio = -1; // Se acavaron los folios
						?><script>
							alert( "Se acavaron los folios..." );
						</script><?	
					}
				} else {
					$folio = -2; // No hay definicion de folios para este tipo de DTE	
					?><script>
						alert( "No hay definicion de folios para este tipo de DTE..." );
					</script><?	
				}
				return $folio;
			}

			if ( $tipodte==52 ) {
				$rs_consulta=mysql_query($query_tmp);
				if ( mysql_num_rows($rs_consulta) > 0 ) {
					$folio = mysql_result($rs_consulta,0,"actual");
					$fin = mysql_result($rs_consulta,0,"fin");
					//============================================================
					$rango1 = mysql_result($rs_consulta,0,"rango1");
					$rango2 = mysql_result($rs_consulta,0,"rango2");
					$rango3 = mysql_result($rs_consulta,0,"rango3");
					$query_local = " SELECT valor FROM parametros_fm WHERE nombre='numerodelocal' ";
					$rs_query_local=mysql_query($query_local);
					if ( mysql_num_rows($rs_query_local) > 0 ) { 
						$numerodelocal=mysql_result($rs_query_local,0,"valor"); 
					} else {
						$numerodelocal=1; 
					}
					$rango=0;
					if ( $numerodelocal==1 ) { $rango=$rango1; }
					if ( $numerodelocal==2 ) { $rango=$rango2; }
					if ( $numerodelocal==3 ) { $rango=$rango3; }
					if ( $rango>0 ) { $fin=$rango; }
					//============================================================
					if ( $folio<$fin ) {
						$query_tmp = "UPDATE sii_folios SET actual=actual+1 Where tipodte=$tipodte and vigentes=1";
						$rs_tmp=mysql_query($query_tmp);
						if ( $rs_tmp==true ) { 
							$folio=$folio+1; 
							$sel_renum = " UPDATE guias SET numdocimpreso=$folio, estado='0' WHERE coddoc=$codigo_de_factura ";
							$rs_renum=mysql_query($sel_renum);
						} else { 
							$folio = -3; // No se pudo actualizar registro de folios
							?><script>
								alert( "No se pudo actualizar registro de folios..." );
							</script><?	
						}	
					} else {
						$folio = -1; // Se acavaron los folios
						?><script>
							alert( "Se acavaron los folios..." );
						</script><?	
					}
				} else {
					$folio = -2; // No hay definicion de folios para este tipo de DTE	
					?><script>
						alert( "No hay definicion de folios para este tipo de DTE..." );
					</script><?	
				}
				return $folio;
			}
			
			if ( $tipodte==61 ) {
				$rs_consulta=mysql_query($query_tmp);
				if ( mysql_num_rows($rs_consulta) > 0 ) {
					$folio = mysql_result($rs_consulta,0,"actual");
					$fin = mysql_result($rs_consulta,0,"fin");
					//============================================================
					$rango1 = mysql_result($rs_consulta,0,"rango1");
					$rango2 = mysql_result($rs_consulta,0,"rango2");
					$rango3 = mysql_result($rs_consulta,0,"rango3");
					$query_local = " SELECT valor FROM parametros_fm WHERE nombre='numerodelocal' ";
					$rs_query_local=mysql_query($query_local);
					if ( mysql_num_rows($rs_query_local) > 0 ) { 
						$numerodelocal=mysql_result($rs_query_local,0,"valor"); 
					} else {
						$numerodelocal=1; 
					}
					$rango=0;
					if ( $numerodelocal==1 ) { $rango=$rango1; }
					if ( $numerodelocal==2 ) { $rango=$rango2; }
					if ( $numerodelocal==3 ) { $rango=$rango3; }
					if ( $rango>0 ) { $fin=$rango; }
					//============================================================
					if ( $folio<$fin ) {
						$query_tmp = "UPDATE sii_folios SET actual=actual+1 Where tipodte=$tipodte and vigentes=1";
						$rs_tmp=mysql_query($query_tmp);
						if ( $rs_tmp==true ) { 
							$folio=$folio+1; 
							$sel_renum = " UPDATE ncred SET numdocimpreso=$folio, estado='0' WHERE coddoc=$codigo_de_factura ";
							$rs_renum=mysql_query($sel_renum);
						} else { 
							$folio = -3; // No se pudo actualizar registro de folios
							?><script>
								alert( "No se pudo actualizar registro de folios..." );
							</script><?	
						}	
					} else {
						$folio = -1; // Se acavaron los folios
						?><script>
							alert( "Se acavaron los folios..." );
						</script><?	
					}
				} else {
					$folio = -2; // No hay definicion de folios para este tipo de DTE	
					?><script>
						alert( "No hay definicion de folios para este tipo de DTE..." );
					</script><?	
				}
				return $folio;
			}
			
			if ( $tipodte==56 ) {
				$rs_consulta=mysql_query($query_tmp);
				if ( mysql_num_rows($rs_consulta) > 0 ) {
					$folio = mysql_result($rs_consulta,0,"actual");
					$fin = mysql_result($rs_consulta,0,"fin");
					//============================================================
					$rango1 = mysql_result($rs_consulta,0,"rango1");
					$rango2 = mysql_result($rs_consulta,0,"rango2");
					$rango3 = mysql_result($rs_consulta,0,"rango3");
					$query_local = " SELECT valor FROM parametros_fm WHERE nombre='numerodelocal' ";
					$rs_query_local=mysql_query($query_local);
					if ( mysql_num_rows($rs_query_local) > 0 ) { 
						$numerodelocal=mysql_result($rs_query_local,0,"valor"); 
					} else {
						$numerodelocal=1; 
					}
					$rango=0;
					if ( $numerodelocal==1 ) { $rango=$rango1; }
					if ( $numerodelocal==2 ) { $rango=$rango2; }
					if ( $numerodelocal==3 ) { $rango=$rango3; }
					if ( $rango>0 ) { $fin=$rango; }
					//============================================================
					if ( $folio<$fin ) {
						$query_tmp = "UPDATE sii_folios SET actual=actual+1 Where tipodte=$tipodte and vigentes=1";
						$rs_tmp=mysql_query($query_tmp);
						if ( $rs_tmp==true ) { 
							$folio=$folio+1; 
							$sel_renum = " UPDATE ndebito SET numdocimpreso=$folio, estado='0' WHERE coddoc=$codigo_de_factura ";
							$rs_renum=mysql_query($sel_renum);
						} else { 
							$folio = -3; // No se pudo actualizar registro de folios
							?><script>
								alert( "No se pudo actualizar registro de folios..." );
							</script><?	
						}	
					} else {
						$folio = -1; // Se acavaron los folios
						?><script>
							alert( "Se acavaron los folios..." );
						</script><?	
					}
				} else {
					$folio = -2; // No hay definicion de folios para este tipo de DTE	
					?><script>
						alert( "No hay definicion de folios para este tipo de DTE..." );
					</script><?	
				}
				return $folio;
			}
		} else {
			$query_recuperados = " UPDATE sii_folios_recuperados SET utilizado=1 WHERE tipodte=$tipodte and utilizado=0 and folio=$folio ";
			$rs_recuperados=mysql_query($query_recuperados);
			if ( $tipodte==33 OR $tipodte==34 ) {
				$sel_renum = " UPDATE facturas SET numfacturaimpresa=$folio, estado='0' WHERE codfactura=$codigo_de_factura ";
				$rs_renum=mysql_query($sel_renum);
			}
			if ( $tipodte==39 ) {
				$sel_renum = " UPDATE facturas SET boleta=$folio, estado='0' WHERE codfactura=$codigo_de_factura ";
				$rs_renum=mysql_query($sel_renum);
			}
			if ( $tipodte==52 ) {
				$sel_renum = " UPDATE guias SET numdocimpreso=$folio, estado='0' WHERE coddoc=$codigo_de_factura ";
				$rs_renum=mysql_query($sel_renum);
			}
			if ( $tipodte==61 ) {
				$sel_renum = " UPDATE ncred SET numdocimpreso=$folio, estado='0' WHERE coddoc=$codigo_de_factura ";
				$rs_renum=mysql_query($sel_renum);
			}
			if ( $tipodte==61 ) {
				$sel_renum = " UPDATE ndebito SET numdocimpreso=$folio, estado='0' WHERE coddoc=$codigo_de_factura ";
				$rs_renum=mysql_query($sel_renum);
			}
			return $folio;
		}
	}
	
?>