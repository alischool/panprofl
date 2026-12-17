<?php

$id = $_GET['id'];

if(!empty($id)){
  $data = $db->get("pengguna", ['id_pengguna'=>$id]);
}

// Proses simpan
if(isset($_POST['csimpan'])){
  $tnama = $_POST['tnama'];
  $thp = $_POST['thp'];
  $tusername = $_POST['tusername'];
  $tpass = $_POST['tpass'];

  // Tambah klien
  if(empty($id)){
    $db->insert("pengguna",[
      'nama'=>$tnama,
      'no_hp'=>$thp,
      'username'=>$tusername,
      'password'=>md5($tpass),
      'role'=>'klien'
    ]);
  }else{
    // Edit klien
    if(!empty($tpass)){
      $db->save("pengguna",[
        'nama'=>$tnama,
        'no_hp'=>$thp,
        'username'=>$tusername,
        'password'=>md5($tpass)
    ],['id_pengguna'=>$id]);
  }else{
      $db->save("pengguna",[
        'nama'=>$tnama,
        'no_hp'=>$thp,
        'username'=>$tusername
    ],['id_pengguna'=>$id]);
    }
  }

    echo "<script>window.location.assign('./?page=klien');</script>";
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
              <h5 class="m-b-10"><?=empty($id) ? 'Tambah Klien' : 'Edit Klien'?></h5>
            </div>

            <ul class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="./">Home</a>
              </li>
              <li class="breadcrumb-item">
                <a href="javascript: void(0)">Manajemen Proyek</a>
              </li>
              <li class="breadcrumb-item">
                <a href="./?page=klien">Data Klien</a>
              </li>
              <li class="breadcrumb-item" aria-current="page">
                <?=empty($id) ? 'Tambah Klien' : 'Edit Klien'?>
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
      <div class="col-md-12 col-xl-6">

        <div class="card">
          <div class="card-header">
            <h5><?=empty($id) ? 'Form Tambah Klien' : 'Form Edit Klien'?></h5>
          </div>

          <div class="card-body">

            <form method="POST">

              <div class="form-group mb-3">
                <label class="form-label">Nama Klien</label>
                <input type="text"
                       name="tnama"
                       class="form-control"
                       placeholder="Masukkan nama klien"
                       value="<?=$data['nama'];?>"
                       required>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Nomer HP</label>
                <input type="text"
                       name="thp"
                       class="form-control"
                       placeholder="Masukkan Nomer HP"
                       value="<?=$data['no_hp'];?>"
                       required>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Username</label>
                <input type="text"
                       name="tusername"
                       class="form-control"
                       placeholder="Masukkan username"
                       value="<?=$data['username'];?>"
                       required>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Password</label>
                <input type="password"
                       name="tpass"
                       class="form-control"
                       placeholder="<?=empty($id) ? 'Masukkan password' : 'Kosongkan jika tidak ingin mengganti password'?>"
                       <?=empty($id) ? 'required' : ''?>>
              </div>

              <div class="mt-4">
                <button type="submit" name="csimpan" class="btn btn-primary">
                  Simpan
                </button>

                <a href="./?page=klien" class="btn btn-secondary">
                  Kembali
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ Main Content ] end -->