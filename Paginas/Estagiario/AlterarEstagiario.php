<html>
<head>
      <title>Alterar Estagiario - Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body style="background-image: url('../../Imagens/BackGroundImage1.jpg');  background-color: #1a1a1a; justify-content: center;">
      <form action="Codigo/AlterarEstagiarioCodigo.php" method="POST" style="height: auto;">
      <legend><h2>Alterar Estagiario</h2></legend>
      <h5>
        <p>
          <input type="text" name="EstagiarioId" size="50" placeholder="Id"><br>
          <hr>
        </p>
        <p>
          <select name="Identificaçao" id="pet-select"><br>
          <option value="">Novo Documento de Identificaçao
          <option value="Bi">Bi
          <option value="CC">CC
          <option value="PassAPorte">PassAPorte
          <option value="Vir">Visto de Residencia
          </select>
        </p>
        <p>
          <input type="text" name="DocumentoNumero" size="40" placeholder="Numero do Documento" required> <input type="date" name="DataVal" size="55" required></p>
        <p>
            <input type="text" name="Morada" size="58" placeholder="Morada" required>
        </p>
        
          <p>
          <input type="text" name="Postal" size="15.5" placeholder="Codigo Postal" required> <input type="text" name="Localidade" size="16" placeholder="Localidade" required> <input type="text" name="Concelho" size="15" placeholder="Concelho" required></p>
       <p>
          <input type="text" name="Telemovel" size="26" placeholder="Telemovel" required>  <input type="text" name="Telefone" size="26" placeholder="Telefone" required></p>
       <p>
          <input type="email" name="Email" size="58%" placeholder="Email" required></p>
        <p>
         <?php
        include("../../PhpCode/LigarBd.php");
            $SelectQuery='select * from representantes_estagiarios order by nome_representante asc';
                $resultado=mysqli_query($ligarBD,$SelectQuery);
                $NumReg=mysqli_num_rows($resultado);
                echo '<p><select name="representante" style="width: 200px;"> <option value=""> Novo Representante';
                while($row = $resultado->fetch_assoc()) {
                    echo "<option value='".$row['id_representante']."'>".
                        $row['id_representante']." - ".$row['nome_representante']."</option>";
                }
                echo '</select></p>';
        ?>
        <button class="ButaumLogin"><input type="submit" value="Alterar"></button>
      </h5>
    </form>
    <p><button class="Botao"><a href="Estagiario.html">Voltar</a></button></p>

    </body>
</html>