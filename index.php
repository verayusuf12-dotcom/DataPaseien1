<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Controller/PasienController.php';

use Src\Controller\PasienController;

$cfg = require __DIR__ . '/config.php';
$pasienCtrl = new PasienController($cfg);

$action = $_GET['action'] ?? 'list';

if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $pasienCtrl->store($_POST);
    header('Location: index.php');
    exit;
}

if ($action == 'edit' && isset($_GET['id'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $pasienCtrl->update($_GET['id'], $_POST);
        header('Location: index.php');
        exit;
    }
    $pasien = $pasienCtrl->find($_GET['id']);
    include 'views/pasien_edit.php';
    exit;
}

if ($action == 'delete' && isset($_GET['id'])) {
    $pasienCtrl->delete($_GET['id']);
    header('Location: index.php');
    exit;
}

if ($action == 'add') {
    include 'views/pasien_add.php';
} else {
    $pasiens = $pasienCtrl->all();
    include 'views/pasien_list.php';
}
