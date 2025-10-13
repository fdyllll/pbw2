<x-layout>
<form action="{{route('category.store')}}" method="POST">
    @csrf
    <label >Nama Kategori</label>
    <input type="text" name="name" class="form-control" required>
    <button type="submit" class="btn btn-primary mt-2">Simpan</button>
</form>
</x-layout>