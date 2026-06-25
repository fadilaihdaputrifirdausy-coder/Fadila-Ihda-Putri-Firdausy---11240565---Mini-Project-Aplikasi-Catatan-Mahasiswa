<h1>Edit Catatan</h1>

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="/catatan/{{ $catatan->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Judul</label>
    <br>
    <input type="text" name="judul" value="{{ old('judul', $catatan->judul) }}">
    <br><br>

    <label>Isi</label>
    <br>
    <textarea name="isi">{{ old('isi', $catatan->isi) }}</textarea>
    <br><br>

    <label>Tanggal</label>
    <br>
    <input type="date" name="tanggal" value="{{ old('tanggal', $catatan->tanggal) }}">
    <br><br>

    <label>Kategori</label>
    <br>

    <select name="kategori">
        <option value="Akademik"
            {{ old('kategori', $catatan->kategori) == 'Akademik' ? 'selected' : '' }}>
            Akademik
        </option>

        <option value="Tugas"
            {{ old('kategori', $catatan->kategori) == 'Tugas' ? 'selected' : '' }}>
            Tugas
        </option>

        <option value="Pribadi"
            {{ old('kategori', $catatan->kategori) == 'Pribadi' ? 'selected' : '' }}>
            Pribadi
        </option>
    </select>

    <br><br>

    <button type="submit">Update</button>
</form>

<br>

<a href="/catatan">Kembali</a>