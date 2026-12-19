
<h2>Daftar Artikel dari API</h2>

<hr>

<h3>Tambah Artikel Baru</h3>

<form id="form-artikel">

    <label>Judul Artikel</label>
    <br>
    <input
        type="text"
        id="judul"
        placeholder="Masukkan judul artikel"
        required
    >

    <br><br>

    <label>Isi Artikel</label>
    <br>
    <textarea
        id="isi"
        placeholder="Masukkan isi artikel"
        required
    ></textarea>

    <br><br>

    <button type="submit">Simpan Artikel</button>

</form>

<p id="pesan-api" aria-live="polite"></p>

<hr>

<h3>Daftar Artikel</h3>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
