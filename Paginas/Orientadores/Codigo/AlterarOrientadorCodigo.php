<?php
$Id= $_POST["Id"];
$NovoTelemovel = $_POST["NewTelemovel"];
$NovoEmail = $_POST["NewEmail"];
$NovoTelefone= $_POST["NewTelefone"];

include("../../../PhpCode/LigarBd.php");

$ifExistQuery="select * from orientadores_estagio where id_orientador='$Id'";
$lista=mysqli_query($ligarBD,$ifExistQuery);
$NumReg=mysqli_num_rows($lista);

if ($NumReg==0) 
{
    echo "<script>alert('Nao Existe esse orientador')
     window.location.href = '../Orientadores.html'</script>
    ";
}
else
{
    $sql = "UPDATE orientadores_estagio SET telefone_orientador='$NovoTelefone', telemovel_orientador='$NovoTelemovel', email_orientador='$NovoEmail' WHERE id_orientador='$Id';";
    $resultado=mysqli_query($ligarBD,$sql);
    echo $resultado;
}

if($resultado==1){
    echo "<script>alert('Usuario Alterado')
     window.location.href = '../Orientadores.html'</script>
    ";
}

else{
    echo "Dados não inseridos";
}
?>
