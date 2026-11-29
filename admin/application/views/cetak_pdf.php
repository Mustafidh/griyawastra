<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penyewaan</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1 style="text-align: center;">Daftar Penyewaan</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penyewa</th>
                <th>Kode Transaksi</th>
                <th>Tanggal Penyewaan</th>
                <th>Tanggal Kembali</th>
                <th>Durasi Sewa</th>
                <th>Status</th>
                <th>Nama Ekspedisi</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($penyewaan as $k => $v) : ?>
            <tr>
                <td><?php echo $k + 1; ?></td>
                <td><?php echo $v['nama_pengguna']; ?></td>
                <td><?php echo $v['kode_transaksi']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($v['tgl_penyewaan'])); ?></td>
                <td><?php echo date('d-m-Y', strtotime($v['tgl_kembali'])); ?></td>
                <td><?php echo $v['durasi_sewa']; ?></td>
                <td><?php echo $v['status_penyewaan']; ?></td>
                <td><?php echo $v['nama_ekspedisi']; ?></td>
                <td>Rp. <?php echo number_format($v['total_harga']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
