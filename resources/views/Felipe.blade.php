<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perfil — Felipe Afanador</title>
  <style>
    /* === ESTILOS GENERALES === */
    :root{
      --bg:#0f1724;
      --card:#0b1220;
      --accent:#7c3aed;
      --muted:#94a3b8;
      --glass: rgba(255,255,255,0.04);
      --radius:14px;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(124,58,237,0.08), transparent),
                  linear-gradient(180deg, var(--bg) 0%, #071021 100%);
      color:#e6eef8;
      line-height:1.5;
      padding:32px;
    }

    .container{max-width:1000px;margin:0 auto;display:grid;grid-template-columns: 320px 1fr;gap:28px;align-items:start}
    .card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:var(--radius);padding:20px;box-shadow: 0 6px 24px rgba(2,6,23,0.6);border: 1px solid rgba(255,255,255,0.03)}
    header.card{grid-column:1 / -1;display:flex;gap:18px;align-items:center}
    .avatar{width:84px;height:84px;border-radius:16px;background:linear-gradient(135deg,var(--accent), #2dd4bf);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:28px;color:white;flex:0 0 84px}
    h1{margin:0;font-size:20px}
    .subtitle{color:var(--muted);font-size:13px;margin-top:6px}
    nav{display:flex;gap:8px;margin-top:12px}
    .pill{background:var(--glass);padding:6px 10px;border-radius:999px;font-size:13px;color:var(--muted)}
    .left{display:flex;flex-direction:column;gap:18px}
    .section-title{display:flex;align-items:center;gap:10px;margin-bottom:10px}
    .section-title h2{margin:0;font-size:14px}
    .muted{color:var(--muted);font-size:13px}
    .timeline{display:flex;flex-direction:column;gap:12px}
    .event{background:rgba(255,255,255,0.02);padding:12px;border-radius:10px;border:1px solid rgba(255,255,255,0.02)}
    .event h3{margin:0;font-size:14px}
    .event p{margin:6px 0 0;color:var(--muted);font-size:14px}
    .main{display:flex;flex-direction:column;gap:18px}
    .row{display:flex;gap:14px;align-items:flex-start}
    .col{flex:1}
    .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
    .stat{background:linear-gradient(180deg, rgba(255,255,255,0.012), transparent);padding:12px;border-radius:10px;text-align:center}
    .stat strong{display:block;font-size:18px}
    .stat span{font-size:13px;color:var(--muted)}
    footer{grid-column:1 / -1;margin-top:8px;text-align:center;color:var(--muted);font-size:13px}
    @media (max-width:880px){.container{grid-template-columns:1fr;padding:0 8px}}
  </style>
</head>
<body>
  <div class="container">
    
    <!-- === CABECERA === -->
    <header class="card">
      <div class="avatar">FA</div>
      <div style="flex:1">
        <h1>Felipe Afanador</h1>
        <div class="subtitle">Estudiante de Ingeniería de Sistemas — UNAB</div>
        <nav>
          <div class="pill">Interés: Desarrollo de videojuegos</div>
          <div class="pill">Meta: Intercambio internacional</div>
        </nav>
      </div>
      <div style="text-align:right">
        <div class="muted">Semestre</div>
        <div style="font-weight:700;font-size:18px">5°</div>
      </div>
    </header>

    <!-- === DATOS PERSONALES === -->
    <aside class="card left">
      <div>
        <div class="section-title"><h2>Datos personales</h2></div>
        <div class="muted">Nombre</div>
        <div style="font-weight:600">Felipe Afanador</div>

        <div style="height:12px"></div>
        <div class="muted">Lugar de nacimiento</div>
        <div style="font-weight:600">Bucaramanga — Hospital La Comuneros</div>
        <div class="muted" style="margin-top:6px">Antecedentes familiares</div>
        <div style="font-size:14px;color:var(--muted)">Mi familia materna nació y se crió en Bogotá; mi familia paterna es de Bucaramanga.</div>
      </div>

      <!-- === ¿QUÉ HAGO? === -->
      <div>
        <div class="section-title"><h2>Resumen</h2></div>
        <div class="muted">¿Qué hago?</div>
        <div style="font-weight:600">Estudio Ingeniería de Sistemas en la UNAB (5 semestres). En mis ratos libres investigo y estudio desarrollo de videojuegos.</div>
      </div>

      <!-- === METAS === -->
      <div>
        <div class="section-title"><h2>Metas</h2></div>
        <ul style="margin:0;padding-left:18px;color:var(--muted)">
          <li>Hacer un intercambio internacional el próximo semestre.</li>
          <li>Graduarme de la UNAB.</li>
          <li>Desarrollar y gestionar modelos de análisis de datos en el ejercicio profesional.</li>
        </ul>
      </div>

      <!-- === EXPERIENCIAS LABORALES === -->
      <div>
        <div class="section-title"><h2>Experiencias laborales</h2></div>
        <div class="muted">Ninguna</div>
      </div>
    </aside>

    <!-- === SECCIONES PRINCIPALES (NIÑEZ, ADOLESCENCIA, ETC.) === -->
    <main class="card main">

      <!-- NIÑEZ -->
      <section>
        <div class="section-title"><h2>Niñez</h2></div>
        <div class="timeline">
          <div class="event">
            <h3>Vida temprana en Bucaramanga</h3>
            <p>Toda mi niñez la viví en Bucaramanga junto a mi familia paterna. Estudié en el FCUIS, donde dieron forma a mis primeros intereses académicos y sociales.</p>
          </div>
        </div>
      </section>

      <!-- ADOLESCENCIA -->
      <section>
        <div class="section-title"><h2>Adolescencia</h2></div>
        <div class="timeline">
          <div class="event">
            <h3>San Pedro Claver — Formación secundaria</h3>
            <p>Tuve una adolescencia tranquila y amorosa, estudiando en el Colegio San Pedro Claver. Estos años me prepararon para ingresar a la UNAB.</p>
          </div>
        </div>
      </section>

      <!-- EDUCACIÓN ACTUAL Y ACTIVIDADES -->
      <section>
        <div class="section-title"><h2>Educación actual y actividades</h2></div>
        <div class="row">
          <div class="col">
            <p class="muted">Actualmente:</p>
            <p>Estudio Ingeniería de Sistemas en la Universidad Autónoma de Bucaramanga (UNAB), cursando el quinto semestre. Paralelamente dedico tiempo a la investigación y a aprender sobre desarrollo de videojuegos y análisis de datos.</p>
          </div>
          <div class="col">
            <div class="stats">
              <div class="stat"><strong>5°</strong><span>Semestre</span></div>
              <div class="stat"><strong>UNAB</strong><span>Universidad</span></div>
              <div class="stat"><strong>Videojuegos</strong><span>Interés</span></div>
            </div>
          </div>
        </div>
      </section>

      <!-- PLANES Y METAS CONCRETAS -->
      <section>
        <div class="section-title"><h2>Planes y metas concretas</h2></div>
        <div class="timeline">
          <div class="event">
            <h3>Intercambio internacional</h3>
            <p>Meta próxima: realizar un intercambio internacional el siguiente semestre para adquirir experiencia internacional y complementar mi formación.</p>
          </div>
          <div class="event">
            <h3>Trayectoria profesional</h3>
            <p>Quiero graduarme y ejercer la profesión centrado en la creación y manejo de modelos de análisis de datos, con un enfoque aplicado a videojuegos o productos digitales.</p>
          </div>
        </div>
      </section>

    </main>

    <!-- === PIE DE PÁGINA === -->
    <footer class="muted">Diseñado con ♥ — perfil simple en HTML5</footer>
  </div>
</body>
</html>