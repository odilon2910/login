<?php
session_start();
include 'db.php';

$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];

$sql = "SELECT * FROM utilisateurs WHERE email='$email'";
$result = $conn->query($sql);

if($result->num_rows == 1){
    $user = $result->fetch_assoc();
    if(password_verify($mot_de_passe, $user['mot_de_passe'])){
        $_SESSION['email'] = $email;
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        header("Location: ../dashboard.php");
    } else {
        echo "<script>alert('Mot de passe incorrect !'); window.location='../index.html';</script>";
    }
} else {
    echo "<script>alert('Email non trouvé !'); window.location='../index.html';</script>";
}
?>
