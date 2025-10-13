<x-layout>
<div class="container">
    <h1>Edit Penulis</h1>
    <form action="{{ route('penulis.update', $penulis->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $penulis->nama) }}">
        </div>
        <div class="mb-3">
            <label>Bio</label>
            <textarea name="bio" class="form-control">{{ old('bio', $penulis->bio) }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
</x-layout>
