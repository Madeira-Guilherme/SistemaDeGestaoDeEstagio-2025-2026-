<html>
<?php
session_start();

$deepwoken = htmlspecialchars($_SESSION['username']);

if ( isset( $_SESSION['username'] ) ) {
} 
else {
    echo"<script>
            alert('Wtf?');
            window.location.href = 'Index.html';
        </script>";
}

function a($user)
{
include("../../PhpCode/LigarBd.php");

$existe = "SELECT * FROM utilizadores WHERE username='$user'";
$lista = mysqli_query($ligarBD, $existe);
$NumReg = mysqli_num_rows($lista);
if ($NumReg != 0)
    {
        if ($NumReg == 1) {
        $getimagefromsql = "SELECT img_user FROM utilizadores WHERE username='$user'";
        $result = mysqli_query($ligarBD, $getimagefromsql);

        if (!$result) {
            return '../../Imagens/UsersPfps/Default.png';
        }

        $row = mysqli_fetch_assoc($result);
        if ($row['img_user'] != ""){
        $filename = $row['img_user']; 
        }
        else
            {
                $filename = "Default.png"; 
            }


        return '../../Imagens/UsersPfps/' . $filename;
        }
        exit;
        } 
        else {
            echo "<script>alert('Wtf')</script>";
        exit;
        }
    }
?>
<head>
      <title>Perfil - Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body style="background-image: url('../../Imagens/BackGroundImage2.png');background-color: #1a1a1a; background-size:cover;">
    <h1>Gestao de Estagiarios Curriculares</h1>
    <h1>Perfil</h1>
    <div style="margin-left: 44%">
        <img src='<?php echo a($deepwoken); ?>' style="width:150px; height:150px; box-shadow:  0 0px 0px 0 rgba(255, 255, 255, 0.801), 0 6px 20px 0 rgba(255, 255, 255, 0.19);"><br>
            <div style="justify-content: center;">
                <?php echo "<p class='p' style='margin-right:575px;'>$deepwoken</p>"?>
                <p><button class="profileButton"><a href="AlterarUtilizador.php">Editar Perfil</a></button></p>
                <p><button class="profileButton" onclick="EraseFunction()"><a href="#">Eliminar Perfil</a></button></p>
                <p><button class="profileButton"><a href="../../Home.php">Home</a></button></p>
            </div>
    </div>
    </body>
    <script>
        function EraseFunction() {
        if (confirm("Tens A Certeza que queres apagar a tua conta, Esta açao é irreversível") == true) {
            window.location.href = 'Codigo/Apagar.php';
        } else {
        }
        }
    </script>
</html>