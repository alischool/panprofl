<?php

$id=$_GET['id'];
if(!empty($id)){

    $db->del("pengguna",['id_pengguna'=>$id]);
    echo "<script>window.location.assign('./?page=klien');</script>";
}

?>