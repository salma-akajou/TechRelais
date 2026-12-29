<?php

require_once __DIR__ . '/../../modeles/Appareil.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur d'enregistrement d'un appareil, associé à son client.
 */
class AjouterAppareilControleur
{
    private const TYPES_MIME_AUTORISES = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

    public function afficher()
    {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idClient = (int) ($_POST['id_utilisateur'] ?? 0);
            $type = trim($_POST['type'] ?? '');
            $marque = trim($_POST['marque'] ?? '');
            $modele = trim($_POST['modele'] ?? '');
            $numeroSerie = trim($_POST['numero_serie'] ?? '');

            if ($idClient === 0) {
                $erreurs['id_utilisateur'] = 'Le client est obligatoire.';
            }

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
                $photo = $this->traiterPhotoEnvoyee($erreurs);

                if (empty($erreurs)) {
                    Appareil::creer($type, $marque, $modele, $numeroSerie !== '' ? $numeroSerie : null, $photo, $idClient);

                    header('Location: appareils.php?action=ajoute');
                    exit;
                }
            }
        }

        return [
            'clients' => Utilisateur::listerClients(),
            'erreurs' => $erreurs,
        ];
    }

    // Déplace la photo envoyée dans assets/images et renvoie son nom de
    // fichier, ou null si aucune photo n'a été envoyée.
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
