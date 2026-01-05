<?php
session_start(); // Add session start at the top
require 'assets/connection.php';

// Initialize variables
$data = [];

// Check if ID parameter exists and is valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid appointment ID");
}

$appointment_id = intval($_GET['id']);

if ($connect) {
    // Use prepared statement to prevent SQL injection
    $query1 = "SELECT * FROM appointment WHERE id = ?";
    $stmt = mysqli_prepare($connect, $query1);
    mysqli_stmt_bind_param($stmt, "i", $appointment_id);
    mysqli_stmt_execute($stmt);
    $res1 = mysqli_stmt_get_result($stmt);
    
    if ($res1 && mysqli_num_rows($res1) > 0) {
        $data = mysqli_fetch_assoc($res1);
    } else {
        die("Appointment not found");
    }
}

if (isset($_POST['btn'])) {
    if ($connect) {
        // Use prepared statement to prevent SQL injection
        $query = "UPDATE `appointment` SET `pass`=?, `fail`=?, `status`=?, `Tester`=? WHERE id=?";
        $stmt = mysqli_prepare($connect, $query);
        
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "ssssi", $_POST['pass'], $_POST['fail'], $_POST['status'], $_POST['service'], $appointment_id);
        
        if (mysqli_stmt_execute($stmt)) {
            header('Location: status.php');
            exit();
        } else {
            $error = "Update failed: " . mysqli_error($connect);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require './assets/csslink.php'; ?>

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <!-- My CSS -->
    <link rel="stylesheet" href="style.css">

    <title>LabEase/dashboard.com</title>

    <style>
        input, select {
            border: none;
            border-radius: 5px;
            width: 100%;
            height: 40px;
            font-size: 16px;
            padding: 2px;
            padding-left: 10px;
            background-color: #EEEEEE;
            font-weight: 400;
            margin-bottom: 15px;
        }

        input:focus, select:focus {
            border: none;
            outline: none;
            box-shadow: 0px 2px 4px 0px grey;
        }

        button {
            outline: none;
            border: none;
            margin-top: 10px;
            width: 130px;
            height: 50px;
            background-color: #3C91E6;
            border-radius: 5px;
            font-size: 20px;
            color: white;
            cursor: pointer;
        }
        
        button:hover {
            background-color: #2a7bc8;
        }
        
        .form-floating {
            margin-bottom: 15px;
        }
        
        .error {
            color: red;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #ffeeee;
            border-radius: 5px;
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
            <li class="active">
                <a href="#">
                    <i class='bx bxs-group'></i>
                    <span class="text">Update</span>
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
                            <a href="index.php">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li>
                            <a class="active" href="#">Update Appointment #<?php echo $appointment_id; ?></a>
                        </li>
                    </ul>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>Update Dashboard</h3>
                    </div>
                    <form action="" method="post">
                        <div class="col-sm-6">
                            <div class="form-floating">
                                <select class="form-select" id="service" name="service" required>
                                    <option value="">Select Tester</option>
                                    <?php
                                    if ($connect) {
                                        $query = "SELECT * FROM testers";
                                        $res = mysqli_query($connect, $query);
                                        if ($res && mysqli_num_rows($res) > 0) {
                                            while ($testerData = mysqli_fetch_assoc($res)) {
                                                $selected = ($data['Tester'] == $testerData['T_name']) ? 'selected' : '';
                                                echo "<option value='" . $testerData['T_name'] . "' $selected>" . $testerData['T_name'] . "</option>";
                                            }
                                        } else {
                                            echo "<option value=''>No testers available</option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <label for="service">Choose A Tester</label>
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="form-floating">
                                <input type="number" class="form-control" id="pass" name="pass" 
                                       placeholder="Pass" value="<?php echo htmlspecialchars($data['pass'] ?? ''); ?>" 
                                       min="0" required>
                                <label for="pass">Passed Quantity</label>
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="form-floating">
                                <input type="number" class="form-control" id="fail" name="fail" 
                                       placeholder="Fail" value="<?php echo htmlspecialchars($data['fail'] ?? ''); ?>" 
                                       min="0" required>
                                <label for="fail">Failed Quantity</label>
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="form-floating">
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="Completed" <?php echo (isset($data['status']) && $data['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                    <option value="In Progress" <?php echo (isset($data['status']) && $data['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="Pending" <?php echo (isset($data['status']) && $data['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Rejected" <?php echo (isset($data['status']) && $data['status'] == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                                <label for="status">Status</label>
                            </div>
                        </div>

                        <button type="submit" value="Update" name='btn'>Update</button>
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