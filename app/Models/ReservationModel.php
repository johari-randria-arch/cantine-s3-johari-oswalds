<?php
namespace App\Models;

use PDO;

class ReservationModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM reservations WHERE id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function insert(string $client, string $menu, int $couverts, string $debut, string $fin, int $montant, string $jour): int
    {
        $st = $this->db->prepare(
            "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :jour)"
        );
        $st->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':debut' => $debut,
            ':fin' => $fin,
            ':montant' => $montant,
            ':jour' => $jour,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function annuler(int $id, string $jour, int $remboursement): void
    {
        $st = $this->db->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :jour, remboursement = :remboursement
             WHERE id = :id"
        );
        $st->execute([':jour' => $jour, ':remboursement' => $remboursement, ':id' => $id]);
    }
}
