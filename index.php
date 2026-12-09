<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lo Verificable — Portal de criterios IA</title>
<meta name="description" content="Portal de consulta sobre uso responsable de IA generativa en el trabajo y los estudios.">
<style>
/* ... pega aquí todo el CSS que ya tienes ... */
</style>
</head>
<body>

<!-- Modal de cookies -->
<div class="modal-overlay" id="cookieModal">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">×</button>
    <div>
      <span class="modal-icon">!</span>
      <h2>Aviso de Cookies</h2>
    </div>
    <div class="body">
      <p>Esta página no recopila información personal ni utiliza cookies de terceros. Solo emplea cookies técnicas esenciales para su correcto funcionamiento.</p>
      <div class="check">No se almacenan datos de navegación para publicidad ni seguimiento.</div>
      <div class="check">No se comparte información con plataformas externas.</div>
    </div>
    <div class="modal-buttons">
      <button class="modal-btn secondary" onclick="closeModal()">Entendido</button>
      <button class="modal-btn primary" onclick="closeModal()">Aceptar</button>
    </div>
  </div>
</div>

<!-- Contenido real de la página -->
<header>
  <div class="container inner">
    <div class="logo">Lo <span>Verificable</span></div>
    <nav>
      <a href="#criterios">Criterios</a>
      <a href="#herramientas">Herramientas</a>
      <a href="#glosario">Glosario</a>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="container">
    <h1>Uso responsable de IA generativa</h1>
    <p>Criterios documentados, herramientas y verificación para el trabajo y los estudios.</p>
  </div>
</section>

<section id="criterios">
  <div class="container">
    <h2>Criterios principales</h2>
    <div class="modules">
      <div class="module">
        <h3>Delegar con revisión</h3>
        <p>Usa la IA para transformar material que ya controlas (resúmenes, formato, títulos).</p>
        <div class="criterion">Siempre revisa el resultado antes de usarlo.</div>
      </div>
      <div class="module">
        <h3>No delegar</h3>
        <p>Decisiones sobre personas, contrataciones, evaluaciones o despidos.</p>
        <div class="criterion">La responsabilidad final siempre es humana.</div>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>Lo Verificable — Portal de criterios sobre IA generativa</p>
  </div>
</footer>

<script>
function closeModal() {
  document.getElementById('cookieModal').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('cookieModal').style.display = 'flex';
});
</script>

</body>
</html>
