//***********************************************************************************************
//   validarFecha(dia,mes, año)
//
//   Valida que el día y el mes introducidos sean correctos. Además valida que el año introducido sea o no bisiesto
//
//***********************************************************************************************

function validarFecha(fecha)
{
	var regex = /^(\d{2})\/(\d{2})\/(\d{4})$/;
	
	if(!regex.test(fecha)) return false;

	if (fecha.length!=10) return false;

	dia=codigo.substr(0,2);
	mes=codigo.substr(3,2);
	anio=codigo.substr(6,4);

	var elMes = parseInt(mes);
	
	if(elMes>12) return false;
	
	// MES FEBRERO
	if(elMes == 2){
		if(esBisiesto(anio)){
			if(parseInt(dia) > 29) { return false; }
			else return true;
		} else {
			if(parseInt(dia) > 28) { return false; }
			else return true;
		}
	}
	// RESTO DE MESES

	if(elMes== 4 || elMes==6 || elMes==9 || elMes==11){
		if(parseInt(dia) > 30){
			return false;
		}
	}
	return true;
}

//*****************************************************************************************
//   esBisiesto(anio)
//
//   Determina si el año pasado com parámetro es o no bisiesto
//*****************************************************************************************
function esBisiesto(anio)
{
	var BISIESTO;
	if(parseInt(anio)%4==0){
		if(parseInt(anio)%100==0){
			if(parseInt(anio)%400==0){
				BISIESTO=true;
			} else {
				BISIESTO=false;
			}
		} else {
			BISIESTO=true;
		}
	} else BISIESTO=false;

	return BISIESTO;
}
 