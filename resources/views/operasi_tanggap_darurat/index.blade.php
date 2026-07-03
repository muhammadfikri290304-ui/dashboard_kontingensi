@extends('adminlte::page')

@section('title', 'Data Operasi')

@section('content_header')
    <h1>Data Operasi Tanggap Darurat</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <a href="{{ route('operasi.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

    <div class="card-body">

       <table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Ancaman</th>
            <th>Fase</th>
            <th>File</th>
            <th>Tindakan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($fases as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->ancaman->nama_ancaman ?? '-' }}</td>
            <td>{{ $item->nama_fase }}</td>

            {{-- ✅ FILE DARI FASE --}}
            <td>
                @if($item->file)
                    <a href="{{ asset('storage/'.$item->file) }}" target="_blank">
                        Lihat File
                    </a>
                @else
                    -
                @endif
            </td>

            <td>
                <ul>
                    @foreach($item->tindakans as $t)
                        <li>{{ $t->tindakan }}</li>
                    @endforeach
                </ul>
            </td>

            <td>
                {{-- 🔥 KE SHOW 1 DATA --}}
                <a href="{{ route('operasi.show', $item->id) }}" class="btn btn-info btn-sm">
                    Detail
                </a>

                <a href="{{ route('operasi.edit', $item->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('operasi.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

    </div>
</div>

@stop