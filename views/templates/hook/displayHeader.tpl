{**
 * Template para hook displayHeader
 * Arregla el viewport y añade scripts de accesibilidad
 *}

<script>
// 9.1.4.4 - Arreglar viewport para permitir zoom
document.addEventListener("DOMContentLoaded", function() {
    var viewport = document.querySelector("meta[name=viewport]");
    if (viewport) {
        viewport.setAttribute("content", "width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes");
    }
});
</script>

<style>
/* Estilos inline críticos */
.skip-link {
    position: absolute;
    left: -10000px;
    top: auto;
    width: 1px;
    height: 1px;
    overflow: hidden;
}

.skip-link:focus {
    position: fixed;
    left: 10px;
    top: 10px;
    width: auto;
    height: auto;
    background: #000;
    color: #fff;
    padding: 10px 20px;
    z-index: 10000;
}
</style>