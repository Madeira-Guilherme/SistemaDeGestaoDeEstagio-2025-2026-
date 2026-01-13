<?php
include("../../PhpCode/LigarBd.php");

$email = $_POST["Email"];
$nome = $_POST["Name"];
$morada = $_POST["Morada"];
$telemovel = $_POST["Telemovel"];
$telefone = $_POST["Telefone"];


// Verificar se já existe um utilizador registado com o mesmo nome
$existe = "SELECT * FROM representantes_estagiarios WHERE email_representante='$email'";
$lista = mysqli_query($ligarBD, $existe);
$NumReg = mysqli_num_rows($lista);
    if ($NumReg == 0) {
            $sql = "INSERT INTO representantes_estagiarios (nome_representante, morada_representante, telefone_representante, telemovel_representante, email_representante)
                    VALUES ('$nome', '$morada', '$telefone', '$telemovel', '$email')";
            $resultado = mysqli_query($ligarBD, $sql);
            echo $resultado;
        } 
        else {
            echo "<script>alert('Já existe um representante registrado com esse email')</script>";
        }

        if ($resultado == 1) {
            echo "<script>
                alert('Registado com sucesso!');
                window.location.href = 'Representante.html';
            </script>";
        exit;
        } 
        else {
            echo "<script>
                alert('Já existe um utilizador registado neste email!');
                window.location.href = 'Representante.html';
            </script>";
        exit;
        }

?>