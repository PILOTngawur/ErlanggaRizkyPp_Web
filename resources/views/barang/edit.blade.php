@extends('layouts.app')
@section('content')
    @include('includes.navbar')
    <div class="container mt-5">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h2>Edit Barang</h2>
                        </div>
                        <div class="card-body">
                            <form action="/barang/update/{{ $barang->kode_barang }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="nama_barang">Nama Barang</label>
                                    <input type="text" class="form-control" @error('nama_barang') is-invalid @enderror name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}">
                                    @error('nama_barang')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="harga_barang">Harga Barang</label>
                                    <input type="text" class="form-control" @error('harga_barang') is-invalid @enderror name="harga_barang" value="{{ old('harga_barang', $barang->harga_barang) }}">
                                    @error('harga_barang')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-success mt-3">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection