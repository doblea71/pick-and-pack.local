

INSERT INTO traductor 
SELECT '', 3, menutype, alias, name
FROM jos_menu
WHERE menutype = 'facturacion-web'
and published=1


    UPDATE jos_menu m
    INNER JOIN traductor t
    ON m.menutype=t.menu and m.alias=t.alias and 1=t.cod_idioma
	and m.menutype='facturacion-web'
    and m.alias='clientes' 
    and m.published=1
    SET m.name = t.texto


    UPDATE related_category
    INNER JOIN
    product_category
    ON related_category.rel_cat_id = product_category.cat_id
    SET related_category.rel_cat_name = product_category.cat_name
	
	
	
	
	
	
	