<?php
session_start();
include('header.php');
include('connection.php');
$menu = "<br>";

$tarikh_cari = isset($_GET['tarikh']) ? $_GET['tarikh'] : '';

// Bahagian query utama (ditapis ikut tarikh jika ada)
$sql = "SELECT *,
(SELECT SUM(tempahan.kuantiti * tempahan.harga_asal) FROM tempahan
 WHERE tempahan.no_resit = resit.no_resit) AS jum
FROM resit
WHERE notel = '" . $_SESSION['notel'] . "'";

if (!empty($tarikh_cari)) {
    $sql .= " AND DATE(tarikh) = '$tarikh_cari'";
}

$sql .= " ORDER BY resit.tarikh DESC";
$laksql = mysqli_query($condb, $sql);

// Bahagian paparan menu resit (jika ada no_resit dalam URL)
if (isset($_GET['no_resit'])):
    $sqlpaparmenu = "SELECT * FROM tempahan, menu
    WHERE tempahan.id_menu = menu.id_menu
    AND tempahan.no_resit = '" . $_GET['no_resit'] . "'";
    $lakpaparmenu = mysqli_query($condb, $sqlpaparmenu);
    $menu = "<br>";
    while ($mm = mysqli_fetch_array($lakpaparmenu)):
        $menu .= $mm['nama_menu'] . " ( " . $mm['kuantiti'] . " X RM " . $mm['harga_asal'] . " )<br>";
    endwhile;
endif;
?>

<!-- Papar tajuk dan borang carian -->
<h3>Sejarah Tempahan</h3>

<form method="GET" action="tempah-sejarah.php">
    <label for="tarikh">Carian Tarikh:</label>
    <input type="date" id="tarikh" name="tarikh" value="<?= htmlspecialchars($tarikh_cari) ?>" required>
    <button type="submit">Cari</button>
    <a href="tempah-sejarah.php"><button type="button">Reset</button></a>
</form>
<br>

<?php if(mysqli_num_rows($laksql) > 0){ ?>
<table align='center' border='1' width='50%'>
    <tr align='center'>
        <td>No Resit</td>
        <td>Tarikh</td>
        <td>Status<br>Tempahan</td>
        <td>Jumlah<br>Bayaran (RM)</td>
    </tr>

    <?php while($m = mysqli_fetch_array($laksql)){ ?>
    <tr align='center'>
        <td align='left'>
            <?php
            echo "<a href='tempah-sejarah.php?no_resit=" . $m['no_resit'] . "&tarikh=" . $tarikh_cari . "'>" . $m['no_resit'] . "</a>";
            if (isset($_GET['no_resit']) && $m['no_resit'] == $_GET['no_resit']) echo $menu;
            ?>
        </td>
        <td>
            <?php
            $tarikh = date_create($m['tarikh']);
            echo "Tarikh : " . date_format($tarikh, "d/m/Y") . "<br>Masa : " . date_format($tarikh, "H:i:s");
            ?>
        </td>
        <td><?= $m['status_tempah'] . "<br><i>" . $m['Jenis_Tempahan'] . "</i>" ?></td>
        <td><?= number_format($m['jum'], 2) ?></td>
    </tr>
    <?php } ?>
</table>
<?php } else { echo "<p align='center'>Tiada Sejarah Tempahan</p>"; } ?>
<?php include ('footer.php'); ?>