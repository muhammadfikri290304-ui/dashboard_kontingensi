@extends('adminlte::page')

@section('title', 'Tambah Operasi Tanggap Darurat')

@section('content_header')
    <h1>Tambah Operasi Tanggap Darurat</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        @if ($errors->any())
    <div class="alert alert-danger">
        <ul style="margin-bottom:0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <form action="{{ route('operasi.store') }}" method="POST" enctype="multipart/form-data" id="formSimpan">
    @csrf

    <div class="form-group">
        <label>Ancaman</label>
        <select name="ancaman_id" class="form-control" required>
            <option value="">-- Pilih Ancaman --</option>
            @foreach($ancamans as $ancaman)
                <option value="{{ $ancaman->id }}">{{ $ancaman->nama_ancaman }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Nama Fase</label>
        <input type="text" name="nama_fase" class="form-control" required>
    </div>

    {{-- ✅ FILE CUMA 1 --}}
    <div class="form-group">
        <label>File (jpg, png, pdf, word)</label>
        <input type="file" name="file" class="form-control">
    </div>

    <hr>

    <h5>Tindakan</h5>

    <div id="tindakanWrapper">
        <div class="row mb-2 tindakan-item">
            <div class="col-md-10">
                <textarea name="tindakan[]" class="form-control" required></textarea>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btnRemove">Hapus</button>
            </div>
        </div>
    </div>

    <button type="button" class="btn btn-info mb-3" id="btnTambah">
        + Tambah Tindakan
    </button>

    <br>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('operasi.index') }}" class="btn btn-secondary">Kembali</a>
</form>

    </div>
</div>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$('#btnTambah').click(function(){
    $('#tindakanWrapper').append(`
        <div class="row mb-2 tindakan-item">
            <div class="col-md-10">
                <textarea name="tindakan[]" class="form-control" required></textarea>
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

$('#formSimpan').submit(function(e){
    e.preventDefault();
    let form = this;

    Swal.fire({
        title: 'Simpan Data?',
        icon: 'question',
        showCancelButton: true
    }).then((result) => {
        if(result.isConfirmed){
            form.submit();
        }
    });
});

</script>
@stop