<?php
namespace App\Models;

use PDO;

class MenuModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll();
    }

    public function exists(string $code): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $st->execute([':code' => $code]);
        return (int) $st->fetchColumn() > 0;
    }
}
