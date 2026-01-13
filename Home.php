<html>
<?php
session_start();

$deepwoken = htmlspecialchars($_SESSION['username']);

if ( isset( $_SESSION['username'] ) ) {
} 
else {
    echo"<script>
            alert('Wtf?');
            window.location.href = 'Index.html';
        </script>";
}
?>
<head>
      <title>Home - Gestao de Estagiarios Curriculares</title>
      <meta charset="utf-8">
        <link rel="stylesheet" href="xeessess.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    </head>
    <header>
    </header>
    <body style="    background-image: url('Imagens/BackGroundImage2.png');  background-color: #1a1a1a; background-size:cover;">
    <h1>Gestao de Estagiarios Curriculares</h1>
    <div style="justify-content: center;"><?php echo("<p class='p'>Logged as: <a href='Paginas/Utilizador/Utilizador.php'>$deepwoken <b></a>|</b> <a href='PhpCode/LogOut.php'>LogOut</button></a>");?></div>
    <br>
    <br>
    <br>
      <table class="TabelaIndex">
          <tr>
            <th><a href="#" onclick='alert("Esta página está em construção")'>Escola</a></th>
            <th><a href="Paginas/Organizaçoes/Organizaçoes.html">Organizaçoes</a></th>
            <th><a href="Paginas/Estagiario/Estagiario.html">Estagiarios</a></th>
            <th><a href="Paginas/Orientadores/Orientadores.html">Orientadores</a></th>
          </tr>
          <tr>
            <th><a href="#" onclick='alert("Esta página está em construção")'>Cursos</a></th>
            <th><a href="Paginas/Monitores/Monitores.html">Monitores</a></th>
            <th><a href="Paginas/Representante/Representante.html">Representantes</a></th>
            <th><a href="#" onclick='alert("Esta página está em construção")'>Tarefas</a></th>
          </tr>
    </table>
    <p class="trademarked" style="margin-bottom:-5px">Developed by Guilherme R.™</p>
    </body>
</html>