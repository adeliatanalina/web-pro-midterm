<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Seller Dashboard — SweetCrumbs</title>
  <style>
    :root{--bg:#ffffff;--text:#1f2937;--muted:#f8fafc;--border:#e5e7eb;--primary:#7c3aed}
    *{box-sizing:border-box} html,body{height:100%}
    body{margin:0;background:var(--bg);color:var(--text);font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial}
    a{text-decoration:none;color:inherit}
    .container{max-width:1080px;margin:0 auto;padding:24px}
    .row{display:flex;gap:12px;flex-wrap:wrap}
    input,select{padding:10px 12px;border:1px solid var(--border);border-radius:10px}
    .btn{padding:10px 14px;border-radius:999px;border:1px solid var(--primary);background:var(--primary);color:#fff;font-weight:700}
    .card{border:1px solid var(--border);border-radius:16px;background:#fff;padding:18px;margin-bottom:18px}
    table{width:100%;border-collapse:collapse} th,td{padding:10px;border-bottom:1px solid var(--border);text-align:left}
    .top{display:flex;align-items:center;gap:10px;margin-bottom:16px}
  </style>
</head>
<body>
  <div class="container">
    <div class="top">
      <a href="{{ route('home') }}">← Home</a>
      <h1 style="margin:0">Seller Dashboard</h1>
      <div style="margin-left:auto">
        <a href="{{ route('seller.orders') }}">📦 Orders</a>
      </div>
    </div>

    @if(session('info')) <div class="card" style="background:#f8fafc">{{ session('info') }}</div> @endif

    <div class="card">
      <h2 style="margin-top:0">Add Product</h2>
      <form action="{{ route('seller.products.store') }}" method="POST" class="row">
        @csrf
        <input type="text" name="name" placeholder="Product name" required>
        <input type="number" step="0.01" name="price" placeholder="Price (Rp)" required>
        <select name="category" required>
          <option value="" disabled selected>Category</option>
          <option value="pastry">Pastry</option>
          <option value="cake">Cake</option>
          <option value="bread">Bread</option>
          <option value="dessert-box">Dessert Box</option>
        </select>
        <button class="btn" type="submit">Save</button>
      </form>
    </div>

    <div class="card">
      <h2 style="margin-top:0">My Catalog</h2>
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Category</th><th>Price</th><th>Action</th></tr></thead>
        <tbody>
          @forelse($products as $i => $p)
            <tr>
              <td>{{ $p['id'] }}</td>
              <td>{{ $p['name'] }}</td>
              <td>{{ $p['category'] }}</td>
              <td>Rp {{ number_format($p['price'],0,',','.') }}</td>
              <td>
                <form action="{{ route('seller.products.destroy', $p['id']) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                  @csrf @method('DELETE')
                  <button class="btn" type="submit" style="background:#fff;color:#1f2937;border-color:#e5e7eb">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">No products yet. Add your first product above.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card">
      <h2 style="margin-top:0">Incoming Orders (dummy)</h2>
      <p>Belum ada order. Nanti ini diisi dari tabel orders.</p>
    </div>
  </div>
</body>
</html>
