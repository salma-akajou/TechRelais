<?php

require_once __DIR__ . '/../../modeles/Appareil.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de modification d'un appareil. Le propriétaire ne
 * se change pas depuis ce formulaire (lecture seule, comme la maquette).
 */
class ModifierAppareilControleur
{
    private const TYPES_MIME_AUTORISES = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? $_POST['id_appareil'] ?? 0);
        $appareil = Appareil::trouverParId($id);

        if ($appareil === null) {
            return null;
        }

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = trim($_POST['type'] ?? '');
            $marque = trim($_POST['marque'] ?? '');
            $modele = trim($_POST['modele'] ?? '');
            $numeroSerie = trim($_POST['numero_serie'] ?? '');

            if ($type === '') {
                $erreurs['type'] = 'Le type est obligatoire.';
            }

            if ($marque === '') {
                $erreurs['marque'] = 'La marque est obligatoire.';
            }

            if ($modele === '') {
                $erreurs['modele'] = 'Le modèle est obligatoire.';
            }

            if (empty($erreurs)) {
                $photo = $this->traiterPhotoEnvoyee($erreurs) ?? $appareil['photo'];

                if (empty($erreurs)) {
                    Appareil::modifier($id, $type, $marque, $modele, $numeroSerie !== '' ? $numeroSerie : null, $photo);

                    header('Location: appareils.php?action=modifie');
                    exit;
                }
            }

            $appareil = array_merge($appareil, [
                'type' => $type, 'marque' => $marque, 'modele' => $modele, 'numero_serie' => $numeroSerie,
            ]);
        }

        $proprietaire = Utilisateur::trouverParId((int) $appareil['id_proprietaire']);

        return [
            'appareil' => $appareil,
            'proprietaire' => $proprietaire,
            'erreurs' => $erreurs,
        ];
    }

    private function traiterPhotoEnvoyee(array &$erreurs)
    {
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $erreurs['photo'] = "Erreur lors de l'envoi de la photo.";
            return null;
        }

        $informations = getimagesize($_FILES['photo']['tmp_name']);

        if ($informations === false || !isset(self::TYPES_MIME_AUTORISES[$informations['mime']])) {
            $erreurs['photo'] = 'La photo doit être une image JPG ou PNG.';
            return null;
        }

        $nomFichier = uniqid('appareil_') . '.' . self::TYPES_MIME_AUTORISES[$informations['mime']];
        $destination = __DIR__ . '/../../assets/images/' . $nomFichier;

        move_uploaded_file($_FILES['photo']['tmp_name'], $destination);

        return $nomFichier;
    }
}
