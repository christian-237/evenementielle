<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\GuestModel;

class GuestController extends Controller {
    private $eventModel;
    private $guestModel;

    public function __construct() {
        $this->eventModel = new EventModel();
        $this->guestModel = new GuestModel();
    }

    /**
     * Vérifier si l'utilisateur a accès à cet événement
     */
    private function checkAccess($eventId) {
        $user = $this->currentUser();
        $event = $this->eventModel->findById($eventId);
        
        if (!$event || ($event->proprietaire_id != $user->id && $user->role !== 'super_admin')) {
            $this->flash('error', 'Accès refusé.');
            $this->redirect('/admin/events');
            return false;
        }
        return $event;
    }

    /**
     * Liste des invités
     */
    public function index($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $filters = [
            'statut_rsvp' => $this->query('statut'),
            'categorie' => $this->query('categorie'),
            'cote' => $this->query('cote')
        ];

        $guests = $this->guestModel->findByEvent($eventId, $filters);
        
        $categories = $this->guestModel->getCategories($eventId);
        if (empty($categories)) {
            $categories = ['ami', 'famille', 'collegue'];
        }

        $this->view('admin/guests/index', [
            'title' => 'Invités - ' . $event->nom,
            'event' => $event,
            'activeEventId' => $event->id,
            'guests' => $guests,
            'categories' => $categories,
            'filters' => $filters
        ]);
    }

    /**
     * Ajouter un invité
     */
    public function store($eventId) {
        $this->validateCsrf();
        if (!$this->checkAccess($eventId)) return;

        $data = [
            'event_id' => $eventId,
            'nom' => $this->input('nom'),
            'prenom' => $this->input('prenom'),
            'email' => $this->input('email'),
            'telephone' => $this->input('telephone'),
            'categorie' => $this->input('categorie'),
            'cote' => $this->normalizeCote($this->input('cote', 'neutre')),
            'nombre_places' => (int)$this->input('nombre_places', 1),
            'code_invitation' => $this->guestModel->generateUniqueCode()
        ];

        if (empty($data['nom']) || empty($data['prenom'])) {
            $this->flash('error', 'Le nom et le prénom sont obligatoires.');
            return $this->redirect('/admin/events/' . $eventId . '/guests');
        }

        $this->guestModel->create($data);
        $this->flash('success', 'Invité ajouté avec succès. Code généré : ' . $data['code_invitation']);
        return $this->redirect('/admin/events/' . $eventId . '/guests');
    }

    /**
     * Mettre à jour un invité
     */
    public function update($guestId) {
        $this->validateCsrf();
        
        $guest = $this->guestModel->findById($guestId);
        if (!$guest) {
            $this->flash('error', 'Invité introuvable.');
            return $this->redirect('/admin/events');
        }

        $eventId = $guest->event_id;
        if (!$this->checkAccess($eventId)) return;

        $data = [
            'nom' => $this->input('nom'),
            'prenom' => $this->input('prenom'),
            'email' => $this->input('email'),
            'telephone' => $this->input('telephone'),
            'categorie' => $this->input('categorie'),
            'cote' => $this->normalizeCote($this->input('cote', $guest->cote ?? 'neutre')),
            'nombre_places' => (int)$this->input('nombre_places', 1),
            'statut_rsvp' => $this->input('statut_rsvp', $guest->statut_rsvp)
        ];

        $this->guestModel->update($guestId, $data);
        $this->flash('success', 'Invité mis à jour.');
        return $this->redirect('/admin/events/' . $eventId . '/guests');
    }

    /**
     * Supprimer un invité
     */
    public function delete($guestId) {
        $this->validateCsrf();
        
        $guest = $this->guestModel->findById($guestId);
        if (!$guest) {
            $this->flash('error', 'Invité introuvable.');
            return $this->redirect('/admin/events');
        }

        $eventId = $guest->event_id;
        if (!$this->checkAccess($eventId)) return;

        $this->guestModel->delete($guestId);
        $this->flash('success', 'Invité retiré de la liste.');
        return $this->redirect('/admin/events/' . $eventId . '/guests');
    }

