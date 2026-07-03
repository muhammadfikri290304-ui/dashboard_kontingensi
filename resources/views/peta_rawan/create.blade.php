@extends('adminlte::page')

@section('title', 'Tambah Peta Rawan')

@section('content_header')
    <h1>Tambah Peta Rawan</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

<form action="{{ route('peta-rawan.store') }}" method="POST" id="formSimpan">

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

                <label>Nama Lokasi</label>

                <input type="text"
                    name="nama_lokasi"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Latitude</label>

                <input type="text"
                    name="latitude"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Longitude</label>

                <input type="text"
                    name="longitude"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Level Risiko</label>

                <select name="level_risiko"
                    class="form-control"
                    required>

                    <option value="rendah">Rendah</option>
                    <option value="sedang">Sedang</option>
                    <option value="tinggi">Tinggi</option>

                </select>

            </div>

            <div class="form-group">

                <label>Warna Marker</label>

                <input type="color"
                    name="warna_marker"
                    class="form-control">

            </div>

            <button type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i> Simpan

            </button>

            <a href="{{ route('peta-rawan.index') }}"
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
            text: 'Data peta rawan akan disimpan',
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