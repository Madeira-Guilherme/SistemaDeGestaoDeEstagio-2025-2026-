<html>
<head>
      <title>Alterar Organizaçao- Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body style="background-image: url('../../Imagens/BackGroundImage1.jpg');  background-color: #1a1a1a; justify-content: center;">
      <form action="Codigo/AlterarCodigo.php" enctype="multipart/form-data" method="POST" style="height: auto;">
      <legend><h2>Alterar Estagiario</h2></legend>
      <h5>
        <p>
        <input type="text" name="Id" size="58" placeholder="Id" required></p>
        <p>
          <input type="text" name="Denominaçao" size="58" placeholder="Denominaçao social" required>
        <p>
          <input type="text" name="Nif" size="23" placeholder="Nif/NIPC" min="9" max="9" pattern="[0-9]{9}" required> <input type="text" name="Representante" size="29" placeholder="Representante Legal" required>
        <p>
          <input type="text" name="Postal" size="15.5" placeholder="Codigo Postal" pattern="[1-9]{4}-[1-9]{3}" title="Faça corresponder o formato pedido - 0000-000" required> <input type="text" name="Morada" size="37" placeholder="Morada" required>
        <p>
          <input type="text" name="Profissao" size="27" placeholder="Profissao" required> <input type="text" name="Concelho" size="25" placeholder="Concelho" required>
        <p>
          <input type="text" name="Telemovel" size="15" min="9" max="9" pattern="[0-9]{9}" placeholder="Telemovel" required>  <input type="text" name="Telefone" min="9" max="9" pattern="[0-9]{9}" size="16" placeholder="Telefone" required> <input type="email" name="Email" size="15" placeholder="Email" required></p>
        <p>
          <input type="text" name="Natureza" size="27" placeholder="Natureza Juridica" required> <input type="text" name="TipoEntidade" size="25" placeholder="Entidade" required></p>
        <p>
          <input type="text" name="atividade_principal" size="27" placeholder="Atividade" required> <input type="text" name="cae" size="25" placeholder="Cae" required></p>
        <p>Foto de Perfil -<input type="file" name="pfp"></p>
        <p><button class="ButaumLogin"><input type="submit" value="Registar Estagiario"></button></p>
    </form>
    <p><button class="Botao"><a href="Organizaçoes.html">Voltar</a></button></p>

    </body>
</html>