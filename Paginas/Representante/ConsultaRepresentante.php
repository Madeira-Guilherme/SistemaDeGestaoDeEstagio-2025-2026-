<html>
<head>
      <title>Consulta Representante - Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body>
        <p><?php
            include("../../PhpCode/LigarBd.php");

            $Query="select * from representantes_estagiarios";
            $List=mysqli_query($ligarBD,$Query);
            $NumReg=mysqli_num_rows($List);
            If ($NumReg==0){
            echo "<script>alert('Não existem registos para listar')
            window.location.href = 'Representante.html';";exit;
            }
            echo'<html><body>';
        echo'<table class="TabelaIndex"><br>
            <tr style="height=50px">
                <th style="height: 50px;">Id</th>
                <th style="height: 50px;">Nome</th>
                <th style="height: 50px;">Telemovel</th>
                <th style="height: 50px;">Morada</th>
                <th style="height: 50px;">Email</th>
            </tr>';
            For($i=0;$i<$NumReg;$i++) //Passar registo linha a linha
            {
            $Registo=mysqli_fetch_array($List);
            echo'<tr style="height=50px">
                <td style="height: 50px;">'.$Registo['id_representante'].'</td>
                <td style="height: 50px;">'.$Registo['nome_representante'].'</td>
                <td style="height: 50px;">'.$Registo['telefone_representante'].'</td>
                <td style="height: 50px;">'.$Registo['morada_representante'].'</td>
                <td style="height: 50px;">'.$Registo['email_representante'].'</td>
            </tr>';
            }
            echo'</table>';
            echo'<p><button class="Botao"><a href="Representante.html">Voltar</a></button></p>';
        ?>
        </p>

    </body>
</html>