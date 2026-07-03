@extends('adminlte::page')

@section('title', 'Data Ancaman')

@section('content_header')
    <h1>Data Ancaman</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">
        <a href="{{ route('ancaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Data
        </a>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table id="tableAncaman" class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="8%">Foto</th>
                    <th>Bencana</th>
                    <th>Nama Ancaman</th>
                    <th>Magnitudo</th>
                    <th>Tinggi Gelombang</th>
                    <th>Penduduk</th>
                    <th>Korban</th>
                    <th>Pengungsi</th>
                    <th>Status</th>
                    <th width="12%">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($ancamans as $item)
                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        {{-- Kolom foto --}}
                        <td class="text-center">
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}"
                                     alt="Foto"
                                     style="height: 48px; width: 64px; object-fit: cover;
                                            border-radius: 4px; border: 1px solid #dee2e6;
                                            cursor: pointer;"
                                     onclick="lihatFoto('{{ asset('storage/' . $item->foto) }}', '{{ $item->nama_ancaman }}')">
                            @else
                                <span class="badge badge-secondary">-</span>
                            @endif
                        </td>

                        <td>{{ $item->bencana->nama_bencana ?? '-' }}</td>
                        <td>{{ $item->nama_ancaman }}</td>
                        <td>{{ $item->magnitudo ?? '-' }}</td>
                        <td>{{ $item->tinggi_gelombang ?? '-' }}</td>
                        <td>{{ number_format($item->penduduk_terdampak) }}</td>
                        <td>{{ number_format($item->korban_jiwa) }}</td>
                        <td>{{ number_format($item->pengungsi) }}</td>

                        <td>
                            @php
                                $badge = match($item->status) {
                                    'normal'   => 'success',
                                    'siaga'    => 'warning',
                                    'awas'     => 'danger',
                                    'darurat'  => 'dark',
                                    default    => 'secondary'
                                };
                            @endphp
                            <span class="badge badge-{{ $badge }}">
                                {{ strtoupper($item->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('ancaman.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('ancaman.destroy', $item->id) }}"
                                  method="POST"
                                  class="d-inline formDelete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

{{-- Modal preview foto --}}
<div class="modal fade" id="modalFoto" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFotoLabel">Preview Foto</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="modalFotoImg" src="" alt=""
                     style="max-width: 100%; border-radius: 6px;">
            </div>
        </div>
    </div>
</div>

@stop

@section('css')
<link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
@stop

@section('js')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $('#tableAncaman').DataTable();

        $('.formDelete').submit(function(e) {
            e.preventDefault();
            let form = this;
            Swal.fire({
                title: 'Yakin?',
                text: "Data dan foto akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    function lihatFoto(src, nama) {
        document.getElementById('modalFotoImg').src = src;
        document.getElementById('modalFotoLabel').textContent = nama;
        $('#modalFoto').modal('show');
    }
</script>
@stop