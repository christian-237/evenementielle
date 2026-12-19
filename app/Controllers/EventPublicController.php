<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\MediaModel;
use App\Models\GuestbookModel;

class EventPublicController extends Controller {
    private $eventModel;
    private $mediaModel;
    private $guestbookModel;

    public function __construct() {
        $this->eventModel = new EventModel();
        $this->mediaModel = new MediaModel();
        $this->guestbookModel = new GuestbookModel();
    }

    /**
     * Récupère un événement public ou affiche une erreur 404
     */
    private function findPublicEvent($url) {
        $event = $this->eventModel->findByUrl($url);

        if (!$event || ($event->statut !== 'publie' && !isset($_SESSION['user_id']))) {
            header("HTTP/1.0 404 Not Found");
            $this->view('public/error', [
                'title' => 'Événement indisponible',
                'message' => 'Cet événement n\'existe pas ou n\'a pas encore été publié.'
            ]);
            return null;
        }

        return $event;
    }

    /**
     * Page d'accueil publique de l'événement (Landing page)
     */
    public function index($url) {
        $event = $this->findPublicEvent($url);
        if (!$event) return;

        // Incrémenter les visites (si ce n'est pas l'admin)
        if (!isset($_SESSION['user_id'])) {
            $this->eventModel->incrementVisites($event->id);
        }

        $media = $this->eventModel->isSectionVisible($event, 'galerie')
            ? $this->mediaModel->findByEvent($event->id)
            : [];
        $activities = $this->eventModel->isSectionVisible($event, 'programme')
            ? $this->eventModel->getJsonData($event->id, 'activities_json')
            : [];
        $messages = $this->guestbookModel->findByEvent($event->id, true);
        $messages = array_slice($messages, 0, 3);

        $this->view('public/event/index', [
            'event' => $event,
            'title' => htmlspecialchars($event->nom),
            'media' => $media,
            'activities' => $activities,
            'messages' => $messages
        ]);
    }

    /**
     * Page des informations pratiques (Carte)
     */
    public function infos($url) {
        $event = $this->findPublicEvent($url);
        if (!$event) return;

        if (!$this->eventModel->isSectionVisible($event, 'infos')) {
            return $this->redirect('/e/' . $event->url_personnalisee);
        }

        $this->view('public/event/infos', [
            'event' => $event,
            'title' => 'Infos Pratiques - ' . htmlspecialchars($event->nom)
        ]);
    }

    /**
     * Page dédiée au programme
     */
    public function programme($url) {
        $event = $this->findPublicEvent($url);
        if (!$event) return;

        if (!$this->eventModel->isSectionVisible($event, 'programme')) {
            return $this->redirect('/e/' . $event->url_personnalisee);
        }

        $activities = $this->eventModel->getJsonData($event->id, 'activities_json');
        usort($activities, function($a, $b) {
            return strcmp($a['date_heure'] ?? '', $b['date_heure'] ?? '');
        });

        $this->view('public/event/programme', [
            'event' => $event,
            'title' => 'Programme - ' . htmlspecialchars($event->nom),
            'activities' => $activities
        ]);
    }

    /**
     * Page dédiée à la galerie
     */
    public function gallery($url) {
        $event = $this->findPublicEvent($url);
        if (!$event) return;

        if (!$this->eventModel->isSectionVisible($event, 'galerie')) {
            return $this->redirect('/e/' . $event->url_personnalisee);
        }

        $album = $this->query('album', '');
        $media = $this->mediaModel->findByEvent($event->id, $album ?: null);
        $albumsRaw = $this->mediaModel->getAlbums($event->id);
        $albums = array_filter(array_column($albumsRaw, 'album_nom'));

        $this->view('public/event/gallery', [
            'event' => $event,
            'title' => 'Galerie - ' . htmlspecialchars($event->nom),
            'media' => $media,
            'albums' => $albums,
            'currentAlbum' => $album
        ]);
    }
}
