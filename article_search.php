<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM article 
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();
$hasil = $stmt->get_result();

$no = 1;
while ($row = $hasil->fetch_assoc()) {
    $judulSafe    = htmlspecialchars($row["judul"], ENT_QUOTES, 'UTF-8');
    $tanggalSafe  = htmlspecialchars($row["tanggal"], ENT_QUOTES, 'UTF-8');
    $usernameSafe = htmlspecialchars($row["username"], ENT_QUOTES, 'UTF-8');
    $isiSafe      = htmlspecialchars($row["isi"], ENT_QUOTES, 'UTF-8');

    if ($keyword !== '') {
        $kwSafe   = htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');
        $hl       = '<span class="bg-danger-subtle text-dark">' . $kwSafe . '</span>';
        $judul    = str_ireplace($kwSafe, $hl, $judulSafe);
        $tanggal  = str_ireplace($kwSafe, $hl, $tanggalSafe);
        $username = str_ireplace($kwSafe, $hl, $usernameSafe);
        $isi      = str_ireplace($kwSafe, $hl, $isiSafe);
    } else {
        $judul    = $judulSafe;
        $tanggal  = $tanggalSafe;
        $username = $usernameSafe;
        $isi      = $isiSafe;
    }
?>
    <tr>
        <td><?= $no++ ?></td>
        <td>
            <strong><?= $judul ?></strong>
            <br>pada : <?= $tanggal ?>
            <br>oleh : <?= $username ?>
        </td>
        <td><?= $isi ?></td>
        <td>
            <?php
            if ($row["gambar"] != '') {
                if (file_exists('img/' . $row["gambar"] . '')) {
                    echo '<img src="img/' . htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8') . '" class="img-fluid" alt="Gambar Artikel">';
                }
            }
            ?>
        </td>
        <td>
            <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil"></i></a>
            <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-x-circle"></i></a>
        </td>
    </tr>

    <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white border border-primary">
                <div class="modal-header border-secondary">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Article</h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="hidden" name="id" value="<?= $row["id"] ?>">
                            <input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= $judulSafe ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="isi">Isi</label>
                            <textarea class="form-control" placeholder="Tuliskan Isi Artikel" name="isi" required><?= $isiSafe ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Ganti Gambar</label>
                            <input type="file" class="form-control" name="gambar">
                        </div>
                        <div class="mb-3">
                            <label for="formGroupExampleInput3" class="form-label">Gambar Lama</label>
                            <?php
                            if ($row["gambar"] != '') {
                                if (file_exists('img/' . $row["gambar"] . '')) {
                                    echo '<br><img src="img/' . htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8') . '" class="img-fluid" alt="Gambar Artikel">';
                                }
                            }
                            ?>
                            <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white border border-primary">
                <div class="modal-header border-secondary">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Konfirmasi Hapus Article</h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="formGroupExampleInput" class="form-label">Yakin akan menghapus artikel "<strong><?= $judulSafe ?></strong>"?</label>
                            <input type="hidden" name="id" value="<?= $row["id"] ?>">
                            <input type="hidden" name="gambar" value="<?= htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <input type="submit" value="hapus" name="hapus" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php
}
$stmt->close();
?>