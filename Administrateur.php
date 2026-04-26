<?php
require_once 'utilisateurs.php';

class Administrateur extends Utilisateur {
    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
    }

    public function supprimerUtilisateur(Utilisateur $u): void {
        echo "Utilisateur [{$u->getNom()}] supprimé par l'admin.<br>";
    }

    public function afficherRole(): void {
        echo "Rôle : Administrateur<br>";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
    }
}