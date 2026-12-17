<?php

$id=$_GET['id'];
if(!empty($id)){

    $d=$db->get("proyek",['id_proyek'=>$id]);
    if($d['preview']!=""){
        unlink("../assets/uploads/preview/$d[preview]");
    }
    if($d['file_akhir']!=""){
        unlink("../assets/uploads/project/$d[file_akhir]");
    }

    $db->del("revisi",['id_proyek'=>$id]);
    $db->del("proyek",['id_proyek'=>$id]);
    echo "<script>window.location.assign('./?page=proyek');</script>";
}

?>
