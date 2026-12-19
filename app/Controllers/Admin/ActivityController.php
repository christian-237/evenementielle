<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\EventModel;

class ActivityController extends Controller {
    private $eventModel;

    public function __construct() {
        $this->eventModel = new EventModel();
    }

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
     * Liste des activités du programme
     */
    public function index($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $activities = $this->eventModel->getJsonData($eventId, 'activities_json');

        // Trier par date_heure
        usort($activities, function($a, $b) {
            return strcmp($a['date_heure'] ?? '', $b['date_heure'] ?? '');
        });

        $this->view('admin/activities/index', [
            'title' => 'Programme - ' . $event->nom,
            'event' => $event,
            'activeEventId' => $event->id,
            'activities' => $activities
        ]);
    }

    /**
     * Ajouter une activité
     */
    public function store() {
        $this->validateCsrf();

        $eventId = $this->input('event_id');
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $titre = $this->input('titre');
        $date_heure = $this->input('date_heure');

        if (empty($titre) || empty($date_heure)) {
            $this->flash('error', 'Le titre et l\'horaire sont obligatoires.');
            return $this->redirect('/admin/events/' . $eventId . '/activities');
        }

        $activities = $this->eventModel->getJsonData($eventId, 'activities_json');

        $activities[] = [
            'id' => uniqid('act_'),
            'titre' => $titre,
            'date_heure' => $date_heure,
            'lieu' => $this->input('lieu', ''),
            'description' => $this->input('description', ''),
            'image' => ''
        ];

        $this->eventModel->saveJsonData($eventId, 'activities_json', $activities);

        $this->flash('success', 'Activité ajoutée au programme.');
        return $this->redirect('/admin/events/' . $eventId . '/activities');
    }

    /**
     * Mettre à jour une activité (id = activityId encodé)
     */
    public function update($activityId) {
        $this->validateCsrf();

        $eventId = $this->input('event_id');
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $activities = $this->eventModel->getJsonData($eventId, 'activities_json');

        foreach ($activities as &$act) {
            if (($act['id'] ?? '') === $activityId) {
                $act['titre'] = $this->input('titre', $act['titre']);
                $act['date_heure'] = $this->input('date_heure', $act['date_heure']);
                $act['lieu'] = $this->input('lieu', $act['lieu'] ?? '');
                $act['description'] = $this->input('description', $act['description'] ?? '');
                break;
            }
        }
        unset($act);

        $this->eventModel->saveJsonData($eventId, 'activities_json', $activities);

        $this->flash('success', 'Activité mise à jour.');
        return $this->redirect('/admin/events/' . $eventId . '/activities');
    }

    /**
     * Supprimer une activité
     */
    public function delete($activityId) {
        $this->validateCsrf();

        $eventId = $this->input('event_id');
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $activities = $this->eventModel->getJsonData($eventId, 'activities_json');

        $activities = array_values(array_filter($activities, function($act) use ($activityId) {
            return ($act['id'] ?? '') !== $activityId;
        }));

        $this->eventModel->saveJsonData($eventId, 'activities_json', $activities);

        $this->flash('success', 'Activité supprimée du programme.');
        return $this->redirect('/admin/events/' . $eventId . '/activities');
    }
}
