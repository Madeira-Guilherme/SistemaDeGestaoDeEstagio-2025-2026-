<?php
include("../../PhpCode/LigarBd.php");

$email = $_POST["Email"];
$nome = $_POST["Name"];
$profissao = $_POST["Profissao"];
$telemovel = $_POST["Telemovel"];
$telefone = $_POST["Telefone"];
$organizaçao = $_POST["nome_organizaçao"];


// Verificar se já existe um utilizador registado com o mesmo nome
$existe = "SELECT * FROM monitores_estagio WHERE email_monitor='$email'";
$lista = mysqli_query($ligarBD, $existe);
$NumReg = mysqli_num_rows($lista);
    if ($NumReg == 0) {
            $sql = "INSERT INTO monitores_estagio (cod_organizaçao, nome_monitor, telefone_monitor, telemovel_monitor, email_monitor, profissao_monitor)
                    VALUES ('$organizaçao', '$nome', '$telefone', '$telemovel', '$email', '$profissao')";
            $resultado = mysqli_query($ligarBD, $sql);
            echo $resultado;
        } 
        else {
            echo "<script>alert('Já existe um monitor registrado com esse email')</script>";
        }

        if ($resultado == 1) {
            echo "<script>
                alert('Registado com sucesso!');
                window.location.href = '../../Home.html';
            </script>";
        exit;
        } 
        else {
            echo "<script>
                alert('Já existe um utilizador registado neste email!');
                window.location.href = '../Registo.html';
            </script>";
        exit;
        }

?>