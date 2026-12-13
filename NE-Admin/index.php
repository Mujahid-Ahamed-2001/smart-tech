<!DOCTYPE html>
<html lang="en">
  <head>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta -->
    <meta name="description" content="">
    <meta name="author" content="Next Edge Solution">

    <!-- Favicon -->
     <link rel="shortcut icon" href="../Assets/images/logo/favicon.png">
    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" href="../Assets/images/logo/favicon.png">
    <title><?= $title ?? 'Smart Tech Solutions | NE Admin' ?></title>

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="./lib/remixicon/fonts/remixicon.css">

    <!-- Template CSS -->
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/login.css">
    <link rel="stylesheet" href="./assets/css/toastr.min.css">
    <link rel="stylesheet" href="./assets/izimodal/iziModal.min.css">
  </head>
  <body class="page-sign">
    <div class="card card-sign">
      <div class="card-header">
        <a href="./" class="header-logo mb-4">
          <img src="../Assets/images/logo/smart-tech-logo.webp" alt="">
        </a>
        <h3 class="card-title">Login</h3>
      </div><!-- card-header -->
      <div class="card-body">
        <form action="./Controllers/User.php?condition=login" method="post" id="login-form">
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="text" class="form-control" name="userName" placeholder="Enter your email address" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="password-wrapper">
                <input type="password" class="form-control password-input" name="password" id="password" placeholder="Enter your password" required>
                <button type="button" class="password-toggle" id="togglePassword">
                    <i class="ri-eye-line"></i>
                </button>
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-sign" id="login-btn">
              <span class="btn-text">Login</span>
              <span class="btn-loader" style="display: none;">
                  <i class="ri-loader-4-line ri-spin"></i> Please wait...
              </span>
          </button> 
        </form>        
      </div><!-- card-body -->
    </div><!-- card -->
    <script src="./lib/jquery/jquery.min.js"></script>
    <script src="./lib/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/jquery/toastr.min.js"></script>
    <script src="./assets/izimodal/izimodal.min.js"></script>
    <script src="./assets/jquery/login.js"></script>
    <script>
      'use script'

      var skinMode = localStorage.getItem('skin-mode');
      if(skinMode) {
        $('html').attr('data-skin', 'dark');
      }
    </script>
  </body>
</html>
