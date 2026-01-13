<html>
<head>
      <title>Consulta Organizaçoes- Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body>
        <p><?php
            include("../../PhpCode/LigarBd.php");

            $Query="select * from organizaçoes";
            $List=mysqli_query($ligarBD,$Query);
            $NumReg=mysqli_num_rows($List);
            If ($NumReg==0){
            echo "<script>alert('Não existem registos para listar')
            window.location.href = 'Estagiario.html';";exit;
            }
            echo'<html><body>';
        echo'<table class="TabelaIndex"><br>
            <tr style="height=50px">
                <th style="height: 50px;">Logotipo</th>
                <th style="height: 50px;">Id</th>
                <th style="height: 50px;">Nome</th>
                <th style="height: 50px;">Representante</th>
                <th style="height: 50px;">Concelho</th>
                <th style="height: 50px;">Telefone</th>
            </tr>';
            For($i=0;$i<$NumReg;$i++) //Passar registo linha a linha
            {
            $Registo=mysqli_fetch_array($List);
            echo'<tr style="height=50px">
                <td style="height: 50px;"><img style="width:150px; height:150px;" src="' . getimagem($Registo['cod_organizaçao']) . '"></td>
                <td style="height: 50px;">'.$Registo['cod_organizaçao'].'</td>
                <td style="height: 50px;">'.$Registo['nome_organizaçao'].'</td>
                <td style="height: 50px;">'.$Registo['representante_organizaçao'].'</td>
                <td style="height: 50px;">'.$Registo['concelho_organizaçao'].'</td>
                <td style="height: 50px;">'.$Registo['telefone_organizaçao'].'</td>
            </tr>';
            }
            echo'</table>';
            echo'<p><button class="Botao"><a href="Organizaçoes.html">Voltar</a></button></p>';
        ?>
        </p>

    </body>
</html>

<?php 
function getimagem($companyId)
{
    include("../../PhpCode/LigarBd.php");
        $getimagefromsql = "SELECT logotipo_organizaçao FROM organizaçoes WHERE cod_organizaçao='$companyId'";
        $result = mysqli_query($ligarBD, $getimagefromsql);

        if (!$result) {
            die("Erro na query: " . mysqli_error($ligarBD));
        }

        $row = mysqli_fetch_assoc($result);
        $filename = $row['logotipo_organizaçao']; // This is stored in the DB

        return 'OrgPfP/' . $filename;
    };
?>