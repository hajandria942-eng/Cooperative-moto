<?php

namespace App\Controllers;

use App\Models\PanneModel;
use DateTimeImmutable;
use Flight;
use PDO;

class PanneController
{
    public function create(): void
    {
        $model = $this->model();
        $motos = $model?->findMotos() ?? [];
        $message = ($_GET['enregistre'] ?? null) === '1' ? 'Période de panne enregistrée.' : null;

        if ($model === null) {
            Flight::response()->status(503);
        }
        Flight::render('pannes_form', [
            'motos' => $motos,
            'panne' => null,
            'erreur' => $model === null ? 'Base de données indisponible.' : null,
            'message' => $message,
        ]);
    }

    public function store(): void
    {
        $model = $this->model();
        if ($model === null) {
            Flight::response()->status(503);
            Flight::render('pannes_form', [
                'motos' => [],
                'panne' => [],
                'erreur' => 'Base de données indisponible.',
                'message' => null,
            ]);
            return;
        }

        $submitted = [];
        foreach (['moto_id', 'date_debut', 'date_fin', 'motif'] as $field) {
            if (isset($_POST[$field]) && is_scalar($_POST[$field])) {
                $submitted[$field] = trim((string) $_POST[$field]);
            }
        }

        $panne = $this->validate($submitted);
        if (isset($panne['error'])) {
            $this->renderForm($model, $submitted, $panne['error']);
            return;
        }

        if (!$model->motoExists($panne['moto_id'])) {
            $this->renderForm($model, $submitted, 'Veuillez sélectionner une moto valide.');
            return;
        }

        $model->save(
            $panne['moto_id'],
            $panne['date_debut'],
            $panne['date_fin'],
            $panne['motif']
        );

        Flight::redirect('/pannes/nouvelle?enregistre=1', 303);
    }

    public function available(): void
    {
        $model = $this->model();
        $date = $_GET['date'] ?? '';
        $erreur = $model === null ? 'Base de données indisponible.' : null;
        $motos = [];

        if (!is_string($date)) {
            $date = '';
            $erreur = 'La date saisie est invalide.';
        } elseif ($date !== '' && $this->parseDate($date) === null) {
            $erreur = 'La date doit être valide au format AAAA-MM-JJ.';
        } elseif ($date !== '' && $model !== null) {
            $motos = $model->findMotosAvailableOn($date);
        }

        if ($model === null) {
            Flight::response()->status(503);
        }
        Flight::render('motos_disponibles', [
            'date' => $date,
            'motos' => $motos,
            'erreur' => $erreur,
        ]);
    }

    public function monthlyRates(): void
    {
        $model = $this->model();
        $year = $_GET['annee'] ?? date('Y');
        $erreur = $model === null ? 'Base de données indisponible.' : null;
        $lignes = [];

        if (!is_string($year) || !preg_match('/^\d{4}$/D', $year) || (int) $year < 1000) {
            $erreur = 'L’année doit être comprise entre 1000 et 9999.';
            $year = date('Y');
        } elseif ($model !== null) {
            $lignes = $model->monthlyRates((int) $year);
        }

        if ($model === null) {
            Flight::response()->status(503);
        }
        Flight::render('pannes_taux_mensuel', [
            'annee' => $year,
            'lignes' => $lignes,
            'erreur' => $erreur,
        ]);
    }

    private function validate(array $input): array
    {
        $motoId = filter_var($input['moto_id'] ?? null, FILTER_VALIDATE_INT);
        $dateDebutInput = $input['date_debut'] ?? null;
        $dateFinInput = $input['date_fin'] ?? null;

        if ($motoId === false || $motoId < 1) {
            return ['error' => 'Veuillez sélectionner une moto.'];
        }
        if (!is_string($dateDebutInput) || !is_string($dateFinInput)) {
            return ['error' => 'Les dates de début et de fin sont obligatoires.'];
        }

        $dateDebut = $this->parseDateTime($dateDebutInput);
        $dateFin = $this->parseDateTime($dateFinInput);
        if ($dateDebut === null || $dateFin === null) {
            return ['error' => 'Les dates de début et de fin doivent être valides et obligatoires.'];
        }
        if ($dateFin < $dateDebut) {
            return ['error' => 'La fin de la panne doit être postérieure ou égale à son début.'];
        }

        $motif = $input['motif'] ?? '';
        if (!is_string($motif)) {
            $motif = '';
        }

        return [
            'moto_id' => $motoId,
            'date_debut' => $dateDebut->format('Y-m-d H:i:s'),
            'date_fin' => $dateFin->format('Y-m-d H:i:s'),
            'motif' => $motif === '' ? null : $motif,
        ];
    }

    private function parseDateTime(string $value): ?DateTimeImmutable
    {
        $value = trim($value);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            $date === false ||
            ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) ||
            $date->format('Y-m-d\TH:i') !== $value
        ) {
            return null;
        }

        return $date;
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

    private function renderForm(PanneModel $model, array $panne, string $erreur): void
    {
        Flight::render('pannes_form', [
            'motos' => $model->findMotos(),
            'panne' => $panne,
            'erreur' => $erreur,
            'message' => null,
        ]);
    }

    private function model(): ?PanneModel
    {
        $db = Flight::get('db');
        return $db instanceof PDO ? new PanneModel($db) : null;
    }
}
