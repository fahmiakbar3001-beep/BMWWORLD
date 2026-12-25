<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
if (!isset($conn)) {
    include "koneksi.php";
}
?>
<div class="container">
    <div class="row mb-2 align-items-center">
        <div class="col-md-6">
            <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Article
            </button>
        </div>
        <div class="col-md-6">
            <div class="input-group mb-2">
                <input type="text" id="search" class="form-control" placeholder="Ketikkan minimal 3 karakter untuk pencarian..">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="table-responsive">
            <table class="table table-dark table-hover table-bordered border-secondary">
                <thead class="table-dark border-primary">
                    <tr>
                        <th>No</th>
                        <th class="w-25">Judul</th>
                        <th class="w-50">Isi</th>
                        <th class="w-50">Gambar</th>
                        <th class="w-25">Aksi</th>
                    </tr>
                </thead>
                <tbody id="result"></tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white border border-primary">
                <div class="modal-header border-secondary">
                    <h1 class="modal-title fs-5" id="modalTambahLabel">Tambah Article</h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="admin.php?page=article" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="judul" name="judul" placeholder="Tuliskan Judul Artikel" required>
                        </div>
                        <div class="mb-3">
                            <label for="isi" class="form-label">Isi</label>
                            <textarea class="form-control" id="isi" placeholder="Tuliskan Isi Artikel" name="isi" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar</label>
                            <input type="file" class="form-control" id="gambar" name="gambar">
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

    <!-- Modal Edit (Tunggal) -->
    <div class="modal fade" id="modalEdit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white border border-primary">
                <div class="modal-header border-secondary">
                    <h1 class="modal-title fs-5" id="modalEditLabel">Edit Article</h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="admin.php?page=article" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        <input type="hidden" name="gambar_lama" id="edit_gambar_lama">
                        <div class="mb-3">
                            <label for="edit_judul" class="form-label">Judul</label>
                            <input type="text" class="form-control" name="judul" id="edit_judul" placeholder="Tuliskan Judul Artikel" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_isi" class="form-label">Isi</label>
                            <textarea class="form-control" placeholder="Tuliskan Isi Artikel" name="isi" id="edit_isi" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_gambar" class="form-label">Ganti Gambar</label>
                            <input type="file" class="form-control" name="gambar" id="edit_gambar">
                        </div>
                        <div class="mb-3" id="edit_preview_wrap" style="display: none;">
                            <label class="form-label">Gambar Lama</label><br>
                            <img src="" id="edit_preview_img" class="img-fluid" alt="Gambar Artikel">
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

    <!-- Modal Hapus (Tunggal) -->
    <div class="modal fade" id="modalHapus" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white border border-primary">
                <div class="modal-header border-secondary">
                    <h1 class="modal-title fs-5" id="modalHapusLabel">Konfirmasi Hapus Article</h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="admin.php?page=article">
                    <div class="modal-body">
                        <p class="mb-0">Yakin akan menghapus artikel "<strong id="hapus_judul"></strong>"?</p>
                        <input type="hidden" name="id" id="hapus_id">
                        <input type="hidden" name="gambar" id="hapus_gambar">
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <input type="submit" value="hapus" name="hapus" class="btn btn-danger">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function loadData(keyword = '') {
    $.ajax({
        url: "article_search.php",
        type: "POST",
        data: { keyword: keyword },
        success: function (data) {
            $("#result").html(data);
        }
    });
}

loadData();

$("#search").on("keyup", function () {
    const keyword = $(this).val();
    if (keyword.length >= 3 || keyword.length === 0) {
        loadData(keyword);
    }
});

$(document).on("click", ".btn-edit", function (e) {
    e.preventDefault();
    const $btn = $(this);
    const id = $btn.attr("data-id") || "";
    const judul = $btn.attr("data-judul") || "";
    const isi = $btn.attr("data-isi") || "";
    const gambar = $btn.attr("data-gambar") || "";

    $("#edit_id").val(id);
    $("#edit_judul").val(judul);
    $("#edit_isi").val(isi);
    $("#edit_gambar_lama").val(gambar);
    $("#edit_gambar").val("");

    if (gambar !== "") {
        $("#edit_preview_img").attr("src", "img/" + encodeURIComponent(gambar));
        $("#edit_preview_wrap").show();
    } else {
        $("#edit_preview_img").attr("src", "");
        $("#edit_preview_wrap").hide();
    }

    const modalEl = document.getElementById("modalEdit");
    if (modalEl && typeof bootstrap !== "undefined") {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
});

$(document).on("click", ".btn-hapus", function (e) {
    e.preventDefault();
    const $btn = $(this);
    const id = $btn.attr("data-id") || "";
    const judul = $btn.attr("data-judul") || "";
    const gambar = $btn.attr("data-gambar") || "";

    $("#hapus_id").val(id);
    $("#hapus_judul").text(judul);
    $("#hapus_gambar").val(gambar);

    const modalEl = document.getElementById("modalHapus");
    if (modalEl && typeof bootstrap !== "undefined") {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
});
</script>

<?php
include_once "upload_foto.php";

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'] ?? '';
    $isi = $_POST['isi'] ?? '';
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'] ?? '';

    if ($nama_gambar !== '') {
        $cek_upload = upload_foto($_FILES["gambar"]);
        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            $msg = addslashes($cek_upload['message']);
            echo "<script>alert('{$msg}'); document.location='admin.php?page=article';</script>";
            exit;
        }
    }

    if (isset($_POST['id']) && $_POST['id'] !== '') {
        $id = (int) $_POST['id'];
        $gambar_lama = basename($_POST['gambar_lama'] ?? '');

        if ($nama_gambar === '') {
            $gambar = $gambar_lama;
        } else {
            $path_lama = __DIR__ . "/img/" . $gambar_lama;
            if ($gambar_lama !== '' && is_file($path_lama)) {
                @unlink($path_lama);
            }
        }

        $stmt = $conn->prepare("UPDATE article SET judul = ?, isi = ?, gambar = ?, tanggal = ?, username = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
        $stmt->close();
    }

    echo $simpan
        ? "<script>alert('Simpan data sukses'); document.location='admin.php?page=article';</script>"
        : "<script>alert('Simpan data gagal'); document.location='admin.php?page=article';</script>";
}

if (isset($_POST['hapus'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $gambar = basename($_POST['gambar'] ?? '');

    $stmt = $conn->prepare("DELETE FROM article WHERE id = ?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();
    $stmt->close();

    if ($hapus && $gambar !== '') {
        $path_gambar = __DIR__ . "/img/" . $gambar;
        if (is_file($path_gambar)) {
            @unlink($path_gambar);
        }
    }

    echo $hapus
        ? "<script>alert('Hapus data sukses'); document.location='admin.php?page=article';</script>"
        : "<script>alert('Hapus data gagal'); document.location='admin.php?page=article';</script>";
}
?>