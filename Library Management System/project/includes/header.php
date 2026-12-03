<?php
include 'db.php';
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>LIBRARY MANAGMENT SYSTEM</title>
    <!-- <link rel="stylesheet" href="css/materialize.css" type="text/css"> -->

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css">

    <style>
        tr {
            border-bottom: 0px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>

</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 px-0">
                <ul class="nav nav-fill bg-primary py-2">
                    <li class="nav-item"><a href="index.php" class="nav-link text-white">Home</a></li>
                    <li class="nav-item"><a href="books.php" class="nav-link text-white">Books</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Categories
                        </a>
                        <ul class="dropdown-menu bg-primary">
                            <?php
                            $result = mysqli_query($conn, "SELECT * FROM categories");
                            while ($row = mysqli_fetch_array($result)) {  ?>
                                <li class="nav-item"><a class="dropdown-item nav-link text-white" href="categories.php?category=<?php echo $row['catname'] ?>"><?php echo $row['catname'] ?></a></li>
                            <?php } ?>
                        </ul>
                    </li>

                    <?php if (empty($_SESSION['user_id'])) { ?>
                        <li class="nav-item"><a href="contact.php" class="nav-link text-white">Contact Us</a></li>
                        <li class="nav-item"><a href="about.php" class="nav-link text-white">About Us</a></li>
                        <li class="nav-item"><a href="register.php" class="nav-link text-white">Register</a></li>
                        <li class="nav-item"><a href="login.php" class="nav-link text-white">Login</a></li>
                    <?php } else { ?>
                        <li class="nav-item"><a class="text-white nav-link text-white" href="my_books.php">My Books</a></li>
                        <li class="nav-item"><a href="logout.php" class="nav-link text-white">Logout</a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>