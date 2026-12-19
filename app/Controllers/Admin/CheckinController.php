<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\GuestModel;

class CheckinController extends Controller {
    private $eventModel;
    private $guestModel;

    public function __construct() {
        $this->eventModel = new EventModel();
        $this->guestModel = new GuestModel();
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
     * Page du check-in jour J
     */
    public function index($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $guests = $this->guestModel->findByEvent($eventId);

        // Statistiques check-in
        $stats = [
            'total' => count($guests),
            'confirmes' => 0,
            'presents' => 0,
            'absents' => 0
        ];

        foreach ($guests as $g) {
            if ($g->is_present) $stats['presents']++;
            if ($g->statut_rsvp === 'confirme') $stats['confirmes']++;
        }
        $stats['absents'] = $stats['confirmes'] - $stats['presents'];
        if ($stats['absents'] < 0) $stats['absents'] = 0;

        $this->view('admin/checkin/index', [
            'title' => 'Check-in - ' . $event->nom,
            'event' => $event,
            'activeEventId' => $event->id,
            'guests' => $guests,
            'stats' => $stats
        ]);
    }

    /**
     * Toggle check-in (AJAX)
     */
    public function toggle($guestId) {
        $this->validateCsrf();

        $guest = $this->guestModel->findById($guestId);
        if (!$guest) {
            return $this->json(['success' => false, 'message' => 'Invité introuvable.'], 404);
        }

        $event = $this->checkAccess($guest->event_id);
        if (!$event) {
            return $this->json(['success' => false, 'message' => 'Accès refusé.'], 403);
        }

        $newStatus = $guest->is_present ? 0 : 1;
        $this->guestModel->update($guestId, ['is_present' => $newStatus]);

        // Recalculer stats
        $guests = $this->guestModel->findByEvent($event->id);
        $presents = 0;
        $confirmes = 0;
        foreach ($guests as $g) {
            if ($g->id == $guestId) {
                // Use updated value
                if ($newStatus) $presents++;
            } else {
                if ($g->is_present) $presents++;
            }
            if ($g->statut_rsvp === 'confirme') $confirmes++;
        }

        return $this->json([
            'success' => true,
            'is_present' => $newStatus,
            'guest_name' => $guest->prenom . ' ' . $guest->nom,
            'stats' => [
                'presents' => $presents,
                'confirmes' => $confirmes,
                'total' => count($guests)
            ]
        ]);
    }

    /**
     * Recherche invité par code (AJAX)
     */
    public function search($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) {
            return $this->json(['success' => false, 'message' => 'Accès refusé.'], 403);
        }

        $query = $this->query('q', '');
        if (strlen($query) < 2) {
            return $this->json(['success' => true, 'guests' => []]);
        }

        $guests = $this->guestModel->findByEvent($eventId, ['search' => $query]);

        $results = [];
        foreach ($guests as $g) {
            $results[] = [
                'id' => $g->id,
                'nom' => $g->nom,
                'prenom' => $g->prenom,
                'code_invitation' => $g->code_invitation,
                'statut_rsvp' => $g->statut_rsvp,
                'is_present' => (bool)$g->is_present,
                'nombre_places' => $g->nombre_places,
                'categorie' => $g->categorie
            ];
        }

        return $this->json(['success' => true, 'guests' => $results]);
    }
}
