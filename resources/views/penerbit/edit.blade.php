<x-layout>
<div class="container">
    <h1>Edit Penerbit</h1>
    <form action="{{ route('penerbit.update', $penerbit->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $penerbit->nama) }}">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $penerbit->alamat) }}">
        </div>
        <div class="mb-3">
            <label>Website</label>
            <input type="text" name="website" class="form-control" value="{{ old('website', $penerbit->website) }}">
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
</x-layout>