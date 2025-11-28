<?php
// CONTROLLER DE LA PAGE D'ACCUEIL
session_start();

include './model/model_players.php';

$model = new ModelPlayer();
$message = "";

// Si le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {

    $pseudo   = "";
    $email    = "";
    $password = "";
    $score    = 0;

    // On vérifie que tous les champs existent ET ne sont pas vides
    if (
        isset($_POST["pseudo"], $_POST["email"], $_POST["password"], $_POST["score"])
        && $_POST["pseudo"]   !== ""
        && $_POST["email"]    !== ""
        && $_POST["password"] !== ""
        && $_POST["score"]    !== ""
    ) {
        $pseudo   = $_POST["pseudo"];
        $email    = $_POST["email"];
        $password = $_POST["password"];
        $score    = (int) $_POST["score"];

        // Vérification joueur existant par email
        $joueurExistant = $model->getPlayerByMail($email);

        // Vérification joueur existant par pseudo (avec paramètre nommé)
        $sql = "SELECT * FROM players WHERE pseudo = :pseudo";
        $requete = $model->getBdd()->prepare($sql);
        $requete->bindParam(':pseudo', $pseudo);
        $requete->execute();
        $joueurPseudo = $requete->fetch(PDO::FETCH_ASSOC);

        if (!empty($joueurExistant) || !empty($joueurPseudo)) {
            $message = "Ce joueur existe déjà en BDD.";
        } else {
            // On ajoute le joueur
            $message = $model->addPlayer($pseudo, $email, $password, $score);
        }
    } else {
        // Au moins un champ manquant ou vide
        $message = "Veuillez remplir tous les champs.";
    }
}

// On récupère la liste des joueurs pour la vue
$players = $model->getPlayers();

include './view/header.php';
include './view/view_home.php';
include './view/footer.php';
