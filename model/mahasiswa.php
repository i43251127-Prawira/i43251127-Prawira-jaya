<?php
class Mahasiswa {

    public function getDataMahasiswa() {
        $data = [
            ["nama" => "Andi", "nim" => "12345", "jurusan" => "Informatika"],
            ["nama" => "Budi", "nim" => "67890", "jurusan" => "Sistem Informasi"],
            ["nama" => "Citra", "nim" => "11223", "jurusan" => "Teknik Komputer"]
        ];

        return $data;
    }
}
?>