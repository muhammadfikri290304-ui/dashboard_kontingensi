@extends('adminlte::page')

@section('title', 'Tambah EWS')

@section('content_header')
    <h1>Tambah EWS</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('ews.store') }}" method="POST">
            @csrf

            {{-- ANCAMAN --}}
            <div class="form-group">
                <label>Ancaman</label>
                <select name="ancaman_id" class="form-control">
                    <option value="">-- Pilih --</option>
                    @foreach($ancamans as $a)
                        <option value="{{ $a->id }}">
                            {{ $a->nama_ancaman }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- NAMA --}}
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            {{-- ALAMAT --}}
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control"></textarea>
            </div>

            {{-- KAB/KOTA --}}
            <div class="form-group">
                <label>Kab/Kota</label>
                <input type="text" name="kab_kota" class="form-control">
            </div>

            {{-- KEPEMILIKAN --}}
            <div class="form-group">
                <label>Kepemilikan</label>
                <input type="text" name="kepemilikan" class="form-control" placeholder="Contoh: BNPB / Pemda">
            </div>

            {{-- TAHUN --}}
            <div class="form-group">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control" min="1900" max="{{ date('Y') }}">
            </div>

            {{-- KOORDINAT --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Lintang</label>
                        <input type="text" name="lintang" class="form-control" placeholder="-0.123456">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Bujur</label>
                        <input type="text" name="bujur" class="form-control" placeholder="100.123456">
                    </div>
                </div>
            </div>

            {{-- KONDISI --}}
            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi" class="form-control">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                    <option value="Rusak">Rusak</option>
                </select>
            </div>

            {{-- NOMOR --}}
            <div class="form-group">
                <label>No / Kode EWS</label>
                <input type="text" name="no_1" class="form-control">
            </div>

            {{-- KETERANGAN --}}
            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>

            {{-- BUTTON --}}
            <button class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('ews.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop