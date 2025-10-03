<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cog"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Monitoring Asset</span>
                            <span class="info-box-number">
                                <?= $jml['monitoring']->jml_monitoring ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-thumbs-up"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pengajuan Diterima</span>
                            <span class="info-box-number"> <?= $jml['pengajuan']->jml_pengajuan ?></span>
                        </div>
                    </div>
                </div>
                <div class="clearfix hidden-md-up"></div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-barcode"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Asset</span>
                            <span class="info-box-number"> <?= $jml['asset']->jml_asset ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">User</span>
                            <span class="info-box-number"> <?= $jml['user']->jml_user ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main row -->
            <div class="row">
                <!-- Left col -->
                <div class="col-md-8">
                    <!-- TABLE: LATEST ORDERS -->
                    <div class="card">
                        <div class="card-header border-transparent">
                            <h3 class="card-title">Status Pengajuan</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table m-0">
                                    <thead>
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th class="text-center">Tanggal Pengajuan</th>
                                            <th class="text-center">Nama Barang Pengajuan</th>
                                            <th class="text-center">Total Pengajuan</th>
                                            <th class="text-center">Status Pengajuan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($pengajuan as $key => $value) {
                                        ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $value->tgl_pengajuan ?></td>
                                                <td><?= $value->nama_barang ?></td>
                                                <td><?= $value->total_pengajuan ?></td>
                                                <td class="text-center">
                                                    <?php if ($value->status_pengajuan == '0') { ?>
                                                        <span class="badge badge-warning">Menunggu Konfirmasi Kepala Desa</span>
                                                    <?php } else if ($value->status_pengajuan == '1') { ?>
                                                        <span class="badge badge-info">Asset Keputusan</span>
                                                    <?php } else if ($value->status_pengajuan == '2') { ?>
                                                        <span class="badge badge-success">Selesai</span>
                                                    <?php } else { ?>
                                                        <span class="badge badge-danger">Ditolak!</span>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer clearfix">
                            <a href="<?= base_url('Admin/cPengajuan') ?>" class="btn btn-sm btn-info float-left">Lihat Pengajuan</a>
                        </div>
                    </div>
                </div>

                <!-- Elemen Canvas untuk Grafik -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Kondisi Asset</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark"></aside>

<?php
$hasil_monitoring = [
    'Baik' => 1,
    'Rusak Ringan' => 0,
    'Rusak Berat' => 1,
];
?>

<!-- Chart.js Script -->
<script>
    // Data untuk pie chart
    var data = {
        labels: [
            <?php foreach ($hasil_monitoring as $key => $value) {
                echo "'" . $key . "',";
            } ?>
        ],
        datasets: [{
            data: [
                <?php foreach ($hasil_monitoring as $key => $value) {
                    echo $value . ",";
                } ?>
            ],
            backgroundColor: [
                '#4CAF50',
                '#FFC107',
                '#F44336'
            ],
            hoverBackgroundColor: [
                '#66BB6A',
                '#FFCA28',
                '#E57373'
            ]
        }]
    };

    // Opsi untuk pie chart
    var options = {
        responsive: true,
        maintainAspectRatio: false
    };

    // Membuat pie chart
    var ctx = document.getElementById('pieChart').getContext('2d');
    var pieChart = new Chart(ctx, {
        type: 'pie',
        data: data,
        options: options
    });
</script>

<!-- Optional JavaScript -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>


