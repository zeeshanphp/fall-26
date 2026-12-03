<?php

include 'includes/header.php';
if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
} else {
    $role = "";
}
?>
<section class="py-5 border-bottom bg-white">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning mb-2">Digital &amp; Physical Catalog</span>
                <h1 class="display-6 fw-bold text-primary mb-3">
                    Discover, Request &amp; Manage Books Effortlessly
                </h1>
                <p class="lead text-secondary mb-4">
                    Search books by title, author, or category, submit borrow requests online,
                    and track due dates or staff issue/return workflows in one place.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="books.php" class="btn btn-primary btn-lg mx-3">Browse Books</a>
                    <?php if ((isset($_SESSION['user_id'])) && $role = "user") { ?>
                        <a href="my_books.php" class="btn btn-outline-primary btn-lg">My Borrowed Books</a>
                    <?php } else { ?>
                        <a href="register.php" class="btn btn-outline-primary btn-lg">Create Account</a>
                    <?php } ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-primary">
                    <div class="card-header bg-primary">
                        <h5 class="mb-0">Quick Book Search</h5>
                    </div>
                    <div class="card-body">
                        <form action="books.php" method="GET" class="row g-2">
                            <div class="col-12">
                                <label class="form-label">Title or Author</label>
                                <input type="text" name="search" class="form-control"
                                    placeholder="e.g. Atomic Habits, James Clear">
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-success w-100">Search Catalog</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="h4 fw-bold text-primary mb-4">How It Works</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">1. Search &amp; Request</h5>
                        <p class="card-text text-secondary">
                            Find available books across categories and send a borrow request with a single click.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-warning">
                    <div class="card-body">
                        <h5 class="card-title text-warning">2. Staff Approval &amp; Issue</h5>
                        <p class="card-text text-secondary">
                            Library staff reviews pending requests, sets due dates, issues copies, or rejects invalid requests.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-success">
                    <div class="card-body">
                        <h5 class="card-title text-success">3. Track &amp; Return</h5>
                        <p class="card-text text-secondary">
                            Monitor issued and overdue items easily, then record returns to restore available book stock.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include 'includes/footer.php' ?>