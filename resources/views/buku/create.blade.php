<x-layout>
    <div class="container">
        <div class="row p-lg-3">
            <div class="col">
                <form action="/buku" method="POST" enctype="multipart/form-data">
                    @csrf
                    <h1>Tambah buku</h1>
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                                    value="{{ old('judul') }}" id="judul" name="judul" required>
                                    @error('judul')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                         @enderror

                    </div>
                    <div class="mb-3">
                        <label>Penulis</label>
                            <select name="penulis_id" class="form-control">
                                <option value="">-- Pilih Penulis --</option>
                                @foreach(\App\Models\Penulis::all() as $pen)
                                    <option value="{{ $pen->id }}">{{ $pen->nama }}</option>
                                @endforeach
                            </select>
                    </div>

                    <div class="mb-3">
                        <label>Penerbit</label>
                        <select name="penerbit_id" class="form-control">
                            <option value="">-- Pilih Penerbit --</option>
                            @foreach(\App\Models\Penerbit::all() as $pub)
                                <option value="{{ $pub->id }}">{{ $pub->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori</label>
                        <select name="category_id" class="form-control">
                            <option value="">--Pilih Kategori--</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div class="mb-3">
                        <label for="sampul" class="form-label">Sampul Buku</label>  
                        <img class="img-preview img-fluid mb-3" width="250px">
                        <input class="form-control @error('sampul') is-invalid @enderror" type="file" id="sampul" name="sampul"
                            onchange="previewImage()">
                            @error('sampul')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button> 
                </form>
            </div>
        </div>
    </div>
    <script>
        function previewImage() {
            const image = document.querySelector('#sampul');
            const imgPreview = document.querySelector('.img-preview');

            imgPreview.style.display = 'block';

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
</x-layout>