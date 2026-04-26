<?php
require_once 'Client.php';
require_once 'Employe.php';
require_once 'Administrateur.php';

function afficherUtilisateur(Affichable $u): void {
    $u->afficher();
}

echo "<h2>CLIENT</h2>";
$client = new Client(1, "Amadou Diallo", "amadou@mail.com", "amadou", "1234", "premium");
$client->afficherInfos();
$client->seConnecter();
echo "Réduction : " . $client->calculerReduction(50000) . " FCFA<br>";

echo "<h2>EMPLOYÉ</h2>";
$employe = new Employe(2, "Fatou Sow", "fatou@mail.com", "fatou", "abcd", 300000);
$employe->afficherInfos();
$employe->seConnecter();
echo "Salaire annuel : " . $employe->calculerSalaireAnnuel() . " FCFA<br>";

echo "<h2>ADMINISTRATEUR</h2>";
$admin = new Administrateur(3, "Mamadou Ba", "admin@mail.com", "admin", "admin123");
$admin->afficherInfos();
$admin->seConnecter();
$admin->supprimerUtilisateur($client);

echo "<h2>POLYMORPHISME</h2>";
afficherUtilisateur($client);
echo "<hr>";
afficherUtilisateur($employe);
echo "<hr>";
afficherUtilisateur($admin);

echo "<h2>STATIQUE</h2>";
Utilisateur::afficherNombre();