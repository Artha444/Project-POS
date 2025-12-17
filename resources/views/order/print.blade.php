<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice {{ $order->invoice }}</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <style>
    /* CSS khusus print */
    @media print {
      body {
        margin: 0;
        padding: 0;
        background: #fff;
        font-size: 14px;
      }

      .btn {
        display: none !important;
      }

      /* sembunyikan elemen layout AdminLTE */
      .main-header,
      .main-sidebar,
      .sidebar,
      .navbar,
      footer {
        display: none !important;
      }

      .container {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
      }
    }

    /* table styling */
    table {
      width: 100%;
      border-collapse: collapse;
    }

    table th,
    table td {
      padding: 6px 8px;
      border: 1px solid #ddd;
    }

    table th {
      background: #f5f5f5;
    }

    .text-end {
      text-align: right;
    }
  </style>
</head>

<body>

  <div class="container mt-4">
    <h3 class="mb-3">Invoice: {{ $order->invoice }}</h3>
    <p><strong>Pelanggan:</strong> {{ $order->member->name ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $order->created_at }}</p>

    <table class="table table-sm">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Qty</th>
          <th>Price</th>
        </tr>
      </thead>
      <tbody>
        @foreach($details as $d)
        <tr>
          <td>{{ $products[$d->product_id]->name ?? $d->product_id }}</td>
          <td>{{ $d->quantity }}</td>
          <td>{{ number_format($d->price, 0, ',', '.') }}</td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2" class="text-end"><strong>Total</strong></td>
          <td>{{ number_format($order->total, 0, ',', '.') }}</td>
        </tr>
      </tfoot>
    </table>

    <div class="mt-3">
      <button id="print-now" class="btn btn-primary btn-sm">Print</button>
      <a href="{{ url('order') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
  </div>

  <script>
    // Auto print ketika halaman load
    window.addEventListener('load', function() {
      setTimeout(function() {
        window.print();
      }, 300);
    });

    // Tombol manual print
    document.getElementById('print-now').addEventListener('click', function() {
      window.print();
    });
  </script>
</body>

</html>