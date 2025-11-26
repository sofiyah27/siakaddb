<?php
$db=new mysqli("localhost","root","","siakaddbc");
if($db){
    //echo"Koneksi berhasil";
}else{
    echo"Koneksi gagal";
}
?>