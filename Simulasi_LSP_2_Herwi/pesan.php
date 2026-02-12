<?php

// ==============================
// DATA HARGA PAKET
// ==============================
$wisata = [
    "Bali" => 600000,
    "Lombok" => 700000,
    "Raja Ampat" => 800000
];

// ==============================
// AMBIL DATA FORM
// ==============================
$nama    = $_POST['nama'] ?? "";
$nik     = $_POST['nik'] ?? "";
$tipe    = $_POST['tipe'] ?? "";
$jp      = $_POST['jp'] ?? "";
$peserta = $_POST['peserta'] ?? "";
$tanggal = $_POST['tanggal'] ?? "";

// checkbox
$dokumentasi = isset($_POST['dokumentasi']);
$asuransi    = isset($_POST['asuransi']);
$antar       = isset($_POST['antar']);

// ambil harga
$harga = $wisata[$tipe] ?? 0;

// ==============================
$total = 0;
$error = "";
$diskon = 0;
$gratis = 0;
$showPopup = false;

// BIAYA TAMBAHAN
$biaya_tambahan = 0;
if ($dokumentasi) $biaya_tambahan += 500000;
if ($asuransi)    $biaya_tambahan += 300000;
if ($antar)       $biaya_tambahan += 400000;

// TOMBOL HITUNG
if (isset($_POST['hitung'])) {

    if (!is_numeric($nik) || strlen($nik) != 16) {
        $error = "NIK harus 16 digit angka";
    }
    elseif (!is_numeric($peserta) || $peserta < 1) {
        $error = "Jumlah peserta harus angka";
    }
    else {

        $bayar = $peserta;
        $gratis = 0;
        $diskon = 0;

        if ($peserta >= 6) {
            // hanya gratis
            $gratis = 1;
            $bayar = $peserta - 1;

        } elseif ($peserta >= 3) {
            // hanya diskon
            $diskon = 10;
        }

        $total = ($harga * $bayar) + $biaya_tambahan;

        if ($diskon > 0) {
            $total = $total - ($total * 0.1);
        }

    }
}

// TOMBOL SIMPAN
if (isset($_POST['simpan'])) {

    if (!is_numeric($nik) || strlen($nik) != 16) {
        $error = "NIK harus 16 digit angka";
    }
    elseif (!is_numeric($peserta) || $peserta < 1) {
        $error = "Jumlah peserta harus angka";
    }
    else {
        // Bayar full dulu
        $bayar = $peserta;
        // Nilai awal promo agar kalau tidak memenuhi syarat tetap 0
        $gratis = 0;
        $diskon = 0;

        if ($peserta >= 6) {
            // hanya gratis
            $gratis = 1;
            $bayar = $peserta - 1;

        } elseif ($peserta >= 3) {
            // hanya diskon
            $diskon = 10;
        }

        $total = ($harga * $bayar) + $biaya_tambahan;

        if ($diskon > 0) {
            $total = $total - ($total * 0.1);
        }

        $showPopup = true;
    }
}


// CANCEL
if (isset($_POST['cancel'])) {
    header("Location: pesan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pemesanan Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

<div class="card shadow">
    <div class="card-header bg-primary text-white text-center fw-bold">
        FORM PEMESANAN WISATA
    </div>

    <div class="card-body">
    <form method="post">

        <label class="form-label">Nama Pemesan</label>
        <input type="text" name="nama" class="form-control" value="<?= $nama ?>">

        <label class="form-label mt-2">Nomor Identitas</label>
        <input type="text" name="nik" maxlength="16" class="form-control" value="<?= $nik ?>">

        <label class="form-label mt-2">Paket Wisata</label>
        <select name="tipe" class="form-select" onchange="this.form.submit()">
            <option value="">-- Pilih --</option>
            <?php foreach ($wisata as $w => $h): ?>
                <option value="<?= $w ?>" <?= ($tipe==$w)?"selected":"" ?>><?= $w ?></option>
            <?php endforeach; ?>
        </select>

        <label class="form-label mt-2">Harga</label>
        <input type="text" class="form-control" value="<?= number_format($harga,0,',','.') ?>" readonly>

        <label class="form-label mt-2">Jenis Paket</label>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="jp" value="Regular" <?= ($jp=="Regular")?"checked":"" ?>> Regular
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="jp" value="Premium" <?= ($jp=="Premium")?"checked":"" ?>> Premium
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="jp" value="VIP" <?= ($jp=="VIP")?"checked":"" ?>> VIP
        </div>

        <label class="form-label mt-2">Jumlah Peserta</label>
        <input type="number" name="peserta" min="1" class="form-control" value="<?= $peserta ?>">

        <label class="form-label mt-2">Tanggal Keberangkatan</label>
        <input type="date" name="tanggal" class="form-control"value="<?= $tanggal ?>"min="<?= date('Y-m-d') ?>">

        <label class="form-label mt-2">Tambahan</label>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="dokumentasi" <?= $dokumentasi?'checked':'' ?>> Dokumentasi (+500.000)
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="asuransi" <?= $asuransi?'checked':'' ?>> Asuransi (+300.000)
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="antar" <?= $antar?'checked':'' ?>> Antar Jemput (+400.000)
        </div>

        <label class="form-label mt-2">Total Bayar</label>
        <input type="text" class="form-control" value="<?= number_format($total,0,',','.') ?>" readonly>

        <?php if ($error): ?>
            <div class="alert alert-danger mt-2"><?= $error ?></div>
        <?php endif; ?>

        <div class="mt-3">
            <button name="hitung" class="btn btn-primary">Hitung</button>
            <button name="simpan" class="btn btn-success">Simpan</button>
            <button name="cancel" class="btn btn-danger">Cancel</button>
        </div>

    </form>
    </div>
</div>

</div>


<?php if ($showPopup): ?>
<script>
alert(
"PESANAN BERHASIL\n\n" +
"Nama : <?= $nama ?>\n" +
"NIK : <?= $nik ?>\n" +
"Paket : <?= $tipe ?>\n" +
"Jenis Paket : <?= $jp ?>\n" +
"Jumlah Peserta : <?= $peserta ?>\n" +
"Gratis : <?= $gratis ?> orang\n" +
"Tanggal : <?= $tanggal ?>\n\n" +
"Diskon : <?= $diskon ?>%\n" +
"TOTAL BAYAR : Rp <?= number_format($total,0,',','.') ?>"
);

window.location = "pesan.php";
</script>
<?php endif; ?>

</body>
</html>
