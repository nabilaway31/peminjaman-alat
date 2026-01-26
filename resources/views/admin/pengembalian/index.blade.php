@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Data {{ $title }}</h5>
        <a href="{{ route('pengembalians.create') }}" class="btn btn-primary mb-4">Input Pengembalian</a>

        <div class="table-responsive">
            <table id="datatable" class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Tgl Kembali</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengembalians as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->peminjaman->user->name }}</td>
                        <td>{{ $item->tanggal_dikembalikan }}</td>
                        <td>
                            <span class="badge {{ $item->kondisi_kembali == 'baik' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($item->kondisi_kembali) }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('pengembalians.edit', $item->id_pengembalian) }}" class="btn btn-warning btn-sm">Edit</a>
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