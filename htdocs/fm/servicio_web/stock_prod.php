<?php

    function actualizarStock( $conexion, $rutEmpresa, $codLocal, $codProducto, $cantidad, $operacion ) {

		if ( $rutEmpresa=='76411911' ) {
			  file_put_contents( 'log_stock.txt', 'adentro'."\n", FILE_APPEND );
			  file_put_contents( 'log_stock.txt', "cantidad : ".$cantidad."\n", FILE_APPEND );
			  file_put_contents( 'log_stock.txt', "operacion : ".$operacion."\n", FILE_APPEND );
		}

        // Validar operación
        if (!in_array($operacion, ['SUMA', 'RESTA', 'ACTUALIZA'])) {
            throw new Exception("Operación no válida");
        }

        // Nombre de la tabla dinámica
        $tabla = 'stock_productos_' . $rutEmpresa;

        $codProducto=strtoupper(trim($codProducto));

        // Verificar si el producto existe en el local
        $query = "SELECT cantidad FROM $tabla WHERE upper(referencia) = ? AND codubicacion = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("si", $codProducto, $codLocal);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $existe = false;
        } else {
            $existe = true;
        }
        $stockActual = $existe ? $result->fetch_assoc()['cantidad'] : 0;

        if ( $rutEmpresa=='76411911' ) {
			$debugQuery = $query;
			$debugQuery = str_replace('?', "'%s'", $debugQuery); 
			$params = [$codProducto, $codLocal];
			$debugQuery = vsprintf($debugQuery, $params);
			file_put_contents( 'log_stock.txt', $debugQuery."\n", FILE_APPEND );
			file_put_contents( 'log_stock.txt', $existe."\n", FILE_APPEND );
        }

        // Calcular nuevo valor
        if ( $existe==false ) {
            // Si no existe, insertar nuevo registro con cantidad positiva (o 0 si es RESTA)
            $nuevoStock = ($operacion === 'RESTA') ? 0 : $cantidad;

			// file_put_contents( 'log_stock.txt', "No existe"."\n", FILE_APPEND );

            $query = "INSERT INTO $tabla (
                referencia, codubicacion, cantidad 
                ) VALUES ( ?, ?, ? )
            ";
            $stmt = $conexion->prepare($query);
            $stmt->bind_param(
                "sid", 
                $codProducto, 
                $codLocal, 
                $nuevoStock
            );

			// file_put_contents( 'log_stock.txt', $query."\n", FILE_APPEND );

			if ( $rutEmpresa=='76411911' ) {
				$debugQuery = $query;
				$debugQuery = str_replace('?', "'%s'", $debugQuery); 
				$params = [$codProducto, $codLocal, $nuevoStock];
				$debugQuery = vsprintf($debugQuery, $params);
				file_put_contents( 'log_stock.txt', $debugQuery."\n", FILE_APPEND );
			}

        } else {
		
		    //file_put_contents( 'log_stock.txt', "SI existe"."\n", FILE_APPEND );

            // Si existe, actualizar según operación
            switch ($operacion) {
                case 'SUMA':
                    $nuevoStock = $stockActual + $cantidad;
                    break;
                case 'RESTA':
                    $nuevoStock = max(0, $stockActual - $cantidad); // No menor que 0
                    break;
                case 'ACTUALIZA':
                    $nuevoStock = $cantidad;
                    break;
            }
            
            $query = "UPDATE $tabla SET 
                cantidad = ?
                WHERE upper(referencia) = ? AND codubicacion = ?
            ";
            $stmt = $conexion->prepare($query);
            $stmt->bind_param(
                "dsi",
                $nuevoStock,
                $codProducto,
                $codLocal
            );

			if ( $rutEmpresa=='76411911' ) {
				$debugQuery = $query;
				$debugQuery = str_replace('?', "'%s'", $debugQuery); 
				$params = [$nuevoStock,
				$codProducto,
				$codLocal ];
				$debugQuery = vsprintf($debugQuery, $params);
				file_put_contents( 'log_stock.txt', $debugQuery."\n", FILE_APPEND );
			}
        }
        $stmt->execute();
        return 1;
    }

?>

