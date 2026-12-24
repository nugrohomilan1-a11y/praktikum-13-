
<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$kategori = $db->getAllKategori();
?>

<h2>Daftar Kategori</h2>

<a href="/Lab10web_00P/intergrasi_oop/kategori/tambah">
    Tambah Kategori
</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach ($kategori as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td>
                <a href="/Lab10web_00P/intergrasi_oop/kategori/ubah?id=<?= $row['id'] ?>">
                    Ubah
                </a>

                |

                <a href="/Lab10web_00P/intergrasi_oop/kategori/hapus?id=<?= $row['id'] ?>"
                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                    Hapus
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php $db->close(); ?>
