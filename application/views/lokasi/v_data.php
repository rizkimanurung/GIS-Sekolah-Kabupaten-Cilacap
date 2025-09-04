<style>
    body {
        background-image: url('assets/foto/data.jpg');
        background-size: cover;
        background-attachment: fixed;
        background-position: center;
        font-family: 'Amiri', serif;
    }

    .content-wrapper {
        background-color: rgba(255, 255, 255, 0.96);
        margin: 20px;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h3 {
        background: linear-gradient(to right, #3B82F6, #60A5FA); /* biru sedang ke biru muda */
        color: white;
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
    }

    .table-container {
        overflow-x: auto;
    }

    .table {
        font-size: 16px;
        line-height: 1.6;
        color: #212529;
    }

    .table th {
        background-color: #2563EB !important; /* biru sedang/tua */
        color: white;
        font-size: 16px;
        text-align: center;
        vertical-align: middle;
    }

    .table td {
        vertical-align: middle;
        padding: 10px;
    }

    .table td.text-center {
        text-align: center;
    }

    .img-circle {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #3B82F6; /* biru sedang */
    }
</style>


<div class="container-fluid">
    <div class="content-wrapper">
        <h3><?= $judul ?></h3>

        <?php if ($this->session->flashdata('pesan')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('pesan') ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="table-container mt-4">
            <table class="table table-bordered table-hover table-striped w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lokasi</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Alamat</th>
                        <th>Kecamatan</th>
                        <th>NPSN</th>
                        <th>Status</th>
                        <th>No HP</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($lokasi as $row): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= $row->nama_lokasi ?></td>
                            <td class="text-center"><?= $row->latitude ?></td>
                            <td class="text-center"><?= $row->longitude ?></td>
                            <td><?= $row->alamat ?></td>
                            <td><?= $row->kecamatan ?></td>
                            <td><?= $row->npsn ?></td>
                            <td><?= $row->status ?></td>
                            <td class="text-center"><?= $row->nohp ?></td>
                            <td class="text-center">
                                <?php if ($row->foto): ?>
                                    <img src="<?= base_url('assets/foto/' . $row->foto) ?>" alt="Foto" class="img-circle">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
