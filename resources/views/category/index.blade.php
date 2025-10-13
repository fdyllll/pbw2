<x-layout>
    <div class="container mt-5">
        <div class="card">
            <h3 class="card-header">Ini Halaman Buku</h3>
            <div class="card-body">
                <div class="col-sm-7 mb-3">
                    <a href="{{route('category.create')}}" class="btn btn-primary mb-3">Tambah Kategori</a>
                </div>

                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($categories as $category)
                            <tr class="text-center">
                            <td>{{ $loop->iteration}}</td>
                            <td>{{ $category->name }}</td>
                            </td>
                            <td>
                                <a href=></a>
                                <a class="btn btn-warning btn-sm" href="{{route('category.edit',$category->id)}}">Ubah</a>
                                <form action="{{route('category.destroy',$category->id)}}" method="POST" class="d-inline ms-1">
                                    @method('delete')
                                    @csrf
                                    <button class="btn btn-danger" onclick="return confirm('Yakin Ingin Menghapus Kategori Ini ?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($categories->isEmpty())
                    <p class="text-center text-muted mb-3">Belum ada kategori yang terdaftar.</p>
                @endif  
            </div>
        </div>
    </div>
</x-layout>
