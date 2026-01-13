<html>
<head>
      <title>Registo Monitores - Gestao de Estagiarios Curriculares</title>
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
  <form action="MonitoresRegist.php" method="POST" style="height: auto;">
      <legend><h2>Registo</h2></legend>
      <h5>
        <p>
          <input type="text" name="Name" size="58" placeholder="Nome" required>
        <p>
            <input type="text" name="Profissao" size="58" placeholder="Profissao" required>
        </p>
       <p>
          <input type="text" name="Telemovel" size="26" placeholder="Telemovel" min="9" max="9" pattern="[0-9]{9}" required>  <input type="text" min="9" max="9" pattern="[0-9]{9}" name="Telefone" size="26" placeholder="Telefone" required></p>
      <?php
        include("../../PhpCode/LigarBd.php");
            $SelectQuery='select * from organizaçoes order by cod_organizaçao asc';
                $resultado=mysqli_query($ligarBD,$SelectQuery);
                $NumReg=mysqli_num_rows($resultado);
                echo '<p><select name="nome_organizaçao" style="width: 200px;"> <option value="">Organizaçao';
                while($row = $resultado->fetch_assoc()) {
                    echo "<option value='".$row['cod_organizaçao']."'>".
                        $row['cod_organizaçao']." - ".$row['nome_organizaçao']."</option>";
                }
                echo '</select></p>';
        ?>
        <p>
          <input type="email" name="Email" size="26" placeholder="Email" required> <input type="text" name="Profissao" size="26" placeholder="Profissao" required></p>
        <p>
        <button class="ButaumLogin"><input type="submit" value="Registar Estagiario"></button>
      </h5>
  </form>
</div>
    <button class="Botao"><a href="Monitores.html">Voltar</a></button>
    </body>
</html>