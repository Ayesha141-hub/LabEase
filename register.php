<?php
require 'assets/connection.php';

if (isset($_POST['btn'])) {

  if ($connect) {
    $query = ("insert into users (username,email,pass) values ('" . $_POST['un'] . "','" . $_POST['em'] . "','" . password_hash($_POST['pass'], PASSWORD_DEFAULT) . "')");
    $result = mysqli_query($connect, $query);
    if ($result) {
      echo "
      <script>
  alert('account registered succesfully');
  window.location.href='login.php'
</script>";
    }
  }

}


?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LabEase/register.com</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <?php
require './assets/csslink.php'
?>
</head>

<body style="background-color: hsl(0, 0%, 96%)">
<?php
require './assets/nav.php'
?>


  <!-- Section: Design Block -->
  <section class="">
    <!-- Jumbotron -->
    <div class="px-4 py-5 px-md-5 text-center text-lg-start" style="background-color: hsl(0, 0%, 96%)">
      <div class="container">
        <div class="row gx-lg-5 align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0">
            <h1 class="my-5 display-3 fw-bold ls-tight">
              The best offer <br />
              <span class="text-primary">for your business</span>
            </h1>
            <p style="color: hsl(217, 10%, 50.8%)">
              Lorem ipsum dolor sit amet consectetur adipisicing elit.
              Eveniet, itaque accusantium odio, soluta, corrupti aliquam
              quibusdam tempora at cupiditate quis eum maiores libero
              veritatis? Dicta facilis sint aliquid ipsum atque?
            </p>
          </div>

          <div class="col-lg-6 mb-5 mb-lg-0">
            <div class="card">
              <div class="card-body py-5 px-md-5">
                <form method="post">
                  <!-- 2 column grid layout with text inputs for the first and last names -->
                  <div class="row">
                    <div class=" mb-4">
                      <div data-mdb-input-init class="form-outline ">
                      <label class="form-label" for="form3Example1">Username</label>
                        <input type="text" id="form3Example1" class="form-control" name="un" />
                      </div>
                    </div>

                  </div>

                  <!-- Email input -->
                  <div data-mdb-input-init class="form-outline mb-4">
                  <label class="form-label" for="form3Example3">Email address</label>
                    <input type="email" id="form3Example3" class="form-control" name="em" />
                  </div>

                  <!-- Password input -->
                  <div data-mdb-input-init class="form-outline mb-4">
                  <label class="form-label" for="form3Example4">Password</label>
                    <input type="password" id="form3Example4" class="form-control" name="pass" />
                  </div>



                  <!-- Submit button -->
                  <button name="btn" type="submit" data-mdb-button-init data-mdb-ripple-init
                    class="btn btn-primary btn-block mb-4">
                    Register
                  </button>

                  <!-- Register buttons -->
                  <div class="text-center">
                  <p>or <a href="login.php" style="color: #2E86AB;">Login</a></p>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Jumbotron -->
  </section>
  <!-- Section: Design Block -->
  <?php
   require './assets/foot.php';
   ?>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
    <?php
    require './assets/jslink.php';
   ?>
</body>

</html>