    /**
     * Normaliser le côté de la famille (marié / mariée / neutre)
     */
    private function normalizeCote($cote) {
        return in_array($cote, ['marie', 'mariee', 'neutre'], true) ? $cote : 'neutre';
    }

    /**
     * Exporter la liste des invités au format CSV
     */
    public function export($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $guests = $this->guestModel->findByEvent($eventId);

        $filename = 'invites-' . preg_replace('/[^a-z0-9]+/', '-', strtolower($event->nom)) . '-' . date('Ymd') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        // BOM UTF-8 pour Excel
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, [
            'nom', 'prenom', 'email', 'telephone', 'categorie', 'cote', 'nombre_places',
            'code_invitation', 'statut_rsvp', 'present', 'reponse', 'nombre_personnes',
            'menu', 'allergie', 'hebergement', 'transport', 'message'
        ], ';');

        foreach ($guests as $guest) {
            $rsvp = $guest->rsvp_data_json ? json_decode($guest->rsvp_data_json, true) : [];
            if (!is_array($rsvp)) $rsvp = [];

            fputcsv($output, [
                $guest->nom,
                $guest->prenom,
                $guest->email,
                $guest->telephone,
                $guest->categorie,
                $guest->cote ?? 'neutre',
                $guest->nombre_places,
                $guest->code_invitation,
                $guest->statut_rsvp,
                $guest->is_present ? 'oui' : 'non',
                $rsvp['reponse'] ?? '',
                $rsvp['nombre_personnes'] ?? '',
                $rsvp['menu'] ?? '',
                $rsvp['allergie'] ?? '',
                !empty($rsvp['besoin_hebergement']) ? 'oui' : 'non',
                !empty($rsvp['besoin_transport']) ? 'oui' : 'non',
                $rsvp['message'] ?? ''
            ], ';');
        }

        fclose($output);
        exit;
    }

    /**
     * Formulaire d'import CSV
     */
    public function importForm($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $importErrors = $_SESSION['import_errors'] ?? [];
        $importSuccessCount = $_SESSION['import_success_count'] ?? null;
        unset($_SESSION['import_errors'], $_SESSION['import_success_count']);

        $this->view('admin/guests/import', [
            'title' => 'Import CSV - ' . $event->nom,
            'event' => $event,
            'activeEventId' => $event->id,
            'importErrors' => $importErrors,
            'importSuccessCount' => $importSuccessCount
        ]);
    }

    /**
     * Traiter l'import CSV
     */
    public function importProcess($eventId) {
        $this->validateCsrf();
        if (!$this->checkAccess($eventId)) return;

        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $this->flash('error', 'Veuillez uploader un fichier CSV valide.');
            return $this->redirect('/admin/events/' . $eventId . '/guests/import');
        }

        $file = $_FILES['csv_file']['tmp_name'];
        $result = $this->guestModel->importCsv($eventId, $file);

        if ($result['success']) {
            $msg = $result['imported'] . " invité(s) importé(s) avec succès.";
            if (!empty($result['errors'])) {
                $msg .= " Cependant, " . count($result['errors']) . " ligne(s) n'ont pas pu être importées.";
                $_SESSION['import_errors'] = $result['errors'];
                $_SESSION['import_success_count'] = $result['imported'];
                return $this->redirect('/admin/events/' . $eventId . '/guests/import');
            }
            $this->flash('success', $msg);
            return $this->redirect('/admin/events/' . $eventId . '/guests');
        } else {
            $this->flash('error', $result['message']);
            if (!empty($result['errors'])) {
                $_SESSION['import_errors'] = $result['errors'];
            }
            return $this->redirect('/admin/events/' . $eventId . '/guests/import');
        }
    }
}
