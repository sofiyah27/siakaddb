<?php
$idx=$_GET['id'];
require_once "../config.php";

$sql="select * from dosen where id='$idx'";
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
              <div class="col-sm-6"><h3 class="mb-0">Detail Dosen</h3></div>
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
                    <h3 class="card-title">WELCOME</h3>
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
                        title="Remove"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                    <!--end::Card Toolbar-->
                  </div>
                  <!--end::Card Header-->
                  <!--begin::Card Body-->
                  <div class="card-body">
                    <!--begin::Row-->
                    <div class="row">
                        <table class="table table-bordered">

                        <?php
$idx = $_GET['id'];
require_once "../config.php";

$sql = "SELECT * FROM dosen WHERE id='$idx'";
$data = $db->query($sql);

if ($data && $data->num_rows > 0) {
    $d = $data->fetch_assoc();

    if ($d['gender'] == "L") {
        $jk = "Laki-laki";
    } else {
        $jk = "Perempuan";
    }
    ?>
    <table class="table table-bordered">
        <tr><td>NIDN</td><td><?= $d['nidn'] ?></td></tr>
        <tr><td>Nama</td><td><?= $d['nama'] ?></td></tr>
        <tr><td>Jenis Kelamin</td><td><?= $jk ?></td></tr>
        <tr><td>Alamat</td><td><?= $d['alamat'] ?></td></tr>
    </table>

    <a href="javascript:history.back(-1)" class="btn btn-secondary">Kembali</a>
    <?php
} else {
    echo "<div class='alert alert-danger'>Data dosen tidak ditemukan!</div>";
}
?>



                        </table>


<a href="javascript:history.back(-1)" class="btn btn-secondary">Kembali</a>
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
    