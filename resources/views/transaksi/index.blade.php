@extends('layouts.dashboard')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Riwayat Transaksi</h3></div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Invoice</th>
                        <th>Total Belanja</th>
                        <th>Status Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($itemorder as $order)
                    <tr>
                        <td>{{ ++$no }}</td>
                        {{-- Gunakan ?-> agar tidak error jika data cart hilang --}}
                        <td>{{ $order->cart?->no_invoice ?? 'N/A' }}</td>
                        <td>Rp {{ number_format($order->cart?->total ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $order->cart?->status_pembayaran == 'sudah' ? 'badge-success' : 'badge-warning' }}">
                                {{ $order->cart?->status_pembayaran ?? 'menunggu' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('transaksi.show', $order->id) }}" class="btn btn-sm btn-info">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $itemorder->links() }}
        </div>
    </div>
</div>
@endsection