<?php

$id = $_GET['id'];

if(!empty($id)){

    $proyek = $db->getWhere("proyek",['id_pengguna'=>$id]);

    foreach($proyek as $p){

        if($p['preview']!=""){
            unlink("../assets/uploads/preview/$p[preview]");
        }
        if($p['file_proyek']!=""){
            unlink("../assets/uploads/project/$p[file_proyek]");
        }

        // hapus riwayat revisi
        $db->del("revisi",['id_proyek'=>$p['id_proyek']]);

        // hapus proyek
        $db->del("proyek",['id_proyek'=>$p['id_proyek']]);
    }

    // hapus klien
    $db->del("pengguna",['id_pengguna'=>$id]);

    echo "<script>window.location.assign('./?page=klien');</script>";
}

?>
