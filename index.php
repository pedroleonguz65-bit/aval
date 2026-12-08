<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lo Verificable — Portal de criterios IA</title>
<meta name="description" content="Portal de consulta sobre uso responsable de IA generativa en el trabajo y los estudios. Criterios documentados, herramientas y verificación.">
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
header .inner { display: flex; align-items: center; justify-content: space-between; }
.logo {
  font-weight: 800;
  font-size: 1.35rem;
  color: var(--navy);
  letter-spacing: -0.5px;
}
.logo span { color: var(--blue); }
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
  padding: 70px 0 50px;
  text-align: center;
}
.hero h1 {
  font-size: clamp(2.2rem, 5vw, 3.2rem);
  font-weight: 800;
  margin-bottom: 12px;
  letter-spacing: -1px;
}
.hero p { font-size: 1.15rem; opacity: 0.92; max-width: 640px; margin: 0 auto 28px; }
.search-box {
  max-width: 560px;
  margin: 0 auto;
  display: flex;
  background: white;
  border-radius: 50px;
  overflow: hidden;
  box-shadow: 0 8px 30px rgba(0,0,0,.15);
}
.search-box input {
  flex: 1;
  border: none;
  padding: 16px 24px;
  font-size: 1rem;
  outline: none;
  color: var(--navy);
}
.search-box button {
  background: var(--blue-light);
  border: none;
  padding: 0 28px;
  font-weight: 700;
  color: var(--navy);
  cursor: pointer;
}
.categories {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 16px;
  margin: -30px auto 40px;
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
.tool img { width: 72px; height: 72px; object-fit: cover; border-radius: 10px; margin-bottom: 12px; }
button.primary, .btn-primary {
  background: var(--blue);
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  width: 100%;
  margin-top: 8px;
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
}

/* Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 22, 53, 0.55);
  backdrop-filter: blur(4px);
  z-index: 9999;
  display: flex;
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
  font-family: 'Segoe UI', system-ui, sans-serif;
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
  margin-right: 10px;
  vertical-align: middle;
}
.modal h2 {
  display: inline;
  font-size: 1.45rem;
  color: #001635;
  font-weight: 700;
  margin: 0;
  vertical-align: middle;
}
.modal .body {
  margin: 18px 0 22px;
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
  justify-content: center;
  margin-top: 24px;
  width: 100%;
}
.modal-buttons .modal-btn {
  flex: 1 1 0;
  width: 50%;
  max-width: 50%;
  padding: 13px 10px !important;
  border-radius: 50px !important;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  border: 2px solid transparent;
  min-width: 0;
  text-align: center;
  transition: all 0.15s ease;
  box-sizing: border-box;
}
.modal-buttons .modal-btn.primary {
  background: #5DBAEB !important;
  color: #001635 !important;
  border-color: #5DBAEB !important;
}
.modal-buttons .modal-btn.primary:hover { 
  background: #4aa8d8 !important; 
  border-color: #4aa8d8 !important;
}
.modal-buttons .modal-btn.secondary {
  background: #FFFFFF !important;
  color: #001635 !important;
  border: 2px solid #CBD5E1 !important;
}
.modal-buttons .modal-btn.secondary:hover { 
  background: #F8FAFC !important; 
  border-color: #94A3B8 !important;
}
</style>
</head>
<body>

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

<!-- Aquí va el resto del contenido del portal (hero, módulos, herramientas, glosario, FAQ, nosotros, footer) -->
<!-- ... (el HTML del portal se mantiene igual que antes) ... -->

<script>
function decide() {
  const task = document.getElementById('task').value.trim().toLowerCase();
  const el = document.getElementById('decision');
  el.style.display = 'block';
  if (!task) { el.innerHTML = 'Escribe una tarea.'; return; }
  if (/resumir|formato|título|titulo|limpiar/.test(task)) {
    el.innerHTML = '<strong style="color:var(--success)">Delegar</strong> (con revisión). Transformación de material controlado.';
  } else if (/decisión|decision|persona|contratar|evaluar|despido/.test(task)) {
    el.innerHTML = '<strong style="color:var(--danger)">No delegar</strong>. Decisión sobre personas.';
  } else {
    el.innerHTML = '<strong style="color:var(--warning)">Delegar con revisión</strong>. Verifica fuentes.';
  }
}

function checkData() {
  const text = document.getElementById('textcheck').value;
  const el = document.getElementById('checkresult');
  el.style.display = 'block';
  const found = [];
  if (/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i.test(text)) found.push('Correo');
  if (/(\+?\d{1,3}[-.\s]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}/.test(text)) found.push('Teléfono');
  if (/\b\d{8,12}\b/.test(text)) found.push('Posible documento');
  if (/salud|diagnóstico|diagnostico|enfermedad/i.test(text)) found.push('Datos de salud');
  el.innerHTML = found.length
    ? '<strong style="color:var(--danger)">Detectado:</strong> ' + found.join(', ')
    : '<strong style="color:var(--success)">Sin patrones evidentes.</strong> No garantiza ausencia de datos identificables.';
}

function closeModal() {
  document.getElementById('cookieModal').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('cookieModal').style.display = 'flex';
});
</script>

</body>
</html>
