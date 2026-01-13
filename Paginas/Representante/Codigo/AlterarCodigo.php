<?php
$Id= $_POST["Id"];
$Telemovel= $_POST["Telemovel"];
$Telefone= $_POST["Telefone"];
$Morada= $_POST["Morada"];
$Email= $_POST["Email"];

include("../../../PhpCode/LigarBd.php");

$ifExistQuery="select * from representantes_estagiarios where id_representante='$Id'";
$lista=mysqli_query($ligarBD,$ifExistQuery);
$NumReg=mysqli_num_rows($lista);
$resultado;
if ($NumReg==0) 
{
    echo "<script>alert('Nao existe essa marca')
    window.location.href = '../Representante.html'</script>
    ";
}
else
{
    $sql = "UPDATE representantes_estagiarios SET email_representante='$Email', telemovel_representante='$Telemovel', telefone_representante='$Telefone', morada_representante='$Morada' WHERE id_representante='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo $resultado;
}

if($resultado==1){
    echo "<script>alert('Representante Alterado')
     window.location.href = '../Representante.html'</script>
    ";
}

else{
    echo "Dados não inseridos";
}
?>
