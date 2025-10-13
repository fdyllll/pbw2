<x-layout>
    <div class="container">
        <div class="row p-lg-3">
            <div class="col">
                <form action="/buku/{{ $buku->id }}" method="POST" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <h3>Ubah Buku</h3>

                    {{-- JUDUL --}}
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" class="form-control @error('judul') is-invalid @enderror"
                            value="{{ old('judul', $buku->judul) }}" id="judul" name="judul">
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PENULIS --}}
                    <div class="mb-3">
                        <label for="penulis_id" class="form-label">Penulis</label>
                        <select class="form-select @error('penulis_id') is-invalid @enderror" id="penulis_id" name="penulis_id">
                            <option value="" selected>Pilih Penulis</option>
                            @foreach ($penulis as $p)
                                <option value="{{ $p->id }}" 
                                    {{ old('penulis_id', $buku->penulis_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('penulis_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PENERBIT --}}
                    <div class="mb-3">
                        <label for="penerbit_id" class="form-label">Penerbit</label>
                        <select class="form-select @error('penerbit_id') is-invalid @enderror" id="penerbit_id" name="penerbit_id">
                            <option value="" selected>Pilih Penerbit</option>
                            @foreach ($penerbit as $pn)
                                <option value="{{ $pn->id }}" 
                                    {{ old('penerbit_id', $buku->penerbit_id) == $pn->id ? 'selected' : '' }}>
                                    {{ $pn->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('penerbit_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KATEGORI --}}
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select class="form-select form-select-md mb-3 @error('category_id') is-invalid @enderror"
                            id="category_id" name="category_id">
                            <option value="" selected>Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ old('category_id', $buku->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- SAMPUL --}}
                    <div class="mb-3">
                        <label for="sampul" class="form-label">Sampul Buku</label>
                        @if ($buku->sampul)
                            <img src="{{ asset('storage/' . $buku->sampul) }}" 
                                class="img-preview img-fluid mb-3 d-block" width="250px">
                        @else
                            <img class="img-preview img-fluid mb-3" width="250px">
                        @endif

                        <input type="hidden" name="sampulLama" value="{{ $buku->sampul }}">
                        <input class="form-control @error('sampul') is-invalid @enderror" type="file"
                            id="sampul" name="sampul" onchange="previewImage()">
                        @error('sampul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage() {
            const sampul = document.querySelector('#sampul');
            const imgPreview = document.querySelector('.img-preview');
            imgPreview.style.display = 'block';
            const oFReader = new FileReader();
            oFReader.readAsDataURL(sampul.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
</x-layout>
