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

$aksi = '';
if (isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];
}

if ($aksi == 'next') {
    $berikutnya = $objSoal->getHalamanBerikutnya($halaman);
    if (is_null($berikutnya)) {
        echo 'KESIMPULAN';
        die();
    }
    $_SESSION['halaman'] = $berikutnya;
} else if ($aksi == 'prev') {
    $sebelumnya = $objSoal->getHalamanSebelumnya($halaman);
    if (!is_null($sebelumnya)) {
        $_SESSION['halaman'] = $sebelumnya;
    }
}

$halaman = $_SESSION['halaman'];
$res = $objSoal->getSoalByHalaman($halaman);
$sebelumnya = $objSoal->getHalamanSebelumnya($halaman);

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