[18:41, 25/04/2026] Khady Mbengue: <?php
require_once 'Utilisateur.php';

class Client extends Utilisateur {
    const TAUX_SIMPLE  = 0.05;
    const TAUX_PREMIUM = 0.15;
    private string $typeClient;

    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse,
                                string $typeClient = "simple") {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->typeClient = $typeClient;
    }

    public function calculerReduction(float $montant): float {
        $taux = ($this->typeClient === "premium")
            ? self::TAUX_PREMIUM : self::TAUX_SIMPLE;
        return $montant * $taux;
    }

    public function afficherInfos(): void {
        parent::afficherInfos(…
[18:43, 25/04/2026] Khady Mbengue: <?php
require_once 'Utilisateur.php';

class Employe extends Utilisateur {
    private float $salaire;

    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse, float $salaire) {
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