@extends('adminlte::page')

@section('title', 'Data EWS')

@section('content_header')
    <h1>Data Early Warning System (EWS)</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">
        <a href="{{ route('ews.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Data
        </a>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table id="tableEws" class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Ancaman</th>
                    <th>Nama</th>
                    <th>Kab/Kota</th>
                    <th>Kondisi</th>
                    <th>Tahun</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($ews as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->ancaman->nama_ancaman ?? '-' }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kab_kota }}</td>
                    <td>
                        @php
                            $badge = match($item->kondisi) {
                                'Aktif' => 'success',
                                'Tidak Aktif' => 'secondary',
                                'Rusak' => 'danger',
                                default => 'dark'
                            };
                        @endphp

                        <span class="badge badge-{{ $badge }}">
                            {{ $item->kondisi }}
                        </span>
                    </td>
                    <td>{{ $item->tahun }}</td>

                    <td>
                        <a href="{{ route('ews.edit', $item->id) }}"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('ews.destroy', $item->id) }}"
                            method="POST"
                            class="d-inline formDelete">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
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

    $('#tableEws').DataTable();

    $('.formDelete').submit(function(e) {
        e.preventDefault();
        let form = this;

        Swal.fire({
            title: 'Yakin?',
            text: "Data akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

});
</script>

@stop