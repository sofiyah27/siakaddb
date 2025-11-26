<?php

$p=$_GET['p']; //URL

switch ($p) {
    case 'dosen':
        require_once "dosen.php";
        break;
    case 'add-dosen':
        require_once "tambah-dosen.php";
        break;
    case 'hapus-dosen':
        require_once "hapus-dosen.php";
        break;
    case 'edit-dosen':
        require_once "edit-dosen.php";
        break;
    case 'hapus-mhs':
        require_once "hapus-mahasiswa.php";
        break;
    case 'edit-mhs':
        require_once "edit-mahasiswa.php";
        break;
    case 'detail-mhs':
        require_once "detail-mahasiswa.php";
        break;
    case 'mahasiswa':
        require_once "mahasiswa.php";
        break;
    case 'pegawai':
        require_once "pegawai.php";
        break;
    case 'gantipassword':
        require_once "gantipassword.php";
        break;
    case 'add-mhs':
        require_once "tambah-mahasiswa.php";
        break;
    default:
        require_once "dashboard.php";
        break;
}