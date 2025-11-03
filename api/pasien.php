<?php
require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Controller/PasienController.php';

use Src\Controller\PasienController;

$cfg = require __DIR__ . '/../config.php';

$pasienCtrl = new PasienController($cfg);

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $data = $pasienCtrl->all();
        echo json_encode($data);
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $pasienCtrl->store($input);
        echo json_encode(['message' => 'Pasien berhasil ditambahkan']);
        break;

    case 'PUT':
        parse_str(file_get_contents('php://input'), $input);
        $id = $_GET['id'] ?? null;
        if ($id) {
            $pasienCtrl->update($id, $input);
            echo json_encode(['message' => 'Data pasien diperbarui']);
        } else {
            echo json_encode(['error' => 'ID tidak ditemukan']);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $pasienCtrl->delete($id);
            echo json_encode(['message' => 'Data pasien dihapus']);
        } else {
            echo json_encode(['error' => 'ID tidak ditemukan']);
        }
        break;

    default:
        echo json_encode(['error' => 'Metode tidak didukung']);
}
