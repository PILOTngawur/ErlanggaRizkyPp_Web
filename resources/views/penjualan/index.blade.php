@extends('layouts.app')
@section('content')
    @include('includes.navbar')
    <div class="container mt-5">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-header">Data Penjualan</div>
                        <div class="card-body">
                            <div class="d-flex justify-content-end mb-3">
                                <a class="btn btn-primary" href="/penjualan/create">+ Tambah data Penjualan</a>
                            </div>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No Planggan</th>
                                        <th>Faktur</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($penjualan as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->no_pelanggan }}</td>
                                            <td>{{ $item->faktur }}</td>
                                            <td>{{ $item->tanggal_penjualan }}</td>
                                            <td>
                                                <form action="/penjualan/delete/{{ $item->faktur }}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $penjualan->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
