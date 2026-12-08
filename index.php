<?php
    session_start();
    require_once("soal.php");
    require_once("jawaban.php");

    $objSoal = new soal();
    $objJawaban = new jawaban();

    if (!isset($_SESSION['halaman'])) {
        $_SESSION['halaman'] = $objSoal->getHalamanPertama();
    }
    if (!isset($_SESSION['jawaban_user'])) {
        $_SESSION['jawaban_user'] = array();
    }
    if (!isset($_SESSION['hasil'])) {
        $_SESSION['hasil'] = array();
    }

    $halaman = $_SESSION['halaman'];
    $cek = $objSoal->getSoalByHalaman($halaman);
    if ($cek->num_rows == 0) {
        $halaman = $objSoal->getHalamanPertama();
        $_SESSION['halaman'] = $halaman;
    }

    if (isset($_POST['next']) || isset($_POST['prev'])) {

        $res = $objSoal->getSoalByHalaman($halaman);
        while ($row = $res->fetch_assoc()) {
            $idsoal = $row['idsoal'];
            if (isset($_POST['jawaban_' . $idsoal])) {
                $idjawaban = $_POST['jawaban_' . $idsoal];
                if (is_numeric($idjawaban)) {
                    $_SESSION['jawaban_user'][$idsoal] = $idjawaban;
                    $_SESSION['hasil'][$idsoal] = $objJawaban->cekJawaban($idsoal, $idjawaban);
                }
            }
        }

        if (isset($_POST['next'])) {
            $berikutnya = $objSoal->getHalamanBerikutnya($halaman);
            if (is_null($berikutnya)) {
                header("location: kesimpulan.php");
                die();
            }
            $_SESSION['halaman'] = $berikutnya;
        } else {
            $sebelumnya = $objSoal->getHalamanSebelumnya($halaman);
            if (!is_null($sebelumnya)) {
                $_SESSION['halaman'] = $sebelumnya;
            }
        }

        header("location: index.php");
        die();
    }

    $res = $objSoal->getSoalByHalaman($halaman);
    $sebelumnya = $objSoal->getHalamanSebelumnya($halaman);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FSP</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="wadah">
        <?php
            if ($res->num_rows == 0) {
                echo "<p class='info'>Belum ada soal di database.</p>";
            }
            else {
                echo "<p class='info'>Halaman " . $halaman . "</p>";
                echo "<form method='POST' action='index.php'>";

                while ($row = $res->fetch_assoc()) {
                    $idsoal = $row['idsoal'];

                    echo "<div class='kartu'>";
                    echo "<p class='pertanyaan'>" . $row['nomor'] . ". " . htmlentities($row['pertanyaan']) . "</p>";

                    $resJawab = $objJawaban->getJawabanBySoal($idsoal);
                    while ($opsi = $resJawab->fetch_assoc()) {
                        $checked = "";
                        if (isset($_SESSION['jawaban_user'][$idsoal])) {
                            if ($_SESSION['jawaban_user'][$idsoal] == $opsi['idjawaban']) {
                                $checked = "checked";
                            }
                        }
                        echo "<label class='opsi'>";
                        echo "<input type='radio' name='jawaban_" . $idsoal . "' value='" . $opsi['idjawaban'] . "' " . $checked . ">";
                        echo "<span>" . htmlentities($opsi['isi_jawaban']) . "</span>";
                        echo "</label>";
                    }

                    echo "</div>";
                }

                echo "<div class='navigasi'>";
                if (!is_null($sebelumnya)) {
                    echo "<button type='submit' name='prev' class='btn btn-prev'>Previous</button>";
                }
                echo "<button type='submit' name='next' class='btn btn-next'>Next</button>";
                echo "</div>";

                echo "</form>";
            }
        ?>
    </div>
</body>
</html>