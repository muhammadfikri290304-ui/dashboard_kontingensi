@extends('adminlte::page')

@section('title', 'Edit Operasi')

@section('content_header')
    <h1>Edit Operasi Tanggap Darurat</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

       <form action="{{ route('operasi.update', $fase->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama Fase</label>
        <input type="text" name="nama_fase" class="form-control" value="{{ $fase->nama_fase }}">
    </div>

    {{-- ✅ FILE FASE --}}
    <div class="form-group">
        <label>File</label>
        <input type="file" name="file" class="form-control">

        @if($fase->file)
            <small>
                File lama:
                <a href="{{ asset('storage/'.$fase->file) }}" target="_blank">
                    Lihat File
                </a>
            </small>
        @endif
    </div>

    <hr>

    <div id="tindakanWrapper">
        @foreach($fase->tindakans as $t)
        <div class="row mb-2 tindakan-item">
            <div class="col-md-10">
                <textarea name="tindakan[]" class="form-control">{{ $t->tindakan }}</textarea>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btnRemove">Hapus</button>
            </div>
        </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-info" id="btnTambah">+ Tambah</button>

    <br><br>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('operasi.index') }}" class="btn btn-secondary">Kembali</a>
</form>

    </div>
</div>

@stop

@section('js')
<script>

$('#btnTambah').click(function(){
    $('#tindakanWrapper').append(`
        <div class="row mb-2 tindakan-item">
            <div class="col-md-6">
                <textarea name="tindakan[]" class="form-control"></textarea>
            </div>
            <div class="col-md-4">
                <input type="file" name="file[]" class="form-control">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btnRemove">Hapus</button>
            </div>
        </div>
    `);
});

$(document).on('click', '.btnRemove', function(){
    $(this).closest('.tindakan-item').remove();
});

</script>
@stop