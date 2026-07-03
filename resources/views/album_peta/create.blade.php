@extends('adminlte::page')

@section('title', 'Tambah Album Peta')

@section('content_header')
    <h1>Tambah Album Peta</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('album-peta.store') }}"
            method="POST"
            enctype="multipart/form-data"
            id="formSimpan">

            @csrf

            <div class="form-group">
                <label>Pilih Ancaman</label>
                <select name="ancaman_id" class="form-control" required>
                    <option value="">-- Pilih Ancaman --</option>
                    @foreach($ancamans as $a)
                        <option value="{{ $a->id }}">
                            {{ $a->nama_ancaman }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Judul Peta</label>
                <input type="text"
                    name="judul_peta"
                    class="form-control"
                    value="{{ old('judul_peta') }}"
                    required>
            </div>

            <div class="form-group">
                <label>Upload Gambar</label>
                <input type="file"
                    name="gambar"
                    class="form-control"
                    accept="image/*"
                    required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                    class="form-control"
                    rows="4">{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('album-peta.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $('#formSimpan').submit(function(e){
        e.preventDefault();
        let form = this;
        Swal.fire({
            title: 'Simpan Data?',
            text: 'Data album peta akan disimpan',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if(result.isConfirmed){
                form.submit();
            }
        });
    });
</script>

@stop