<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perfil — Felipe Afanador</title>
  <style>
    :root{
      --bg:#0f1724; /* deep navy */
      --card:#0b1220;
      --accent:#7c3aed; /* purple */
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
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      line-height:1.5;
      padding:32px;
    }

    .container{
      max-width:1000px;
      margin:0 auto;
      display:grid;
      grid-template-columns: 320px 1fr;
      gap:28px;
      align-items:start;
    }

    .card{
      background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:var(--radius);
      padding:20px;
      box-shadow: 0 6px 24px rgba(2,6,23,0.6);
      border: 1px solid rgba(255,255,255,0.03);
    }

    header.card{
      grid-column:1 / -1;
      display:flex;
      gap:18px;
      align-items:center;
    }

    .avatar{
      width:84px;
      height:84px;
      border-radius:16px;
      background:linear-gradient(135deg,var(--accent), #2dd4bf);
      display:flex;align-items:center;justify-content:center;
      font-weight:700;font-size:28px;color:white;
      flex:0 0 84px;
      box-shadow:0 6px 20px rgba(124,58,237,0.18), inset 0 -6px 18px rgba(0,0,0,0.2);
    }

    h1{margin:0;font-size:20px}
    .subtitle{color:var(--muted);font-size:13px;margin-top:6px}

    nav{display:flex;gap:8px;margin-top:12px}
    .pill{background:var(--glass);padding:6px 10px;border-radius:999px;font-size:13px;color:var(--muted)}

    .left{
      display:flex;flex-direction:column;gap:18px;
    }

    .section-title{display:flex;align-items:center;gap:10px;margin-bottom:10px}
    .section-title h2{margin:0;font-size:14px}
    .muted{color:var(--muted);font-size:13px}

    .timeline{display:flex;flex-direction:column;gap:12px}
    .event{background:rgba(255,255,255,0.02);padding:12px;border-radius:10px;border:1px solid rgba(255,255,255,0.02)}
    .event h3{margin:0;font-size:14px}
    .event p{margin:6px 0 0;color:var(--muted);font-size:14px}

    .main{
      display:flex;flex-direction:column;gap:18px;
    }

    .row{display:flex;gap:14px;align-items:flex-start}
    .col{flex:1}

    .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
    .stat{background:linear-gradient(180deg, rgba(255,255,255,0.012), transparent);padding:12px;border-radius:10px;text-align:center}
    .stat strong{display:block;font-size:18px}
    .stat span{font-size:13px;color:var(--muted)}

    footer{grid-column:1 / -1;margin-top:8px;text-align:center;color:var(--muted);font-size:13px}

    @media (max-width:880px){
      .container{grid-template-columns:1fr; padding:0 8px}
      header.card{flex-direction:row}
    }
  </style>
</head>
<body>
  <div class="container">
    <header class="card">
      <div class="avatar">FA</div>
      <div style="flex:1">
        <h1>Felipe Afanador</h1>
        
</body>
</html>
