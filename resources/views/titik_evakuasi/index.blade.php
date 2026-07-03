@extends('adminlte::page')

@section('title', 'Data Titik Evakuasi')

@section('content_header')
    <h1>Data Titik Evakuasi</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('titik-evakuasi.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i> Tambah Data

        </a>

    </div>

    <div class="card-body">

        <table id="tableEvakuasi"
            class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th>Ancaman</th>
                    <th>Nama Tempat</th>
                    <th>Kapasitas</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Status</th>
                    <th width="15%">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($titikEvakuasi as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->ancaman->nama_ancaman ?? '-' }}
                        </td>

                        <td>{{ $item->nama_tempat }}</td>

                        <td>{{ number_format($item->kapasitas) }} Orang</td>

                        <td>{{ $item->latitude }}</td>

                        <td>{{ $item->longitude }}</td>

                        <td>

                            @php

                                $badge = match($item->status) {
                                    'aktif' => 'success',
                                    'tidak_aktif' => 'danger',
                                    default => 'secondary'
                                };

                            @endphp

                            <span class="badge badge-{{ $badge }}">
                                {{ strtoupper($item->status) }}
                            </span>

                        </td>

                        <td>

                            <a href="{{ route('titik-evakuasi.edit', $item->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('titik-evakuasi.destroy', $item->id) }}"
                                method="POST"
                                class="d-inline formDelete">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-danger btn-sm">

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

    $(document).ready(function(){

        $('#tableEvakuasi').DataTable();

        $('.formDelete').submit(function(e){

            e.preventDefault();

            let form = this;

            Swal.fire({
                title: 'Yakin?',
                text: 'Data titik evakuasi akan dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if(result.isConfirmed){
                    form.submit();
                }

            });

        });

    });

</script>

@if(session('success'))

<script>

    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false
    });

</script>

@endif

@stop