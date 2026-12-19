<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\GuestModel;
use App\Models\GuestbookModel;

class GuestbookController extends Controller {
    private $eventModel;
    private $guestModel;
    private $guestbookModel;

    public function __construct() {
        $this->eventModel = new EventModel();
        $this->guestModel = new GuestModel();
        $this->guestbookModel = new GuestbookModel();
    }

    /**
     * Afficher le livre d'or public d'un événement
     */
    public function publicIndex($url) {
        $event = $this->eventModel->findByUrl($url);

        if (!$event || ($event->statut !== 'publie' && !isset($_SESSION['user_id']))) {
            header("HTTP/1.0 404 Not Found");
            $this->view('public/error', [
                'title' => 'Livre d\'or indisponible',
                'message' => 'Cet événement n\'est pas disponible ou n\'a pas encore été publié.'
            ]);
            return;
        }

        $messages = $this->guestbookModel->findByEvent($event->id, true);

        $this->view('public/event/guestbook', [
            'title' => 'Livre d\'or - ' . $event->nom,
            'event' => $event,
            'messages' => $messages
        ]);
    }

    /**
     * Enregistrer un message dans le livre d'or
     */
    public function publicStore($url) {
        $this->validateCsrf();

        $event = $this->eventModel->findByUrl($url);
        if (!$event || ($event->statut !== 'publie' && !isset($_SESSION['user_id']))) {
            $this->flash('error', 'Événement indisponible.');
            return $this->redirect('/');
        }

        $message = trim($_POST['message'] ?? '');
        $author = trim($_POST['auteur_nom'] ?? '');
        $guestId = null;

        // Si un code invitation est fourni, on rattache le message à l'invité
        $code = strtoupper(trim($_POST['guest_code'] ?? ''));
        if ($code !== '') {
            $guest = $this->guestModel->findByCode($code);
            if ($guest && (int)$guest->event_id === (int)$event->id) {
                $guestId = $guest->id;
                $author = trim($guest->prenom . ' ' . $guest->nom);
            }
        }

        if ($message === '') {
            $this->flash('error', 'Votre message ne peut pas être vide.');
            return $this->redirect('/e/' . $event->url_personnalisee . '/livre-or');
        }

        if (mb_strlen($message) > 2000) {
            $message = mb_substr($message, 0, 2000);
        }

        $this->guestbookModel->create([
            'event_id' => $event->id,
            'guest_id' => $guestId,
            'auteur_nom' => $author !== '' ? mb_substr($author, 0, 100) : 'Anonyme',
            'message' => $message,
            'is_public' => 1
        ]);

        $this->flash('success', 'Merci ! Votre message a été ajouté au livre d\'or.');
        return $this->redirect('/e/' . $event->url_personnalisee . '/livre-or');
    }
}
