<?php
    session_start();
    require_once("soal.php");
    require_once("jawaban.php");

    if (isset($_POST['play_again'])) {
        session_destroy();
        header("location: index.php");
        die();
    }

    $objSoal = new soal();
    $objJawaban = new jawaban();

    $skor = 0;
    $res = $objSoal->getSemuaSoal();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kesimpulan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="wadah">
        <h1>Kesimpulan</h1>
        
        <?php
        while ($row = $res->fetch_assoc()) {
            $idsoal = $row['idsoal'];

            $jawaban_user = "(tidak dijawab)";
            $benar = 0;
            if (isset($_SESSION['jawaban_user'][$idsoal])) {
                $detail = $objJawaban->getJawabanById($_SESSION['jawaban_user'][$idsoal]);
                if (!is_null($detail)) {
                    $jawaban_user = $detail['isi_jawaban'];
                }
                if (isset($_SESSION['hasil'][$idsoal])) {
                    $benar = $_SESSION['hasil'][$idsoal];
                }
            }

            echo "<div class='kartu'>";
            echo "<p class='pertanyaan'>Pertanyaan " . $row['nomor'] . " : " . htmlentities($row['pertanyaan']) . "</p>";

            if ($benar == 1) {
                $skor = $skor + 10;
                echo "<p class='jawab-user benar'>Jawaban user : " . htmlentities($jawaban_user) . " (benar)</p>";
            }
            else {
                echo "<p class='jawab-user salah'>Jawaban user : " . htmlentities($jawaban_user) . " (salah)</p>";
                $kunci = $objJawaban->getJawabanBenar($idsoal);
                if (!is_null($kunci)) {
                    echo "<p class='kunci'>Jawaban benar : " . htmlentities($kunci['isi_jawaban']) . "</p>";
                }
            }

            echo "</div>";
        }
        ?>

        <p class="skor">Skor Akhir : <?php echo $skor; ?></p>

        <form method="POST" action="kesimpulan.php">
            <button type="submit" name="play_again" class="btn btn-main">PLAY AGAIN</button>
        </form>
    </div>
</body>

</html>