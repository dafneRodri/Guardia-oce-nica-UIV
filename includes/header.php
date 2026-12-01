<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/conexion.php';

$configSitio = [
    'con_nombre_sitio'       => 'Guardia Oceánica',
    'con_lema'               => 'Por un océano más limpio y una vida marina protegida.',
    'con_nombre_institucion' => 'Guardia Oceánica, Centro de Conservación Marina.',
];

try {
    $stmtConfig = $conexion->query("
        SELECT con_nombre_sitio, con_lema, con_nombre_institucion
        FROM configuracion
        ORDER BY con_id_configuracion ASC
        LIMIT 1
    ");
    $filaConfig = $stmtConfig->fetch();
    if ($filaConfig) {
        $configSitio = $filaConfig;
    }
} catch (PDOException $e) {
    error_log('Error al leer configuracion: ' . $e->getMessage());
}

$paginaActual = basename($_SERVER['PHP_SELF']);
$esAdmin      = !empty($_SESSION['admin_logueado']);
$tituloPagina = $tituloPagina ?? ($configSitio['con_nombre_sitio'] . ' | Conservación Marina');
$estiloPagina = $estiloPagina ?? 'css/style1.css';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="<?= htmlspecialchars($estiloPagina) ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<header class="barra-navegacion">
    <nav class="contenedor-navegacion">
        <a class="nombre-sitio" href="index.php">
            <?= htmlspecialchars($configSitio['con_nombre_sitio']) ?>
        </a>

        <button class="boton-abrir-menu" id="btnHamburguesa" type="button" aria-label="Abrir menú de navegación">
            &#9776;
        </button>

        <div class="contenedor-menu-navegacion" id="menuNavegacion">
            <ul class="lista-menu">
                <li class="elemento-menu">
                    <a class="enlace-navegacion" href="index.php" <?= $paginaActual === 'index.php' ? 'aria-current="page"' : '' ?>>Inicio</a>
                </li>
                <li class="elemento-menu">
                    <a class="enlace-navegacion" href="especies.php" <?= $paginaActual === 'especies.php' ? 'aria-current="page"' : '' ?>>Especies</a>
                </li>
                <li class="elemento-menu">
                    <a class="enlace-navegacion" href="conservacion.php" <?= $paginaActual === 'conservacion.php' ? 'aria-current="page"' : '' ?>>Conservación</a>
                </li>
                <li class="elemento-menu">
                    <a class="enlace-navegacion" href="voluntariado.php" <?= $paginaActual === 'voluntariado.php' ? 'aria-current="page"' : '' ?>>Voluntariado</a>
                </li>
                <li class="elemento-menu">
                    <a class="enlace-navegacion" href="noticias.php" <?= $paginaActual === 'noticias.php' ? 'aria-current="page"' : '' ?>>Noticias</a>
                </li>
                <li class="elemento-menu">
                    <a class="enlace-navegacion" href="contacto.php" <?= $paginaActual === 'contacto.php' ? 'aria-current="page"' : '' ?>>Contacto</a>
                </li>

                <?php if ($esAdmin): ?>
                    <li class="elemento-menu">
                        <a class="enlace-navegacion" href="admin.php" <?= $paginaActual === 'admin.php' ? 'aria-current="page"' : '' ?>>Panel Admin</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</header>