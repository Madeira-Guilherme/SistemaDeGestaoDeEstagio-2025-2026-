<html>
<head>
      <title>Alterar Orientador - Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body style="background-image: url('../../Imagens/BackGroundImage1.jpg');  background-color: #1a1a1a; justify-content: center;">
      <form action="Codigo/AlterarOrientadorCodigo.php" method="POST" style="height: auto;">
      <legend><h2>Alterar Orientador</h2></legend>
      <h5>
        <p>
          <input type="text" name="Id" size="50" placeholder="Id" required><br>
        </p>
         <p>
          <input type="text" name="NewTelemovel" size="50" placeholder="Novo Telemovel" required><br>
        </p>
        <p>
          <input type="text" name="NewTelefone" size="50" placeholder="Novo Telefone " required><br>
        </p>
        <p>
          <input type="text" name="NewEmail" size="50" placeholder="Novo Email" required><br>
        </p>
        <button class="ButaumLogin"><input type="submit" value="Alterar"></button>
      </h5>
    </form>
    <p><button class="Botao"><a href="Orientadores.html">Voltar</a></button></p>

    </body>
</html>