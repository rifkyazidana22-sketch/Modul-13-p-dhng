<?php

$nis           = isset($_POST['nis'])           ? htmlspecialchars($_POST['nis'])           : '-';
$nama          = isset($_POST['nama'])          ? htmlspecialchars($_POST['nama'])          : '-';
$kelas         = isset($_POST['kelas'])         ? htmlspecialchars($_POST['kelas'])         : '-';
$tgl           = isset($_POST['tgl'])           ? htmlspecialchars($_POST['tgl'])           : '-';
$bln           = isset($_POST['bln'])           ? htmlspecialchars($_POST['bln'])           : '-';
$thn           = isset($_POST['thn'])           ? htmlspecialchars($_POST['thn'])           : '-';
$alamat        = isset($_POST['alamat'])        ? htmlspecialchars($_POST['alamat'])        : '-';
$kota          = isset($_POST['kota'])          ? htmlspecialchars($_POST['kota'])          : '-';
$jenis_kelamin = isset($_POST['jenis_kelamin']) ? htmlspecialchars($_POST['jenis_kelamin']) : '-';

$tgl_lahir = "$tgl / $bln / $thn";
if (isset($_POST['hobby']) && is_array($_POST['hobby'])) {
    $hobby_arr = array_map('htmlspecialchars', $_POST['hobby']);
    $hobby = implode(', ', $hobby_arr);
} else {
    $hobby = '-'; 
}


if (isset($_POST['ekskul']) && is_array($_POST['ekskul'])) {
    $ekskul_arr = array_map('htmlspecialchars', $_POST['ekskul']);
    $ekskul = implode(', ', $ekskul_arr);
} else {
    $ekskul = '-';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran Ekstrakurikuler</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            display: flex;
            justify-content: center;
            padding: 30px 15px;
        }

        .hasil-box {
            background-color: white;
            border: 2px solid #555;
            width: 560px;
            padding: 25px 35px 30px;
        }

        h2 {
            text-align: center;
            color: #000000;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            color: #555;
            margin-bottom: 12px;
        }

        hr {
            border: none;
            border-top: 2px solid #333;
            margin-bottom: 18px;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 7px;
        }

        td.label {
            width: 120px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
            vertical-align: top;
            padding-top: 2px;
        }

        td.separator {
            width: 15px;
            font-size: 14px;
            vertical-align: top;
            padding-top: 2px;
        }

        td.value {
            font-size: 14px;
            color: #222;
            vertical-align: top;
        }
        .value-text {
            background-color: #f9f9e8;
            padding: 3px 8px;
            border: 1px solid #ddd;
            display: inline-block;
            min-width: 200px;
        }

        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 6px 18px;
            background-color: #04a570;
            color: white;
            text-decoration: none;
            font-size: 14px;
            border: 1px solid #04a570;
        }

        .btn-back:hover {
            background-color: #00676c;
        }
        .sukses-msg {
            background-color: #d4edda;
            border: 1px solid #28a745;
            color: #155724;
            padding: 10px 15px;
            margin-bottom: 18px;
            font-size: 14px;
            border-radius: 3px;
        }
    </style>
</head>
<body>

<div class="hasil-box">
    <h2>Hasil Pendaftaran Ekstrakurikuler</h2>
    <p class="subtitle">Data yang telah kamu masukkan:</p>
    <hr>
    <table>

        <tr>
            <td class="label">NIS</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $nis; ?></span>
            </td>
        </tr>

        <tr>
            <td class="label">Nama</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $nama; ?></span>
            </td>
        </tr>

        <tr>
            <td class="label">Kelas</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $kelas; ?></span>
            </td>
        </tr>

        <tr>
            <td class="label">Tanggal Lahir</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $tgl_lahir; ?></span>
            </td>
        </tr>

        <tr>
            <td class="label">Alamat</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $alamat; ?></span>
            </td>
        </tr>

        <tr>
            <td class="label">Kota</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $kota; ?></span>
            </td>
        </tr>

        <tr>
            <td class="label">Jenis Kelamin</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $jenis_kelamin; ?></span>
            </td>
        </tr>

        <tr>
            <td class="label">Hobby</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $hobby; ?></span>
            </td>
        </tr>

        <tr>
            <td class="label">Pilihan Ekskul</td>
            <td class="separator">:</td>
            <td class="value">
                <span class="value-text"><?php echo $ekskul; ?></span>
            </td>
        </tr>

    </table>
    <a href="latihanmandiriformulir.php" class="btn-back">← Kembali ke Form</a>

</div>
</body>
</html>