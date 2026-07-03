@extends('adminlte::page')

@section('title', 'Tambah Struktur Komando')

@section('content_header')
    <h1>Tambah Struktur Komando</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('struktur-komando.store') }}" method="POST" id="formSimpan">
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
                <label>Nama Bidang</label>
                <input type="text" name="nama_bidang" class="form-control" required>
            </div>

            <hr>

            <h5>Tugas & Fungsi</h5>

            <div id="tugas-container">
                <div class="tugas-item mb-3 p-3 border rounded">
                    <input type="text"
                           name="tugas[0][judul]"
                           class="form-control mb-1"
                           placeholder="Judul Tugas">
                    <textarea name="tugas[0][deskripsi]"
                              class="form-control"
                              placeholder="Deskripsi (opsional)"
                              rows="2"></textarea>
                </div>
            </div>

            <button type="button"
                    class="btn btn-info btn-sm mb-3"
                    onclick="tambahTugas()">
                + Tambah Tugas
            </button>

            <br>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('struktur-komando.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('#formSimpan').submit(function(e) {
        e.preventDefault();
        let form = this;
        Swal.fire({
            title: 'Simpan Data?',
            text: 'Data struktur komando akan disimpan',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    let index = 1;

    function tambahTugas() {
        let html = `
        <div class="tugas-item mb-3 p-3 border rounded">
            <input type="text"
                   name="tugas[${index}][judul]"
                   class="form-control mb-1"
                   placeholder="Judul Tugas">
            <textarea name="tugas[${index}][deskripsi]"
                      class="form-control"
                      placeholder="Deskripsi (opsional)"
                      rows="2"></textarea>
            <button type="button"
                    class="btn btn-danger btn-sm mt-1"
                    onclick="this.closest('.tugas-item').remove()">
                Hapus
            </button>
        </div>`;
        document.getElementById('tugas-container').insertAdjacentHTML('beforeend', html);
        index++;
    }
</script>
@stop