\
<h2>Integrasi REST API - Data Artikel</h2>

<hr>

<h3>Tambah Artikel</h3>

<form id="form-artikel">

    <label>Judul Artikel</label>
    <input type="text" id="judul" required>

    <br><br>

    <label>Kategori</label>
    <input type="text" id="kategori" required>

    <br><br>

    <label>Status</label>
    <select id="status" required>
        <option value="">Pilih Status</option>
        <option value="Publikasi">Publikasi</option>
        <option value="Draft">Draft</option>
    </select>

    <br><br>

    <label>Isi Artikel</label>
    <textarea id="isi" required></textarea>

    <br><br>

    <button type="submit">Simpan Artikel</button>

</form>

<p id="pesan-api" aria-live="polite"></p>

<hr>

<h3>Daftar Artikel dari API</h3>

<div id="daftar-artikel" aria-live="polite">
    Data sedang dimuat...
</div>

<script src="/Lab10web_00P/intergrasi_oop/assets/js/artikel-api.js" defer></script>
