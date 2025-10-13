<x-layout>   
    <div class="container">
        <div class="row p-lg-3">
            <div class="col">
                <form action="{{ route('mahasiswa.store') }}" method="POST">
                    @csrf
                    <h1>Tambah Mahasiswa</h1>
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" 
                                    value="{{ old('nim') }}" id="nim" name="nim" required
                                    inputmode="numeric" pattern="\d{5,12}" minlength="5" maxlength="12"
                                    placeholder="Contoh: 1234567">
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">NAMA</label>
                        <input type="text" class="form-control" 
                                    value="{{ old('nama') }}" id="nama" name="nama" required
                                    placeholder="Contoh: Adili Jokowi">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" 
                        value="{{ old('email') }}" id="email" name="email" required
                        placeholder="example@gmail.com">
                    </div>
                        <div class="mb-3">
                        <label for="penulis" class="form-label">Password</label>
                        <input type="password" class="form-control" 
                        value="{{ old('nama') }}" id="password" name="password" required
                        placeholder="password">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button> 
                </form>
            </div>
        </div>
    </div>
<script>
</script>
</x-layout>