

	INSERT INTO kardex_id ( id, fech ) VALUES ( '', '2015-12-29' );	

	
	INSERT INTO kardex_tmp 
	Select '', refe, descrip, coda, fech, codm, cant, bode, prov, user, 0, 0, 0, '', '' 
	from kardex
	Where fech>='2015-12-01' and fech<='2015-12-31' and refe='CAJON'
	Order by id ASC;

	
	INSERT INTO kardex_tmp
	Select '', a.referencia, a.descripcion, fl.codigo, f.fecha, 'FA', fl.cantidad, a.codubicacion, a.codproveedor1, 0, 0, f.tipodte, f.numfacturaimpresa, cl.nif, cl.nombre  
	From facturas as f
	Left Join factulinea as fl On f.codfactura=fl.codfactura
	Left Join articulos  as a  On a.codarticulo=fl.codigo
	Left Join clientes   as cl On f.codcliente=cl.codcliente
	Where f.fecha>='2015-12-01' and f.fecha<='2015-12-31' and a.referencia='CAJON' and f.borrado=0;
	
	
	INSERT INTO kardex_tmp
	Select '', a.referencia, a.descripcion, ncl.codigo, nc.fecha, 'NC', ncl.cantidad, a.codubicacion, a.codproveedor1, 0, 0, 61, nc.numdocimpreso, cl.nif, cl.nombre  
	From ncred as nc
	Left Join ncred_linea as ncl On nc.coddoc=ncl.coddoc
	Left Join articulos  as a  On a.codarticulo=ncl.codigo
	Left Join clientes   as cl On nc.codcliente=cl.codcliente
	Where nc.fecha>='2015-12-01' and nc.fecha<='2015-12-31' and a.referencia='CAJON' and nc.borrado=0;
	

	INSERT INTO kardex_tmp
	Select '', a.referencia, a.descripcion, ndl.codigo, nd.fecha, 'ND', ndl.cantidad, a.codubicacion, a.codproveedor1, 0, 0, 56, nd.numdocimpreso, cl.nif, cl.nombre  
	From ndebito as nd
	Left Join ndebito_linea as ndl On nd.coddoc=ndl.coddoc
	Left Join articulos  as a  On a.codarticulo=ndl.codigo
	Left Join clientes   as cl On nd.codcliente=cl.codcliente
	Where nd.fecha>='2015-12-01' and nd.fecha<='2015-12-31' and a.referencia='CAJON' and nd.borrado=0;
	
	
	INSERT INTO kardex_tmp
	SELECT '', a.referencia, a.descripcion, fl.codigo, f.fecha, 'CO', fl.cantidad, a.codubicacion, a.codproveedor1, 0, 0, f.tipodte, f.numdocimpreso, pr.nif, pr.nombre 
	FROM fact_prov f
	LEFT join proveedores pr ON pr.codproveedor=f.codcliente
	LEFT join fact_prov_linea fl ON f.coddoc=fl.coddoc
	LEFT join articulos a ON fl.codigo=a.codarticulo
	WHERE f.borrado=0 AND a.referencia='CAJON' AND f.fecha>='2015-12-01' AND f.fecha<='2015-12-31'; 	
	
	
	
	