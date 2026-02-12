@extends('layouts.app')
@section('content')
    @include('includes.navbar')
    <div class="container mt-5">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h2>Tambah Penjualan</h2>
                        </div>
                        <div class="card-body">
                            <form action="/penjualan/store" method="post">
                                @csrf
                                <div class="form-group">
                                    <label for="faktur">faktur</label>
                                    <input type="text" maxlength="6" class="form-control @error('faktur') is-invalid @enderror" name="faktur" placeholder="00000">
                                    @error('faktur')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="nama_pelanggan">Nama Pelanggan</label>
                                    <select name="no_pelanggan" id="no_pelanggan" class="form-select">
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach ($pelanggan as $item)
                                            <option value="{{ $item->no_pelanggan }}">{{ $item->no_pelanggan }} -
                                                {{ $item->nama_pelanggan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_penjualan">Tanggal Penjualan</label>
                                    <input type="date" class="form-control" name="tanggal_penjualan">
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
