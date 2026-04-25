<?php
require_once 'Personne.php';
require_once 'Authentifiable.php';
require_once 'Affichable.php';

abstract class Utilisateur extends Personne implements Authentifiable, Affichable {
    protected string $login;
    protected string $motDePasse;
    private static int $nombreUtilisateurs = 0;

    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse) {
        parent::__construct($id, $nom, $email);
        $this->login      = $login;
        $this->motDePasse = $motDePasse;
        self::$nombreUtilisateurs++;
    }

    public function seConnecter(): void {
        echo "Connexion de [{$this->login}] réussie.<br>";
    }

    public static function afficherNombre(): void {
        echo "Nombre total d'utilisateurs : " . self::$nombreUtilisateurs . "<br>";
    }

    abstract public function afficherRole(): void;
}