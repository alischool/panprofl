<?php

$proses=$db->countWhere("proyek",['status'=>'Proses']);
$revisi=$db->countWhere("proyek",['status'=>'Revisi']);
$selesai=$db->countWhere("proyek",['status'=>'Selesai']);

$jumlahproyek=count($db->show("proyek"));
$jumlahklien=$db->countWhere("pengguna",['role'=>'klien']);

$terbaru=$db->sql("SELECT * FROM proyek ORDER BY tanggal_pesan DESC LIMIT 5");

?>

<!-- [ Main Content ] start -->
<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="row align-items-center">
          <div class="col-md-12">
            <div class="page-header-title">
              <h5 class="m-b-10">PanPro FL</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item"><a href="./">Dashboard</a></li>
              <li class="breadcrumb-item" aria-current="page">PanPro FL</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- Statistik -->
    <div class="row">
      <!-- Proses -->
      <div class="col-md-6 col-xl-4">
        <div class="card">
          <div class="card-body">
            <h6 class="mb-2 f-w-400 text-muted">Proses</h6>
            <h4 class="mb-3"><?=$proses?></h4>
            <p class="mb-0 text-muted text-sm">Proyek sedang dikerjakan</p>
          </div>
        </div>
      </div>
      <!-- Revisi -->
      <div class="col-md-6 col-xl-4">
        <div class="card">
          <div class="card-body">
            <h6 class="mb-2 f-w-400 text-muted">Revisi</h6>
            <h4 class="mb-3"><?=$revisi?></h4>
            <p class="mb-0 text-muted text-sm">Proyek sedang direvisi</p>
          </div>
        </div>
      </div>
      <!-- Selesai -->
      <div class="col-md-6 col-xl-4">
        <div class="card">
          <div class="card-body">
            <h6 class="mb-2 f-w-400 text-muted">Selesai</h6>
            <h4 class="mb-3"><?=$selesai?></h4>
            <p class="mb-0 text-muted text-sm">
                Proyek telah selesai
            </p>
          </div>
        </div>
      </div>
      <!-- Proyek Terbaru -->
      <div class="col-md-12 col-xl-8">
        <h5 class="mb-3">Proyek Terbaru</h5>
        <div class="card tbl-card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover table-borderless mb-0">
                <thead>
                  <tr>
                    <th>Nama Proyek</th>
                    <th>Klien</th>
                    <th>Tanggal Pesan</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
<?php

$a=0;

foreach($terbaru as $d){
  $a++;
  $klien=$db->get("pengguna",['id_pengguna'=>$d['id_pengguna']]);

  if($d['status']=="Selesai"){
      $status="<span class='badge bg-light-success text-success'>Selesai</span>";
  }elseif($d['status']=="Revisi"){
      $status="<span class='badge bg-light-warning text-warning'>Revisi</span>";
  }else{
      $status="<span class='badge bg-light-primary text-primary'>Proses</span>";
  }

  echo 
  "<tr>
  <td>$d[nama_proyek]</td>
  <td>$klien[nama]</td>
  <td>$d[tanggal_pesan]</td>
  <td>$status</td>
  </tr>";
}

if($a==0){
    echo 
    "<tr>
    <td colspan='4' align='center'> Belum ada proyek </td>
    </tr>";
  }

?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- Total -->
      <div class="col-md-12 col-xl-4">
        <h5 class="mb-3">Total</h5>
        <div class="card">
          <div class="card-body">
            <h6 class="mb-2 f-w-400 text-muted">Total Proyek</h6>
            <h4 class="mb-3"><?=$jumlahproyek?></h4>
            <p class="mb-0 text-muted text-sm">Jumlah seluruh proyek musik</p>
            <hr>
            <h6 class="mb-2 f-w-400 text-muted">Total Klien</h6>
            <h4 class="mb-3"><?=$jumlahklien?></h4>
            <p class="mb-0 text-muted text-sm">Jumlah klien terdaftar</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ Main Content ] end -->
