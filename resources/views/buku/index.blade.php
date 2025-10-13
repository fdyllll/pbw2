<x-layout>
    <div class="container mt-5">
        <div class="card">
            <h3 class="card-header">Ini Halaman Buku</h3>
            <div class="card-body">
                <div class="col-sm-7 mb-3">
                    <a href="/buku/create" class="btn btn-primary">Tambah Buku</a>
                </div>

                <table class="table table-bordered table-striped table-hover" id="myTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Kategori</th>
                            <th>Sampul</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bukus as $buku)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $buku->judul }}</td>
                                <td>{{ $buku->penulis->nama ?? '-' }}</td>
                                <td>{{ $buku->penerbit->nama ?? '-' }}</td>
                                <td>{{ $buku->category->name ?? '-' }}</td>
                                <td>
                                    <img src="{{ asset('storage/' . $buku->sampul) }}" class="rounded img-fluid" width="100px">
                                </td>
                                <td>
                                    <a class="btn btn-warning" href="/buku/{{ $buku->id }}/edit">Ubah</a>
                                    <form action="/buku/{{ $buku->id }}" method="POST" class="d-inline ms-1">
                                        @method('delete')
                                        @csrf
                                        <button class="btn btn-danger" onclick="return confirm('Yakin ingin hapus data ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
