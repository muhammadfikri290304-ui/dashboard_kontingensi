@extends('adminlte::page')

@section('title', 'Edit Ancaman')

@section('content_header')
    <h1>Edit Ancaman</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('ancaman.update', $ancaman->id) }}"
              method="POST"
              enctype="multipart/form-data"
              id="formUpdate">

            @csrf
            @method('PUT')

            {{-- BENCANA --}}
            <div class="form-group">
                <label>Bencana</label>
                <select name="bencana_id" id="bencanaSelect" class="form-control" required>
                    @foreach($bencanas as $bencana)
                        <option value="{{ $bencana->id }}"
                            data-jenis="{{ $bencana->jenis_bencana }}"
                            {{ $ancaman->bencana_id == $bencana->id ? 'selected' : '' }}>
                            {{ $bencana->nama_bencana }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- NAMA ANCAMAN --}}
            <div class="form-group">
                <label>Nama Ancaman</label>
                <input type="text" name="nama_ancaman" class="form-control"
                       value="{{ $ancaman->nama_ancaman }}" required>
            </div>

            {{-- FOTO --}}
            <div class="form-group">
                <label>
                    Foto
                    <small class="text-muted">(digunakan untuk tampilan dashboard)</small>
                </label>

                @if($ancaman->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $ancaman->foto) }}"
                             alt="Foto Ancaman"
                             style="max-height: 160px; border-radius: 6px; border: 1px solid #dee2e6;">
                        <br>
                        <small class="text-muted">Foto saat ini. Upload baru untuk mengganti.</small>
                    </div>
                @else
                    <p class="text-muted mb-1"><em>Belum ada foto.</em></p>
                @endif

                <input type="file" name="foto" class="form-control-file"
                       accept="image/jpg,image/jpeg,image/png">
                <small class="text-muted">Format: JPG, JPEG, PNG. Maks 2MB. Kosongkan jika tidak ingin mengganti.</small>
            </div>

            <hr>

            {{-- GEMPA --}}
            <div id="gempaSection" class="bencana-section" style="display:none;">
                <h5>🌍 Data Gempa</h5>
                <div class="form-group">
                    <label>Magnitudo</label>
                    <input type="text" name="magnitudo" class="form-control"
                           value="{{ $ancaman->magnitudo }}">
                </div>
            </div>

            {{-- TSUNAMI --}}
            <div id="tsunamiSection" class="bencana-section" style="display:none;">
                <h5>🌊 Data Tsunami</h5>
                <div class="form-group">
                    <label>Tinggi Gelombang</label>
                    <input type="text" name="tinggi_gelombang" class="form-control"
                           value="{{ $ancaman->tinggi_gelombang }}">
                </div>
            </div>

            {{-- GUNUNG API --}}
            <div id="gunungSection" class="bencana-section" style="display:none;">
                <h5>🌋 Data Gunung Api</h5>
                <div class="form-group">
                    <label>Radius Erupsi</label>
                    <input type="text" name="radius_erupsi" class="form-control"
                           value="{{ $ancaman->radius_erupsi }}">
                </div>
                <div class="form-group">
                    <label>Tinggi Kolom Abu</label>
                    <input type="text" name="tinggi_kolom_abu" class="form-control"
                           value="{{ $ancaman->tinggi_kolom_abu }}">
                </div>
                <div class="form-group">
                    <label>Arah Abu</label>
                    <input type="text" name="arah_abu" class="form-control"
                           value="{{ $ancaman->arah_abu }}">
                </div>
                <div class="form-group">
                    <label>Status Gunung</label>
                    <input type="text" name="status_gunung" class="form-control"
                           value="{{ $ancaman->status_gunung }}">
                </div>
                <div class="form-group">
                    <label>Aktivitas Vulkanik</label>
                    <textarea name="aktivitas_vulkanik" class="form-control">{{ $ancaman->aktivitas_vulkanik }}</textarea>
                </div>
            </div>

            <hr>

            {{-- DATA UMUM --}}
            <h5>Data Dampak</h5>

            <div class="form-group">
                <label>Penduduk Terdampak</label>
                <input type="number" name="penduduk_terdampak" class="form-control"
                       value="{{ $ancaman->penduduk_terdampak }}">
            </div>

            <div class="form-group">
                <label>Korban Jiwa</label>
                <input type="number" name="korban_jiwa" class="form-control"
                       value="{{ $ancaman->korban_jiwa }}">
            </div>

            <div class="form-group">
                <label>Pengungsi</label>
                <input type="number" name="pengungsi" class="form-control"
                       value="{{ $ancaman->pengungsi }}">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    @foreach(['normal' => 'Normal', 'siaga' => 'Siaga', 'awas' => 'Awas', 'darurat' => 'Darurat'] as $val => $label)
                        <option value="{{ $val }}" {{ $ancaman->status == $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('ancaman.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    // Tampilkan section sesuai jenis bencana yang sudah dipilih saat load
    const select = document.getElementById('bencanaSelect');

    function tampilkanSection(jenis) {
        document.querySelectorAll('.bencana-section').forEach(el => el.style.display = 'none');
        if (jenis === 'gempa')      document.getElementById('gempaSection').style.display = 'block';
        if (jenis === 'tsunami')    document.getElementById('tsunamiSection').style.display = 'block';
        if (jenis === 'gunung_api') document.getElementById('gunungSection').style.display = 'block';
    }

    // Jalankan saat halaman load agar section langsung tampil sesuai data
    tampilkanSection(select.options[select.selectedIndex].dataset.jenis);

    select.addEventListener('change', function () {
        tampilkanSection(this.options[this.selectedIndex].dataset.jenis);
    });

    // Konfirmasi sebelum update
    $('#formUpdate').submit(function(e) {
        e.preventDefault();
        let form = this;
        Swal.fire({
            title: 'Update Data?',
            text: 'Perubahan data ancaman akan disimpan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });

</script>
@stop