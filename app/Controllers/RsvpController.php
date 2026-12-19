<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\GuestModel;

class RsvpController extends Controller {
    private $eventModel;
    private $guestModel;

    public function __construct() {
        $this->eventModel = new EventModel();
        $this->guestModel = new GuestModel();
    }

    /**
     * Traitement du code secret soumis depuis /rsvp/submit
     */
    public function submit() {
        $code = $this->input('code');

        if (empty($code)) {
            $this->flash('error', 'Veuillez saisir votre code d\'invitation.');
            return $this->redirectBack('/');
        }

        // Nettoyer le code
        $code = strtoupper(trim($code));
        return $this->redirect('/invitation/' . $code);
    }

    /**
     * Page d'invitation personnelle et formulaire RSVP
     */
    public function invitation($code) {
        $guest = $this->guestModel->findByCode(strtoupper(trim($code)));

        if (!$guest) {
            $this->view('public/error', [
                'title' => 'Invitation introuvable',
                'message' => 'Ce code d\'invitation n\'existe pas ou n\'est plus valide.'
            ]);
            return;
        }

        $event = $this->eventModel->findById($guest->event_id);

        if (!$event || ($event->statut !== 'publie' && !isset($_SESSION['user_id']))) {
            $this->view('public/error', [
                'title' => 'Événement introuvable',
                'message' => 'L\'événement lié à cette invitation n\'est plus disponible.'
            ]);
            return;
        }

        $existingRsvpData = $guest->rsvp_data_json ? json_decode($guest->rsvp_data_json, true) : [];
        if (!is_array($existingRsvpData)) $existingRsvpData = [];

        $settings = $this->eventModel->getSettings($event->id);
        $rsvpClosed = $event->date_limite_rsvp && strtotime($event->date_limite_rsvp . ' 23:59:59') < time();

        $this->view('public/rsvp/form', [
            'title' => 'Votre réponse - ' . htmlspecialchars($event->nom),
            'event' => $event,
            'guest' => $guest,
            'existingRsvpData' => $existingRsvpData,
            'settings' => $settings,
            'rsvpClosed' => $rsvpClosed
        ]);
    }

    /**
     * Enregistrement des réponses (appel AJAX)
     */
    public function processForm() {
        $this->validateCsrf();

        $guestId = (int)$this->input('guest_id');
        $code = $this->input('code');

        $guest = $this->guestModel->findByCode(strtoupper(trim($code)));
        if (!$guest || (int)$guest->id !== $guestId) {
            return $this->json(['success' => false, 'message' => 'Invité non autorisé.'], 403);
        }

        $event = $this->eventModel->findById($guest->event_id);
        if (!$event || ($event->statut !== 'publie' && !isset($_SESSION['user_id']))) {
            return $this->json(['success' => false, 'message' => 'Événement indisponible.'], 404);
        }

        // Vérifier la date limite de réponse
        if ($event->date_limite_rsvp && strtotime($event->date_limite_rsvp . ' 23:59:59') < time() && !isset($_SESSION['user_id'])) {
            return $this->json(['success' => false, 'message' => 'Les réponses sont closes pour cet événement.'], 403);
        }

        // Vérifier si la modification est autorisée
        $settings = $this->eventModel->getSettings($event->id);
        $allowEdit = array_key_exists('allow_rsvp_edit', $settings) ? (bool)$settings['allow_rsvp_edit'] : true;
        if (!$allowEdit && !in_array($guest->statut_rsvp, ['en_attente', ''], true) && !isset($_SESSION['user_id'])) {
            return $this->json(['success' => false, 'message' => 'La modification des réponses est désactivée.'], 403);
        }

        $statut_rsvp = $this->input('statut_rsvp');
        if (!in_array($statut_rsvp, ['confirme', 'refuse', 'peut_etre'], true)) {
            return $this->json(['success' => false, 'message' => 'Veuillez choisir une réponse valide.'], 422);
        }

        $personnesConfirmes = 0;
        if ($statut_rsvp === 'confirme') {
            $personnesConfirmes = (int)$this->input('personnes_presentes', 1);
            if ($personnesConfirmes < 1) $personnesConfirmes = 1;
            if ($personnesConfirmes > (int)$guest->nombre_places) {
                $personnesConfirmes = (int)$guest->nombre_places;
            }
        }

        $rsvpData = [
            'reponse' => $statut_rsvp,
            'nombre_personnes' => $personnesConfirmes,
            'menu' => $this->input('menu', ''),
            'allergie' => $this->input('allergie', ''),
            'besoin_hebergement' => $this->input('hebergement') ? 1 : 0,
            'besoin_transport' => $this->input('transport') ? 1 : 0,
            'message' => $this->input('message', ''),
            'repondu_at' => date('Y-m-d H:i:s')
        ];

        $this->guestModel->update($guestId, [
            'statut_rsvp' => $statut_rsvp,
            'rsvp_data_json' => json_encode($rsvpData, JSON_UNESCAPED_UNICODE)
        ]);

        $messages = [
            'confirme' => 'Merci, votre réponse a bien été enregistrée ! Nous sommes impatients de vous y voir.',
            'refuse' => 'Merci de nous avoir prévenus. Vous nous manquerez !',
            'peut_etre' => 'Merci, votre réponse a bien été enregistrée. Tenez-nous informés dès que possible.'
        ];

        return $this->json([
            'success' => true,
            'message' => $messages[$statut_rsvp],
            'statut' => $statut_rsvp,
            'nombre_personnes' => $personnesConfirmes
        ]);
    }
}
