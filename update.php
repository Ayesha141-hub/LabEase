<?php
require 'assets/connection.php';
// var_dump($_GET);
if (isset($_POST['btn'])) {
  if ($connect) {
    $query = "UPDATE `users` SET username='" . $_POST['un'] . "', email='" . $_POST['em'] . "',Status='" . $_POST['s'] . "' WHERE U_ID=" . $_GET['id'];
    $res = mysqli_query($connect, $query);
    if ($res) {
      header('Location: index.php');
      exit(); // Always include exit after a header redirect
    } 
  }
}

if ($connect) {
	$query1 = ("select * from users WHERE U_ID=". $_GET['id'] ."");
	$res1 = mysqli_query($connect, $query1);
  $data = mysqli_fetch_assoc($res1);
}

if ($connect) {
	$query2 = ("SELECT COUNT(U_ID) AS total_ids FROM users");
	$res2 = mysqli_query($connect, $query2);
  $data2 = mysqli_fetch_assoc($res2);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Boxicons -->
  <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
  <!-- My CSS -->
  <link rel="stylesheet" href="style.css">


	<title>LabEase/dashboard.com</title>

  <style>
    input {
      border: none;
      border-radius: 5px;
      width: 500px;
      height: 40px;
      font-size: 20px;
      padding: 2px;
      padding-left: 10px;
      background-color: #EEEEEE;
      font-weight: 400px;
    }

    input:focus {
      border: none;
      outline: none;
      box-shadow: 0px 2px 4px 0px grey;
    }
    button{
        outline: none;
        border: none;
        margin-top: 10px;
        width: 130px;
        height: 50px;
        background-color: #3C91E6;
        border-radius: 5px;
        font-size: 20px;
        color: white;
    }
  </style>
</head>

<body>


  <!-- SIDEBAR -->
  <section id="sidebar">
    <a href="#" class="brand">
      <i class='bx bxs-smile'></i>
      <span class="text">AdminHub</span>
    </a>
    <ul class="side-menu top">
      <li>
        <a href="index.php">
          <i class='bx bxs-dashboard'></i>
          <span class="text">Dashboard</span>
        </a>
      </li>
      </li>
      <li class="active">
        <a href="#">
          <i class='bx bxs-group'></i>
          <span class="text">Update</span>
        </a>
      </li>
    </ul>
    <ul class="side-menu">
      <li>
        <a href="#" class="logout">
          <i class='bx bxs-log-out-circle'></i>
          <span class="text">Logout</span>
        </a>
      </li>
    </ul>
  </section>
  <!-- SIDEBAR -->



  <!-- CONTENT -->
  <section id="content">
    <!-- NAVBAR -->
    <nav>
      <i class='bx bx-menu'></i>
      <a href="#" class="nav-link">Categories</a>
      <form action="#">
        <div class="form-input">
          <input type="search" placeholder="Search...">
          <button type="submit" class="search-btn"><i class='bx bx-search'></i></button>
        </div>
      </form>
      <input type="checkbox" id="switch-mode" hidden>
      <label for="switch-mode" class="switch-mode"></label>

      <a href="#" class="profile">
        <img src="img/people.png">
      </a>
    </nav>
    <!-- MAIN -->
    <main>
      <div class="head-title">
        <div class="left">
          <h1>Dashboard</h1>
          <ul class="breadcrumb">
            <li>
              <a href="#">Dashboard</a>
            </li>
            <li><i class='bx bx-chevron-right'></i></li>
            <li>
              <a class="active" href="#">Update</a>
            </li>
          </ul>
        </div>

      </div>


      <ul class="box-info">
				<li>
					<i class='bx bxs-group'></i>
					<span class="text">
						<h3><?php echo $data2['total_ids'] ?></h3>
						<p>Users</p>
					</span>
				</li>
			</ul>



      <div class="table-data">
        <div class="order">
          <div class="head">
            <h3>Update Dashboard</h3>
          </div>
          <form action="#" method="post">
            <label for="">Username</label>
            <br>
            <input type="text" name="un" value="<?php echo $data['username'] ?? ''; ?>">
            <br>
            <label for="">Email</label>
            <br>
            <input type="text" name="em" value="<?php echo $data['email'] ?? ''; ?>">
            <br>
            <label for="">Status</label>
            <br>
            <input type="text" name="s" value="<?php echo $data['Status'] ?? ''; ?>">
            <br>
            <button type="submit" value="Register" name='btn'>Update</button>
          </form>
        </div>

      </div>
    </main>
    <!-- MAIN -->
  </section>
  <!-- CONTENT -->


  <script src="script.js"></script>
</body>

</html>