<?php
require_once __DIR__ . "/../config/db.php";

$categories = $conn->query("
    SELECT * FROM categories 
    ORDER BY name ASC
");
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light px-4">

    
    <a class="navbar-brand d-flex align-items-center gap-2" href="/lu_Insights/index.php">
    
    <img src="/lu_Insights/assets/img/lu.png"
         alt="LU Blog"
         style="height:40px;">

    <span style="font-weight:600; font-size:18px; opacity: .8;">
        LU Insights
    </span>

</a>

    
    <div class="mx-auto">
        <ul class="navbar-nav flex-row gap-4 align-items-center">

            <li class="nav-item">
                <a class="nav-link" href="/lu_Insights/index.php">Home</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/lu_Insights/contact.php">Contact</a>
            </li>

            <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    My Blog
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="/lu_Insights/create_post.php">
                            Create Post
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="/lu_Insights/my_posts.php">
                            My Posts
                        </a>
                    </li>
                </ul>
            </li>
            <?php endif; ?>

            
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    Categories
                </a>
                <ul class="dropdown-menu">
                    <?php while($cat = $categories->fetch_assoc()): ?>
                        <li>
                            <a class="dropdown-item"
                               href="/lu_Insights/category.php?id=<?= $cat['id'] ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </li>

        </ul>
    </div>

    
    <?php if (isset($_SESSION['user_id'])): ?>

        
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none"
               data-bs-toggle="dropdown">

                <img src="/lu_Insights/assets/img/<?= $_SESSION['profile_image'] ?? 'default.jpg' ?>"
                     class="rounded-circle"
                     style="width:40px; height:40px; object-fit:cover;">
            </a>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>
                    <a class="dropdown-item" href="/lu_Insights/profile.php">
                        My Account
                    </a>
                </li>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li>
                        <a class="dropdown-item" href="/lu_Insights/admin/dashboard.php">
                            Admin Panel
                        </a>
                    </li>
                <?php endif; ?>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <a class="dropdown-item text-danger"
                       href="/lu_Insights/auth/logout.php">
                        Sign Out
                    </a>
                </li>

            </ul>
        </div>

    <?php else: ?>

        
        <div class="d-flex gap-2">
            <a href="/lu_Insights/auth/login.php" class="btn btn-outline-primary btn-sm">
                Login
            </a>

            <a href="/lu_Insights/auth/register.php" class="btn btn-primary btn-sm">
                Register
            </a>
        </div>

    <?php endif; ?>

</nav>