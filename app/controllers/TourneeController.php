<?php

namespace App\Controllers;

use App\Models\TourneeModel;
use DateTimeImmutable;
use DomainException;
use Flight;
use PDO;

class TourneeController
{
    public function create(): void
    {
        $model = $this->model();
        if ($model === null) {
            return;
        }

        $message = ($_GET['enregistre'] ?? null) === '1' ? 'Tournée enregistrée.' : null;
        $this->renderForm($model, null, null, $message);
    }

    public function store(): void
    {
        $model = $this->model();
        if ($model === null) {
            return;
        }

        $submitted = [];
        foreach (['date_debut', 'date_fin', 'livreur_id', 'moto_id', 'depot_id', 'zone_id', 'recette', 'carburant'] as $field) {
            if (isset($_POST[$field]) && is_scalar($_POST[$field])) {
                $submitted[$field] = (string) $_POST[$field];
            }
        }

        $tournee = $this->validate($submitted);
        if (isset($tournee['error'])) {
            $this->renderForm($model, $submitted, $tournee['error']);
            return;
        }

        if (!$model->referencesExist(
            $tournee['livreur_id'],
            $tournee['moto_id'],
            $tournee['depot_id'],
            $tournee['zone_id']
        )) {
            $this->renderForm($model, $submitted, 'Veuillez sélectionner un livreur, une moto, un dépôt et une zone valides.');
            return;
        }

        if ($model->livreurUsesDifferentMoto(
            $tournee['livreur_id'],
            $tournee['moto_id'],
            $tournee['date_debut'],
            $tournee['date_fin']
        )) {
            $this->renderForm($model, $submitted, 'Ce livreur est déjà affecté à une autre moto pendant cette période.');
            return;
        }

        try {
            $model->save($tournee);
        } catch (DomainException $exception) {
            $this->renderForm($model, $submitted, $exception->getMessage());
            return;
        }

        Flight::redirect('/tournees/nouvelle?enregistre=1', 303);
    }

    private function validate(array $input): array
    {
        $dateDebutInput = $input['date_debut'] ?? null;
        $dateFinInput = $input['date_fin'] ?? null;
        if (!is_string($dateDebutInput) || !is_string($dateFinInput)) {
            return ['error' => 'Les dates saisies sont invalides ou la fin ne suit pas le début.'];
        }

        $dateDebutInput = trim($dateDebutInput);
        $dateFinInput = trim($dateFinInput);
        $dateDebut = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $dateDebutInput);
        $debutErrors = DateTimeImmutable::getLastErrors();
        $dateFin = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $dateFinInput);
        $finErrors = DateTimeImmutable::getLastErrors();

        if (
            $dateDebut === false ||
            $dateFin === false ||
            ($debutErrors !== false && ($debutErrors['warning_count'] > 0 || $debutErrors['error_count'] > 0)) ||
            ($finErrors !== false && ($finErrors['warning_count'] > 0 || $finErrors['error_count'] > 0)) ||
            $dateDebut->format('Y-m-d\TH:i') !== $dateDebutInput ||
            $dateFin->format('Y-m-d\TH:i') !== $dateFinInput ||
            $dateFin <= $dateDebut
        ) {
            return ['error' => 'Les dates saisies sont invalides ou la fin ne suit pas le début.'];
        }

        $ids = [];
        foreach (['livreur_id', 'moto_id', 'depot_id', 'zone_id'] as $field) {
            $rawValue = $input[$field] ?? null;
            if (!is_string($rawValue) && !is_int($rawValue)) {
                return ['error' => 'Veuillez sélectionner un livreur, une moto, un dépôt et une zone valides.'];
            }

            $value = filter_var($rawValue, FILTER_VALIDATE_INT);
            if ($value === false || $value < 1) {
                return ['error' => 'Veuillez sélectionner un livreur, une moto, un dépôt et une zone valides.'];
            }
            $ids[$field] = $value;
        }

        $amounts = [];
        foreach (['recette', 'carburant'] as $field) {
            $rawValue = $input[$field] ?? null;
            if (!is_string($rawValue) && !is_int($rawValue)) {
                return ['error' => 'La recette et le carburant doivent être des montants positifs valides.'];
            }

            $value = trim((string) $rawValue);
            if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $value)) {
                return ['error' => 'La recette et le carburant doivent être des montants positifs valides.'];
            }
            $amounts[$field] = $value;
        }

        return array_merge($ids, $amounts, [
            'date_debut' => $dateDebut->format('Y-m-d H:i:s'),
            'date_fin' => $dateFin->format('Y-m-d H:i:s'),
        ]);
    }

    private function renderForm(
        TourneeModel $model,
        ?array $tournee = null,
        ?string $erreur = null,
        ?string $message = null
    ): void
    {
        Flight::render('tournees_form', [
            'tournee' => $tournee,
            'erreur' => $erreur,
            'message' => $message,
            'livreurs' => $model->findLivreurs(),
            'motos' => $model->findMotos(),
            'depots' => $model->findDepots(),
            'zones' => $model->findZones(),
        ]);
    }

    private function model(): ?TourneeModel
    {
        $db = Flight::get('db');
        if (!$db instanceof PDO) {
            Flight::response()->status(503);
            Flight::render('database_error');
            return null;
        }

        return new TourneeModel($db);
    }
}
