<x-layout>
    <div class="container mt-5">
        <div class="card">
            <h3 class="card-header">Ini Halaman Penerbit</h3>
            <div class="card-body">
                <div class="col-sm-7 mb-3">
                    <a href="{{ route('penerbit.create') }}" class="btn btn-primary">Tambah Penerbit</a>
                </div>

                <table class="table table-bordered table-striped table-hover" id="myTable">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Website</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penerbits as $p)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->alamat }}</td>
                                <td>{{ $p->website ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('penerbit.edit', $p->id) }}" class="btn btn-warning btn-sm">Ubah</a>
                                    <form action="{{ route('penerbit.destroy', $p->id) }}" method="POST" class="d-inline ms-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus data ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-3">
                    {{ $penerbits->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layout>
