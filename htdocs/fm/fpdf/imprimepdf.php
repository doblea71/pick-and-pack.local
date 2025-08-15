<?php

	$codpedido=$_GET["codpedido"];
		
	$comando='c:\AppServ\www\fm\ppdf\pdfprint.exe -printer "VENDOR THERMAL PRINTER" -paper "pdf" 327.pdf';
	system($comando);  

?> 
