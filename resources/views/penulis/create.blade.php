<x-layout>
<div class="container">
    <h1>Tambah Penulis</h1>
    <form action="{{ route('penulis.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
        </div>
        <div class="mb-3">
            <label>Bio</label>
            <textarea name="bio" class="form-control">{{ old('bio') }}</textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
</x-layout>
