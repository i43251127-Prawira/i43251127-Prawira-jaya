<?php
require_once '../model/mahasiswa.php';

class MahasiswaController {

    public function index() {
        $model = new Mahasiswa();
        $mahasiswa = $model->getDataMahasiswa();

        require '../view/mahasiswa_view.php';
    }
}

$controller = new MahasiswaController();
$controller->index();
?>