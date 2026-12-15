<?php

namespace App\Controllers;

use App\Models\ParametreSalaireModel;
use App\Models\SalaireJournalierModel;
use App\Models\VersementMinimumModel;
use DateTimeImmutable;
use DomainException;
use Flight;
use PDO;

class SalaireController
{
    public function minimums(): void
    {
        $db = $this->db();
        $model = $db === null ? null : new VersementMinimumModel($db);
        $values = $model?->findAll() ?? [];
        $message = ($_GET['enregistre'] ?? null) === '1' ? 'Versement minimum enregistré.' : null;

        if ($db === null) {
            Flight::response()->status(503);
        }
        Flight::render('versements_minimums', [
            'versements' => $values,
            'moto_id' => '',
            'montant_min' => '',
            'erreur' => $db === null ? 'Base de données indisponible.' : null,
            'message' => $message,
        ]);
    }

    public function saveMinimum(): void
    {
        $db = $this->db();
        $model = $db === null ? null : new VersementMinimumModel($db);
        $motoId = filter_var($_POST['moto_id'] ?? null, FILTER_VALIDATE_INT);
        $montant = $_POST['montant_min'] ?? null;

        if ($db === null || $model === null) {
            Flight::response()->status(503);
            $this->renderMinimums(null, '', '', 'Base de données indisponible.');
            return;
        }
        if ($motoId === false || $motoId < 1 || !$model->motoExists($motoId)) {
            $this->renderMinimums($model, is_scalar($_POST['moto_id'] ?? null) ? (string) $_POST['moto_id'] : '', is_string($montant) ? $montant : '', 'Veuillez sélectionner une moto valide.');
            return;
        }
        if (!is_string($montant) || !preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $montant)) {
            $this->renderMinimums($model, (string) $motoId, is_string($montant) ? $montant : '', 'Le montant minimum doit être un nombre positif ou nul.');
            return;
        }

