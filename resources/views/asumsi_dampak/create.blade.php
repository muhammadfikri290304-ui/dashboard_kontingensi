@extends('adminlte::page')

@section('title', 'Tambah Asumsi Dampak')

@section('content_header')
    <h1>Tambah Asumsi Dampak</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

<form action="{{ route('asumsi-dampak.store') }}"
    method="POST"
    enctype="multipart/form-data"
    id="formSimpan">

            @csrf

            <div class="form-group">

                <label>Ancaman</label>

                <select name="ancaman_id"
                    class="form-control"
                    required>

                    <option value="">-- Pilih Ancaman --</option>

                    @foreach($ancamans as $ancaman)

                        <option value="{{ $ancaman->id }}">
                            {{ $ancaman->nama_ancaman }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Kategori</label>

                <input type="text"
                    name="kategori"
                    class="form-control"
                    placeholder="Contoh: Infrastruktur"
                    required>

            </div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea name="deskripsi"
                    class="form-control"
                    rows="5"
                    required></textarea>

            </div>

            <div class="form-group">

    <label>File (Opsional)</label>

    <input type="file"
        name="file"
        class="form-control">

    <small class="text-muted">
        Format: PDF, JPG, PNG, DOC (Max 2MB)
    </small>

</div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('asumsi-dampak.index') }}"
                class="btn btn-secondary">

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
            text: 'Data asumsi dampak akan disimpan',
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