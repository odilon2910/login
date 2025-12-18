<?php
session_start();
include 'db.php';

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$niveau = $_POST['niveau'];
$email = $_POST['email'];
$genre = $_POST['genre'];
$age = $_POST['age'];
$mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

// Vérifier si email existe
$sql_check = "SELECT id FROM utilisateurs WHERE email='$email'";
$result = $conn->query($sql_check);
if($result->num_rows > 0){
    echo "<script>alert('Email déjà utilisé !'); window.location='../signup.html';</script>";
    exit;
}

// Insérer utilisateur
$sql_insert = "INSERT INTO utilisateurs (nom, prenom, niveau, email, genre, age, mot_de_passe)
               VALUES ('$nom','$prenom','$niveau','$email','$genre','$age','$mot_de_passe')";
if($conn->query($sql_insert) === TRUE){
    $_SESSION['email'] = $email;
    $_SESSION['nom'] = $nom;
    $_SESSION['prenom'] = $prenom;
    header("Location: ../dashboard.php");
} else {
    echo "Erreur: " . $conn->error;
}
?>
