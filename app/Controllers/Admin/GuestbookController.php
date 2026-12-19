<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\GuestbookModel;

class GuestbookController extends Controller {
    private $eventModel;
    private $guestbookModel;

    public function __construct() {
        $this->eventModel = new EventModel();
        $this->guestbookModel = new GuestbookModel();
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
     * Modération du livre d'or
     */
    public function index($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $messages = $this->guestbookModel->findByEvent($eventId, false);

        $this->view('admin/guestbook/index', [
            'title' => 'Livre d\'or - ' . $event->nom,
            'event' => $event,
            'activeEventId' => $event->id,
            'messages' => $messages
        ]);
    }

    /**
     * Publier / masquer un message
     */
    public function toggle($id) {
        $this->validateCsrf();

        $entry = $this->guestbookModel->findById($id);
        if (!$entry) {
            $this->flash('error', 'Message introuvable.');
            return $this->redirect('/admin/events');
        }
        if (!$this->checkAccess($entry->event_id)) return;

        $this->guestbookModel->toggleVisibility($id);
        $this->flash('success', 'Visibilité du message mise à jour.');
        return $this->redirectBack('/admin/events/' . $entry->event_id . '/guestbook');
    }

    /**
     * Supprimer un message
     */
    public function delete($id) {
        $this->validateCsrf();

        $entry = $this->guestbookModel->findById($id);
        if (!$entry) {
            $this->flash('error', 'Message introuvable.');
            return $this->redirect('/admin/events');
        }
        if (!$this->checkAccess($entry->event_id)) return;

        $this->guestbookModel->delete($id);
        $this->flash('success', 'Message supprimé du livre d\'or.');
        return $this->redirectBack('/admin/events/' . $entry->event_id . '/guestbook');
    }
}
