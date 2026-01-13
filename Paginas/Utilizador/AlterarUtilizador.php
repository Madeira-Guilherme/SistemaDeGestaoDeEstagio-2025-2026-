<html>
<?php 
session_start();

$deepwoken = htmlspecialchars($_SESSION['username']);

if ( isset( $_SESSION['username'] ) ) {
} 
else {
    // Redirect them to the login page
    echo"<script>
            alert('Wtf?');
            window.location.href = 'Index.html';
        </script>";
}
?>
<head>
      <title>Alterar Representante - Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="../xesess2.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body style="background-image: url('../../Imagens/BackGroundImage1.jpg');  background-color: #1a1a1a; justify-content: center;">
      <form action="Codigo/AlterarCodigo.php" method="POST" enctype="multipart/form-data" style="height: auto;">
      <legend><h2>Alterar Perfil</h2></legend>
      <h5>
        <p>
          <input type="text" name="Nome" size="50" max="12" placeholder="Novo Nome" required><br>
        </p>
        <p>
          <input type="text" name="Password" size="50" placeholder="Nova Password" required><br>
        </p>
        <p>
          <input type="text" name="PasswordConfirm" size="50" placeholder="Confirmar Nova Password*" required><br>
        </p>
        <p>
         Foto de Perfil -<input type="file" name="pfp">
        </p>
        <button class="ButaumLogin"><input type="submit" value="Alterar"></button>
      </h5>
    </form>
    <p><button class="Botao" style="margin-left:-1%"><a href="Utilizador.php">Voltar</a></button></p>

    </body>
</html>