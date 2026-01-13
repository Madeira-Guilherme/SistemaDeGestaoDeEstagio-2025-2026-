<html>
<head>
      <title>Registo Estagiarios - Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body>
      <h1>Gestão de Estágios Curriculares</h1>
      <p></p>
      <p></p>
  <form action="Codigo/EstagiarioRegistoCodigo.php" method="POST" style="height: auto;">
      <legend><h2>Registo</h2></legend>
      <h5>
        <p>
          <input type="text" name="Name" size="40" placeholder="Nome" required> <input type="date" name="DataNasc" size="55" min="2000-01-01" max="2025-12-31" required></p>
        <p>
          <select name="Identificaçao" id="pet-select"><br>
          <option value="">Documento de Identificaçao
          <option value="Bi">Bi
          <option value="CC">CC
          <option value="PassAPorte">PassAPorte
          <option value="Vir">Visto de Residencia
          </select>
        </p>
        <p>
          <input type="text" name="DocumentoNumero" size="40" placeholder="Numero do Documento" required> <input type="date" name="DataVal" size="55" min="2000-01-01" max="2030-12-31" required></p>
        <p>
            <input type="text" name="Morada" size="58" placeholder="Morada" required>
        </p>
        
          <p>
          <input type="text" name="Postal" size="15.5" placeholder="Codigo Postal" pattern="[1-9]{4}-[1-9]{3}" title="Faça corresponder o formato pedido - 0000-000" required> <input type="text" name="Localidade" size="16" placeholder="Localidade" required> <input type="text" name="Concelho" size="15" placeholder="Concelho" required></p>
       <p>
          <input type="text" name="Telemovel" size="26" placeholder="Telemovel" min="9" max="9" pattern="[0-9]{9}" required>  <input type="text" name="Telefone" min="9" max="9" pattern="[0-9]{9}" size="26" placeholder="Telefone" required></p>
       <p>
          <input type="email" name="Email" size="58%" placeholder="Email" required></p>
        <p>
      <?php
        include("../../PhpCode/LigarBd.php");
            $SelectQuery='select * from representantes_estagiarios order by nome_representante asc';
                $resultado=mysqli_query($ligarBD,$SelectQuery);
                $NumReg=mysqli_num_rows($resultado);
                echo '<p><select name="representante" style="width: 200px;"> <option value="">Representante';
                while($row = $resultado->fetch_assoc()) {
                    echo "<option value='".$row['id_representante']."'>".
                        $row['nome_representante']."</option>";
                }
                echo '</select></p>';
        ?>
        <button class="ButaumLogin"><input type="submit" value="Registar Estagiario"></button>
      </h5>
  </form>
</div>
    <button class="Botao"><a href="Estagiario.html">Voltar</a></button>
    </body>
</html>