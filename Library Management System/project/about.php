<?php
include 'includes/header.php';
if (isset($_POST['contact_us'])) {
    $fullname = $_POST['fname'];
    $message = $_POST['message'];
    $email = $_POST['email'];
    $query = "INSERT INTO contactus(fullname,message,email) VALUES('$fullname' , '$message' , '$email')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Message Sent To Admin Of Website')</script>";
    }
}
?>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6 mt-3">
            <center>
                <h3>About Us</h3>
            </center>
            <p style="text-align: justify;">
                Libraries provide students, teachers, researchers, and other users with access to books and educational resources. However, managing books, users, borrowing records, returns, and overdue books through manual processes can be time-consuming and may result in inaccurate records. The proposed Online Library Management System aims to automate and streamline library operations through a centralized web-based platform.
                The system will allow library administrators to manage books, staff, and user records efficiently. Library staff will be able to issue and receive books, maintain borrowing records, and monitor overdue books. Users will be able to register, search for available books, borrow books, and view their borrowing history and due dates.
                The system will cater to three types of users, including Administrator, Staff, and User, providing them with the necessary tools to manage library resources and borrowing activities efficiently.

            </p>

        </div>
    </div>
</div>
</body>

</html>