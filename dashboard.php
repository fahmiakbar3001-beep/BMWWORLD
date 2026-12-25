<?php
$sql1 = "SELECT * FROM article ORDER BY tanggal DESC";
$hasil1 = $conn->query($sql1);
$jumlah_article = $hasil1->num_rows;
?>
<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">
  <div class="col">
    <div class="card bg-secondary bg-opacity-10 text-white border border-primary mb-3 shadow" style="max-width: 18rem;">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="p-3"><h5 class="card-title"><i class="bi bi-newspaper text-primary"></i> Article</h5></div>
          <div class="p-3"><span class="badge rounded-pill text-bg-primary fs-2"><?php echo $jumlah_article; ?></span></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card bg-secondary bg-opacity-10 text-white border border-primary mb-3 shadow" style="max-width: 18rem;">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="p-3"><h5 class="card-title"><i class="bi bi-camera text-primary"></i> Gallery</h5></div>
          <div class="p-3"><span class="badge rounded-pill text-bg-primary fs-2">0</span></div>
        </div>
      </div>
    </div>
  </div>
</div>