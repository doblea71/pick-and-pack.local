<?php
function displayMenu() {
    echo '
    <nav>
        <ul class="menu">
            <li><a href="image.html" target="contentFrame">Inicio</a></li>
            <li><a href="#">Administrar</a>
                <ul class="submenu">
                    <li><a href="../mantenedor/mostrar_clientes.php" target="contentFrame">Clientes</a></li>
                    <li><a href="../mantenedor/mostrar_locales.php" target="contentFrame">Locales</a></li>
                    <li><a href="../mantenedor/mostrar_usuarios.php" target="contentFrame">Usuarios</a></li>
                </ul>
            </li>
            <li><a href="#">Inventario</a>
                <ul class="submenu">
                    <li><a href="../mantenedor/muestra_inventarios.php" target="contentFrame">Inventarios</a></li>
                    <li><a href="../mantenedor/mostrar_maestros.php" target="contentFrame">Maestros</a></li>
                    <li><a href="../mantenedor/mostrar_teorico.php" target="contentFrame">Teoricos</a></li>
                    <li><a href="../mantenedor/mostrar_auditores.php" target="contentFrame">Auditores</a></li>
                    <li><a href="../mantenedor/muestra_nomzona.php" target="contentFrame">Nombre Zonas</a></li>
                    <li><a href="../mantenedor/mostrar_zonas.php" target="contentFrame">Zonas</a></li>
                    <li><a href="../mantenedor/muestra_captura.php" target="contentFrame">Capturas</a></li>
                </ul>
            </li>
            <li><a href="logout.php">Salir</a></li>
        </ul>
    </nav>';
}
?>