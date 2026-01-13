<?php
$Id= $_POST["MonitorId"];
include("../../../PhpCode/LigarBd.php");

$Query="select * from monitores_estagio where cod_monitor='$Id'";
$lista=mysqli_query($ligarBD,$Query);
$NumReg=mysqli_num_rows($lista);

if ($NumReg==0) 
{
    echo "<script>alert('Nao existe essa marca')
    window.location.href = '../Monitores.html'</script>
    ";
}
else
{
    $sql = "DELETE FROM monitores_estagio WHERE cod_monitor='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo "<script>alert('Usuario Apagado')
     window.location.href = '../Monitores.html'</script>
    ";
}
?>