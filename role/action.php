<?php

include '../connection.php';

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    if ($aksi == 'insert') {
        $nama_tanaman = $_POST['nama_tanaman'];
        $harga_tanaman = $_POST['harga_tanaman'];
        $id_kategori = $_POST['id_kategori'];
        insertRole($conn, $nama);
    } else if ($aksi == 'update') {
    $id = $_POST['id']; // 🔥 INI YANG KURANG
    $nama_tanaman = $_POST['nama_tanaman'];
    $harga_tanaman = $_POST['harga_tanaman'];
    $id_kategori = $_POST['id_kategori'];

    updateRole($conn, $nama);
}
    else if ($aksi == 'delete'){
        $id = $_GET['id'];
        deleteRole($conn, $id);
    }
    else if ($aksi == 'edit'){
        $id = $_GET['id'];
        $data = showDataEditRole($conn, $id);
        $row = $data->fetch_assoc(); 
    }
}


function readRole($conn)
{
    $query = <select name="" id=""></select>