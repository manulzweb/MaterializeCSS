<?php
  $conector = mysqli_connect('localhost', 'root', '', 'ejemplo_usuarios', 3306);
  $comando = "SELECT * FROM usuarios";
  $enviar = mysqli_query($conector, $comando);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="../background.css">
</head>
<body>
    <!-- Dropdown Estructura para Navbar -->
    <ul id="dropdown1" class="dropdown-content cyan darken-1">
        <li><a href="servicios.html" class="white-text">¿Que ofrecemos?</a></li>
        <li class="divider"></li>
        <li><a href="database.php" class="white-text">Lista de clientes</a></li>
        <li class="divider"></li>
        <li><a href="#!" class="white-text">test</a></li>
    </ul>
    <!-- Estructura del SideNav -->
    <ul class="sidenav cyan darken-4" id="mobile-demo">
        <li><a class="sidenav-close white-text" href="#!"><i class="material-icons left white-text">close</i></a></li>
        <li><a class="white-text" href="index.html">Inicio</a></li>
        <li><a class="white-text" href="aboutus.html">¿Quienes Somos?</a></li>
        <li class="active">
            <ul class="collapsible">
                <li>
                    <a class="collapsible-header white-text">Servicios<i class="material-icons right white-text">arrow_drop_down</i></a>
                    <div class="collapsible-body cyan darken-3">
                        <ul>
                            <li><a href="servicios.html">¿Que ofrecemos?</a></li>
                            <li><a href="database.php">Clientes registrados</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
        </li>
        <li><a href="Contactanos.html" class="white-text">Contactanos</a></li>
        <li class="row">
            <a class="col s4 flexbox" href="https://www.facebook.com/uniautonoma"><img src="../images/svg/facebook-logo-button.svg" width="30px" alt="Icono Facebook" /></a>
            <a class="col s4 flexbox" href="https://www.instagram.com/uniautonoma"><img src="../images/svg/instagram-logo.svg" width="30px" alt="Icono instagram" /></a>
            <a class="col s4 flexbox" href="https://x.com/uautonoma"><img src="../images/svg/twitter-logo-button.svg" width="30px" alt="Icono Twitter" /></a>
        </li>
    </ul>
    <!-- Estructura del NavBar -->
    <div class="navbar-fixed">
        <nav class="cyan darken-3">
            <div class="nav-wrapper container">
                <a href="index.html" class="brand-logo">
                    <img src="" width="110px" alt=""/>
                    Logo 
                </a>
                <a href="#" data-target="mobile-demo" class="sidenav-trigger">
                    <i class="material-icons">menu</i>
                </a>
                <ul id="nav-mobile" class="right hide-on-med-and-down">
                    <li><a href="index.html">Inicio</a></li>
                    <li><a href="aboutus.html">¿Quienes Somos?</a></li>
                    <li>
                        <a class="dropdown-trigger" href="servicios.html" data-target="dropdown1">
                            Servicios
                            <i class="material-icons right">arrow_drop_down</i>
                        </a>
                    </li>
                    <li><a href="Contactanos.html">Contactanos</a></li>
                    <li><a class="" href="https://www.facebook.com/uniautonoma"><img src="../images/svg/facebook-logo-button.svg" width="30px" style="vertical-align: middle"/></a></li>
                    <li><a class="" href="https://www.instagram.com/uniautonoma"><img src="../images/svg/instagram-logo.svg" width="30px" style="vertical-align: middle"/></a></li>
                    <li><a class="" href="https://x.com/uautonoma"><img src="../images/svg/twitter-logo-button.svg" width="30px" style="vertical-align: middle"/></a></li>
                </ul>
            </div>
        </nav>
    </div>
    <!-- Contenido principal de la página -->
    <div class="row">
        <div class="col s8 offset-s2">
            <table class="striped">
                <thead>
                    <tr>
                        <th>ID usuario</th>
                        <th>Nombre</th>
                        <th>Telefono</th>
                        <th>Correo</th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
                        while($fila=mysqli_fetch_array($enviar)){
                    ?>
                    <tr>
                        <td><?php echo $fila['id_usuario']; ?></td>
                        <td><?php echo $fila['nombre']; ?></td>
                        <td><?php echo $fila['telefono']; ?></td>
                        <td><?php echo $fila['correo']; ?></td>
                    </tr>
                    <?php 
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <footer class="page-footer cyan darken-3">
        <div class="container">
            <div class="row">
                <div class="col l6 s12">
                    <h5 class="white-text">Nosotros</h5>
                    <p class="grey-text text-lighten-4">
                        Creamos soluciones innovadoras para impulsar tu éxito.
                    </p>
                </div>
                <div class="col l4 offset-l2 s12">
                    <h5 class="white-text">Síguenos</h5>
                    <ul>
                        <li><a class="grey-text text-lighten-3" href="https://www.facebook.com/uniautonoma">Facebook</a></li>
                        <li><a class="grey-text text-lighten-3" href="https://www.instagram.com/uniautonoma">Instagram</a></li>
                        <li><a class="grey-text text-lighten-3" href="https://x.com/uautonoma">Twitter</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-copyright">
            <div class="container">
                © 2024 Tu Empresa. Todos los derechos reservados.
                <a class="grey-text text-lighten-4 right" href="#!">Más Enlaces</a>
            </div>
        </div>
    </footer>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="../componentes.js"></script>
</body>
</html>