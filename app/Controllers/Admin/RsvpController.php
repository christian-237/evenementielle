<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\EventModel;

class RsvpController extends Controller {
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

    public function index($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $settings = $this->eventModel->getSettings($eventId);

        $this->view('admin/rsvp/config', [
            'title' => 'Formulaire RSVP',
            'event' => $event,
            'activeEventId' => $event->id,
            'settings' => $settings
        ]);
    }

    public function update($eventId) {
        $this->validateCsrf();
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        // Mettre à jour la date limite et le message par défaut
        $data = [
            'date_limite_rsvp' => $this->input('date_limite_rsvp') ?: null,
        ];
        $this->eventModel->update($eventId, $data);

        // Paramètres avancés stockés en JSON
        $this->eventModel->saveSettings($eventId, [
            'allow_rsvp_edit' => $this->input('allow_rsvp_edit') ? 1 : 0,
            'rsvp_message' => $this->input('rsvp_message', ''),
            'rsvp_closed_message' => $this->input('rsvp_closed_message', ''),
            'ask_menu' => $this->input('ask_menu') ? 1 : 0,
            'ask_allergie' => $this->input('ask_allergie') ? 1 : 0,
            'ask_hebergement' => $this->input('ask_hebergement') ? 1 : 0,
            'ask_transport' => $this->input('ask_transport') ? 1 : 0,
            'menus' => array_values(array_filter(array_map('trim', explode("\n", $this->input('menus', '') ?? ''))))
        ]);

        $this->flash('success', 'Configuration RSVP sauvegardée.');
        return $this->redirect('/admin/events/' . $eventId . '/rsvp');
    }
}
