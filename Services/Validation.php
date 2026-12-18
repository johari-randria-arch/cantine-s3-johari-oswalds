<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\MenuModel;
use DateTimeImmutable;
use DateTimeZone;

/** T2 : règles R1 et R2. Chaque méthode renvoie le message d'erreur, ou null si la règle est respectée. */
final class Validation
{
    public static function lireDate(string $texte): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte, new DateTimeZone('UTC'));

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }

    public static function ecartJours(string $de, string $a): int
    {
        $d1 = self::lireDate($de);
        $d2 = self::lireDate($a);

        return (int) $d1->diff($d2)->format('%r%a');
    }

    public static function r1(MenuModel $menus, string $client, string $couverts, string $menu): ?string
    {
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        $couverts = trim($couverts);
        if (preg_match('/^[0-9]{1,3}$/D', $couverts) !== 1 || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        if (!$menus->exists($menu)) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    public static function r2(string $dateDebut, string $dateFin, string $dateJour): ?string
    {
        if (self::lireDate($dateJour) === null) {
            return 'R2 : la date du jour n\'est pas une date valide (AAAA-MM-JJ).';
        }
        if (self::lireDate($dateDebut) === null) {
            return 'R2 : le premier jour n\'est pas une date valide (AAAA-MM-JJ).';
        }
        if (self::lireDate($dateFin) === null) {
            return 'R2 : le dernier jour n\'est pas une date valide (AAAA-MM-JJ).';
        }

        $ecart = self::ecartJours($dateDebut, $dateFin);
        if ($ecart < 0) {
            return 'R2 : le dernier jour ne peut pas être avant le premier jour.';
        }
        if ($ecart + 1 > 5) {
            return 'R2 : une réservation dure 5 jours au plus.';
        }

        return null;
    }
}
