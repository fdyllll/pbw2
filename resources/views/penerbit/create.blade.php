<x-layout>
<div class="container">
    <h1>Tambah Penerbit</h1>
    <form action="{{ route('penerbit.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
        </div>
        <div class="mb-3">
            <label>Website</label>
            <input type="text" name="website" class="form-control" value="{{ old('website') }}">
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
</x-layout>
