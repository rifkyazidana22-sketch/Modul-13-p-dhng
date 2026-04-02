<?php
if (isset($_POST['Pilih'])) {
    $jurusan = $_POST['jurusan'];
    echo "<h2>Jurusan Anda Adalah
    <b><font color= 'red'> $jurusan </font></b>";
}
?>