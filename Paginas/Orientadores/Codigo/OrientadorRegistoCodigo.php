<?php
include("../../../PhpCode/LigarBd.php");

$nome = $_POST["Name"];
$gmail = $_POST["Gmail"];
$telemovel = $_POST["Telemovel"];
$telefone = $_POST["Telefone"];


// Verificar se já existe um utilizador registado com o mesmo nome
$existe = "SELECT * FROM orientadores_estagio WHERE email_orientador='$gmail'";
$lista = mysqli_query($ligarBD, $existe);
$NumReg = mysqli_num_rows($lista);
    if ($NumReg == 0) {
            $sql = "INSERT INTO orientadores_estagio (nome_orientador, telefone_orientador, telemovel_orientador, email_orientador)
                    VALUES ('$nome', '$telefone', '$telemovel', '$gmail')";
            $resultado = mysqli_query($ligarBD, $sql);
            echo $resultado;
        } 
        else {
            echo "<script>alert('Já existe um Orientador registrado com esse email')</script>";
        }

        if ($resultado == 1) {
            echo "<script>
                alert('Registado com sucesso!');
                window.location.href = '../Orientadores.html';
            </script>";
        exit;
        } 
        else {
            echo "<script>
                alert('Já existe um Orientador registado neste email!');
                window.location.href = '../Orientadores.html';
            </script>";
        exit;
        }

?>