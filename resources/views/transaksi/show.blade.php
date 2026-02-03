@extends('layouts.dashboard')
@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col col-lg-8 col-md-8">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Item Pesanan</h3>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Kode</th>
                  <th>Nama</th>
                  <th>Harga</th>
                  <th>Qty</th>
                  <th>Subtotal</th>
                </tr>
              </thead>
              <tbody>
                @foreach($itemorder->cart->detail as $detail)
                <tr>
                  <td>{{ $no++ }}</td>
                  <td>{{ $detail->produk->kode_produk }}</td>
                  <td>{{ $detail->produk->nama_produk }}</td>
                  <td>{{ number_format($detail->harga, 2) }}</td>
                  <td>{{ $detail->qty }}</td>
                  <td>{{ number_format($detail->subtotal, 2) }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col col-lg-4 col-md-4">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Ringkasan</h3>
        </div>
        <div class="card-body">
          <table class="table">
            <tr>
              <td>No Invoice</td>
              <td>{{ $itemorder->cart->no_invoice }}</td>
            </tr>
            <tr>
              <td>Subtotal</td>
              <td>{{ number_format($itemorder->cart->subtotal, 2) }}</td>
            </tr>
            <tr>
              <td>Diskon</td>
              <td>{{ number_format($itemorder->cart->diskon, 2) }}</td>
            </tr>
            <tr>
              <td>Total</td>
              <td><strong>{{ number_format($itemorder->cart->total, 2) }}</strong></td>
            </tr>
            <tr>
              <td>Status Pembayaran</td>
              <td>{{ $itemorder->cart->status_pembayaran }}</td>
            </tr>
            <tr>
              <td>Status Pengiriman</td>
              <td>{{ $itemorder->cart->status_pengiriman }}</td>
            </tr>
          </table>
        </div>
        <div class="card-footer">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-block">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection