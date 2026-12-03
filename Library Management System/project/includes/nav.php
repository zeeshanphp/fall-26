<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-fill nav-bg py-2">
                <li class="nav-item"><a href="index.php" class="nav-link nav-color">HOME</a></li>
                <li class="nav-item"><a href="books.php" class="nav-link nav-color">BOOKS</a></li>
                <li class="nav-item"><a href="search.php" class="nav-link nav-color">SEARCH</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link nav-color">CONTACT US</a></li>
                <li class="nav-item"><a href="about.php" class="nav-link nav-color">ABOUT US</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle nav-color" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        MODULES
                    </a>
                    <ul class="dropdown-menu nav-bg">
                        <li class="nav-item"><a class="dropdown-item nav-link text-white" href="Admin/">Admin</a></li>
                        <li class="nav-item"><a class="dropdown-item nav-link text-white" href="Seller/">Seller</a></li>

                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle nav-color" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        CATEGORIES
                    </a>
                    <ul class="dropdown-menu nav-bg">
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM categories");
                        while ($row = mysqli_fetch_array($result)) {  ?>
                            <li class="nav-item"><a class="dropdown-item nav-link text-white" href="<?php echo $row['catname'] ?>.php"><?php echo $row['catname'] ?></a></li>
                        <?php } ?>
                    </ul>
                </li>
                <?php if (empty($_SESSION['buyerId'])){ ?>
                    <li class="nav-item"><a href="register.php" class="nav-link nav-color">REGISTER</a></li>
                    <li class="nav-item"><a href="login.php" class="nav-link nav-color">LOGIN</a></li>
                <?php } else{ ?>
                    <li class="nav-item"><a class="text-white nav-link nav-color" href="orders.php">ORDERS</a></li>
                    <li class="nav-item"><a href="logout.php" class="nav-link nav-color">LOGOUT</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>