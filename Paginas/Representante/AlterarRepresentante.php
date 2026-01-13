<html>
<head>
      <title>Alterar Representante - Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body style="background-image: url('../../Imagens/BackGroundImage1.jpg');  background-color: #1a1a1a; justify-content: center;">
      <form action="Codigo/AlterarCodigo.php" method="POST" style="height: auto;">
      <legend><h2>Alterar Estagiario</h2></legend>
      <h5>
        <p>
          <input type="text" name="Id" size="50" placeholder="Id"><br>
        </p>
        <p>
          <input type="text" name="Email" size="50" placeholder="Email"><br>
        </p>
        <p>
          <input type="text" name="Telefone" size="50" max="12" placeholder="Telefone"><br>
        </p>
        <p>
          <input type="text" name="Telemovel" size="50" placeholder="Telemovel"><br>
        </p>
                <p>
          <input type="text" name="Morada" size="50" max="240" placeholder="Morada*" required><br>
        </p>
        <button class="ButaumLogin"><input type="submit" value="Alterar"></button>
      </h5>
    </form>
    <p><button class="Botao"><a href="Representante.html">Voltar</a></button></p>

    </body>
</html>