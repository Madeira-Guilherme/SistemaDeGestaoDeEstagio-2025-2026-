<?php
session_start();

$deepwoken = htmlspecialchars($_SESSION['username']);

if ( isset( $_SESSION['username'] ) ) {
} 
else {
    // Redirect them to the login page
    echo"<script>
            alert('Wtf?');
            window.location.href = 'Index.html';
        </script>";
}

include("../../../PhpCode/LigarBd.php");

$Query="select * from utilizadores where username='$deepwoken'";
$lista=mysqli_query($ligarBD, $Query);
$NumReg=mysqli_num_rows($lista);

if ($NumReg==0) 
{
    echo "<script>alert('Nao existe essa utilizador')</script>";
}
else
{
    $sql = "DELETE from utilizadores where username='$deepwoken'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo "<script>alert('Conta Apagada')
        window.location.href = '../../../Index.html';
    </script>
    ";
}
?>