<?php
session_start();
require 'assets/connection.php';

// Check if the user is logged in and has admin status
if (!isset($_SESSION['Status']) || $_SESSION['Status'] != 'Admin') {
    header('Location: login.php');
    exit(); // Ensure the script stops executing after the redirect
}

// Continue with database queries and other code...
if ($connect) {
    $query = "SELECT * FROM users ORDER BY 
              CASE 
                WHEN Status = 'admin' THEN 1
                WHEN Status = 'tester' THEN 2
                WHEN Status = 'user' THEN 3
                ELSE 4
              END";
    $res = mysqli_query($connect, $query);
}

if ($connect) {
    $query2 = "SELECT COUNT(U_ID) AS total_ids FROM users";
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
</head>

<body>


	<!-- SIDEBAR -->
	<section id="sidebar">
		<a href="#" class="brand">
			<i class='bx bxs-smile'></i>
			<span class="text">AdminHub</span>
		</a>
		<ul class="side-menu top">
			<li class="active">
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
							<a class="active" href="#">Home</a>
						</li>
					</ul>
				</div>

			</div>

			<ul class="box-info">
				<li>
					<i class='bx bxs-calendar-check'></i>
					<span class="text">
						<h3>1020</h3>
						<p>completed</p>
					</span>
				</li>
				<li>
					<i class='bx bxs-group'></i>
					<span class="text">
						<h3><?php echo $data2['total_ids'] ?></h3>
						<p>Users</p>
					</span>
				</li>
				<li>
					<i class='bx bxs-dollar-circle'></i>
					<span class="text">
						<h3>$2543</h3>
						<p>Total Sales</p>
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
								<th>Users</th>
								<th>Role</th>
								<th>Email</th>
								<th>Update</th>
								<th>Delete</th>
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
									<p>' . $data['username'] . '</p>
								</td>
								<td>' . $data['Status'] . '</td>
								<td>' . $data['email'] . '</td>
								<td><a href="update.php?id=' . $data['U_ID'] . '"><span class="status completed">Update</span></a></td>
								<td><a href="delete.php?id=' . $data['U_ID'] . '"><span class="status pending">Delete</span></a></td>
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