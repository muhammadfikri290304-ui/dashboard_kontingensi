@extends('adminlte::page')

@section('title', 'Data Album Peta')

@section('content_header')
    <h1>Data Album Peta</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('album-peta.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i> Tambah Data

        </a>

    </div>

    <div class="card-body">

        <table id="tableAlbumPeta"
            class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th>Ancaman</th>
                    <th>Judul Peta</th>
                    <th>Gambar</th>
                    <th>Deskripsi</th>
                    <th width="15%">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($albumPetas as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->ancaman->nama_ancaman ?? '-' }}
                        </td>

                        <td>{{ $item->judul_peta }}</td>

                        <td>

                            @if($item->gambar)

                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                    width="100"
                                    class="img-thumbnail">

                            @endif

                        </td>

                        <td>{{ $item->deskripsi }}</td>

                        <td>

                            <a href="{{ route('album-peta.edit', [$item->id]) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('album-peta.destroy', [$item->id]) }}"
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

        $('#tableAlbumPeta').DataTable();

        $('.formDelete').submit(function(e){

            e.preventDefault();

            let form = this;

            Swal.fire({
                title: 'Yakin?',
                text: 'Data album peta akan dihapus!',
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
        text: "{{ session('success') }}",
        timer: 2500,
        showConfirmButton: false
    });

</script>

@endif

@stop