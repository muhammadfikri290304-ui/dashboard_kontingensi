@extends('adminlte::page')

@section('title', 'Data Peta Rawan')

@section('content_header')
    <h1>Data Peta Rawan</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('peta-rawan.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i> Tambah Data

        </a>

    </div>

    <div class="card-body">

        <table id="tablePetaRawan"
            class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th>Ancaman</th>
                    <th>Nama Lokasi</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Level Risiko</th>
                    <th>Warna Marker</th>
                    <th width="15%">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($petas as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->ancaman->nama_ancaman ?? '-' }}
                        </td>

                        <td>{{ $item->nama_lokasi }}</td>

                        <td>{{ $item->latitude }}</td>

                        <td>{{ $item->longitude }}</td>

                        <td>

                            @php

                                $badge = match($item->level_risiko) {
                                    'rendah' => 'success',
                                    'sedang' => 'warning',
                                    'tinggi' => 'danger',
                                    default => 'secondary'
                                };

                            @endphp

                            <span class="badge badge-{{ $badge }}">
                                {{ strtoupper($item->level_risiko) }}
                            </span>

                        </td>

                        <td>

                            <span class="badge"
                                style="background-color: {{ $item->warna_marker }};
                                color:white;">

                                {{ $item->warna_marker }}

                            </span>

                        </td>

                        <td>

<a href="{{ route('album-peta.edit', $item->id) }}"
   class="btn btn-warning btn-sm">
    <i class="fas fa-edit"></i>
</a>

<form action="{{ route('album-peta.destroy', $item->id) }}"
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

    $(document).ready(function () {

        $('#tablePetaRawan').DataTable();

        $('.formDelete').submit(function(e){

            e.preventDefault();

            let form = this;

            Swal.fire({
                title: 'Yakin?',
                text: 'Data akan dihapus!',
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