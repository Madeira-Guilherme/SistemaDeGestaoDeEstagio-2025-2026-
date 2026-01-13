<?php
$Id= $_POST["EstagiarioId"];
include("../../../PhpCode/LigarBd.php");

$Query="select * from estagiários where id_estagiario='$Id'";
$lista=mysqli_query($ligarBD,$Query);
$NumReg=mysqli_num_rows($lista);

if ($NumReg==0) 
{
    echo "<script>alert('Nao existe essa marca')
    window.location.href = '../Estagiario.html'</script>";
}
else
{
    $sql = "DELETE FROM estagiários WHERE id_estagiario='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo "<script>alert('Usuario Apagado')
     window.location.href = '../Estagiario.html'</script>
    ";
}
?>