<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','SweetCrumbs Bakery')</title>
  <style>
    :root{--bg:#ffffff;--text:#1f2937;--muted:#f8fafc;--border:#e5e7eb;--primary:#7c3aed;--primary-600:#6d28d9}
    *{box-sizing:border-box} html,body{height:100%}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:var(--bg);color:var(--text)}
    a{text-decoration:none;color:inherit}
    .container{max-width:1080px;margin:0 auto;padding:24px}
    .btn{display:inline-block;padding:10px 16px;border:1px solid var(--border);border-radius:999px;background:var(--muted);transition:.15s}
    .btn:hover{border-color:var(--primary);box-shadow:0 0 0 3px rgba(124,58,237,.15)}
    .btn-primary{background:var(--primary);color:#fff;border-color:var(--primary)}
    .btn-primary:hover{background:var(--primary-600)}
    .grid{display:grid;gap:12px}
    @media(min-width:640px){.grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr));}}
    @media(min-width:940px){.grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr));}}
    .card{border:1px solid var(--border);border-radius:16px;background:#fff}
    .hero{position:relative;isolation:isolate;border-radius:20px;overflow:hidden;border:1px solid var(--border)}
    .hero img{width:100%;height:360px;object-fit:cover;display:block;filter:brightness(0.9)}
    .hero-overlay{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
      background:linear-gradient(to top, rgba(255,255,255,.75), rgba(255,255,255,.15));}
    .hero-title{font-size:clamp(28px,4vw,44px);font-weight:800;letter-spacing:.4px;text-align:center}
    .hero-sub{font-size:clamp(14px,2vw,18px);opacity:.8;text-align:center;margin-top:6px}
    .pill{padding:10px 14px;border:1px solid var(--border);border-radius:999px;background:#fff;text-align:center}
    .footer{font-size:13px;opacity:.7;text-align:center;margin-top:28px}
  </style>
</head>
<body>
  @yield('content')
</body>
</html>
