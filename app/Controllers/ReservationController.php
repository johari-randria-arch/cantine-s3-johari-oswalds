<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\MenuModel;
use App\Models\ReservationModel;
use App\Services\Annulation;
use App\Services\Validation;
use Flight;

class ReservationController
{
    public function index(): void
    {
        $this->afficher(null, 'succes', [], '2026-03-02');
    }

    // T1 : les contrôles se font dans l'ordre, le premier refus s'affiche seul et n'enregistre rien.
    public function reserver(): void
    {
        $donnees = Flight::request()->data->getData();

        $client = trim($this->champ($donnees, 'client'));
        $menu = $this->champ($donnees, 'menu');
        $couverts = trim($this->champ($donnees, 'couverts'));
        $dateDebut = trim($this->champ($donnees, 'date_debut'));
        $dateFin = trim($this->champ($donnees, 'date_fin'));
        $dateJour = trim($this->champ($donnees, 'date_jour'));

        $saisie = [
            'client' => $this->champ($donnees, 'client'),
            'menu' => $menu,
            'couverts' => $this->champ($donnees, 'couverts'),
            'date_debut' => $this->champ($donnees, 'date_debut'),
            'date_fin' => $this->champ($donnees, 'date_fin'),
        ];

        $erreur = Validation::r1(new MenuModel(Flight::db()), $client, $couverts, $menu)
            ?? Validation::r2($dateDebut, $dateFin, $dateJour);

        if ($erreur !== null) {
            $this->afficher($erreur, 'erreur', $saisie, $dateJour);
            return;
        }

        $numero = (new ReservationModel(Flight::db()))
            ->insert($client, $menu, (int) $couverts, $dateDebut, $dateFin, 0, $dateJour);

        $this->afficher("Réservation n° $numero enregistrée pour $client.", 'succes', [], $dateJour);
    }

    // T6 : annulation avec remboursement (R8).
    public function annuler(string $id): void
    {
        $donnees = Flight::request()->data->getData();
        $dateJour = trim($this->champ($donnees, 'date_jour'));

        [$type, $message] = Annulation::annuler(new ReservationModel(Flight::db()), $id, $dateJour);
        $this->afficher($message, $type, [], $dateJour);
    }

    private function afficher(?string $message, string $type, array $saisie, string $dateJour): void
    {
        Flight::render('accueil', [
            'reservations' => (new ReservationModel(Flight::db()))->findAll(),
            'menus' => (new MenuModel(Flight::db()))->findAll(),
            'message' => $message,
            'type' => $type,
            'saisie' => $saisie,
            'dateJour' => $dateJour,
        ]);
    }

    // Un champ du formulaire est toujours du texte : un tableau envoyé à la main devient ''.
    private function champ(array $donnees, string $nom): string
    {
        $valeur = $donnees[$nom] ?? '';

        return is_string($valeur) ? $valeur : '';
    }
}
