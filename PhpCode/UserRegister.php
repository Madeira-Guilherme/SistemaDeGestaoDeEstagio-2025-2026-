<?php
include('LigarBd.php');

$email  = $_POST["Gmail"];
$nome_utilizador = $_POST["Nome"];
$palavra_passe = $_POST["Pass"];
$palavra_Confirm = $_POST["PassConfirm"];

function GetImageExtension($imagetype)
{
    if (empty($imagetype)) return false;
    switch ($imagetype)
    {
        case 'image/bmp': return '.bmp';
        case 'image/gif': return '.gif';
        case 'image/jpeg': return '.jpg';
        case 'image/png': return '.png';
        default: return false;
    }
}
$imagename = "default.png";
if (!empty($_FILES["pfp"]["name"]))
    {
        $file_name=$_FILES["pfp"]["name"];
        $temp_name=$_FILES["pfp"]["tmp_name"];
        $imgtype=$_FILES["pfp"]["type"];    
        $ext= GetImageExtension($imgtype);

        $imagename=date("d-m-Y")."-".time().$ext;
        $target_path = "../Imagens/UsersPfps/" . $imagename;


        if(!move_uploaded_file($temp_name, $target_path))
        {
                echo "<script>
                alert('Erro ao enviar o ficheiro, porfavor tente novamente');
                window.location.href = '../../../Index.html';
            </script>";
        }
    }


// Verificar se já existe um utilizador registado com o mesmo nome
$existe = "SELECT * FROM utilizadores WHERE email='$email'";
$lista = mysqli_query($ligarBD, $existe);
$NumReg = mysqli_num_rows($lista);
if ($palavra_passe == $palavra_Confirm)
    {
        if ($NumReg == 0) {
            $sql = "INSERT INTO utilizadores (username, password, email, img_user)
                    VALUES ('$nome_utilizador', '$palavra_passe', '$email', '$imagename')";
            $resultado = mysqli_query($ligarBD, $sql);
            echo $resultado;
        } 
        else {
            echo "<script>alert('Já existe um utilizador registrado com esse email')</script>";
        }

        if ($resultado == 1) {
            echo "<script>
                alert('Registado com sucesso!');
                window.location.href = '../Index.html';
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
}
else{
    echo"<script>alert('Palavras Passes Nao Coincidem'); window.location.href = '../Registo.html'; </script>x";
}
?>