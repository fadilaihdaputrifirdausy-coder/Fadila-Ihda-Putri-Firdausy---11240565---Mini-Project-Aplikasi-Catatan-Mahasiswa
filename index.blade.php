<style> 
    th, td { 
        padding: 10px; 
    } 
</style>

<h1>Daftar Catatan</h1>
<a href="/catatan/create" >
    <button type="button" style="width:70px; padding:6px;">Tambah</button>
</a>
<hr>

<table border="1">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Isi</th>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($catatan as $c)
        <tr>
            <td>{{ $c->judul }}</td>
            <td>{{ $c->isi }}</td>
            <td>{{ $c->tanggal }}</td>
            <td>{{ $c->kategori }}</td>
            <td style="padding:15px;">

                <a href="/catatan/{{ $c->id }}/edit">
                    <button type="button" style="width:70px;">Edit</button></a>

                <br><br>
                
                <form action="/catatan/{{ $c->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="width:70px;">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>