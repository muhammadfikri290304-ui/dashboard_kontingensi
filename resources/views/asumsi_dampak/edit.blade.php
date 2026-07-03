@extends('adminlte::page')

@section('title', 'Edit Asumsi Dampak')

@section('content_header')
    <h1>Edit Asumsi Dampak</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

<form action="{{ route('asumsi-dampak.update', $asumsiDampak->id) }}"
      method="POST"
      enctype="multipart/form-data"
      id="formEdit">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Ancaman</label>

                <select name="ancaman_id"
                    class="form-control"
                    required>

                    @foreach($ancamans as $ancaman)

                        <option value="{{ $ancaman->id }}"
                            {{ $asumsiDampak->ancaman_id == $ancaman->id ? 'selected' : '' }}>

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
                    value="{{ $asumsiDampak->kategori }}"
                    required>

            </div>

            <div class="form-group">

    <label>File</label>

    <input type="file"
           name="file"
           class="form-control">

    @if($asumsiDampak->file)
        <small style="display:block; margin-top:8px;">
            File sekarang:
            <a href="{{ asset('storage/' . $asumsiDampak->file) }}" target="_blank">
                Lihat File
            </a>
        </small>
    @endif

</div>

            <div class="form-group">

                <label>Deskripsi</label>

                <textarea name="deskripsi"
                    class="form-control"
                    rows="5"
                    required>{{ $asumsiDampak->deskripsi }}</textarea>

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Update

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

    $('#formEdit').submit(function(e){

        e.preventDefault();

        let form = this;

        Swal.fire({
            title: 'Update Data?',
            text: 'Data asumsi dampak akan diupdate',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if(result.isConfirmed){
                form.submit();
            }

        });

    });

</script>

@stop