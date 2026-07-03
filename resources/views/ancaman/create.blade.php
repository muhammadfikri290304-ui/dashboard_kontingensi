@extends('adminlte::page')

@section('title', 'Tambah Ancaman')

@section('content_header')
<h1>Tambah Ancaman Multi-Bencana</h1>
@stop

@section('content')
<div class="card">
<div class="card-body">

{{-- Tambah enctype untuk upload file --}}
<form action="{{ route('ancaman.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="form-group">
    <label>Bencana</label>
    <select name="bencana_id" id="bencanaSelect" class="form-control" required>
        <option value="">-- Pilih Bencana --</option>
        @foreach($bencanas as $bencana)
            <option value="{{ $bencana->id }}"
                data-jenis="{{ $bencana->jenis_bencana }}">
                {{ $bencana->nama_bencana }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Nama Ancaman</label>
    <input type="text" name="nama_ancaman" class="form-control" required>
</div>

{{-- Field foto — diupload 1 kali di sini --}}
<div class="form-group">
    <label>Foto <small class="text-muted">(opsional, digunakan untuk tampilan dashboard)</small></label>
    <input type="file" name="foto" class="form-control-file" accept="image/jpg,image/jpeg,image/png">
    <small class="text-muted">Format: JPG, JPEG, PNG. Maks 2MB.</small>
</div>

<hr>

{{-- Gempa, Tsunami, Gunung Api sections (sama seperti sebelumnya) --}}
<div id="gempaSection" class="bencana-section" style="display:none;">
    <h5>🌍 Data Gempa</h5>
    <div class="form-group">
        <label>Magnitudo</label>
        <input type="text" name="magnitudo" class="form-control">
    </div>
</div>

<div id="tsunamiSection" class="bencana-section" style="display:none;">
    <h5>🌊 Data Tsunami</h5>
    <div class="form-group">
        <label>Tinggi Gelombang</label>
        <input type="text" name="tinggi_gelombang" class="form-control">
    </div>
</div>

<div id="gunungSection" class="bencana-section" style="display:none;">
    <h5>🌋 Data Gunung Api</h5>
    <div class="form-group">
        <label>Radius Erupsi</label>
        <input type="text" name="radius_erupsi" class="form-control">
    </div>
    <div class="form-group">
        <label>Tinggi Kolom Abu</label>
        <input type="text" name="tinggi_kolom_abu" class="form-control">
    </div>
    <div class="form-group">
        <label>Arah Abu</label>
        <input type="text" name="arah_abu" class="form-control">
    </div>
    <div class="form-group">
        <label>Status Gunung</label>
        <input type="text" name="status_gunung" class="form-control">
    </div>
    <div class="form-group">
        <label>Aktivitas Vulkanik</label>
        <textarea name="aktivitas_vulkanik" class="form-control"></textarea>
    </div>
</div>

<hr>
<button class="btn btn-success">Simpan</button>
</form>
</div>
</div>
@stop

@section('js')
<script>
const select = document.getElementById('bencanaSelect');
select.addEventListener('change', function () {
    let jenis = this.options[this.selectedIndex].dataset.jenis;
    document.querySelectorAll('.bencana-section').forEach(el => el.style.display = 'none');
    if (jenis === 'gempa')      document.getElementById('gempaSection').style.display = 'block';
    if (jenis === 'tsunami')    document.getElementById('tsunamiSection').style.display = 'block';
    if (jenis === 'gunung_api') document.getElementById('gunungSection').style.display = 'block';
});
</script>
@stop