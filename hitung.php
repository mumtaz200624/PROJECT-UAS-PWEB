<?php

$dir = __DIR__ . '/data';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$file = $dir . '/transaksi.json';


function bacaData($file) {
    if (file_exists($file)) {
        return json_decode(file_get_contents($file), true) ?: [];
    }
    return [];
}


function simpanData($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}


function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

$transaksiList = bacaData($file);
$action = $_REQUEST['action'] ?? '';



if ($action === 'simpan_transaksi') {
    header('Content-Type: application/json');
    
    $items = json_decode($_POST['items'], true);
    $total   = intval($_POST['total']);
    $tunai   = intval($_POST['tunai']);
    $kembalian = $tunai - $total;
    
    $transaksi_id = count($transaksiList) + 1;
    
    $transaksiList[] = [
        'id'        => $transaksi_id,
        'tanggal'   => date('Y-m-d H:i:s'),
        'items'     => $items,
        'total'     => $total,
        'tunai'     => $tunai,
        'kembalian' => $kembalian
    ];
    
    simpanData($file, $transaksiList);
    echo json_encode(['status' => 'success', 'transaksi_id' => $transaksi_id]);
    exit;
}


if ($action === 'hapus_riwayat') {
    header('Content-Type: application/json');
    simpanData($file, []);
    echo json_encode(['status' => 'success']);
    exit;
}


if ($action === 'laporan') {
    header('Content-Type: application/json');
    
    $laporanHarian = [];
    foreach ($transaksiList as $t) {
        $tgl = date('Y-m-d', strtotime($t['tanggal']));
        if (!isset($laporanHarian[$tgl])) {
            $laporanHarian[$tgl] = 0;
        }
        $laporanHarian[$tgl] += $t['total'];
    }
    krsort($laporanHarian);
    
    $result = [];
    foreach ($laporanHarian as $tgl => $total) {
        $result[] = [
            'tanggal' => date('d/m/Y', strtotime($tgl)),
            'total'   => $total
        ];
    }
    echo json_encode($result);
    exit;
}

if ($action === 'struk') {
    $id = intval($_GET['id'] ?? 0);
    $transaksi = null;
    foreach ($transaksiList as $t) {
        if ($t['id'] == $id) {
            $transaksi = $t;
            break;
        }
    }
    
    if (!$transaksi) {
        die("Transaksi tidak ditemukan!");
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Struk Pembayaran</title>
        <style>
            body { font-family: monospace; width: 300px; margin: 0 auto; padding: 10px; }
            .center { text-align: center; }
            .line { border-top: 1px dashed #000; margin: 10px 0; }
            table { width: 100%; }
            td { padding: 2px 0; font-size: 13px; }
            .right { text-align: right; }
        </style>
    </head>
    <body onload="window.print()">
        <div class="center">
            <h2>THE UJM CAFE</h2>
            <p><?= date('d/m/Y H:i:s', strtotime($transaksi['tanggal'])) ?></p>
            <p>No: #<?= str_pad($transaksi['id'], 4, '0', STR_PAD_LEFT) ?></p>
        </div>
        <div class="line"></div>
        <table>
            <?php foreach ($transaksi['items'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama']) ?></td>
                    <td class="right"><?= $item['qty'] ?> x <?= formatRupiah($item['harga']) ?></td>
                </tr>
                <tr>
                    <td></td>
                    <td class="right"><?= formatRupiah($item['harga'] * $item['qty']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="line"></div>
        <p>TOTAL: <?= formatRupiah($transaksi['total']) ?></p>
        <p>TUNAI: <?= formatRupiah($transaksi['tunai']) ?></p>
        <p>KEMBALI: <?= formatRupiah($transaksi['kembalian']) ?></p>
        <div class="line"></div>
        <div class="center">
            <p>Terima Kasih</p>
            <p>Selamat Menikmati!</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

if ($action === 'laporan_hari_ini') {
    $today = date('Y-m-d');
    $totalHariIni = 0;
    $detailHariIni = [];
    foreach ($transaksiList as $t) {
        if (date('Y-m-d', strtotime($t['tanggal'])) === $today) {
            $totalHariIni += $t['total'];
            $detailHariIni[] = $t;
        }
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Laporan Pendapatan</title>
        <style>
            body { font-family: Arial, sans-serif; width: 700px; margin: 20px auto; }
            .center { text-align: center; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #000; padding: 8px; text-align: left; font-size: 13px; }
            th { background: #6b4423; color: white; }
            .total-row { background: #fff3e0; font-weight: bold; }
        </style>
    </head>
    <body onload="window.print()">
        <div class="center">
            <h1>LAPORAN PENDAPATAN HARIAN</h1>
            <h2>THE UJM CAFE</h2>
            <p>Tanggal: <?= date('d/m/Y') ?></p>
        </div>
        
        <h3>Detail Transaksi:</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>Jumlah Item</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($detailHariIni)): ?>
                    <tr><td colspan="4" style="text-align:center;">Tidak ada transaksi hari ini</td></tr>
                <?php else: ?>
                    <?php foreach ($detailHariIni as $i => $t): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= date('H:i:s', strtotime($t['tanggal'])) ?></td>
                            <td><?= count($t['items']) ?> item</td>
                            <td><?= formatRupiah($t['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                        <td colspan="3" style="text-align:right;">TOTAL PENDAPATAN HARI INI:</td>
                        <td><?= formatRupiah($totalHariIni) ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </body>
    </html>
    <?php
    exit;
}


header('Content-Type: application/json');
echo json_encode(['status' => 'error', 'message' => 'Action tidak dikenali']);
?>