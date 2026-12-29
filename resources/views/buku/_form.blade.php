@if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<table cellpadding="6">
    <tr>
        <td><label for="judul">Judul</label></td>
        <td>:</td>
        <td><input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required></td>
    </tr>
    <tr>
        <td><label for="pengarang">Pengarang</label></td>
        <td>:</td>
        <td><input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}" required></td>
    </tr>
    <tr>
        <td><label for="penerbit">Penerbit</label></td>
        <td>:</td>
        <td><input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required></td>
    </tr>
    <tr>
        <td><label for="tahun_terbit">Tahun Terbit</label></td>
        <td>:</td>
        <td><input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1000" max="2100" required></td>
    </tr>
    <tr>
        <td><label for="stok">Stok</label></td>
        <td>:</td>
        <td><input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required></td>
    </tr>
</table>

<button type="submit">{{ $submitLabel }}</button>
<a href="{{ route('buku.index') }}">Batal</a>
