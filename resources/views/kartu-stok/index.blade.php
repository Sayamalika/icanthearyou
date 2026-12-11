@extends('layouts.app')

@section('title', 'Kartu Stok')
@section('judul', 'Kartu Stok')
@section('tag', 'Inventaris')
@section('deskripsi', 'Seluruh pergerakan masuk dan keluar stok barang.')

@section('content')
    <div class="card">
        <div class="table-wrap">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>ID Kartu</th>
                        <th>Waktu</th>
                        <th>Barang</th>
                        <th>Satuan</th>
                        <th>Jenis Transaksi</th>
                        <th>ID Transaksi</th>
                        <th class="kanan">Masuk</th>
                        <th class="kanan">Keluar</th>
                        <th class="kanan">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $baris)
                        <tr>
                            <td><span class="kode">#{{ $baris->nomor_kartu_stok }}</span></td>
                            <td>{{ $baris->waktu }}</td>
                            <td>
                                <span class="nama">{{ $baris->produk }}</span>
                                <span class="sub">ID Barang #{{ $baris->nomor_barang }}</span>
                            </td>
                            <td>{{ $baris->satuan }}</td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $baris->jenis_transaksi }} ({{ $baris->kode_transaksi }})
                                </span>
                            </td>
                            <td><span class="kode">#{{ $baris->nomor_transaksi }}</span></td>
                            <td class="kanan">{{ $baris->jumlah_masuk }}</td>
                            <td class="kanan">{{ $baris->jumlah_keluar }}</td>
                            <td class="kanan"><strong>{{ $baris->stok_terkini }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="kosong">Belum ada pergerakan stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
