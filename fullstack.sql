CREATE DATABASE IF NOT EXISTS fullstack;
USE fullstack;

CREATE TABLE soal (
    idsoal INT AUTO_INCREMENT PRIMARY KEY,
    nomor INT NOT NULL,
    pertanyaan TEXT NOT NULL,
    halaman_ke INT NOT NULL
);

CREATE TABLE jawaban (
    idjawaban INT AUTO_INCREMENT PRIMARY KEY,
    idsoal INT NOT NULL,
    isi_jawaban TEXT NOT NULL,
    benarkah TINYINT(1) NOT NULL
);

INSERT INTO soal (nomor, pertanyaan, halaman_ke) VALUES 
(1, 'Apa kepanjangan dari HTML?', 1),
(2, 'Siapa yang menciptakan World Wide Web (WWW)?', 1),
(3, 'Tag HTML mana yang digunakan untuk membuat baris baru?', 2),
(4, 'Dalam CSS, selector id ditandai dengan karakter?', 2),
(5, 'Apa kepanjangan dari PHP?', 2),
(6, 'Fungsi PHP untuk mencetak string ke layar adalah?', 3),
(7, 'Bagaimana cara memulai sebuah session di PHP?', 3),
(8, 'Tipe data boolean digunakan untuk menyimpan nilai?', 3),
(9, 'Perintah SQL untuk mengambil atau menampilkan data adalah?', 4),
(10, 'Tag HTML apa yang digunakan untuk membuat link atau tautan?', 4);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(1, 'Hypertext Markup Language', 1), (1, 'Hyperlinks and Text Markup Language', 0), (1, 'Home Tool Markup Language', 0), (1, 'Hyper Tool Markup Language', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(2, 'Tim Berners-Lee', 1), (2, 'Bill Gates', 0), (2, 'Steve Jobs', 0), (2, 'Mark Zuckerberg', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(3, '<br>', 1), (3, '<lb>', 0), (3, '<break>', 0), (3, '<newline>', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(4, 'Tanda pagar (#)', 1), (4, 'Titik (.)', 0), (4, 'Bintang (*)', 0), (4, 'Tanda seru (!)', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(5, 'PHP: Hypertext Preprocessor', 1), (5, 'Private Home Page', 0), (5, 'Personal Hypertext Processor', 0), (5, 'Public Hosting Platform', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(6, 'echo', 1), (6, 'print_screen', 0), (6, 'write', 0), (6, 'display', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(7, 'session_start();', 1), (7, 'start_session();', 0), (7, 'init_session();', 0), (7, 'session_begin();', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(8, 'True atau False', 1), (8, 'Angka desimal', 0), (8, 'Teks panjang', 0), (8, 'Karakter tunggal', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(9, 'SELECT', 1), (9, 'FETCH', 0), (9, 'GET', 0), (9, 'EXTRACT', 0);

INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
(10, '<a>', 1), (10, '<link>', 0), (10, '<href>', 0), (10, '<url>', 0);