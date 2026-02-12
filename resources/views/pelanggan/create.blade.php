@extends('layouts.app')
@section('content')
    @include('includes.navbar')
    <div class="container mt-5">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h2>Tambah Pelanggan</h2>
                        </div>
                        <div class="card-body">
                            <form action="/pelanggan/store" method="post">
                                @csrf
                                <div class="form-group">
                                    <label for="no_pelanggan">No Pelanggan</label>
                                    <input type="text" maxlength="6" class="form-control @error('no_pelanggan') is-invalid @enderror" name="no_pelanggan" placeholder="00000">
                                    @error('no_pelanggan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="nama_pelanggan">Nama Pelanggan</label>
                                    <input type="text" class="form-control @error('nama_pelanggan') is-invalid @enderror" name="nama_pelanggan">
                                    @error('nama_pelanggan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <input type="text" class="form-control @error('alamat') is-invalid @enderror" name="alamat">
                                    @error('alamat')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary mt-3">💾 Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection