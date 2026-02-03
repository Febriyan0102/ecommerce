@extends('layouts.admin')

@section('content')
<h2>Upload Gambar Kategori</h2>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ route('imagekategori.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Pilih kategori:</label>
    <select name="kategori_id" required>
        @foreach($itemkategori as $kategori)
            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
        @endforeach
    </select>
    <input type="file" name="image" required>
    <button type="submit">Upload</button>
</form>

<h3>Daftar Gambar</h3>
<div style="display: flex; flex-wrap: wrap;">
@foreach($itemkategori as $kategori)
    @if($kategori->foto)
        <div style="margin:10px;">
            <img src="{{ asset('storage/'.$kategori->foto) }}" width="150" alt="{{ $kategori->nama_kategori }}">
            <form action="{{ route('imagekategori.delete', $kategori->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </div>
    @endif
@endforeach
</div>
@endsection
