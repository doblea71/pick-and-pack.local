//
// Validador de Rut
// Descargado desde http://www.juque.cl/
// El Formulario de ingreso se debe llamar: "formulario"
// El ID del campo del rut se debe llamar: "arut" en el formulario
// Se debe ingresar solo el cuerpo del RUT, la rutina genera el DV y entrega todo formateado con puntos y guion

function Rutdv(texto,campo)
{	

	if ( texto.substr(texto.length-2,1)=="-" )	{	
		texto = texto.substr( 0, texto.length-2 );
		window.document.getElementById(campo).value=texto;
	}	

	var tmpstr = "";	
	for ( i=0; i < texto.length ; i++ )		
		if ( texto.charAt(i) != ' ' && texto.charAt(i) != '.' && texto.charAt(i) != '-' )
			tmpstr = tmpstr + texto.charAt(i);	
	texto = tmpstr;	
	largo = texto.length;	

	if ( largo < 1 )	
	{		
		alert("Debe ingresar el rut completo");		
		window.document.getElementById(campo).value="";
		window.document.getElementById(campo).focus();
		return false;	
	}	

	for (i=0; i < largo ; i++ )	
	{			
		if ( texto.charAt(i) !="0" && texto.charAt(i) != "1" && texto.charAt(i) !="2" && texto.charAt(i) != "3" && texto.charAt(i) != "4" && texto.charAt(i) !="5" && texto.charAt(i) != "6" && texto.charAt(i) != "7" && texto.charAt(i) !="8" && texto.charAt(i) != "9" && texto.charAt(i) !="k" && texto.charAt(i) != "K" )
 		{			
			alert("El valor ingresado no corresponde a un R.U.T valido");	
			window.document.getElementById(campo).value="";
			window.document.getElementById(campo).focus();
			return false;		
		}	
	}	

	var digito=generadigitov(texto);
	
	var invertido = digito;	
	for ( i=largo; i>=0; i-- )		
		invertido = invertido + texto.charAt(i);	
	var dtexto = "";	
	dtexto = dtexto + invertido.charAt(0);	
	dtexto = dtexto + '-';	
	cnt = 0;	

	for ( i=1; i<=largo; i++ )	
	{		
		if ( cnt == 3 )		
		{			
			dtexto = dtexto + '.';			
			dtexto = dtexto + invertido.charAt(i);			
			cnt = 1;		
		}		
		else		
		{				
			dtexto = dtexto + invertido.charAt(i);			
			cnt++;		
		}	
	}	

	invertido = "";	
	for ( i=dtexto.length; i>=0; i-- )		
		invertido = invertido + dtexto.charAt(i);	

	window.document.getElementById(campo).value=invertido.toUpperCase();
	
	return true;
}

function generadigitov( crut )
{	
	largo = crut.length;	
	if ( largo < 1 ) {		
		alert("Debe ingresar el rut completo");		
		window.document.formulario.arut.value ="";
		window.document.formulario.arut.focus();		
		return false;	
	}	
	if ( largo > 1 )		
		rut = crut.substring(0, largo);	
	else		
		rut = crut.charAt(0);

	var dvr = '0';	
	suma = 0;	
	mul  = 2;	

	for (i= rut.length-1 ; i >= 0; i--) {	
		suma = suma + rut.charAt(i) * mul;		
		if (mul == 7)			
			mul = 2;		
		else    			
			mul++;	
	}	
	
	res = suma % 11;	
	if (res==1)		
		dvr = 'k';	
	else if (res==0)		
		dvr = '0';	
	else {		
		dvi = 11-res;		
		dvr = dvi + "";	
	}

	return dvr;
}
