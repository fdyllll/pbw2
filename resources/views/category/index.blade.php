<x-layout>
    <div class="container mt-5">
        <div class="card">
            <h3 class="card-header">Ini Halaman Kategori</h3>
            <div class="card-body">
                <div class="col-sm-7 mb-3">
                    <a href="{{ route('category.create') }}" class="btn btn-primary">Tambah Kategori</a>
                </div>

                <<table class="table table-bordered table-striped table-hover" id="myTable">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->name }}</td>
                                <td>
                                    <a class="btn btn-warning btn-sm" href="{{ route('category.edit', $category->id) }}">Ubah</a>
                                    <form action="{{ route('category.destroy', $category->id) }}" method="POST" class="d-inline ms-1">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada kategori yang terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
