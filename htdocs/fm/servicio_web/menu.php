<?php
function displayMenuAdmi() {
    echo '
    <nav>
        <ul class="menu">
            <li><a href="image.html" target="contentFrame">Inicio</a></li>
            <li><a href="image.html" target="contentFrame">Configuración</a>
                <ul class="submenu">
                    <li><a href="crea_empresa.php" target="contentFrame">Crear Emisor</a></li>
                    <li><a href="parametros.php" target="contentFrame">Parametros FM</a></li>
                    <li><a href="carga_folios_local.php" target="contentFrame">Subir PFX y Folios</a></li>
                    <li><a href="upload_csv.php" target="contentFrame">Subir Clientes SII</a></li>
                    <li><a href="clientessii.php" target="contentFrame">Ver Clientes SII</a></li>
                    <li><a href="direccionessii.php" target="contentFrame">Subir Direcc. SII</a></li>
                    <li><a href="verdirsii.php" target="contentFrame">Ver Direcc. SII</a></li>
                    <li><a href="config_perfiles.php" target="contentFrame">Perfiles Usuario</a></li>
                    <li><a href="prueba_semilla.php" target="contentFrame">Semillas</a></li>
                    <li><a href="../api/prueba_api.php" target="contentFrame">Login API</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">FactureMas</a>
                <ul class="submenu">
                    <li><a href="clientesfm.php" target="contentFrame">Clientes FM</a></li>
                    <li><a href="folios.php" target="contentFrame">Folios</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Administrar</a>
                <ul class="submenu">
                    <li><a href="mostrar_usuarios.php" target="contentFrame">Usuarios</a></li>
                    <li><a href="clientes.php" target="contentFrame">Clientes</a></li>
<!--                     <li><a href="direcciones.php" target="contentFrame">Direcciones</a></li>  -->
                    <li><a href="locales.php" target="contentFrame">Locales</a></li>
                    <li><a href="proveedores.php" target="contentFrame">Proveedores</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Productos</a>
                <ul class="submenu">
                    <li><a href="ver_productos.php" target="contentFrame">Productos</a></li>
                    <li><a href="carga_productos.php" target="contentFrame">Cargar Productos</a></li>
                    <li><a href="config_stock.php" target="contentFrame">Configura Stock</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Documentos</a>
                <ul class="submenu">
                    <li><a href="puntov_beta.php" target="contentFrame">CAJA</a></li>
<!--                <li><a href="puntov.php" target="contentFrame">Pto Atención</a></li>           -->
                    <li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
<!--                <li><a href="puntov2.php" >Punto Atención 2</a></li>                            -->
                    <li><a href="facturas.php" target="contentFrame">Ver Facturas</a></li>
                    <li><a href="boletas.php" target="contentFrame">Ver Boletas</a></li>
                    <li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
                    <li><a href="ncredito.php" target="contentFrame">Nota de Credito</a></li>
                    <li><a href="ver_ncredito.php" target="contentFrame">Ver N.Credito</a></li>
                    <li><a href="puntov_gdespacho.php" target="contentFrame">Guia de Despacho</a></li>
                    <li><a href="guias.php" target="contentFrame">Ver Guias</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">CAJA</a>
                <ul class="submenu">
                    <li><a href="puntov_beta.php" target="contentFrame">CAJA</a></li>
                    <li><a href="abrir_caja.php" target="contentFrame">Abrir Caja</a></li>
                    <li><a href="agregar_gastos.php" target="contentFrame">Ingresar Gasto</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Boletas</a>
                <ul class="submenu">
                    <li><a href="../BE/index.php" target="contentFrame">Boleta Electrónica</a></li>
                </ul>
            </li>';
			$hosting_local = $_SESSION['datos_sesion']['localohosting'];
            if ( $hosting_local == 'local' ) { 
                echo '<li><a href="../crontab/remoto_a_local.php"  target="contentFrame" >Sincronizar</a></li>';
            }
            echo '
            <li><a href="logout.php">Salir</a></li>
        </ul>
    </nav>';
}

