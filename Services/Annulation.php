<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\ReservationModel;

/** T6 : règle R8 (annulation avec remboursement). */
final class Annulation
{
    public static function pourcentage(int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;
        }
        if ($ecart >= 7) {
            return 100;
        }
        if ($ecart >= 3) {
            return 50;
        }

        return 0;
    }

    /** @return array{0: string, 1: string} [type, message] pour la page */
    public static function annuler(ReservationModel $model, string $id, string $dateJour): array
    {
        if (Validation::lireDate($dateJour) === null) {
            return ['erreur', 'R8 : la date du jour n\'est pas une date valide (AAAA-MM-JJ).'];
        }

        $reservation = null;
        if (preg_match('/^[0-9]{1,9}$/D', $id) === 1) {
            $reservation = $model->find((int) $id);
        }
        if ($reservation === null) {
            return ['erreur', "R8 : la réservation n° $id n'existe pas."];
        }
        if ($reservation['statut'] === 'annulee') {
            return ['erreur', "R8 : la réservation n° $id est déjà annulée."];
        }

        $pourcentage = self::pourcentage(Validation::ecartJours($dateJour, $reservation['date_debut']));
        if ($pourcentage === null) {
            return ['erreur', "R8 : la réservation n° $id a déjà commencé, elle ne peut plus être annulée."];
        }

        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);
        $model->annuler((int) $id, $dateJour, $remboursement);

        return ['succes', "Réservation n° $id annulée. Remboursement : "
            . number_format($remboursement, 0, '', ' ') . ' Ar' . " ($pourcentage %)."];
    }
}
