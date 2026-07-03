@extends('adminlte::page')

@section('title', 'Edit Struktur Komando')

@section('content_header')
    <h1>Edit Struktur Komando</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('struktur-komando.update', $strukturKomando->id) }}"
              method="POST"
              id="formEdit">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Ancaman</label>
                <select name="ancaman_id" class="form-control" required>
                    @foreach($ancamans as $ancaman)
                        <option value="{{ $ancaman->id }}"
                            {{ $strukturKomando->ancaman_id == $ancaman->id ? 'selected' : '' }}>
                            {{ $ancaman->nama_ancaman }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama Bidang</label>
                <input type="text"
                       name="nama_bidang"
                       value="{{ $strukturKomando->nama_bidang }}"
                       class="form-control"
                       required>
            </div>

            <hr>

            <h5>Tugas & Fungsi</h5>

            <div id="tugas-container">
                @foreach($strukturKomando->tugasFungsi as $i => $t)
                <div class="tugas-item mb-3 p-3 border rounded">
                    <input type="text"
                           name="tugas[{{ $i }}][judul]"
                           value="{{ $t->judul }}"
                           class="form-control mb-1"
                           placeholder="Judul Tugas">
                    <textarea name="tugas[{{ $i }}][deskripsi]"
                              class="form-control"
                              placeholder="Deskripsi (opsional)"
                              rows="2">{{ $t->deskripsi }}</textarea>
                    <button type="button"
                            class="btn btn-danger btn-sm mt-1"
                            onclick="this.closest('.tugas-item').remove()">
                        Hapus
                    </button>
                </div>
                @endforeach
            </div>

            <button type="button"
                    class="btn btn-info btn-sm mb-3"
                    onclick="tambahTugas()">
                + Tambah Tugas
            </button>

            <br>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Update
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
    $('#formEdit').submit(function(e) {
        e.preventDefault();
        let form = this;
        Swal.fire({
            title: 'Update Data?',
            text: 'Data struktur komando akan diupdate',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

    let index = {{ $strukturKomando->tugasFungsi->count() }};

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