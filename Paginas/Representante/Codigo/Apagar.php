<?php
$Id= $_POST["Id"];
include("../../../PhpCode/LigarBd.php");

$Query="select * from representantes_estagiarios where id_representante='$Id'";
$lista=mysqli_query($ligarBD,$Query);
$NumReg=mysqli_num_rows($lista);

if ($NumReg==0) 
{
    echo "<script>alert('Nao existe essa marca') 
    window.location.href = '../Representante.html'</script>
    ";
}
else
{
    $sql = "DELETE FROM representantes_estagiarios WHERE id_representante='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo "<script>alert('Usuario Apagado')
     window.location.href = '../Representante.html'</script>
    ";
}
?>