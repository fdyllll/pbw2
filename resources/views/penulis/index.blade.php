<x-layout>
    <div class="container mt-5">
        <div class="card">
            <h3 class="card-header">Ini Halaman Penulis</h3>
            <div class="card-body">
                <div class="col-sm-7 mb-3">
                    <a href="{{ route('penulis.create') }}" class="btn btn-primary">Tambah Penulis</a>
                </div>

                <table class="table table-bordered table-striped table-hover" id="myTable">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama</th>
                            <th>Bio</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penulis as $p)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->nama }}</td>
                                <td class="text-start">{{ Str::limit($p->bio, 80, '...') }}</td>
                                <td>
                                    <a href="{{ route('penulis.edit', $p->id) }}" class="btn btn-warning btn-sm">Ubah</a>
                                    <form action="{{ route('penulis.destroy', $p->id) }}" method="POST" class="d-inline ms-1">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus penulis ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada penulis yang terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-3">
                    {{ $penulis->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layout>
