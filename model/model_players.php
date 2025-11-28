<?php
//MODEL POUR LA CLASS MODELPLAYER

class ModelPlayer
{
    
    private $id;
    private $pseudo;
    private $email;
    private $score;
    private $password;
    private $bdd; // objet PDO

    public function __construct()
    {
        $host = 'localhost';
        $dbname = 'supergame';
        $user = 'root';
        $pass = 'root';

        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $this->bdd = new PDO($dsn, $user, $pass);
        $this->bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // Getter
    public function getId()       { return $this->id; }
    public function getPseudo()   { return $this->pseudo; }
    public function getEmail()    { return $this->email; }
    public function getScore()    { return $this->score; }
    public function getPassword() { return $this->password; }

    public function setId($id)               { $this->id = $id; }
    public function setPseudo($pseudo)       { $this->pseudo = $pseudo; }
    public function setEmail($email)         { $this->email = $email; }
    public function setScore($score)         { $this->score = (int)$score; }
    public function setPassword($password)   { $this->password = $password; }

    // addPlayer()
    public function addPlayer($pseudo, $email, $password, $score)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO players (pseudo, email, psswrd, score)
                VALUES (:pseudo, :email, :password, :score)";
        $requete = $this->bdd->prepare($sql);

        $requete->bindParam(':pseudo', $pseudo);
        $requete->bindParam(':email', $email);
        $requete->bindParam(':password', $hash);
        $requete->bindParam(':score', $score, PDO::PARAM_INT);

        $ok = $requete->execute();
        
        if ($ok){
            return " $pseudo à été enregistré en BDD";
        } else {
            return "Erreur lors de l'inscription";
        }
    
    }

    // getPlayers(): array
    public function getPlayers()
    {
        $sql = "SELECT pseudo, email, score FROM players ORDER BY score DESC";
        $requete = $this->bdd->query($sql);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    // getPlayerByMail(): array
    public function getPlayerByMail($email)
    {
        $sql = "SELECT * FROM players WHERE email = :email";
        $requete = $this->bdd->prepare($sql);
        $requete->bindParam(':email', $email);
        $requete->execute();

        $player = $requete->fetch(PDO::FETCH_ASSOC);
        return $player ? $player : [];
    }

    public function getBdd() {
        return $this->bdd;
    }
}

?>