<?php

$id = $_GET['id'];

// ambil data proyek
if(!empty($id)){
  $data = $db->get("proyek", ['id_proyek'=>$id]);
}

// ambil data klien
$klien = $db->getWhere("pengguna", ['role'=>'klien']);

// proses simpan
if(isset($_POST['csimpan'])){
  $tklien = $_POST['tklien'];
  $tnama = $_POST['tnama'];
  $tdeskripsi = $_POST['tdeskripsi'];
  $waktu = date('Y-m-d H:i:s');
  $tstatus = $_POST['tstatus'];
  $tpreview = $_FILES['tpreview'];
  $tzip = $_FILES['tzip'];
  $namapreview = basename($tpreview['name']);
  $namazip = basename($tzip['name']);

 if(empty($id)){
  // tambah
  $db->insert("proyek",[
    'id_pengguna'=>$tklien,
    'nama_proyek'=>$tnama,
    'deskripsi'=>$tdeskripsi,
    'tanggal_pesan'=>$waktu,
    'status'=>$tstatus,
    'preview'=>$namapreview,
    'file_proyek'=>$namazip
  ]);

}else{

  if($namapreview!=""){
    if($data['preview']!=""){
      unlink("../assets/uploads/preview/$data[preview]");
    }
  }else{
    $namapreview=$data['preview'];
  }

  if($namazip!=""){
    if($data['file_proyek']!=""){
      unlink("../assets/uploads/project/$data[file_proyek]");
    }
  }else{
    $namazip=$data['file_proyek'];
  }

  // edit
  $db->save("proyek",[
    'id_pengguna'=>$tklien,
    'nama_proyek'=>$tnama,
    'deskripsi'=>$tdeskripsi,
    'status'=>$tstatus,
    'preview'=>$namapreview,
    'file_proyek'=>$namazip
  ],['id_proyek'=>$id]);

  }

  // preview
  if(!empty($namapreview)){
    move_uploaded_file($tpreview['tmp_name'], "../assets/uploads/preview/".$namapreview);
  }

  // file proyek
  if(!empty($namazip)){
    move_uploaded_file($tzip['tmp_name'], "../assets/uploads/project/".$namazip);
  }

  echo "<script>window.location.assign('./?page=proyek');</script>";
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
              <h5><?=empty($id) ? 'Tambah Proyek' : 'Edit Proyek'?></h5>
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
              <li class="breadcrumb-item" aria-current="page"><?=empty($id) ? 'Tambah Proyek' : 'Edit Proyek'?></li>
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
            <h5><?=empty($id) ? 'Tambah Proyek' : 'Edit Proyek'?></h5>
          </div>
          <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
              <div class="form-group mb-3">
                <label class="form-label">Klien</label>
                <select name="tklien" class="form-control" required>
                  <option value="">-- Pilih Klien --</option>
<?php
foreach($klien as $k){
  echo "<option value='$k[id_pengguna]'";
  if(isset($data['id_pengguna']) && $data['id_pengguna']==$k['id_pengguna']){
    echo " selected";
  }
  echo ">$k[nama]</option>";
}
?>
                </select>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Nama Proyek</label>
                <input type="text" name="tnama" class="form-control" 
                        placeholder="Masukkan nama proyek"
                        value="<?=$data['nama_proyek'];?>"
                        required>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Deskripsi Proyek</label>
                <textarea name="tdeskripsi" 
                          class="form-control" 
                          rows="4" 
                          placeholder="Masukkan deskripsi proyek" 
                          required><?=$data['deskripsi'];?></textarea>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Status Proyek
                </label>
                <select name="tstatus" class="form-control" required>
<?php
$status = ['Proses', 'Revisi', 'Selesai'];

foreach($status as $s){
  echo "<option value='$s'";
  if(isset($data['status']) && $data['status']==$s){
    echo " selected";
  }
  echo ">$s</option>";
}
?>
                </select>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Preview Audio</label>
                <input type="file" name="tpreview" class="form-control" accept=".mp3,.wav,.ogg,.m4a, .aac, .flac">
<?php
if(!empty($data['preview'])){
  echo "<p class='mt-2'>File sekarang: $data[preview]</p>";
}
?>
              </div>

              <div class="form-group mb-3">
                <label class="form-label">File Proyek (ZIP)</label>
                <input type="file" name="tzip" class="form-control" accept=".zip, .rar, .7z, .tar">
<?php
if(!empty($data['file_proyek'])){
  echo "<p class='mt-2'>File sekarang: $data[file_proyek]</p>";
}
?>
              </div>

              <button type="submit" name="csimpan" class="btn btn-primary">Simpan</button>

              <a href="./?page=proyek" class="btn btn-secondary">Kembali</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- [ Main Content ] end -->