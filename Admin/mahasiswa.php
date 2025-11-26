<?php
require_once "../config.php";
$data = $db->query("select * from mhs");
?>

<?php

require_once "../config.php";

$keyword=$_POST['keyword'];

$category=$_POST['category'];

if($_POST['cari']){

if($category=="prodi"){

if($keyword=="INF") {

$prodi=1;

}

$sql="select * from mhs where $category like '%$prodi%'";

}else{

$sql="select * from mhs where $category like '%$keyword%'";

}

}else{

$sql="select * from mhs";

}

$data=$db->query($sql);
?>



<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-sm-6">
          <h3 class="mb-0">Mahasiswa</h3>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Theme Customize</li>
          </ol>
        </div>
        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-12">
          <!--begin::Card-->
          <div class="card">
            <!--begin::Card Header-->
            <div class="card-header">
              <!--begin::Card Title-->


              <!--end::Card Title-->
              <!--begin::Card Toolbar-->
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button
                  type="button"
                  class="btn btn-tool"
                  data-lte-toggle="card-remove"
                  title="Remove"><i class="bi bi-x-lg"></i>
                </button>
              </div>

              <!--end::Card Toolbar-->
              <div>
              </div>

            <table><tr><td>

<a href="./?p=add-mhs" class="btn btn-dark" style="width: 150px">+ Mahasiswa</a>

</td><td width="50"></td><td>

<form method="post" action="#">

<input type='text'name='keyword' placeholder='Masukkan Kata Kunci' value='<?=$keyword?>'>

<select name='category'>

<option value='nim'class="btn btn-dark" <?php if($category=="nim") echo"selected"; ?>>NIM</option>

<option value='nama' <?php if ($category=="nama") echo"selected"; ?>>NAMA</option>

<option value='gender' <?php if($category=="gender") echo"selected"; ?>>Jenis Kelamin</option>

<option value='alamat' <?php if($category=="alamat") echo"selected"; ?>>alamat</option>

<option value='prodi' <?php if($category=="prodi") echo"selected"; ?>>Prodi</option>

</select>

<input type='submit' name='cari' value='Search' class='btn btn-default'>

</form>

</td></tr></table>
            </div>
            <!--end::Card Header-->
            <!--begin::Card Body-->
            <div class="card-body">
              <!--begin::Row-->
              <div class="row">

               
<?php
// Hitung jumlah data hasil pencarian
$jml = $data->num_rows;

// Notifikasi jika tombol cari ditekan
if (isset($_POST['cari'])) {

    echo "<p><em>";

    if ($jml > 0) {
        // ubah kategori agar tampil rapi
        switch ($category) {
            case 'nim': $cat = "NIM"; break;
            case 'nama': $cat = "nama"; break;
            case 'gender': $cat = "jenis kelamin"; break;
            case 'alamat': $cat = "alamat"; break;
            case 'prodi': $cat = "prodi"; break;
            default: $cat = $category;
        }

        echo "Ditemukan <b>$jml</b> data dengan kata kunci <b>$keyword</b> pada kategori <b>$cat</b>.";
    } else {
        echo "Tidak ditemukan data dengan kata kunci <b>$keyword</b> pada kategori <b>$cat</b>.";
    }

    echo "</em></p>";
}
?>

                <table class="table table-striped table-hover">

                  <head>
                    <tr>
                      <th>No</th>
                      <th>NIM</th>
                      <th>Nama</th>
                      <th>Gender</th>
                      <th>Prodi</th>
                      <th>Opsi</th>
                      </th>
                    </tr>
                  </head>
                  <tbody>
                    <?php
                    $no = 0;
                    foreach ($data as $d) {
                      $no++;

                      if ($d['prodi'] == 1) {
                        $prodi = "INF";
                      } elseif ($d['prodi'] == 2) {
                        $prodi = "ARS";
                      } else {
                        $prodi = "ILK";
                      }
                      echo "<tr><td>$no</td><td>$d[nim]</td><td>$d[nama]</td><td>$d[gender]</td><td>$prodi</td>

<td><a href='./?p=detail-mhs&id=$d[id]' class='btn btn-xs btn-secondary'>Detail</a>

<a href='./?p=edit-mhs&id=$d[id]' class='btn btn-xs btn-dark'>Edit</a>

<a href='./?p=hapus-mhs&id=$d[id]' class='btn btn-xs btn-secondary'>Hapus</a></td></tr>";
                    }
                    ?>
                  </tbody>
                </table>

                <!--begin::Col-->
              </div>
              <!--end::Card Header-->
              <!--begin::Card Body-->
              <div class="card-body">
                <!--begin::Row-->

              </div>
              <!--end::Card Footer-->
            </div>
            <!--end::Card-->
          </div>
          <!--end::Col-->
        </div>
        <!--end::Row-->
      </div>
      <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
<!--end::App Main-->