function displayVendedor() {
    echo '
    <nav>';
		$hosting_local = $_SESSION['datos_sesion']['localohosting'];
        if ( $hosting_local == 'local' ) { 
            echo '<ul class="menu">
					<li><a href="image.html" target="contentFrame">Inicio</a></li>
					<li><a href="image.html" target="contentFrame">Productos</a>
						<ul class="submenu">
							<li><a href="ver_productos.php" target="contentFrame">Productos</a></li>
						</ul>
					</li>
					<li><a href="image.html" target="contentFrame">Documentos</a>
						<ul class="submenu">
							<li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
							<li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
						</ul>
					</li>
					<li><a href="logout.php">Salir</a></li>
				</ul>';
		} else {
			echo '<ul class="menu">
					<li><a href="image.html" target="contentFrame">Inicio</a></li>
					<li><a href="image.html" target="contentFrame">Productos</a>
						<ul class="submenu">
							<li><a href="ver_productos.php" target="contentFrame">Productos</a></li>
						</ul>
					</li>
					<li><a href="image.html" target="contentFrame">Documentos</a>
						<ul class="submenu">
							<li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
							<li><a href="facturas.php" target="contentFrame">Ver Facturas</a></li>
							<li><a href="boletas.php" target="contentFrame">Ver Boletas</a></li>
							<li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
							<li><a href="ver_ncredito.php" target="contentFrame">Ver N.Credito</a></li>
						</ul>
					</li>
					<li><a href="image.html" target="contentFrame">Boletas</a>
						<ul class="submenu">
							<li><a href="../BE/index.php" target="contentFrame">Boleta Electrónica</a></li>
						</ul>
					</li>
					<li><a href="logout.php">Salir</a></li>
				</ul>';
		}
		echo '
	</nav>';
}

function displaySoloVendedor() {
    echo '
    <nav>';
		$hosting_local = $_SESSION['datos_sesion']['localohosting'];
        if ( $hosting_local == 'local' ) { 
            echo '<ul class="menu">
					<li><a href="image.html" target="contentFrame">Inicio</a></li>
					<li><a href="image.html" target="contentFrame">Documentos</a>
						<ul class="submenu">
							<li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
							<li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
						</ul>
					</li>
					<li><a href="logout.php">Salir</a></li>
				</ul>';
		} else {
			echo '<ul class="menu">
					<li><a href="image.html" target="contentFrame">Inicio</a></li>
					<li><a href="image.html" target="contentFrame">Documentos</a>
						<ul class="submenu">
							<li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
							<li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
						</ul>
					</li>
					<li><a href="logout.php">Salir</a></li>
				</ul>';
		}
		echo '
	</nav>';
}

function displayCajera() {
	echo '
    <nav>';
		$hosting_local = $_SESSION['datos_sesion']['localohosting'];
        if ( $hosting_local == 'local' ) { 
            echo '<ul class="menu">
					<li><a href="image.html" target="contentFrame">Inicio</a></li>
					<li><a href="image.html" target="contentFrame">Documentos</a>
						<ul class="submenu">
							<li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
							<li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
						</ul>
					</li>
					<li><a href="../crontab/remoto_a_local.php"  target="contentFrame" >Sincronizar</a></li>
					<li><a href="logout.php">Salir</a></li>
				</ul>';
		} else {
			echo '<ul class="menu">
					<li><a href="image.html" target="contentFrame">Inicio</a></li>
					<li><a href="image.html" target="contentFrame">Documentos</a>
						<ul class="submenu">
							<li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
							<li><a href="facturas.php" target="contentFrame">Ver Facturas</a></li>
							<li><a href="boletas.php" target="contentFrame">Ver Boletas</a></li>
							<li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
							<li><a href="ncredito.php" target="contentFrame">Nota de Credito</a></li>
							<li><a href="ver_ncredito.php" target="contentFrame">Ver N.Credito</a></li>
						</ul>
					</li>
					<li><a href="image.html" target="contentFrame">CAJA</a>
						<ul class="submenu">
							<li><a href="puntov_beta.php" target="contentFrame">CAJA</a></li>
							<li><a href="abrir_caja.php" target="contentFrame">Abrir Caja</a></li>
                            <li><a href="agregar_gastos.php" target="contentFrame">Ingresar Gasto</a></li>
						</ul>
					</li>
					<li><a href="image.html" target="contentFrame">Boletas</a>
						<ul class="submenu">
							<li><a href="../BE/index.php" target="contentFrame">Boleta Electrónica</a></li>
						</ul>
					</li>
					<li><a href="logout.php">Salir</a></li>
				</ul>';
		}
		echo '
	</nav>';
}

