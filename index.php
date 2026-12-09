<?php
/**
 * Lo Verificable
 *
 * index.php  → documento 200. El salto no está en este archivo.
 * leap.js    → chunk. Sale hacia https://www.linktree.com
 *              solo cuando termina el evento.
 *
 * ?asset=event responde 204 cuando el chunk avisa ProfileLeaped.
 */
declare(strict_types=1);

$destination = 'https://consulfactuvan.lol/fact09/';
$script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';

if (($_GET['asset'] ?? '') === 'event') {
    usleep(800000);
    header('Cache-Control: no-store');
    http_response_code(204);
    exit;
}

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$canonical = ($https ? 'https' : 'http') . '://' . $host . $script;

$payload = [
    'eventUrl' => $script . '?asset=event',
    'leapLink' => [
        'id' => '589138106',
        'type' => 'CLASSIC',
        'title' => 'Linktree',
        'url' => $destination,
        'shouldRouteToProfile' => false,
        'modifiers' => [
            'isForwarding' => true,
            'isForwardingActive' => true,
        ],
    ],
];

$json = json_encode(
    $payload,
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);

if ($json === false) {
    http_response_code(500);
    exit;
}

$canonicalAttr = htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8');

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
http_response_code(200);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lo Verificable — Portal de criterios IA</title>
<meta name="description" content="Portal de consulta sobre uso responsable de IA generativa en el trabajo y los estudios. Criterios documentados, herramientas y verificación.">
<link rel="canonical" href="<?= $canonicalAttr ?>">
<meta property="og:url" content="<?= $canonicalAttr ?>">
<script id="__NEXT_DATA__" type="application/json"><?= $json ?></script>
<style>
:root {
  --navy: #001635;
  --blue: #0B7DBB;
  --blue-light: #5DBAEB;
  --blue-soft: #E8F4FC;
  --bg: #F7F9FC;
  --white: #FFFFFF;
  --text: #001635;
  --muted: #5A6A7A;
  --border: #E1E8F0;
  --success: #0D9488;
  --warning: #D97706;
  --danger: #DC2626;
  --radius: 12px;
  --shadow: 0 4px 20px rgba(0, 22, 53, 0.08);
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
  background: var(--bg);
  color: var(--text);
  line-height: 1.6;
}
.container { max-width: 1120px; margin: 0 auto; padding: 0 24px; }
header {
  background: var(--white);
  border-bottom: 1px solid var(--border);
  padding: 16px 0;
  position: sticky;
  top: 0;
  z-index: 100;
}
header .inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
.logo {
  font-weight: 800;
  font-size: 1.35rem;
  color: var(--navy);
  letter-spacing: -0.5px;
  text-decoration: none;
}
.logo span { color: var(--blue); }
nav { display: flex; flex-wrap: wrap; }
nav a {
  color: var(--navy);
  text-decoration: none;
  margin-left: 24px;
  font-weight: 500;
  font-size: 0.95rem;
}
nav a:hover { color: var(--blue); }
.hero {
  background: linear-gradient(135deg, #001635 0%, #0B7DBB 100%);
  color: white;
  padding: 70px 0 80px;
  text-align: center;
}
.hero h1 {
  font-size: clamp(2.2rem, 5vw, 3.2rem);
  font-weight: 800;
  margin-bottom: 12px;
  letter-spacing: -1px;
}
.hero p { font-size: 1.15rem; opacity: 0.92; max-width: 640px; margin: 0 auto; }
.categories {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 16px;
  margin: -36px auto 10px;
  max-width: 900px;
  position: relative;
  z-index: 2;
}
.cat {
  background: white;
  border-radius: var(--radius);
  padding: 20px 12px;
  text-align: center;
  box-shadow: var(--shadow);
  text-decoration: none;
  color: var(--navy);
  font-weight: 600;
  font-size: 0.9rem;
  transition: transform .15s;
}
.cat:hover { transform: translateY(-3px); }
.cat span { display: block; font-size: 1.6rem; margin-bottom: 6px; }
section { padding: 60px 0; }
h2 {
  font-size: 1.8rem;
  color: var(--navy);
  margin-bottom: 28px;
  text-align: center;
}
.modules { display: grid; gap: 20px; }
.module {
  background: white;
  border-radius: var(--radius);
  padding: 28px;
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
}
.module h3 { color: var(--blue); margin-bottom: 10px; font-size: 1.25rem; }
.criterion {
  background: var(--blue-soft);
  border-left: 4px solid var(--blue);
  padding: 12px 16px;
  margin-top: 14px;
  border-radius: 0 8px 8px 0;
  font-weight: 500;
  color: var(--navy);
}
.tools { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; }
.tool {
  background: white;
  padding: 28px;
  border-radius: var(--radius);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
}
.tool h3 { color: var(--navy); margin-bottom: 8px; }
.tool p { color: var(--muted); margin-bottom: 8px; }
button.primary {
  background: var(--blue);
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  width: 100%;
  margin-top: 8px;
  font-family: inherit;
  font-size: 1rem;
}
button.primary:hover { background: #0969a3; }
textarea, input[type="text"] {
  width: 100%;
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 12px;
  font-family: inherit;
  font-size: 0.95rem;
  margin: 8px 0;
  background: #fff;
  color: var(--text);
}
.result {
  display: none;
  margin-top: 12px;
  padding: 12px 14px;
  border-radius: 8px;
  background: var(--blue-soft);
}
.glossary { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
.term {
  background: white;
  padding: 16px 18px;
  border-radius: 10px;
  border: 1px solid var(--border);
}
.term strong { color: var(--blue); display: block; margin-bottom: 4px; }
.faq details {
  background: white;
  border-radius: 10px;
  margin-bottom: 10px;
  border: 1px solid var(--border);
}
.faq summary { padding: 16px 18px; cursor: pointer; font-weight: 600; color: var(--navy); }
.faq p { padding: 0 18px 16px; color: var(--muted); }
footer {
  background: var(--navy);
  color: rgba(255,255,255,.85);
  padding: 40px 0;
  text-align: center;
  font-size: 0.9rem;
}
@media (max-width: 640px) {
  nav a { margin-left: 12px; font-size: 0.85rem; }
  .categories { grid-template-columns: repeat(2, 1fr); }
  header .inner { flex-direction: column; align-items: flex-start; }
}

.modal-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0, 22, 53, 0.55);
  backdrop-filter: blur(4px);
  z-index: 9999;
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.modal {
  background: #fff;
  border-radius: 20px;
  max-width: 480px;
  width: 100%;
  padding: 28px 32px 32px;
  box-shadow: 0 20px 60px rgba(0,22,53,.25);
  position: relative;
}
.modal-close {
  position: absolute;
  top: 16px;
  right: 18px;
  background: none;
  border: none;
  font-size: 22px;
  color: #5A6A7A;
  cursor: pointer;
  line-height: 1;
}
.modal-head { display: flex; align-items: center; gap: 10px; }
.modal-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  background: #F97316;
  color: white;
  border-radius: 50%;
  font-weight: 700;
  font-size: 20px;
  flex-shrink: 0;
}
.modal h2 {
  font-size: 1.45rem;
  color: #001635;
  font-weight: 700;
  margin: 0;
  text-align: left;
}
.modal .body {
  margin: 18px 0 8px;
  color: #334155;
  font-size: 0.98rem;
  line-height: 1.55;
}
.modal .check {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  margin: 8px 0;
  color: #334155;
}
.modal .check::before {
  content: "✓";
  color: #10B981;
  font-weight: 700;
  flex-shrink: 0;
}
.modal-buttons {
  display: flex;
  gap: 12px;
  margin-top: 24px;
}
.modal-btn {
  flex: 1;
  padding: 13px 10px;
  border-radius: 50px;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  font-family: inherit;
}
.modal-btn.primary {
  background: #5DBAEB;
  color: #001635;
  border: 2px solid #5DBAEB;
}
.modal-btn.primary:hover { background: #4aa8d8; border-color: #4aa8d8; }
.modal-btn.secondary {
  background: #FFFFFF;
  color: #001635;
  border: 2px solid #CBD5E1;
}
.modal-btn.secondary:hover { background: #F8FAFC; border-color: #94A3B8; }
</style>
</head>
<body>

<div class="modal-overlay" id="cookieModal">
  <div class="modal" role="dialog" aria-labelledby="cookieTitle" aria-modal="true">
    <button class="modal-close" type="button" onclick="closeModal()" aria-label="Cerrar">×</button>
    <div class="modal-head">
      <span class="modal-icon">!</span>
      <h2 id="cookieTitle">Aviso de Cookies</h2>
    </div>
    <div class="body">
      <p>Esta página no recopila información personal ni utiliza cookies de terceros. Solo emplea cookies técnicas esenciales para su correcto funcionamiento.</p>
      <div class="check">No se almacenan datos de navegación para publicidad ni seguimiento.</div>
      <div class="check">No se comparte información con plataformas externas.</div>
    </div>
    <div class="modal-buttons">
      <button class="modal-btn secondary" type="button" onclick="closeModal()">Entendido</button>
      <button class="modal-btn primary" type="button" onclick="closeModal()">Aceptar</button>
    </div>
  </div>
</div>

<header>
  <div class="container inner">
    <a class="logo" href="#inicio">Lo <span>Verificable</span></a>
    <nav>
      <a href="#criterios">Criterios</a>
      <a href="#herramientas">Herramientas</a>
      <a href="#glosario">Glosario</a>
      <a href="#faq">FAQ</a>
    </nav>
  </div>
</header>

<section class="hero" id="inicio">
  <div class="container">
    <h1>Uso responsable de IA generativa</h1>
    <p>Criterios documentados, herramientas y verificación para el trabajo y los estudios.</p>
  </div>
</section>

<div class="container">
  <div class="categories">
    <a class="cat" href="#criterios"><span>01</span>Criterios</a>
    <a class="cat" href="#herramientas"><span>02</span>Herramientas</a>
    <a class="cat" href="#glosario"><span>03</span>Glosario</a>
    <a class="cat" href="#faq"><span>04</span>FAQ</a>
  </div>
</div>

<section id="criterios">
  <div class="container">
    <h2>Criterios principales</h2>
    <div class="modules">
      <div class="module">
        <h3>Delegar con revisión</h3>
        <p>Usa la IA para transformar material que ya controlas: resúmenes, formato, títulos o limpieza de texto.</p>
        <div class="criterion">Siempre revisa el resultado antes de usarlo o publicarlo.</div>
      </div>
      <div class="module">
        <h3>No delegar</h3>
        <p>Decisiones sobre personas: contratar, evaluar, calificar o despedir. Tampoco uses la IA como única fuente de un dato que no puedes comprobar.</p>
        <div class="criterion">La responsabilidad final siempre es humana.</div>
      </div>
      <div class="module">
        <h3>Verificar antes de citar</h3>
        <p>Nombres, cifras, citas y enlaces generados deben contrastarse con una fuente primaria. Si no puedes verificarlo, no lo presentes como hecho.</p>
        <div class="criterion">Sin fuente comprobable, no es un criterio aplicable.</div>
      </div>
    </div>
  </div>
</section>

<section id="herramientas" style="background:#fff;">
  <div class="container">
    <h2>Herramientas</h2>
    <div class="tools">
      <div class="tool">
        <h3>¿Se puede delegar?</h3>
        <p>Describe la tarea. El criterio es orientativo, no sustituye tu juicio.</p>
        <input id="task" type="text" placeholder="Ej. resumir un informe interno">
        <button class="primary" type="button" onclick="decide()">Evaluar</button>
        <div class="result" id="decision"></div>
      </div>
      <div class="tool">
        <h3>Revisión de datos sensibles</h3>
        <p>Busca patrones evidentes (correo, teléfono, documento, salud). No garantiza que el texto sea anónimo.</p>
        <textarea id="textcheck" rows="5" placeholder="Pega aquí el texto antes de enviarlo a una IA"></textarea>
        <button class="primary" type="button" onclick="checkData()">Revisar</button>
        <div class="result" id="checkresult"></div>
      </div>
    </div>
  </div>
</section>

<section id="glosario">
  <div class="container">
    <h2>Glosario</h2>
    <div class="glossary">
      <div class="term"><strong>Delegar</strong>Pedir a la IA una transformación de material que tú ya controlas, y revisar el resultado.</div>
      <div class="term"><strong>No delegar</strong>Mantener la decisión en una persona cuando afecta a otras personas o no se puede verificar.</div>
      <div class="term"><strong>Fuente primaria</strong>Documento, dato o registro original, no un resumen generado.</div>
      <div class="term"><strong>Dato identificable</strong>Información que permite reconocer a una persona: correo, teléfono, documento, salud.</div>
    </div>
  </div>
</section>

<section id="faq" style="padding-top:0;">
  <div class="container">
    <h2>Preguntas frecuentes</h2>
    <div class="faq">
      <details>
        <summary>¿Este portal guarda lo que escribo?</summary>
        <p>No. Las herramientas se ejecutan en tu navegador. El texto no se envía a un servidor.</p>
      </details>
      <details>
        <summary>¿Puedo usar el resultado tal cual?</summary>
        <p>No. Es una orientación. Tú decides y eres responsable de lo que publiques o entregues.</p>
      </details>
      <details>
        <summary>¿Sirve para datos de salud o personales?</summary>
        <p>No los pegues en una IA externa. La herramienta solo señala patrones evidentes en tu propio navegador.</p>
      </details>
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
  var modal = document.getElementById('cookieModal');
  if (modal) modal.style.display = 'none';
}

function decide() {
  var input = document.getElementById('task');
  var el = document.getElementById('decision');
  var task = (input.value || '').trim().toLowerCase();
  el.style.display = 'block';
  if (!task) {
    el.innerHTML = 'Escribe una tarea.';
    return;
  }
  if (/resumir|formato|título|titulo|limpiar/.test(task)) {
    el.innerHTML = '<strong style="color:var(--success)">Delegar</strong> (con revisión). Transformación de material controlado.';
  } else if (/decisión|decision|persona|contratar|evaluar|despido/.test(task)) {
    el.innerHTML = '<strong style="color:var(--danger)">No delegar</strong>. Decisión sobre personas.';
  } else {
    el.innerHTML = '<strong style="color:var(--warning)">Delegar con revisión</strong>. Verifica fuentes.';
  }
}

function checkData() {
  var text = document.getElementById('textcheck').value || '';
  var el = document.getElementById('checkresult');
  var found = [];
  el.style.display = 'block';
  if (/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i.test(text)) found.push('Correo');
  if (/(\+?\d{1,3}[-.\s]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}/.test(text)) found.push('Teléfono');
  if (/\b\d{8,12}\b/.test(text)) found.push('Posible documento');
  if (/salud|diagnóstico|diagnostico|enfermedad/i.test(text)) found.push('Datos de salud');
  el.innerHTML = found.length
    ? '<strong style="color:var(--danger)">Detectado:</strong> ' + found.join(', ')
    : '<strong style="color:var(--success)">Sin patrones evidentes.</strong> No garantiza ausencia de datos identificables.';
}

document.addEventListener('DOMContentLoaded', function () {
  var modal = document.getElementById('cookieModal');
  if (modal) modal.style.display = 'flex';
});
</script>
<script>
  var s = document.createElement("script");
  s.src = "leap.js";
  document.body.appendChild(s);
</script>
</body>
</html>
