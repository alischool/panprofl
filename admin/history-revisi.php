<?php
$tcari=$_POST['tcari'];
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
              <h5 class="m-b-10">Revisi</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="./">Home</a>
              </li>
              <li class="breadcrumb-item">
                <a href="javascript: void(0)">Manajemen Proyek</a>
              </li>
              <li class="breadcrumb-item" aria-current="page">Revisi</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- [ breadcrumb ] end -->
    <!-- [ Main Content ] start -->
    <div class="row">
      <!-- [ sample-page ] start -->
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0">Daftar Revisi</h5>
                <li class="dropdown pc-h-item d-inline-flex">
                  <a
                    class="pc-head-link dropdown-toggle arrow-none text-success"
                    data-bs-toggle="dropdown"
                    href="#"
                    role="button"
                    aria-haspopup="false"
                    aria-expanded="false"
                  > <i class="ti ti-search"></i>
                  </a>
                  <div class="dropdown-menu pc-h-dropdown drp-search text-success">
                    <form method="post" action="#" class="px-3">
                      <div class="form-group mb-0 d-flex align-items-center">
                        <i data-feather="search"></i>
                        <input type="text" name="tcari"
                         class="form-control border-0 shadow-none"
                         placeholder="Cari klien..." value="<?=$tcari?>">
                      </div>
                    </form>
                  </div>
                </li>
              </div>
              <!-- <a href="./?page=tambah-klien" class="btn btn-primary">Tambah</a> -->
            </div>
          </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover table-borderless mb-0">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama Klien</th>
                      <th>Nama Proyek</th>
                      <th>Pesan Revisi</th>
                      <th>Tanggal Revisi</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
if(empty($tcari)){
  $data=$db->show("revisi");
}else{
  $data=$db->sql("SELECT revisi.* FROM revisi JOIN proyek ON revisi.id_proyek=proyek.id_proyek 
  JOIN pengguna ON proyek.id_pengguna=pengguna.id_pengguna WHERE pengguna.role='klien' 
  AND pengguna.nama LIKE '%$tcari%'");
}

$a=0;
foreach ($data as $d) {
  $a++;
  $proyek=$db->get("proyek",['id_proyek'=>$d['id_proyek']]);
  $klien=$db->get("pengguna",['id_pengguna'=>$proyek['id_pengguna']]);
  echo 
  "<tr>
  <td>$a</td>
  <td>$klien[nama]</td>
  <td>$proyek[nama_proyek]</td>
  <td>$d[pesan_revisi]</td>
  <td>$d[tanggal_revisi]</td>
  </tr>";
}

if($a==0){
  echo"<tr><td colspan=4 align=center>
  Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font></td></tr>";
}else{

  if(!empty($tcari)){
    echo"<tr><td colspan=4 align=center>
  Ditemukan <font color=green>$a</font> data berdasarkan kata kunci <font color='green'>$tcari</font></td></tr>";
  }else{
    echo"<tr><td colspan=4 align=center>
    Ditemukan <font color=green>$a</font> data.</td></tr>";
  }
  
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