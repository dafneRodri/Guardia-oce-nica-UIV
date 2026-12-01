<?php
$nombreInstitucion = $configSitio['con_nombre_institucion'] ?? 'Guardia Oceánica, Centro de Conservación Marina.';
$lemaSitio         = $configSitio['con_lema'] ?? 'Por un océano más limpio y una vida marina protegida.';
?>
<footer class="pie-pag">
    <div class="con-pie">
        <p class="tex1">
            <?= htmlspecialchars($nombreInstitucion) ?>
        </p>
        <p class="tex2">
            <?= htmlspecialchars($lemaSitio) ?>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    if (typeof AOS !== 'undefined') {
        AOS.init();
    }

    const btnHamburguesa = document.getElementById("btnHamburguesa");
    const menuNavegacion = document.getElementById("menuNavegacion");

    if (btnHamburguesa && menuNavegacion) {
        btnHamburguesa.addEventListener("click", function () {
            menuNavegacion.classList.toggle("activo");
        });
    }
</script>
</body>
</html>