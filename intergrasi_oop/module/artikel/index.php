
<?php

require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

// Mengambil semua data artikel
$artikel = $db->getAllArtikel();

?>

<h2>Daftar Artikel</h2>

<p>
    <a href="/Lab10web_00P/intergrasi_oop/artikel/tambah">
        + Tambah Artikel
    </a>
</p>

<?php if (count($artikel) > 0): ?>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

    <tr>
        <th>No</th>
        <th>Judul Artikel</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Isi Artikel</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>

    <?php foreach ($artikel as $row): ?>

    <tr>
        <td><?= $no++ ?></td>

        <td>
            <?= htmlspecialchars($row["judul"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($row["kategori"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($row["status"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($row["isi"]) ?>
        </td>

        <td>
            <a href="/Lab10web_00P/intergrasi_oop/artikel/ubah?id=<?= $row["id"] ?>">
                Ubah
            </a>
            |
            <a href="/Lab10web_00P/intergrasi_oop/artikel/hapus?id=<?= $row["id"] ?>"
               onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                Hapus
            </a>
        </td>
    </tr>

    <?php endforeach; ?>

</table>

<?php else: ?>

    <p>Belum ada artikel yang tersimpan.</p>

<?php endif; ?>

<?php $db->close(); ?>
