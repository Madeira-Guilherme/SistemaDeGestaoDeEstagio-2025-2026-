<?php
include("../../../PhpCode/LigarBd.php");

$Id = $_POST['Id'];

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
        $target_path = "../OrgPfP/" . $imagename;


        if(!move_uploaded_file($temp_name, $target_path))
        {
                echo "<script>
                alert('Erro ao enviar o ficheiro, porfavor tente novamente');
                window.location.href = 'Organizaçoes.html';
            </script>";
        }
    }


$ifExistQuery="select * from organizaçoes where cod_organizaçao='$Id'";
$lista=mysqli_query($ligarBD,$ifExistQuery);
$NumReg=mysqli_num_rows($lista);
if ($NumReg==0) 
{
    echo "<script>alert('Nao Existe essa organizaçao')
     window.location.href = '../Organizaçoes.html'</script>
    ";
}
else
{
    $sql = "UPDATE organizaçoes SET nome_organizaçao='$Denominacao', representante_organizaçao='$Representante', funcao_representante_organizaçao='$Profissao', concelho_organizaçao='$Concelho', morada_organizaçao='$Morada', cod_postal_organizaçao='$Postal', contribuinte_organizaçao='$Nif', telefone_organizaçao='$Telefone', telemovel_organizaçao='$Telemovel', email_organizaçao='$Email', natureza_juridica_organizaçao='$Natureza', tipo_entidade_organizaçao='$Tipo', atividade_principal_organizaçao='$Atividade', cae_organizaçao='$Cae', logotipo_organizaçao='$imagename' WHERE cod_organizaçao='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo $resultado;
}

if($resultado==1){
    echo "<script>alert('Dados Alterados!')
     window.location.href = '../Organizaçoes.html'</script>
    ";
}

else{
    echo "Dados não inseridos";
}
?>
