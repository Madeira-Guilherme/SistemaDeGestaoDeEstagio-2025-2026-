<?php
session_start();

$deepwoken = htmlspecialchars($_SESSION['username']);

if ( isset( $_SESSION['username'] ) ) {
} 
else {
    // Redirect them to the login page
    echo"<script>
            alert('Wtf?');
            window.location.href = '../../../Index.html';
        </script>";
}

include("../../../PhpCode/LigarBd.php");

$Nome= $_POST["Nome"];
$Password= $_POST["Password"];
$PasswordConfirm= $_POST["PasswordConfirm"];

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

if (!empty($_FILES["pfp"]["name"]))
    {
        $file_name=$_FILES["pfp"]["name"];
        $temp_name=$_FILES["pfp"]["tmp_name"];
        $imgtype=$_FILES["pfp"]["type"];    
        $ext= GetImageExtension($imgtype);

        $imagename=date("d-m-Y")."-".time().$ext;
        $target_path = "../../../Imagens/UsersPfps/" . $imagename;


        if(!move_uploaded_file($temp_name, $target_path))
        {
            $imagename = 'Default.png';
            echo "<script>
                alert('Erro ao enviar o ficheiro, porfavor tente novamente');
                window.location.href = '../../../Index.html';
            </script>";
        }
    }
$ifExistQuery="select * from utilizadores where username='$deepwoken'";
$lista=mysqli_query($ligarBD,$ifExistQuery);
$NumReg=mysqli_num_rows($lista);

if($Password == $PasswordConfirm){
if ($NumReg==0) 
{
    echo "<script>window.location.href = '../../../Index.html';</script>";
}
else
{
    $sql = "UPDATE utilizadores SET username='$Nome', password='$Password', img_user='$imagename' WHERE username='$deepwoken'";
    $resultado=mysqli_query($ligarBD,$sql);
}

if($resultado==1){
    session_destroy();
    echo "<script>alert('Utilizador Alterado, Porfavor logue novamente')
        window.location.href = '../../../Index.html';
    </script>
    ";
}

else{
    echo "<script>window.location.href = '../../../Index.html';</script>";
}
}
else
{echo "<script>alert('As PalavrasPasses nao coincidem')
    window.location.href = '../../../Index.html';</script>";}
?>
