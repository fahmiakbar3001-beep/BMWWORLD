<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    http_response_code(403);
    exit;
}
if (!isset($conn)) {
    include "koneksi.php";
}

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
    $idSafe       = (int) $row["id"];
    $judulRaw     = (string) $row["judul"];
    $isiRaw       = (string) $row["isi"];
    $tanggalRaw   = (string) $row["tanggal"];
    $usernameRaw  = (string) $row["username"];
    $gambarRaw    = basename((string) $row["gambar"]);

    $judulSafe    = htmlspecialchars($judulRaw, ENT_QUOTES, 'UTF-8');
    $tanggalSafe  = htmlspecialchars($tanggalRaw, ENT_QUOTES, 'UTF-8');
    $usernameSafe = htmlspecialchars($usernameRaw, ENT_QUOTES, 'UTF-8');
    $isiSafe      = htmlspecialchars($isiRaw, ENT_QUOTES, 'UTF-8');
    $gambarSafe   = htmlspecialchars($gambarRaw, ENT_QUOTES, 'UTF-8');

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

    $adaGambar = ($gambarRaw !== '' && is_file(__DIR__ . '/img/' . $gambarRaw));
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
            <?php if ($adaGambar): ?>
                <img src="img/<?= $gambarSafe ?>" class="img-fluid" alt="Gambar Artikel">
            <?php endif; ?>
        </td>
        <td>
            <a href="#" title="edit"
               class="badge rounded-pill text-bg-success btn-edit"
               data-id="<?= $idSafe ?>"
               data-judul="<?= $judulSafe ?>"
               data-isi="<?= $isiSafe ?>"
               data-gambar="<?= $gambarSafe ?>">
                <i class="bi bi-pencil"></i>
            </a>
            <a href="#" title="delete"
               class="badge rounded-pill text-bg-danger btn-hapus"
               data-id="<?= $idSafe ?>"
               data-judul="<?= $judulSafe ?>"
               data-gambar="<?= $gambarSafe ?>">
                <i class="bi bi-x-circle"></i>
            </a>
        </td>
    </tr>
<?php
}
$stmt->close();
?>