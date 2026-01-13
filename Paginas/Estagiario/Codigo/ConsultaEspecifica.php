<html>
    <head>
      <title>Yang-Aluguer</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <body>

<?php
        $Email= $_POST["Email"];
        include("../../../PhpCode/LigarBd.php");
        $Query="select * from estagiários where email='$Email'";
        $List=mysqli_query($ligarBD,$Query);
        $NumReg=mysqli_num_rows($List);
        If ($NumReg==0)
        {
        echo"<script>alert('Nao Existe Ninguem Com Este Email') 
        window.location.href = '../Estagiario.html'</script>";
        }
        echo'<html><body>';
        echo'<table class="TabelaIndex"><br>
            <tr style="height=50px">
                <th style="height: 50px;">Id</th>
                <th style="height: 50px;">Nome</th>
                <th style="height: 50px;">Data de Nascimento</th>
                <th style="height: 50px;">Tipo Doc</th>
                <th style="height: 50px;">Número Documento</th>
                <th style="height: 50px;">Validade</th>
                <th style="height: 50px;">ID Representante</th>
            </tr>';
            For($i=0;$i<$NumReg;$i++) //Passar registo linha a linha
            {
            $Registo=mysqli_fetch_array($List);
            echo'<tr style="height=50px">
                <td style="height: 50px;">'.$Registo['id_estagiario'].'</td>
                <td style="height: 50px;">'.$Registo['nome_estagiario'].'</td>
                <td style="height: 50px;">'.$Registo['data_nascimento'].'</td>
                <td style="height: 50px;">'.$Registo['tipo_doc_id'].'</td>
                <td style="height: 50px;">'.$Registo['numero_doc_id'].'</td>
                <td style="height: 50px;">'.$Registo['data_validade'].'</td>
                <td style="height: 50px;">'.$Registo['id_representante'].'</td>
            </tr>';
        }
        echo'</table>';
    ?>
    <p><button class="Botao"><a href="../Estagiario.html">Voltar</a></button></p>
    </body>
</html>