@extends('layouts.template')
@section('content')
<div class="container">
  <div class="row mt-4">
    <div class="col col-lg-8 col-md-8">
      {{-- Pesan Alert --}}
      @if(count($errors) > 0)
        @foreach($errors->all() as $error)
            <div class="alert alert-warning">{{ $error }}</div>
        @endforeach
      @endif
      @if ($message = Session::get('error'))
          <div class="alert alert-warning"><p>{{ $message }}</p></div>
      @endif
      @if ($message = Session::get('success'))
          <div class="alert alert-success"><p>{{ $message }}</p></div>
      @endif

      {{-- Tabel Item Produk --}}
      <div class="card mb-4">
        <div class="card-header">Item Pesanan</div>
        <div class="card-body">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($itemcart->detail as $detail)
              <tr>
                <td>{{ $no++ }}</td>
                <td>
                  {{ $detail->produk->nama_produk }}<br />
                  <small class="text-muted">{{ $detail->produk->kode_produk }}</small>
                </td>
                <td>{{ number_format($detail->harga, 2) }}</td>
                <td>{{ number_format($detail->qty, 0) }}</td>
                <td>{{ number_format($detail->subtotal, 2) }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      {{-- Bagian Alamat Pengiriman --}}
      <div class="card">
        <div class="card-header d-flex justify-content-between">
          <span>Alamat Pengiriman</span>
          <a href="{{ route('alamatpengiriman.index') }}" class="btn btn-sm btn-info text-white">Kelola Alamat</a>
        </div>
        <div class="card-body">
          @if($itemalamatpengiriman)
            <div class="row">
              <div class="col-md-8">
                <strong>{{ $itemalamatpengiriman->nama_penerima }}</strong> 
                <span class="badge badge-success ml-2">Utama</span><br>
                {{ $itemalamatpengiriman->no_tlp }}<br>
                {{ $itemalamatpengiriman->alamat }}<br>
                {{ $itemalamatpengiriman->kelurahan }}, {{ $itemalamatpengiriman->kecamatan }}<br>
                {{ $itemalamatpengiriman->kota }}, {{ $itemalamatpengiriman->provinsi }} - {{ $itemalamatpengiriman->kodepos }}
              </div>
            </div>
          @else
            <div class="text-center py-3">
              <p class="text-danger">Belum ada alamat pengiriman utama yang dipilih.</p>
              <a href="{{ route('alamatpengiriman.index') }}" class="btn btn-primary btn-sm">Tambah/Atur Alamat</a>
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Ringkasan Pembayaran --}}
    <div class="col col-lg-4 col-md-4">
      <div class="card">
        <div class="card-header">Ringkasan</div>
        <div class="card-body">
          <table class="table">
            <tr>
              <td>No Invoice</td>
              <td class="text-right"><strong>{{ $itemcart->no_invoice }}</strong></td>
            </tr>
            <tr>
              <td>Subtotal</td>
              <td class="text-right">{{ number_format($itemcart->subtotal, 2) }}</td>
            </tr>
            <tr>
              <td>Diskon</td>
              <td class="text-right text-danger">- {{ number_format($itemcart->diskon, 2) }}</td>
            </tr>
            <tr class="font-weight-bold">
              <td>Total</td>
              <td class="text-right">Rp. {{ number_format($itemcart->total, 2) }}</td>
            </tr>
          </table>
        </div>
        <div class="card-footer">
          <form action="{{ route('transaksi.store') }}" method="post">
            @csrf
            {{-- Tombol mati jika alamat tidak ada --}}
            <button type="submit" class="btn btn-danger btn-block" {{ !$itemalamatpengiriman ? 'disabled' : '' }}>
              Buat Pesanan Sekarang
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection