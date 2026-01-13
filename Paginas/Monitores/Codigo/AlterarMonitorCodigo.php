<?php
$Id= $_POST["MonitorId"];
$NovoEmprego= $_POST["Profissao"];
$NovoRepresentante= $_POST["representante"];
$NewEmail= $_POST["NewEmail"];
$NewTelemovel= $_POST["NewTelemovel"];
$NewTelefone = $_POST["NovoTelefone"];

include("../../../PhpCode/LigarBd.php");

$ifExistQuery="select * from monitores_estagio where cod_monitor='$Id'";
$lista=mysqli_query($ligarBD,$ifExistQuery);
$NumReg=mysqli_num_rows($lista);
$resultado;
if ($NumReg==0) 
{
    echo "<script>alert('Nao Existe esse Monitor')
     window.location.href = '../Monitores.html'</script>
    ";
}
else
{
    $sql = "UPDATE monitores_estagio SET cod_organizaçao='$NovoRepresentante', telemovel_monitor='$NewTelemovel', telefone_monitor='$NewTelefone', email_monitor='$NewEmail', profissao_monitor='$NovoEmprego' WHERE cod_monitor='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo $resultado;
}

if($resultado==1){
    echo "<script>alert('Usuario Alterado')
     window.location.href = '../Monitores.html'</script>
    ";
}

else{
    echo "Dados não inseridos";
}
?>
