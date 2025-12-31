<?php
# Memulakan fungsi session dan memanggil fail header.php
session_start();
include('header.php');
?>

<!-- Bahagian Borang(form) Login -->
 <h3>Pendaftaran Pengguna Baru (SIGN UP)</h3>
 <p>Sila Lengkapkan Maklumat di Bawah</p>
 <form action = '' method = 'POST'>
    Nama <input required type='text'       name='nama'placeholder="Masukkan Nama Penuh" required><br>
    Notel <input required type='text'      name='notel'placeholder="Masukkan Nombor Telefon" required><br>
    Pass <input required type='password'   name='KataLaluan'placeholder="Masukkan Katalaluan" required><br>
         <input required type='submit'     value='Simpan'>

</form>

<?php
# Bahagian proses login
# Menyemak kewujudan data POST
if(!empty($_POST)){

    # Memanggil fail connection
    include('connection.php');

    # Mengambil data daripada borang (form)
    $nama       =   $_POST['nama'];
    $notel      =   $_POST['notel'];
    $katalaluan =   $_POST['KataLaluan'];

    function validasiNotel($notel) {
    // Buang ruang dan sengkang
    $notelBersih = preg_replace('/[\s\-]/', '', $notel);

    // Semak jika ada bukan nombor
    if (!ctype_digit($notelBersih)) {
        return "Nombor telefon hanya boleh mengandungi nombor sahaja.";
    }

    // Semak panjang selepas buang sengkang dan ruang
    $panjang = strlen($notelBersih);
    if ($panjang < 10 || $panjang > 13) {
        return "Nombor telefon mesti mengandungi 10 - 13 digit.";
    }

    return ""; // Tiada ralat
}

    # Jalankan validasi
    $notelError = validasiNotel($_POST['notel']);
if ($notelError !== "") {
    die("<script>alert('$notelError'); window.history.back();</script>");
}

    
        # Semak notel dah wujud atau belum
    $sql_semak =  "select notel from pengguna where notel = '$notel' ";
    $laksana_semak = mysqli_query($condb,$sql_semak);
    if(mysqli_num_rows($laksana_semak)==1){
        die("<script>
                alert('Notel telah digunakan. Sila guna notel yang lain');
                location.href='signup.php';
            </script>" );
    }          
    # proses menyimpan data
        $sql_simpan = "insert into pengguna 
                      (notel, nama, KataLaluan,tahap)
                      values
                      ('$notel','$nama','$katalaluan','PEMBELI')";
        $laksana    = mysqli_query($condb,$sql_simpan);    
       
        # Pengujian proses menyimpan data
        if($laksana){
           
            #jika berjaya
            echo "  <script>
                        alert('Pendaftaran Berjaya');
                        location.href='login.php';
                    </script>";
        }else{
            #jika gagal papar punca error
            echo "<p style='color:red;'>Pendaftaran Gagal</p>";
            echo $sql_simpan.mysqli_error($condb);  
        }   
    }
    ?>
    <?php include('footer.php'); ?>           
