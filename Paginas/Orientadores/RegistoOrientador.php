<html>
<head>
      <title>Registo Orientador - Gestao de Estagiarios Curriculares</title>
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
  <form action="Codigo/OrientadorRegistoCodigo.php" method="POST" style="height: auto;">
      <legend><h2>Registo</h2></legend>
      <h5>
        <p>
          <input type="text" name="Name" size="58" placeholder="Nome" required>
        <p>
          <input type="text" name="Telemovel" size="26" min="9" max="9" pattern="[0-9]{9}" placeholder="Telemovel" required> <input type="text" min="9" max="9" pattern="[0-9]{9}" name="Telefone" size="26" placeholder="Telefone" required>
        <p>
            <input type="gmail" name="Gmail" size="58" placeholder="Gmail" required>
        </p>
        <button class="ButaumLogin"><input type="submit" value="Registar Orientador"></button>
      </h5>
  </form>
</div>
    <button class="Botao"><a href="Orientadores.html">Voltar</a></button>
    </body>
</html>