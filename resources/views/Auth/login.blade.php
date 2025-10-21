<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login — SweetCrumbs</title>
  <style>
    :root{--bg:#ffffff;--text:#1f2937;--muted:#f8fafc;--border:#e5e7eb;--primary:#7c3aed;--primary-600:#6d28d9}
    *{box-sizing:border-box} html,body{height:100%}
    body{margin:0;background:var(--bg);color:var(--text);font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial}
    a{text-decoration:none;color:var(--primary-600)} a:hover{text-decoration:underline}
    .wrap{max-width:520px;margin:40px auto;padding:0 18px}
    .card{border:1px solid var(--border);border-radius:16px;background:#fff;padding:22px}
    .title{font-weight:800;font-size:24px;margin:0 0 8px}
    .sub{opacity:.8;margin-bottom:14px}
    .row{display:flex;flex-direction:column;gap:10px;margin-top:10px}
    label{font-size:13px;color:#475569}
    input[type="email"],input[type="password"]{padding:10px 12px;border:1px solid var(--border);border-radius:10px;}
    .btn{display:inline-block;padding:10px 16px;border-radius:999px;border:1px solid var(--primary);background:var(--primary);color:#fff;font-weight:700}
    .btn.secondary{background:#fff;color:#1f2937;border-color:var(--border)}
    .flash{padding:10px 12px;background:#f8fafc;border:1px solid var(--border);border-radius:10px;margin-bottom:12px}
    .err{color:#b91c1c;font-size:13px;margin-top:6px}
  </style>
</head>
<body>
  <div class="wrap">
    @if(session('info')) <div class="flash">{{ session('info') }}</div> @endif

    <div class="card">
      <div class="title">Welcome back</div>
      <div class="sub">Login to your SweetCrumbs account</div>

      <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <div class="row">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="row">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" required>
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="row" style="margin-top:6px">
          <label style="display:flex;align-items:center;gap:8px;font-size:14px">
            <input type="checkbox" name="remember"> Remember me
          </label>
        </div>

        <div class="row" style="margin-top:12px;gap:12px">
          <button class="btn" type="submit">Login</button>
          <a class="btn secondary" href="{{ route('home') }}">Back</a>
        </div>

        <div class="row" style="margin-top:12px">
          <span>Don't have an account? <a href="{{ route('register') }}">Create one</a>.</span>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
