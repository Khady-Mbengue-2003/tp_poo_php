<?php
require_once 'utilisateurs.php';

class Employe extends Utilisateur {
    private float $salaire;

    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse, 
                                float $salaire) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->salaire = $salaire;
    }

    public function calculerSalaireAnnuel(): float {
        return $this->salaire * 12;
    }

    public function afficherRole(): void {
        echo "Rôle : Employé<br>";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
        echo "Salaire mensuel : {$this->salaire} FCFA<br>";
    }
}