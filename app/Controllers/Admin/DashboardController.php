<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\EventModel;

class DashboardController extends Controller {
    private $eventModel;

    public function __construct() {
        $this->eventModel = new EventModel();
    }

    public function index() {
        $user = $this->currentUser();

        // Si super admin, on montre tous les événements, sinon ceux de l'utilisateur
        if ($user->role === 'super_admin') {
            $events = $this->eventModel->findAll('created_at DESC LIMIT 10');
        } else {
            $events = $this->eventModel->findByUser($user->id);
        }

        // Statistiques par événement + totaux globaux
        $eventStats = [];
        $stats = [
            'total_events' => count($events),
            'total_invites' => 0,
            'total_confirmes' => 0,
            'total_presents' => 0,
            'total_visites' => 0,
        ];

        foreach ($events as $event) {
            $s = $this->eventModel->getStats($event->id);
            $eventStats[$event->id] = $s;

            $stats['total_invites'] += (int)$s['total_invites'];
            $stats['total_confirmes'] += (int)$s['confirmes'];
            $stats['total_presents'] += (int)$s['presents'];
            $stats['total_visites'] += (int)$event->nombre_visites;
        }

        $this->view('admin/dashboard', [
            'title' => 'Tableau de bord - Admin',
            'events' => $events,
            'eventStats' => $eventStats,
            'stats' => $stats,
            'user' => $user
        ]);
    }
}
