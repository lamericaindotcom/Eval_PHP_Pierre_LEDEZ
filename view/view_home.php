<?php
// view_home.php
?>

<main class="container">
    <h1>Acceuil </h1>

    <!-- 1) Formulaire d'inscription d'un joueur -->
    <section>
        <h2>Inscrire un nouveau joueur</h2>

        <form method="post" action="index.php">
            <div>
                <input type="text" name="pseudo" id="pseudo" required placeholder="Pseudo" size="30">
                        
                <input type="email" name="email" id="email" required placeholder="Email" size="30">
            
                <input type="password" name="password" id="password" required placeholder="Votre Mot de Passe" size="30">
            
                <input type="text" name="score" required placeholder="Votre Score" size ="30">
            
                <button type="submit" name="register">Envoyer</button>
            </div>
        </form>
    </section>

    <!-- 2) Liste des joueurs avec pseudo  -->
    <section>
       <?php if (!empty($message)) : ?>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php if (!empty($players)) : ?>
    <?php foreach ($players as $player) : ?>
        <p><strong><?= htmlspecialchars($player["pseudo"], ENT_QUOTES, 'UTF-8'); ?></strong></p>
        <p><?= htmlspecialchars($player["email"], ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Score : <?= (int) $player["score"]; ?></p>
        <hr>
    <?php endforeach; ?>
<?php else : ?>
    <p>Aucun joueur enregistré pour le moment.</p>
<?php endif; ?>
    </section>
</main>
