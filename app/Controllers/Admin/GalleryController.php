<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\MediaModel;

class GalleryController extends Controller {
    private $eventModel;
    private $mediaModel;

    public function __construct() {
        $this->eventModel = new EventModel();
        $this->mediaModel = new MediaModel();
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
     * Page de la galerie
     */
    public function index($eventId) {
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $albumFilter = $this->query('album', '');
        $media = $this->mediaModel->findByEvent($eventId, $albumFilter ?: null);
        $albumsRaw = $this->mediaModel->getAlbums($eventId);
        $albums = array_filter(array_column($albumsRaw, 'album_nom'));

        $this->view('admin/gallery/index', [
            'title' => 'Galerie Photos - ' . $event->nom,
            'event' => $event,
            'activeEventId' => $event->id,
            'media' => $media,
            'albums' => $albums,
            'currentAlbum' => $albumFilter
        ]);
    }

    /**
     * Uploader de nouvelles photos
     */
    public function store() {
        $this->validateCsrf();

        $eventId = $this->input('event_id');
        $event = $this->checkAccess($eventId);
        if (!$event) return;

        $album = $this->input('album_nom', 'Défaut');
        if (empty(trim($album))) $album = 'Défaut';

        $user = $this->currentUser();
        $uploadedCount = 0;

        if (isset($_FILES['photos'])) {
            $files = $_FILES['photos'];
            $count = count($files['name']);

            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    // Restructurer le $_FILES pour utiliser uploadFile
                    $_FILES['single_photo'] = [
                        'name' => $files['name'][$i],
                        'type' => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error' => $files['error'][$i],
                        'size' => $files['size'][$i]
                    ];

                    $upload = $this->uploadFile('single_photo', 'gallery');

                    if ($upload['success']) {
                        $this->mediaModel->create([
                            'event_id' => $eventId,
                            'fichier' => $upload['path'],
                            'type' => 'photo',
                            'album_nom' => trim($album),
                            'statut' => 'approuve',
                            'uploaded_by' => $user->id,
                            'ordre' => 0
                        ]);
                        $uploadedCount++;
                    }
                }
            }
        }

        if ($uploadedCount > 0) {
            $this->flash('success', $uploadedCount . ' photo(s) ajoutée(s) avec succès.');
        } else {
            $this->flash('error', 'Aucune photo n\'a été uploadée (Fichiers trop lourds ou mauvais format).');
        }

        return $this->redirect('/admin/events/' . $eventId . '/gallery' . ($album !== 'Défaut' ? '?album=' . urlencode($album) : ''));
    }

    /**
     * Mettre à jour une photo (légende, album)
     */
    public function update($mediaId) {
        $this->validateCsrf();

        $mediaItem = $this->mediaModel->findById($mediaId);
        if (!$mediaItem) {
            $this->flash('error', 'Media introuvable.');
            return $this->redirect('/admin/events');
        }

        $eventId = $mediaItem->event_id;
        if (!$this->checkAccess($eventId)) return;

        $data = [
            'legende' => $this->input('legende', ''),
            'album_nom' => $this->input('album_nom', 'Défaut')
        ];

        $this->mediaModel->update($mediaId, $data);
        $this->flash('success', 'Image mise à jour.');

        return $this->redirect('/admin/events/' . $eventId . '/gallery');
    }

    /**
     * Supprimer une photo
     */
    public function delete($mediaId) {
        $this->validateCsrf();

        $mediaItem = $this->mediaModel->findById($mediaId);
        if (!$mediaItem) {
            $this->flash('error', 'Media introuvable.');
            return $this->redirect('/admin/events');
        }

        $eventId = $mediaItem->event_id;
        if (!$this->checkAccess($eventId)) return;

        $publicRoot = defined('PUBLIC_PATH') ? PUBLIC_PATH : __DIR__ . '/../../../public';
        $filepath = $publicRoot . '/' . $mediaItem->fichier;
        if (file_exists($filepath)) {
            unlink($filepath);
        }

        $this->mediaModel->delete($mediaId);
        $this->flash('success', 'Image supprimée avec succès.');

        return $this->redirect('/admin/events/' . $eventId . '/gallery');
    }
}
