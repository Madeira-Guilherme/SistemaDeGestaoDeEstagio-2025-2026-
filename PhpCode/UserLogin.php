<?php
session_start();

include('LigarBd.php');

$email = $_POST["Gmail"];
$palavra_passe = $_POST["Pass"];

$existe = "SELECT * FROM utilizadores WHERE email='$email' and password='$palavra_passe'";
$lista = mysqli_query($ligarBD, $existe);
$NumReg = mysqli_num_rows($lista);
    if ($NumReg == 0) {
        echo"<script>alert('Email, Ou Password esta errado, porfavor tente novamente');
                window.location.href = '../Index.html';</script>";
    } 
    if ($NumReg == 1) {
        $UserName = mysqli_query($ligarBD, "SELECT username FROM utilizadores WHERE email='$email'");
        $username2 = mysqli_fetch_assoc($UserName); 
        $_SESSION['username'] = $username2['username'];
        echo "<script>
            alert('Logado com sucesso!');
            window.location.href = '../Home.php';
        </script>";
    exit;} 
    else {
        echo "<script>
            alert('Wtf?');
            window.location.href = '../Registo.html';
        </script>";
    exit;}
?>