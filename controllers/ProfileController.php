<?php
require_once __DIR__ . '/../models/User.php';

class ProfileController {
    public function index() {
        $user = User::get();
        $viewFile = __DIR__ . '/../views/profile.php';
        include __DIR__ . '/../views/layout.php';
    }

    public function update() {
        // Sécurisation minimale des entrées
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($full_name === '' || $email === '') {
            // Recharger avec un message d’erreur
            $user = ['full_name' => $full_name, 'email' => $email];
            $error = "Nom complet et email sont requis.";
            $viewFile = __DIR__ . '/../views/profile.php';
            include __DIR__ . '/../views/layout.php';
            return;
        }

        User::update($full_name, $email);
        // Redirection après succès pour éviter le repost
        header("Location: index.php?view=profile&saved=1");
        exit;
    }
}


