<?php
# memulakan fungsi session
session_start();

# memanggil fail kawalan-admin.php
include('kawalan-admin.php');

# menyemak kewujudan data POST
if(!empty($_POST))
{
    # memanggil fail connection.php
    include('connection.php');

      // Fungsi validasi nombor telefon
    function validasiNotel($notel) {
        // Buang ruang dan sengkang
        $notelBersih = preg_replace('/[\s\-]/', '', $notel);

        // Semak jika hanya nombor
        if (!ctype_digit($notelBersih)) {
            return "Nombor telefon hanya boleh mengandungi nombor.";
        }

        // Panjang selepas dibersihkan mesti antara 10 hingga 13
        $panjang = strlen($notelBersih);
        if ($panjang < 10 || $panjang > 13) {
            return "Nombor telefon mesti mengandungi 10 - 13 digit.";
        }

        return ""; // Tiada ralat
    }

    // Panggil fungsi validasi
    $notelError = validasiNotel($_POST['notel']);
    if ($notelError !== "") {
        die("<script>alert('$notelError'); window.history.back();</script>");
    }


    # arahan SQL (query) untuk kemaskini maklumat pengguna
    $arahan         =   "update pengguna set
    nama            =   '".$_POST['nama']."' ,
    notel           =   '".$_POST['notel']."' ,
    KataLaluan      =   '".$_POST['KataLaluan']."' ,
    tahap           =   '".$_POST['tahap']."'
    where       
    notel           =   '".$_GET['notel_lama']."' ";

    # melaksana dan menyemak proses kemaskini
    if(mysqli_query($condb,$arahan))
    { 
        # kemaskini berjaya
        echo "<script>alert('Kemaskini Berjaya');
        window.location.href='pengguna-kemaskini-borang.php';</script>";
        
    }
    else
    {
        # kemaskini gagal
   # die(mysqli_error($condb); echo $arahan;
        echo "<script>alert('Kemaskini Gagal');
        window.history.back();</script>";
    }
}
else
{
    # jika data GET tidak wujud. kembali ke fail pengguna-senarai.php
    die("<script>alert('Sila Lengkapkan Data');
    window.location.href='pengguna-senarai.php';</script>");
}
?>