<?php
namespace Src\Controller;

use Src\Config\Database;
use PDO;

class PasienController
{
    private PDO $db;

    public function __construct(array $cfg)
    {
        $this->db = Database::conn($cfg);
    }

    public function all()
    {
        $stmt = $this->db->query("SELECT * FROM pasien ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM pasien WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function store($data)
    {
        $stmt = $this->db->prepare("INSERT INTO pasien (nama, umur, alamat) VALUES (?, ?, ?)");
        return $stmt->execute([$data['nama'], $data['umur'], $data['alamat']]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("UPDATE pasien SET nama=?, umur=?, alamat=? WHERE id=?");
        return $stmt->execute([$data['nama'], $data['umur'], $data['alamat'], $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM pasien WHERE id=?");
        return $stmt->execute([$id]);
    }
}
