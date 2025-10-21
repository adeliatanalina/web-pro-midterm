<!doctype html><html><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Orders — Seller</title>
    <style>body{font-family:system-ui;margin:0} .wrap{max-width:1080px;margin:0 auto;padding:24px}
    .card{border:1px solid #e5e7eb;border-radius:16px;background:#fff;padding:18px}
    table{width:100%;border-collapse:collapse} th,td{padding:10px;border-bottom:1px solid #e5e7eb;text-align:left}
    </style></head><body>
    <div class="wrap">
      <p><a href="{{ route('seller.dashboard') }}">← Back to Dashboard</a></p>
      <div class="card">
        <h2 style="margin-top:0">Incoming Orders</h2>
        @php $orders = $orders ?? []; @endphp
        @if(empty($orders))
          <p>Belum ada order.</p>
        @else
          <table><thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
            <tbody>
              @foreach($orders as $o)
                <tr>
                  <td>{{ $o['id'] }}</td>
                  <td>{{ $o['customer'] }}</td>
                  <td>Rp {{ number_format($o['total'],0,',','.') }}</td>
                  <td>{{ $o['status'] }}</td>
                  <td>{{ $o['created_at'] }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>
    </body></html>
    