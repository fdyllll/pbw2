<x-layout>
    <div class="container">
        <div class="row p-lg-3">
            <h3>Edit Kategori</h3>

            <div class="col">
                <form action="{{route('category.update', $category->id)}}" method="POST">
                    @method('put')
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name',$category->name) }}" id="name" name="name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