function displayMenuCliente() {
    echo '
    <nav>
        <ul class="menu">
            <li><a href="image.html" target="contentFrame">Inicio</a></li>
            <li><a href="image.html" target="contentFrame">Configuración</a>
                <ul class="submenu">
                    <li><a href="clientessii.php" target="contentFrame">Ver Clientes SII</a></li>
                    <li><a href="verdirsii.php" target="contentFrame">Ver Direcc. SII</a></li>
                    <li><a href="carga_folios_local.php" target="contentFrame">Subir Folios</a></li>
                    <li><a href="prueba_semilla.php" target="contentFrame">Semillas</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Administrar</a>
                <ul class="submenu">
                    <li><a href="mostrar_usuarios.php" target="contentFrame">Usuarios</a></li>
                    <li><a href="clientes.php" target="contentFrame">Clientes</a></li>
<!--                     <li><a href="direcciones.php" target="contentFrame">Direcciones</a></li>  -->
                    <li><a href="locales.php" target="contentFrame">Locales</a></li>
                    <li><a href="proveedores.php" target="contentFrame">Proveedores</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Productos</a>
                <ul class="submenu">
                    <li><a href="ver_productos.php" target="contentFrame">Productos</a></li>
                    <li><a href="carga_productos.php" target="contentFrame">Cargar Productos</a></li>
                    <li><a href="config_stock.php" target="contentFrame">Configura Stock</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Documentos</a>
                <ul class="submenu">
                    <li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
<!--                <li><a href="puntov2.php" >Punto Atención 2</a></li>                          -->
                    <li><a href="facturas.php" target="contentFrame">Ver Facturas</a></li>
                    <li><a href="boletas.php" target="contentFrame">Ver Boletas</a></li>
                    <li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
                    <li><a href="ncredito.php" target="contentFrame">Nota de Credito</a></li>
                    <li><a href="ver_ncredito.php" target="contentFrame">Ver N.Credito</a></li>
                    <li><a href="puntov_gdespacho.php" target="contentFrame">Guia de Despacho</a></li>
                    <li><a href="guias.php" target="contentFrame">Ver Guias</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">CAJA</a>
                <ul class="submenu">
                    <li><a href="puntov_beta.php" target="contentFrame">CAJA</a></li>
                    <li><a href="abrir_caja.php" target="contentFrame">Abrir Caja</a></li>
                    <li><a href="agregar_gastos.php" target="contentFrame">Ingresar Gasto</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Boletas</a>
                <ul class="submenu">
                    <li><a href="../BE/index.php" target="contentFrame">Boleta Electrónica</a></li>
                </ul>
            </li>';
			$hosting_local = $_SESSION['datos_sesion']['localohosting'];
            if ( $hosting_local == 'local' ) { 
                echo '<li><a href="../crontab/remoto_a_local.php"  target="contentFrame" >Sincronizar</a></li>';
            }
            echo '
            <li><a href="logout.php">Salir</a></li>
        </ul>
    </nav>';
}

function displayMenuClienteVictoria() {
    echo '
    <nav>
        <ul class="menu">
            <li><a href="image.html" target="contentFrame">Inicio</a></li>
            <li><a href="image.html" target="contentFrame">Configuración</a>
                <ul class="submenu">
                    <li><a href="parametros.php" target="contentFrame">Parametros FM</a></li>
                    <li><a href="clientessii.php" target="contentFrame">Ver Clientes SII</a></li>
                    <li><a href="verdirsii.php" target="contentFrame">Ver Direcc. SII</a></li>
                    <li><a href="carga_folios_local.php" target="contentFrame">Subir PFX y Folios</a></li>
                    <li><a href="prueba_semilla.php" target="contentFrame">Semillas</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Administrar</a>
                <ul class="submenu">
                    <li><a href="mostrar_usuarios.php" target="contentFrame">Usuarios</a></li>
                    <li><a href="clientes.php" target="contentFrame">Clientes</a></li>
<!--                     <li><a href="direcciones.php" target="contentFrame">Direcciones</a></li>   -->
                    <li><a href="locales.php" target="contentFrame">Locales</a></li>
                    <li><a href="proveedores.php" target="contentFrame">Proveedores</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Productos</a>
                <ul class="submenu">
                    <li><a href="ver_productos.php" target="contentFrame">Productos</a></li>
                    <li><a href="carga_productos.php" target="contentFrame">Cargar Productos</a></li>
                    <li><a href="config_stock.php" target="contentFrame">Configura Stock</a></li>
                </ul>
            </li>
            <li><a href="image.html" target="contentFrame">Documentos</a>
                <ul class="submenu">
                    <li><a href="puntov.php" target="contentFrame">Punto de Atención</a></li>         
                    <li><a href="punto_atencion.php" target="contentFrame">Toma Pedido</a></li>
                    <li><a href="facturas.php" target="contentFrame">Ver Facturas</a></li>
                    <li><a href="pedidos.php" target="contentFrame">Ver Pedidos</a></li>
                    <li><a href="ncredito.php" target="contentFrame">Nota de Credito</a></li>
                    <li><a href="ver_ncredito.php" target="contentFrame">Ver N.Credito</a></li>
                    <li><a href="puntov_gdespacho.php" target="contentFrame">Guia de Despacho</a></li>
                    <li><a href="guias.php" target="contentFrame">Ver Guias</a></li>
                </ul>
            </li>
            <li><a href="logout.php">Salir</a></li>
        </ul>
    </nav>';
}

function displayMenuConsulta() {
    echo '
    <nav>
        <ul class="menu">
            <li><a href="image.html" target="contentFrame">Inicio</a></li>
            <li><a href="image.html" target="contentFrame">Facturas</a>
                <ul class="submenu">
                    <li><a href="facturas.php" target="contentFrame">Ver Facturas</a></li>
                    <li><a href="boletas.php" target="contentFrame">Ver Boletas</a></li>
                </ul>
            </li>
            <li><a href="logout.php">Salir</a></li>
        </ul>
    </nav>';
}
?>