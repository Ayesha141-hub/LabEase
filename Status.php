<?php
session_start();
require 'assets/connection.php';
if ($connect) {
	$query = ("select * from appointment  ");
	$res = mysqli_query($connect, $query);


}
if ($connect) {
	$query2 = ("SELECT COUNT(id) AS total_ids FROM appointment");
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

	<title>LabEase/status.com</title>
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
      <li>
        <a href="Tester.php">
          <i class='bx bxs-group'></i>
          <span class="text">Add tester</span>
        </a>
      </li>
      <li  class="active">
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
				<a href="#">
					<i class='bx bxs-cog'></i>
					<span class="text">Settings</span>
				</a>
			</li>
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
		<!-- NAVBAR -->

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
							<a class="active" href="#">Appointment</a>
						</li>
					</ul>
				</div>

			</div>

			<ul class="box-info">

				<li>
					<i class='bx bxs-group'></i>
					<span class="text">
						<h3><?php echo $data2['total_ids'] ?></h3>
						<p>Tasks</p>
					</span>
				</li>

			</ul>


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
								<th>Tester</th>
                                <th>User Email</th>
								<th>Test Type</th>
								<th>Quantity</th>
								<th>Passed</th>
								<th>Failed</th>
                                <th>Status</th>
                                <th>Update</th>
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
									<p>' . $data['Tester'] . '</p>
								</td>
                                <td>' .$data['email'].'</td>
								<td>' . $data['test'] . '</td>
								<td>' . $data['quantity'] . '</td>
                                <td>' . $data['pass'] . '</td>
                                <td>' . $data['fail'] . '</td>
                                <td>' . $data['status'] . '</td>
                                <td><a href="tupdate.php?id='.$data['id'].'"><span class="status completed">Update</span></a></td>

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
<?php
   require './assets/jslink.php'
   ?>
</html>