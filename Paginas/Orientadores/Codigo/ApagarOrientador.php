<?php
$Id= $_POST["EstagiarioId"];
include("../../../PhpCode/LigarBd.php");

$Query="select * from orientadores_estagio where id_orientador='$Id'";
$lista=mysqli_query($ligarBD,$Query);
$NumReg=mysqli_num_rows($lista);

if ($NumReg==0) 
{
    echo "<script>alert('Nao existe essa marca')
    window.location.href = '../Orientadores.html'</script>";
}
else
{
    $sql = "DELETE FROM orientadores_estagio WHERE id_orientador='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo "<script>alert('Usuario Apagado')
     window.location.href = '../Orientadores.html'</script>
    ";
}
?>