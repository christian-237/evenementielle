<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller {
    public function index() {
        if (isset($_SESSION['user_id'])) {
            return $this->redirect('/admin');
        }

        $this->view('home/index', [
            'title' => 'Plateforme Événementielle - Organisez des souvenirs inoubliables'
        ]);
    }
}
