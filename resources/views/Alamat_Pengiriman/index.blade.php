@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row mt-4">
        <div class="col col-lg-4 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Alamat Pengiriman</h3>
                </div>
                <div class="card-body">
                    {{-- Menampilkan Pesan Validasi/Error --}}
                    @if(count($errors) > 0)
                        @foreach($errors->all() as $error)
                            <div class="alert alert-warning">{{ $error }}</div>
                        @endforeach
                    @endif
                    @if ($message = Session::get('error'))
                        <div class="alert alert-warning">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    {{-- Form Simpan Alamat (Memanggil AlamatPengirimanController@store) --}}
                    <form action="{{ route('alamatpengiriman.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="nama_penerima">Nama Penerima</label>
                            <input type="text" name="nama_penerima" class="form-control" value="{{ old('nama_penerima') }}">
                        </div>
                        <div class="form-group">
                            <label for="no_tlp">No Tlp</label>
                            <input type="text" name="no_tlp" class="form-control" value="{{ old('no_tlp') }}">
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="provinsi">Provinsi</label>
                            <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi') }}">
                        </div>
                        <div class="form-group">
                            <label for="kota">Kota</label>
                            <input type="text" name="kota" class="form-control" value="{{ old('kota') }}">
                        </div>
                        <div class="form-group">
                            <label for="kecamatan">Kecamatan</label>
                            <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan') }}">
                        </div>
                        <div class="form-group">
                            <label for="kelurahan">Kelurahan</label>
                            <input type="text" name="kelurahan" class="form-control" value="{{ old('kelurahan') }}">
                        </div>
                        <div class="form-group">
                            <label for="kodepos">Kodepos</label>
                            <input type="text" name="kodepos" class="form-control" value="{{ old('kodepos') }}">
                        </div>
                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn-primary btn-block">Simpan Alamat</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col col-lg-8 col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Alamat Pengiriman</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Penerima</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($itemalamatpengiriman as $alamat)
                                <tr>
                                    <td>{{ ++$no }}</td>
                                    <td>
                                        <strong>{{ $alamat->nama_penerima }}</strong><br>
                                        {{ $alamat->no_tlp }}
                                    </td>
                                    <td>
                                        {{ $alamat->alamat }}<br>
                                        {{ $alamat->kelurahan }}, {{ $alamat->kecamatan }}<br>
                                        {{ $alamat->kota }}, {{ $alamat->provinsi }} - {{ $alamat->kodepos }}
                                    </td>
                                    <td>
                                        @if($alamat->status == 'utama')
                                            <span class="badge badge-success">Utama</span>
                                        @else
                                            <span class="badge badge-secondary">Tidak</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{-- Form Update Status Utama (Memanggil AlamatPengirimanController@update) --}}
                                        @if($alamat->status != 'utama')
                                        <form action="{{ route('alamatpengiriman.update', $alamat->id) }}" method="post">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="btn btn-sm btn-info">Set Utama</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- Navigasi Pagination --}}
                        {{ $itemalamatpengiriman->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection