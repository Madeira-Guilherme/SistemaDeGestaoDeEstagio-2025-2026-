<?php
$Id= $_POST["EstagiarioId"];
$Novomorada = $_POST["Morada"];
$Novotelemovel = $_POST["Telemovel"];
$Novotelefone = $_POST["Telefone"];
$NovoIdentificaçao = $_POST["Identificaçao"];
$NovoDocumentoNumero = $_POST["DocumentoNumero"];
$NovoDataVal = $_POST["DataVal"];
$Novorepresentante = $_POST["representante"];
$NovoPostal = $_POST["Postal"];
$NovoLocalidade = $_POST["Localidade"];
$NovoConcelho = $_POST["Concelho"]; 
$NovoEmail = $_POST["Email"];


include("../../../PhpCode/LigarBd.php");

$ifExistQuery="select * from estagiários where id_estagiario='$Id'";
$lista=mysqli_query($ligarBD,$ifExistQuery);
$NumReg=mysqli_num_rows($lista);

if ($NumReg==0) 
{
    echo "<script>alert('Nao existe essa marca')</script>";
}
else
{
    $sql = "UPDATE estagiários SET tipo_doc_id='$NovoIdentificaçao', numero_doc_id='$NovoDocumentoNumero', data_validade='$NovoDataVal', id_representante='$Novorepresentante', morada='$Novomorada', cod_postal='$NovoPostal', localidade='$NovoLocalidade', concelho='$NovoConcelho', telefone='$Novotelefone', telemovel='$Novotelemovel', email='$NovoEmail' WHERE id_estagiario='$Id'";
    $resultado=mysqli_query($ligarBD,$sql);
    echo $resultado;
}

if($resultado==1){
    echo "<script>alert('Usuario Alterado')
     window.location.href = '../Estagiario.html'</script>
    ";
}

else{
    echo "Dados não inseridos";
}
?>
