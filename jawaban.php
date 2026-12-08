<?php
    require_once("parent.php");

    class jawaban extends orangtua {
        public function __construct() {
            parent::__construct();
        }

        public function getJawabanBySoal($idsoal) {
            $sql = "Select * From jawaban Where idsoal = ? Order By Rand()";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $idsoal);
            $stmt->execute();
            $res = $stmt->get_result();
            return $res;
        }

        public function getJawabanById($idjawaban) {
            $sql = "Select * From jawaban Where idjawaban = ?";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $idjawaban);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            return $row;
        }

        public function getJawabanBenar($idsoal) {
            $sql = "Select * From jawaban Where idsoal = ? And benarkah = 1";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $idsoal);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            return $row;
        }

        public function cekJawaban($idsoal, $idjawaban) {
            $sql = "Select benarkah From jawaban Where idsoal = ? And idjawaban = ?";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("ii", $idsoal, $idjawaban);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            if (is_null($row)) {
                return 0;
            }
            if ($row['benarkah'] == 1) {
                return 1;
            }
            return 0;
        }
    }
?>