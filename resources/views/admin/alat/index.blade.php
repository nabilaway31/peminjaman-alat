@extends('admin.layouts.app')
@section('css')
    {{-- CSS Tambahan --}}
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Data {{ $title }}</h5>
            <a href="{{ route('alats.create') }}" class="btn btn-primary mb-4">Tambah Data {{ $title }}</a>

            <div class="table-responsive">
                <table id="datatable" class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Jumlah Total</th>
                            <th>Jumlah Tersedia</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alats as $alat)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $alat->nama_alat }}</td>
                                <td>{{ $alat->kategori }}</td>
                                <td>{{ $alat->jumlah_total }}</td>
                                <td>{{ $alat->jumlah_tersedia }}</td>
                                <td>{{ ucfirst($alat->kondisi) }}</td>
                                <td>
                                    <a href="{{ route('alats.edit', $alat->id_alat) }}" class="btn btn-warning btn-sm">Ubah</a>
                                    <form id="deleteForm{{ $alat->id_alat }}" action="{{ route('alats.destroy', $alat->id_alat) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="confirmDelete({{ $alat->id_alat }})">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function () {
            $('#datatable').DataTable();
        });

        // Script untuk SweetAlert
        function confirmDelete(id) {
            swal({
                title: "Apakah anda yakin?",
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
                .then((willDelete) => {
                    if (willDelete) {
                        // Jika pengguna menekan "OK", submit form
                        $('#deleteForm' + id).submit();
                    } else {
                        // Jika pengguna menekan "Cancel"
                        swal("Data tidak jadi dihapus!", {
                            icon: "error",
                        });
                    }
                });
        }
    </script>
@endsection