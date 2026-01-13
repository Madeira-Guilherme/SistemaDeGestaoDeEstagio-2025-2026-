<?php
$Id= $_POST["MonitorId"];
include("../../../PhpCode/LigarBd.php");

$Query="select * from organizaçoes where cod_organizaçao='$Id'";
$lista=mysqli_query($ligarBD,$Query);
$NumReg=mysqli_num_rows($lista);

if ($NumReg==0) 
{
    echo "<script>alert('Nao existe essa marca')
    window.location.href = '../Organizaçoes.html';</script>";
}
else
{
    $sql = "DELETE FROM organizaçoes WHERE cod_organizaçao='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo "<script>alert('Usuario Apagado')
     window.location.href = '../Organizaçoes.html'</script>
    ";
}
?>