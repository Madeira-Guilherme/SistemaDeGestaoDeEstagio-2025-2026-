<?php
include("../../../PhpCode/LigarBd.php");

$nome = $_POST["Name"];
$morada = $_POST["Morada"];
$telemovel = $_POST["Telemovel"];
$telefone = $_POST["Telefone"];
$DataNasc = $_POST["DataNasc"];
$Identificaçao = $_POST["Identificaçao"];
$DocumentoNumero = $_POST["DocumentoNumero"];
$DataVal = $_POST["DataVal"];
$representante = $_POST["representante"];
$Postal = $_POST["Postal"];
$Localidade = $_POST["Localidade"];
$Concelho = $_POST["Concelho"]; 
$Email = $_POST["Email"];


// Verificar se já existe um utilizador registado com o mesmo nome
$existe = "SELECT * FROM estagiários WHERE email='$Email'";
$lista = mysqli_query($ligarBD, $existe);
$NumReg = mysqli_num_rows($lista);
    if ($NumReg == 0) {
            $sql = "INSERT INTO estagiários (nome_estagiario, data_nascimento, tipo_doc_id, numero_doc_id, data_validade, id_representante, morada, cod_postal, localidade, concelho, telefone, telemovel, email)
                    VALUES ('$nome', '$DataNasc', '$Identificaçao', '$DocumentoNumero', '$DataVal', '$representante', '$morada', '$Postal', '$Localidade', '$Concelho', '$telefone', '$telemovel', '$Email')";
            $resultado = mysqli_query($ligarBD, $sql);
            echo $resultado;
        } 
        else {
            echo "<script>alert('Já existe um representante registrado com esse email')</script>";
        }

        if ($resultado == 1) {
            echo "<script>
                alert('Registado com sucesso!');
                window.location.href = '../Estagiario.html';
            </script>";
        exit;
        } 
        else {
            echo "<script>
                alert('Já existe um utilizador registado neste email!');
                window.location.href = '../Estagiario.html';
            </script>";
        exit;
        }

?>