



SELECT codpedido, codigo, cod_impto, sum( precio ) AS neto
FROM pedidoslineatmp
WHERE cod_impto > 0
AND codpedido = 86
GROUP BY codigo, cod_impto


