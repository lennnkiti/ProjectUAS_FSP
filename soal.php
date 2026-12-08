<?php
    require_once("parent.php");

    class soal extends orangtua {
        public function __construct() {
            parent::__construct();
        }

        public function getSoalByHalaman($halaman_ke) {
            $sql = "Select * From soal Where halaman_ke = ? Order By nomor";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $halaman_ke);
            $stmt->execute();
            $res = $stmt->get_result();
            return $res;
        }

        public function getSemuaSoal() {
            $sql = "Select * From soal Order By halaman_ke, nomor";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->execute();
            $res = $stmt->get_result();
            return $res;
        }

        public function getHalamanPertama() {
            $sql = "Select Min(halaman_ke) As hasil From soal";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            return $row['hasil'];
        }

        public function getHalamanBerikutnya($halaman_sekarang) {
            $sql = "Select Min(halaman_ke) As hasil From soal Where halaman_ke > ?";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $halaman_sekarang);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            return $row['hasil'];
        }

        public function getHalamanSebelumnya($halaman_sekarang) {
            $sql = "Select Max(halaman_ke) As hasil From soal Where halaman_ke < ?";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $halaman_sekarang);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            return $row['hasil'];
        }
    }
?>