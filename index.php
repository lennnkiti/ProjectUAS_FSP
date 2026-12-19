<?php
session_start();
require_once ('soal.php');
require_once ('jawaban.php');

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
    <script type="text/javascript" src="https://code.jquery.com/jquery.js"></script>
</head>

<body>
    <div class="wadah">
        <div id="area_soal">
            <?php
            if ($res->num_rows == 0) {
                echo "<p class='info'>Belum ada soal di database.</p>";
            } else {
                echo "<p class='info'>Halaman " . $halaman . '</p>';
                echo "<form id='frmSoal'>";
                echo "<div class='daftar-kartu'>";

                while ($row = $res->fetch_assoc()) {
                    $idsoal = $row['idsoal'];

                    echo "<div class='kartu'>";
                    echo "<p class='pertanyaan'>" . $row['nomor'] . '. ' . htmlentities($row['pertanyaan']) . '</p>';

                    $resJawab = $objJawaban->getJawabanBySoal($idsoal);
                    while ($opsi = $resJawab->fetch_assoc()) {
                        $checked = '';
                        if (isset($_SESSION['jawaban_user'][$idsoal])) {
                            if ($_SESSION['jawaban_user'][$idsoal] == $opsi['idjawaban']) {
                                $checked = 'checked';
                            }
                        }
                        echo "<label class='opsi'>";
                        echo "<input type='radio' name='jawaban_" . $idsoal . "' value='" . $opsi['idjawaban'] . "' " . $checked . '>';
                        echo '<span>' . htmlentities($opsi['isi_jawaban']) . '</span>';
                        echo '</label>';
                    }

                    echo '</div>';
                }

                echo '</div>';

                echo "<div class='navigasi'>";
                if (!is_null($sebelumnya)) {
                    echo "<button type='button' id='btnPrev' class='btn btn-prev'>Previous</button>";
                } else {
                    echo '<div></div>';
                }
                echo "<button type='button' id='btnNext' class='btn btn-next'>Next</button>";
                echo '</div>';

                echo '</form>';
            }
            ?>
        </div>
    </div>
    <script type="text/javascript">
        $('body').on('click', '#btnNext', function () {
            var data = { aksi: "next" };
            $.each($("#frmSoal input[type='radio']:checked"), function (i, item) {
                var nama = $(item).attr("name");
                data[nama] = $(item).val();
            });

            $.post("backend_soal.php", data)
                .done(function (hasil) {
                    if (hasil == "KESIMPULAN") {
                        window.location.href = "kesimpulan.php";
                    } else {
                        $("#area_soal").html(hasil);
                    }
                });
        });

        $('body').on('click', '#btnPrev', function () {
            var data = { aksi: "prev" };
            $.each($("#frmSoal input[type='radio']:checked"), function (i, item) {
                var nama = $(item).attr("name");
                data[nama] = $(item).val();
            });

            $.post("backend_soal.php", data)
                .done(function (hasil) {
                    $("#area_soal").html(hasil);
                });
        });
    </script>
</body>

</html>