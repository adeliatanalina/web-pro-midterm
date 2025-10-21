<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SweetCrumbs Bakery</title>

  <style>
    :root{
      --bg:#ffffff; --text:#1f2937; --muted:#f8fafc; --border:#e5e7eb;
      --primary:#7c3aed; --primary-600:#6d28d9; --shadow:rgba(2,6,23,.08);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0; background:var(--bg); color:var(--text);
      font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
      -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
      line-height:1.55;
    }
    a{text-decoration:none; color:inherit}
    .container{max-width:1080px; margin:0 auto; padding:24px}

    /* Topbar */
    .topbar{
      position:sticky; top:0; z-index:30;
      backdrop-filter:blur(6px);
      background:rgba(255,255,255,.8);
      border-bottom:1px solid var(--border);
    }
    .topbar-inner{max-width:1080px; margin:0 auto; padding:10px 24px; display:flex; align-items:center; gap:12px}
    .brand{display:flex; align-items:center; gap:10px; font-weight:800}
    .dot{width:14px;height:14px;border-radius:4px;background:var(--primary)}
    .spacer{flex:1}
    .iconbtn{display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border:1px solid var(--border);
             border-radius:999px; background:#fff; transition:.15s; font-weight:600; cursor:pointer}
    .iconbtn:hover{border-color:var(--primary); box-shadow:0 0 0 3px rgba(124,58,237,.15)}
    .badge{min-width:18px;height:18px;padding:0 6px;border-radius:999px;background:var(--primary);color:#fff;font-size:12px;display:inline-grid;place-items:center}

    /* Buttons */
    .btn{display:inline-block; padding:10px 16px; border:1px solid var(--border);
         border-radius:999px; background:var(--muted); transition:.15s}
    .btn:hover{border-color:var(--primary); box-shadow:0 0 0 3px rgba(124,58,237,.15)}
    .btn-primary{background:var(--primary); color:#fff; border-color:var(--primary)}
    .btn-primary:hover{background:var(--primary-600)}

    /* Hero */
    .hero{position:relative; isolation:isolate; border-radius:20px; overflow:hidden;
          border:1px solid var(--border); box-shadow:0 8px 30px var(--shadow); margin-top:18px}
    .hero img{width:100%; height:360px; object-fit:cover; display:block; filter:brightness(.9)}
    .hero-overlay{position:absolute; inset:0; display:flex; align-items:center; justify-content:center;
      background:linear-gradient(to top, rgba(255,255,255,.78), rgba(255,255,255,.15)); padding:24px}
    .hero-title{font-size:clamp(28px,4vw,44px); font-weight:800; letter-spacing:.4px; text-align:center}
    .hero-sub{font-size:clamp(14px,2vw,18px); opacity:.8; text-align:center; margin-top:6px}

    /* Grid pills */
    .grid{display:grid; gap:12px}
    @media(min-width:640px){.grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr));}}
    @media(min-width:940px){.grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr));}}
    .pill{padding:10px 14px; border:1px solid var(--border); border-radius:999px; background:#fff; text-align:center}
    .card{border:1px solid var(--border); border-radius:16px; background:#fff; padding:18px; box-shadow:0 6px 18px var(--shadow)}
    .footer{font-size:13px; opacity:.7; text-align:center; margin-top:28px}
  </style>
</head>
<body>

  <!-- TOP BAR -->
  <div class="topbar">
    <div class="topbar-inner">
      <div class="brand">
        <span class="dot" aria-hidden="true"></span>
        <span>SweetCrumbs</span>
      </div>
      <div class="spacer"></div>

      {{-- CART --}}
      @php $cartCount = session('cart_count', 0); @endphp
      <a class="iconbtn" href="{{ route('cart') }}">
        <span>🛒 Cart</span>
        <span class="badge">{{ $cartCount }}</span>
      </a>

      {{-- SELLER (muncul jika login sebagai adminbakery@gmail.com -> session('is_seller') = true) --}}
      @if(session('is_seller'))
        <a class="iconbtn" href="{{ route('seller.dashboard') }}">🏪 Seller</a>
      @endif

      {{-- PROFILE + LOGOUT / LOGIN --}}
      @auth
        <a class="iconbtn" href="#">
          <span>👤 {{ \Illuminate\Support\Str::limit(auth()->user()->name ?? 'User', 14) }}</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
          @csrf
          <button class="iconbtn" type="submit" style="margin-left:8px">🚪 Logout</button>
        </form>
      @else
        <a class="iconbtn" href="{{ route('login') }}">
          <span>👤 Login / Register</span>
        </a>
      @endauth
    </div>
  </div>

  <div class="container">

    {{-- Flash info (mis. redirect cart saat belum login, atau pesan welcome) --}}
    @if(session('info'))
      <div class="card" style="background:#f8fafc">{{ session('info') }}</div>
    @endif

    <!-- HERO -->
    <section class="hero">
      <!-- simpan gambar di public/img/hero-bakery.jpg -->
      <img src="{{ asset('img/hero-bakery.jpg') }}" alt="Fresh bakery assortment">
      <div class="hero-overlay">
        <div>
          <div class="hero-title">SweetCrumbs Bakery</div>
          <div class="hero-sub">Freshly baked happiness — every single day.</div>
          <div style="text-align:center; margin-top:16px">
            <a href="#categories" class="btn btn-primary">Explore Menu</a>
          </div>
        </div>
      </div>
    </section>

    <!-- CATEGORY QUICK FILTERS -->
    <section id="categories" style="margin-top:28px">
      <h2 style="font-size:22px; margin:0 0 12px 0">Browse by Category</h2>
      <div class="grid grid-cols-2 grid-cols-4">
        <a class="pill" href="{{ url('/products?category=pastry') }}">Pastry</a>
        <a class="pill" href="{{ url('/products?category=cake') }}">Cake</a>
        <a class="pill" href="{{ url('/products?category=bread') }}">Bread</a>
        <a class="pill" href="{{ url('/products?category=dessert-box') }}">Dessert Box</a>
      </div>
    </section>

    <!-- Info -->
    <section style="margin-top:28px">
      <div class="card">
        🎂 Pre-order custom cakes available. Sign in later to track orders!
      </div>
    </section>

    <div class="footer">© {{ date('Y') }} SweetCrumbs Bakery</div>
  </div>
</body>
</html>
