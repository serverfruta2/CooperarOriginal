<?php
session_start();
if (!isset($_SESSION['id_user']) || empty($_SESSION['must_change_password'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cambiar contraseña - Cooperar</title>

  <!-- CSS -->
  <link rel="stylesheet" href="assets/vendor/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/vendor/css/style.css" />
  <link rel="stylesheet" href="assets/vendor/css/responsive.css" />
  <link rel="stylesheet" href="assets/vendor/css/jquery.mCustomScrollbar.min.css" />
  <link rel="stylesheet" href="assets/vendor/css/font-awesome.css" />
  <link rel="stylesheet" href="assets/vendor/css/fancybox.min.css" />

  <!-- Favicon -->
  <link rel="icon" href="assets/vendor/images/fevicon.png" type="image/gif" />

  <style>
    #myCarousel, .banner_main {
      margin-bottom: 0 !important;
      padding-bottom: 0 !important;
    }
    footer, footer .copyright {
      margin-top: 0 !important;
    }
    .toggle-password {
      position: absolute;
      right: 10px;
      top: 36px;
      border: none;
      background: none;
      color: #666;
      cursor: pointer;
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header>
    <div class="header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 logo_section">
            <div class="full">
              <div class="center-desk">
                <div class="logo">
                  <a href="#">
                    <img src="assets/vendor/images/logo.png" alt="Logo Cooperar" />
                    <span style="font-size: 26px">Cooperar</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
            <ul class="btn">
              <li class="nav-item">
                <a href="login.php">Iniciar sesión</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Formulario de cambio -->
  <div class="wrapper">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="logo text-center mb-4">
          <img src="https://img.icons8.com/?size=100&id=40734&format=png&color=000000"
               alt="Icono usuario" class="img-fluid" style="max-width: 100px;" />
        </div>

        <form method="POST" action="../controllers/force_password_change.php">
          <div class="mb-3 position-relative">
            <label for="new_password" class="form-label">Nueva contraseña</label>
            <input type="password" name="new_password" id="new_password" class="form-control" required minlength="6" />
            <button type="button" class="toggle-password" data-target="new_password">
              <i class="fa fa-eye"></i>
            </button>
          </div>

          <div class="mb-3 position-relative">
            <label for="confirm_password" class="form-label">Confirmar contraseña</label>
            <input type="password" name="confirm_password" id="confirm_password" class="form-control" required minlength="6" />
            <button type="button" class="toggle-password" data-target="confirm_password">
              <i class="fa fa-eye"></i>
            </button>
          </div>

          <button type="submit" class="btn btn-primary w-100 mb-3">Guardar nueva contraseña</button>

          <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger text-center">
              <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="assets/vendor/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelectorAll('.toggle-password').forEach(button => {
      button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.target);
        const icon = button.querySelector('i');
        if (input.type === 'password') {
          input.type = 'text';
          icon.classList.remove('fa-eye');
          icon.classList.add('fa-eye-slash');
        } else {
          input.type = 'password';
          icon.classList.remove('fa-eye-slash');
          icon.classList.add('fa-eye');
        }
      });
    });
  </script>
</body>
</html>
