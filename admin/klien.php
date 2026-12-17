<script>
  function konfirmasi(id) {
    
    if(confirm("Apakah data akan dihapus")==true){
      window.location.assign("./?page=hapus-klien&id="+id);
    }
  }
</script>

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
              <h5 class="m-b-10">Data Klien</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item"><a href="javascript: void(0)">Manajemen Proyek</a></li>
              <li class="breadcrumb-item" aria-current="page">Data Klien</li>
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
                <h5 class="mb-0">Daftar Klien</h5>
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
              <a href="./?page=tambah-klien" class="btn btn-primary">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover table-borderless mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Username</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
<?php
if(empty($tcari)){
  $data=$db->getwhere("pengguna", ['role'=>'klien']);
}else{
  $data=$db->sql("select * from pengguna where role='klien' AND nama like '%$tcari%'");
}

$a=0;
foreach ($data as $d) {
  $a++;
    echo 
    "<tr>
    <td>$a</td>
    <td>$d[nama]</td>
    <td>$d[no_hp]</td>
    <td>$d[username]</td>
    <td class='text-center'>

    <a href='./?page=tambah-klien&id=$d[id_pengguna]' class='btn btn-warning btn-sm'>
    <i class='ti ti-edit'></i>
    </a>

    <a href='javascript:konfirmasi($d[id_pengguna])' class='btn btn-danger btn-sm'>
    <i class='ti ti-trash'></i>
    </a>

    </td>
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