<?php

$id = $_GET['id'];
$id_klien = $_SESSION['klien_id'];

if(!empty($id)){
  $data = $db->get("proyek", [
    'id_proyek'=>$id,
    'id_pengguna'=>$id_klien
  ]);
}

if(isset($_POST['csimpan'])){
  $tpesan = $_POST['tpesan'];
  $waktu = date('Y-m-d H:i:s');

  $db->insert("revisi",[
    'id_proyek'=>$id,
    'pesan_revisi'=>$tpesan,
    'tanggal_revisi'=>$waktu
  ]);

  $db->save("proyek",[
    'status'=>'Revisi'
  ],['id_proyek'=>$id]);

  echo "<script>window.location.assign('./?page=detail-proyek&id=$id');</script>";
}

?>


<!-- [ Main Content ] start -->
<div class="pc-container">
  <div class="pc-content">
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
      <div class="page-block">
        <div class="row align-items-center">
          <div class="col-md-12">
            <div class="page-header-title">
                <h5 class="m-b-10">Ajukan Revisi</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item">
                  <a href="./">Home</a>
              </li>
              <li class="breadcrumb-item">
                  <a href="javascript: void(0)">Manajemen Proyek</a>
              </li>
              <li class="breadcrumb-item">
                  <a href="./?page=proyek">Data Proyek</a>
              </li>
              <li class="breadcrumb-item">
                  <a href="./?page=detail-proyek&id=<?=$id?>">Detail Proyek</a>
              </li>
              <li class="breadcrumb-item" aria-current="page">
                  Ajukan Revisi
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- [ breadcrumb ] end -->
    <!-- [ Main Content ] start -->
    <div class="row">
      <!-- [ sample-page ] start -->
      <div class="col-md-12 col-xl-8">
        <div class="card">
          <div class="card-header">
            <h5>Form Permintaan Revisi</h5>
          </div>
          <div class="card-body">
            <form method="POST">
              <div class="form-group mb-3">
                <label class="form-label">Nama Proyek</label>
                <input type="text"
                        class="form-control"
                        value="<?=$data['nama_proyek']?>"
                        readonly>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Pesan Revisi</label>
                <textarea name="tpesan"
                          class="form-control"
                          rows="4"
                          placeholder="Tuliskan permintaan revisi proyek..."
                          required></textarea>
              </div>
              <button type="submit" name="csimpan" class="btn btn-primary">Kirim
              </button>
              <a href="./?page=detail-proyek&id=<?=$id?>" class="btn btn-secondary">Kembali</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ Main Content ] end -->