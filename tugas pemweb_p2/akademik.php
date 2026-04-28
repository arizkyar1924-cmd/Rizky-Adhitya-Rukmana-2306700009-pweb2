<?php

// 1. Class Induk
class SivitasAkademik {
    // Property Protected: hanya bisa diakses class ini dan anak-anaknya
    protected $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    // Fungsi Getter
    public function getNama() {
        return $this->nama;
    }
}

// 2. Class Anak 1 (Dosen)
class Dosen extends SivitasAkademik {
    private $nidn;

    public function __construct($nama, $nidn) {
        parent::__construct($nama); // Mengambil construct dari Induk
        $this->nidn = $nidn;
    }

    public function getInfo() {
        return "Dosen: " . $this->getNama() . " (NIDN: " . $this->nidn . ")";
    }
}

// 3. Class Anak 2 (Mahasiswa)
class Mahasiswa extends SivitasAkademik {
    private $nim;

    public function __construct($nama, $nim) {
        parent::__construct($nama);
        $this->nim = $nim;
    }

    public function getInfo() {
        return "Mahasiswa: " . $this->getNama() . " (NIM: " . $this->nim . ")";
    }
}

// 4. Instansiasi Object dan Cetak
$dosen1 = new Dosen("Rizky Adhitya", "12345678");
$mhs1 = new Mahasiswa("Rukmana", "2306700009");

echo $dosen1->getInfo() . "<br>";
echo $mhs1->getInfo();