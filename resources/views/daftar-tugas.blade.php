<h1>Ada {{ $daftarTugas->count() }} tugas</h1>
<ol>
    <form action="/tugas" method="POST">
    @csrf 
    </form>

    <input type="text" name="deskripsi" placeholder="masukkan tugas">
    <button type="submit">Tambah</button>
    <hr>

    @foreach ($daftarTugas as $tugas)
        <li>{{ $tugas->deskripsi }}</li>
    @endforeach
</ol>