        $model->save($motoId, $montant);
        Flight::redirect('/versements-minimums?enregistre=1', 303);
    }

    public function parameters(): void
    {
        $db = $this->db();
        $model = $db === null ? null : new ParametreSalaireModel($db);
        $settings = $model?->findAll() ?? [];
        $current = $model?->findEffectiveOn(date('Y-m-d'));
        $message = ($_GET['enregistre'] ?? null) === '1' ? 'Pourcentages enregistrés.' : null;

        if ($db === null) {
            Flight::response()->status(503);
        }
        Flight::render('parametres_salaires', [
            'parametres' => $settings,
            'date_effective' => date('Y-m-d'),
            'taux_inferieur' => $current === null
                ? '8'
                : number_format((float) $current['taux_inferieur'] * 100, 2, '.', ''),
            'taux_superieur' => $current === null
                ? '25'
                : number_format((float) $current['taux_superieur'] * 100, 2, '.', ''),
            'erreur' => $db === null ? 'Base de données indisponible.' : null,
            'message' => $message,
        ]);
    }

    public function saveParameters(): void
    {
        $db = $this->db();
        $model = $db === null ? null : new ParametreSalaireModel($db);
        $date = $_POST['date_effective'] ?? null;
        $below = $_POST['taux_inferieur'] ?? null;
        $above = $_POST['taux_superieur'] ?? null;

        if ($db === null || $model === null) {
            Flight::response()->status(503);
            $this->renderParameters(null, '', is_string($below) ? $below : '', is_string($above) ? $above : '', 'Base de données indisponible.');
            return;
        }

        $effectiveDate = is_string($date) ? $this->parseDate($date) : null;
        $belowRate = is_string($below) ? $this->parsePercentage($below) : null;
        $aboveRate = is_string($above) ? $this->parsePercentage($above) : null;
        if ($effectiveDate === null) {
            $this->renderParameters($model, is_string($date) ? $date : '', is_string($below) ? $below : '', is_string($above) ? $above : '', 'La date d’effet est invalide.');
            return;
        }
        if ($belowRate === null || $aboveRate === null) {
            $this->renderParameters($model, $date, is_string($below) ? $below : '', is_string($above) ? $above : '', 'Les taux doivent être compris entre 0 et 100 %.');
            return;
        }

        $model->save($date, $belowRate, $aboveRate);
        Flight::redirect('/parametres-salaires?enregistre=1', 303);
    }

    public function daily(): void
    {
        $db = $this->db();
        $date = $_GET['date'] ?? date('Y-m-d');
        $erreur = $db === null ? 'Base de données indisponible.' : null;
        $lignes = [];

        if (!is_string($date) || $this->parseDate($date) === null) {
            $date = date('Y-m-d');
            $erreur = 'La date doit être valide au format AAAA-MM-JJ.';
        } elseif ($db !== null) {
            $lignes = (new SalaireJournalierModel($db))->findForDate($date);
        }

        $created = filter_var($_GET['nouveaux'] ?? null, FILTER_VALIDATE_INT);
        $message = $created === false
            ? null
            : ($created === 0
                ? 'Aucun nouveau salaire à créer; les salaires existants sont conservés.'
                : $created . ' nouveau(x) salaire(s) calculé(s); les salaires existants sont conservés.');

        if ($db === null) {
            Flight::response()->status(503);
        }
        Flight::render('salaires_jour', [
            'date' => $date,
            'lignes' => $lignes,
            'erreur' => $erreur,
            'message' => $message,
        ]);
    }

    public function calculateDaily(): void
    {
        $db = $this->db();
        $date = $_POST['date'] ?? null;
        if ($db === null) {
            Flight::response()->status(503);
            $this->renderDaily(date('Y-m-d'), [], 'Base de données indisponible.', null);
            return;
        }
        if (!is_string($date) || $this->parseDate($date) === null) {
            Flight::response()->status(422);
            $this->renderDaily(date('Y-m-d'), [], 'Veuillez saisir une date valide.', null);
            return;
        }

        $minimumModel = new VersementMinimumModel($db);
        $parameterModel = new ParametreSalaireModel($db);
        $salaryModel = new SalaireJournalierModel($db);
        try {
            $created = $salaryModel->generateForDate($date, $minimumModel, $parameterModel);
        } catch (DomainException $exception) {
            $this->renderDaily($date, $salaryModel->findForDate($date), $exception->getMessage(), null);
            return;
        }

        Flight::redirect('/salaires?date=' . rawurlencode($date) . '&nouveaux=' . $created, 303);
    }

    private function renderMinimums(
        ?VersementMinimumModel $model,
        string $motoId,
        string $montant,
        string $erreur
    ): void {
        Flight::render('versements_minimums', [
            'versements' => $model?->findAll() ?? [],
            'moto_id' => $motoId,
            'montant_min' => $montant,
            'erreur' => $erreur,
            'message' => null,
        ]);
    }

    private function renderParameters(
        ?ParametreSalaireModel $model,
        string $date,
        string $below,
        string $above,
        string $erreur
    ): void {
        Flight::render('parametres_salaires', [
            'parametres' => $model?->findAll() ?? [],
            'date_effective' => $date,
            'taux_inferieur' => $below,
            'taux_superieur' => $above,
            'erreur' => $erreur,
            'message' => null,
        ]);
    }

    private function renderDaily(string $date, array $lignes, string $erreur, ?string $message): void
    {
        Flight::render('salaires_jour', [
            'date' => $date,
            'lignes' => $lignes,
            'erreur' => $erreur,
            'message' => $message,
        ]);
    }

    private function parseDate(string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if (
            $date === false ||
            ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) ||
            $date->format('Y-m-d') !== $value
        ) {
            return null;
        }

        return $date;
    }

    private function parsePercentage(string $value): ?string
    {
        $value = trim($value);
        if (!preg_match('/^\d{1,3}(?:\.\d{1,2})?$/D', $value) || (float) $value > 100) {
            return null;
        }

        return number_format((float) $value / 100, 4, '.', '');
    }

    private function db(): ?PDO
    {
        $db = Flight::get('db');
        return $db instanceof PDO ? $db : null;
    }
}
