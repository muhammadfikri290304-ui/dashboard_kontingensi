@extends('adminlte::page')

@section('title', 'Edit EWS')

@section('content_header')
    <h1>Edit EWS</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('ews.update', $ews->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Ancaman</label>
                <select name="ancaman_id" class="form-control">
                    @foreach($ancamans as $a)
                        <option value="{{ $a->id }}"
                            {{ $ews->ancaman_id == $a->id ? 'selected' : '' }}>
                            {{ $a->nama_ancaman }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama"
                    value="{{ $ews->nama }}"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Kab/Kota</label>
                <input type="text" name="kab_kota"
                    value="{{ $ews->kab_kota }}"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi" class="form-control">
                    <option {{ $ews->kondisi == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option {{ $ews->kondisi == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option {{ $ews->kondisi == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>

            <button class="btn btn-success">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('ews.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop