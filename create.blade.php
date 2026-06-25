<h1>Tambah Catatan</h1>

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="/catatan" method="POST">
    @csrf

    <input type="text" name="judul" placeholder="Judul" value="{{ old('judul') }}">
    <br><br>

    <textarea name="isi" placeholder="Isi catatan">{{ old('isi') }}</textarea>
    <br><br>

    <label>Tanggal</label>
    <br>
    <input type="date" name="tanggal" value="{{ old('tanggal') }}">
    <br><br>

    <label>Kategori</label>
    <br>
    <select name="kategori">
        <option value="Akademik" {{ old('kategori') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
        <option value="Tugas" {{ old('kategori') == 'Tugas' ? 'selected' : '' }}>Tugas</option>
        <option value="Pribadi" {{ old('kategori') == 'Pribadi' ? 'selected' : '' }}>Pribadi</option>
    </select>
    <br><br>

    <button type="submit">Simpan</button>

<a href="/catatan">
    <button type="button">Kembali</button>
</a>
</form>