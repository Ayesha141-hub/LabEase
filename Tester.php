<?php
require 'assets/connection.php';

if (isset($_POST['btn'])) {

  if ($connect) {
    $query = ("insert into testers (T_name,T_email) values ('" . $_POST['un'] . "','" . $_POST['em'] . "')");
    $result = mysqli_query($connect, $query);
    if ($result) {

    }
  }

}

if ($connect) {
	$query1 = ("select * from testers");
	$res = mysqli_query($connect, $query1);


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

  <title>LabEase/tester.com</title>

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
        <a href="dashboard.php">
          <i class='bx bxs-dashboard'></i>
          <span class="text">Dashboard</span>
        </a>
      </li>
      </li>
      <li class="active">
        <a href="tester.php">
          <i class='bx bxs-group'></i>
          <span class="text">Add tester</span>
        </a>
      </li>
      <li class="">
        <a href="status.php">
          <i class='bx bxs-group'></i>
          <span class="text">Appointment</span>
        </a>
      </li>
      <li class="">
        <a href="index.php">
          <i class='bx bxs-group'></i>
          <span class="text">Index</span>
        </a>
      </li>
    </ul>
    <ul class="side-menu">
		<li>
				<a href="logout.php" class="logout">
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
              <a class="active" href="#">tester</a>
            </li>
          </ul>
        </div>

      </div>


      <ul class="box-info">
				<li>
					<i class='bx bxs-group'></i>
					<span class="text">
						<h3></h3>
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
            <input type="text" name="un" >
            <br>
            <label for="">Email</label>
            <br>
            <input type="text" name="em">
            <br>
            <button type="submit" value="Register" name='btn'>Add</button>
          </form>
        </div>

      </div>

      <div class="table-data">
				<div class="order">
					<div class="head">
						<h3>Users Dashboard</h3>
						<i class='bx bx-search'></i>
						<i class='bx bx-filter'></i>
					</div>
					<table>
						<thead>
							<tr>
                            <th>Tester ID</th>
								<th>Testers</th>
								<th>Email</th>
							</tr>
						</thead>
						<tbody>
							<?php
							if ($res) {
								while ($data = mysqli_fetch_assoc($res)) {
									echo '
								<tr>
								<td>
									<img src="img/profile-user-icon-isolated-on-white-background-eps10-free-vector.jpg">
									<p>' . $data['T_ID'] . '</p>
								</td>
								<td>' . $data['T_name'] . '</td>
								<td>' . $data['T_email'] . '</td>
							</tr>';
								}

							}

							?>
			

						</tbody>
					</table>
				</div>

			</div>
    </main>
    <!-- MAIN -->
  </section>
  <!-- CONTENT -->


  <script src="script.js"></script>
</body>

</html>