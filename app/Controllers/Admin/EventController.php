<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\EventModel;
use App\Core\Helpers;

class EventController extends Controller {
    private $eventModel;

    public function __construct() {
        $this->eventModel = new EventModel();
    }

    public function index() {
        $user = $this->currentUser();
        
        if ($user->role === 'super_admin') {
            $events = $this->eventModel->findAll('created_at DESC');
        } else {
            $events = $this->eventModel->findByUser($user->id);
        }

        $this->view('admin/events/index', [
            'title' => 'Mes Événements',
            'events' => $events
        ]);
    }

    public function create() {
        $this->view('admin/events/create', [
            'title' => 'Créer un nouvel événement'
        ]);
    }

    public function store() {
        $this->validateCsrf();
        $user = $this->currentUser();

        $nom = $this->input('nom');
        $type = $this->input('type', 'mariage');
        $date_debut = $this->input('date_debut');
        $lieu = $this->input('lieu');
        $theme = $this->input('theme', 'elegant');

        if (empty($nom) || empty($date_debut) || empty($lieu)) {
            $this->flash('error', 'Les champs obligatoires doivent être remplis.');
            return $this->redirect('/admin/events/create');
        }

        // Generate URL
        $base_url = Helpers::slugify($nom);
        $url = $base_url;
        $counter = 1;
        while (!$this->eventModel->isUrlAvailable($url)) {
            $url = $base_url . '-' . $counter;
            $counter++;
        }

        // Manage cover photo upload
        $photo_couverture = null;
        if (isset($_FILES['photo_couverture']) && $_FILES['photo_couverture']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFile('photo_couverture', 'events');
            if ($upload['success']) {
                $photo_couverture = $upload['path'];
            } else {
                $this->flash('error', $upload['message']);
                return $this->redirect('/admin/events/create');
            }
        }

        // Set colors based on theme if not elegant
        $colors = [
            'elegant' => ['primary' => '#D4A574', 'secondary' => '#8B6F47'],
            'classique' => ['primary' => '#2C3E50', 'secondary' => '#E74C3C'],
            'moderne' => ['primary' => '#3498DB', 'secondary' => '#2980B9'],
            'floral' => ['primary' => '#27AE60', 'secondary' => '#2ECC71'],
            'africain' => ['primary' => '#E67E22', 'secondary' => '#D35400'],
            'minimaliste' => ['primary' => '#95A5A6', 'secondary' => '#7F8C8D']
        ];
        
        $primary = $colors[$theme]['primary'] ?? '#D4A574';
        $secondary = $colors[$theme]['secondary'] ?? '#8B6F47';

        $eventId = $this->eventModel->create([
            'proprietaire_id' => $user->id,
            'nom' => $nom,
            'type' => $type,
            'description' => $this->input('description', ''),
            'date_debut' => $date_debut,
            'date_fin' => $this->input('date_fin') ?: null,
            'lieu' => $lieu,
            'theme' => $theme,
            'statut' => 'brouillon',
            'url_personnalisee' => $url,
            'photo_couverture' => $photo_couverture,
            'couleur_primaire' => $primary,
            'couleur_secondaire' => $secondary,
            'contact_urgence' => $this->input('contact_urgence', ''),
            'code_vestimentaire' => $this->input('code_vestimentaire', ''),
            'date_limite_rsvp' => $this->input('date_limite_rsvp') ?: null
        ]);

        if ($eventId) {
            $this->flash('success', 'Événement créé avec succès !');
            return $this->redirect('/admin/events');
        }

        $this->flash('error', 'Erreur lors de la création de l\'événement.');
        return $this->redirect('/admin/events/create');
    }

    public function edit($id) {
        $event = $this->eventModel->findById($id);
        $user = $this->currentUser();

        if (!$event || ($event->proprietaire_id != $user->id && $user->role !== 'super_admin')) {
            $this->flash('error', 'Événement introuvable ou accès refusé.');
            return $this->redirect('/admin/events');
        }

        $this->view('admin/events/edit', [
            'title' => 'Modifier - ' . $event->nom,
            'event' => $event,
            'activeEventId' => $event->id
        ]);
    }

    public function update($id) {
        $this->validateCsrf();
        $user = $this->currentUser();
        $event = $this->eventModel->findById($id);

        if (!$event || ($event->proprietaire_id != $user->id && $user->role !== 'super_admin')) {
            $this->flash('error', 'Accès refusé.');
            return $this->redirect('/admin/events');
        }

        $data = [
            'nom' => $this->input('nom'),
            'type' => $this->input('type', $event->type),
            'description' => $this->input('description', ''),
            'date_debut' => $this->input('date_debut'),
            'date_fin' => $this->input('date_fin') ?: null,
            'lieu' => $this->input('lieu'),
            'statut' => $this->input('statut', 'brouillon'),
            'theme' => $this->input('theme', $event->theme),
            'couleur_primaire' => $this->input('couleur_primaire', $event->couleur_primaire),
            'couleur_secondaire' => $this->input('couleur_secondaire', $event->couleur_secondaire ?? '#8B6F47'),
            'police_titre' => $this->input('police_titre', $event->police_titre ?? 'Playfair Display'),
            'police_texte' => $this->input('police_texte', $event->police_texte ?? 'Inter'),
            'contact_urgence' => $this->input('contact_urgence', ''),
            'code_vestimentaire' => $this->input('code_vestimentaire', ''),
            'date_limite_rsvp' => $this->input('date_limite_rsvp') ?: null,
            'is_programme_visible' => $this->input('is_programme_visible') ? 1 : 0,
            'is_infos_visible' => $this->input('is_infos_visible') ? 1 : 0,
            'is_galerie_visible' => $this->input('is_galerie_visible') ? 1 : 0,
            'is_rsvp_visible' => $this->input('is_rsvp_visible') ? 1 : 0,
            'url_personnalisee' => $this->input('url_personnalisee')
        ];

        // Vérifier l'URL personnalisée
        if ($data['url_personnalisee'] !== $event->url_personnalisee) {
            $data['url_personnalisee'] = Helpers::slugify($data['url_personnalisee']);
            if (!$this->eventModel->isUrlAvailable($data['url_personnalisee'], $id)) {
                $this->flash('error', 'L\'URL personnalisée est déjà prise.');
                return $this->redirect('/admin/events/' . $id . '/edit');
            }
        }

        // Upload nouvelle photo
        if (isset($_FILES['photo_couverture']) && $_FILES['photo_couverture']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->uploadFile('photo_couverture', 'events');
            if ($upload['success']) {
                $data['photo_couverture'] = $upload['path'];
            }
        }

        $this->eventModel->update($id, $data);
        $this->flash('success', 'Événement mis à jour avec succès.');
        return $this->redirect('/admin/events/' . $id . '/edit');
    }

    public function delete($id) {
        $this->validateCsrf();
        $user = $this->currentUser();
        $event = $this->eventModel->findById($id);

        if (!$event || ($event->proprietaire_id != $user->id && $user->role !== 'super_admin')) {
            $this->flash('error', 'Accès refusé.');
            return $this->redirect('/admin/events');
        }

        $this->eventModel->delete($id);
        $this->flash('success', 'Événement supprimé avec succès.');
        return $this->redirect('/admin/events');
    }
}
