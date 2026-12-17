<?php

$id = $_GET['id'];
$id_klien = $_SESSION['klien_id'];

if(!empty($id)){
  $data = $db->get("proyek", ['id_proyek'=>$id,'id_pengguna'=>$id_klien]);
}

$revisi = $db->getWhere("revisi", ['id_proyek'=>$id]);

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
              <h5 class="m-b-10">Detail Proyek</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item">
                  <a href="javascript: void(0)">Manajemen Proyek</a>
              </li>
              <li class="breadcrumb-item">
                  <a href="./?page=proyek">Proyek Saya</a>
              </li>
              <li class="breadcrumb-item" aria-current="page">
                  Detail Proyek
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
      <div class="col-md-12 col-xl-7">
        <div class="card">
          <div class="card-header">
            <h5>Informasi Proyek</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered">
                <tr>
                  <th>Nama Proyek</th>
                  <td><?=$data['nama_proyek']?></td>
                </tr>

                <tr>
                  <th>Deskripsi</th>
                  <td><?=$data['deskripsi']?></td>
                </tr>

                <tr>
                  <th>Tanggal Pesan</th>
                  <td><?=$data['tanggal_pesan']?></td>
                </tr>

                <tr>
                  <th>Status</th>
                  <td>
                    <?php
                    if($data['status']=="Proses"){
                      echo "<span class='badge bg-light-primary text-primary'>Proses</span>";
                    }elseif($data['status']=="Revisi"){
                      echo "<span class='badge bg-light-warning text-warning'>Revisi</span>";
                    }else{
                      echo "<span class='badge bg-light-success text-success'>Selesai</span>";
                    }
                    ?>
                  </td>
                </tr>

<?php
if($data['preview']!=""){
  $preview="<audio controls>
  <source src='../assets/uploads/preview/$data[preview]'>
  </audio>";
}else{
  $preview="Belum ada preview audio";
}
?>

                <tr>
                  <th>Preview Audio</th>
                  <td><?=$preview?></td>
                </tr>

<?php
if($data['file_proyek']!=""){
  $zip="<a href='../assets/uploads/project/$data[file_proyek]' download><span class='btn btn-success'>Download</span></a>";
}else{
  $zip="Belum ada file proyek";
}
?>

                <tr>
                  <th>File Proyek</th>
                  <td><?=$zip?></td>
                </tr>
              </table>
            </div>
            <a href="./?page=proyek" class="btn btn-secondary">
                <i class="ti ti-arrow-left"></i> Kembali
            </a>
          </div>
        </div>
      </div>
      <!-- Riwayat Revisi -->
      <div class="col-md-12 col-xl-5">
        <div class="card">
          <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
              <h5>Riwayat Revisi</h5>
              <a href="./?page=tambah-revisi&id=<?=$id?>"
                  class="btn btn-primary btn-sm">
                  Tambah
              </a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover table-borderless mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Pesan Revisi</th>
                    <th>Tanggal</th>
                  </tr>
                </thead>
                <tbody>
<?php

$a = 0;

foreach($revisi as $r){
  $a++;

  echo "<tr>
  <td>$a</td>
  <td>$r[pesan_revisi]</td>
  <td>$r[tanggal_revisi]</td>
  </tr>";
}

if($a==0){
  echo "<tr><td colspan='3' class='text-center'>Belum ada riwayat revisi</td></tr>";
}

?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ Main Content ] end -->