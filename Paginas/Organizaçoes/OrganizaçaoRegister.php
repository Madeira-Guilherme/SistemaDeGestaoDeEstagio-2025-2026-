<?php
include("../../PhpCode/LigarBd.php");

$Denominacao = $_POST['Denominaçao'];
$Representante = $_POST['Representante'];
$Profissao = $_POST['Profissao'];
$Concelho = $_POST['Concelho'];
$Morada = $_POST['Morada'];
$Postal = $_POST['Postal'];
$Nif = $_POST['Nif'];
$Telefone = $_POST['Telefone'];
$Telemovel = $_POST['Telemovel'];
$Email = $_POST['Email'];
$Natureza = $_POST['Natureza'];
$Tipo = $_POST['TipoEntidade'];
$Atividade = $_POST['atividade_principal'];
$Cae = $_POST['cae'];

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
        $target_path = "OrgPfP/" . $imagename;


        if(!move_uploaded_file($temp_name, $target_path))
        {
                echo "<script>
                alert('Erro ao enviar o ficheiro, porfavor tente novamente');
                window.location.href = 'Organizaçoes.html';
            </script>";
        }
    }

// Verificar se já existe um utilizador registado com o mesmo email_organização
$existe = "SELECT * FROM organizaçoes WHERE email_organizaçao='$Email'";
$lista = mysqli_query($ligarBD, $existe);
$NumReg = mysqli_num_rows($lista);

if ($NumReg == 0) {

    $sql = "INSERT INTO organizaçoes (nome_organizaçao,	representante_organizaçao,	funcao_representante_organizaçao,	concelho_organizaçao,	morada_organizaçao,	cod_postal_organizaçao,	contribuinte_organizaçao,	telefone_organizaçao,	telemovel_organizaçao,	email_organizaçao,	natureza_juridica_organizaçao,	tipo_entidade_organizaçao,	atividade_principal_organizaçao,	cae_organizaçao,	logotipo_organizaçao) 
    VALUES ('$Denominacao','$Representante','$Profissao','$Concelho','$Morada','$Postal','$Nif','$Telefone','$Telemovel','$Email','$Natureza','$Tipo','$Atividade','$Cae', '$imagename')";
    $resultado = mysqli_query($ligarBD, $sql);
    echo $resultado;

} else {
    echo "<script>alert('Já existe um representante registado com esse email')</script>";
}

if ($resultado == 1) {
    echo "<script>
        alert('Registado com sucesso!');
        window.location.href = '../../Home.php';
    </script>";
    exit;
} else {
    echo "<script>
        alert('Já existe um utilizador registado neste email!');
        window.location.href = '../Registo.html';
    </script>";
    exit;
}

?>
