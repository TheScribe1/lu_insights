<?php
session_start();
require_once "config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<?php include "includes/navbar.php"; ?>

<div class="container mt-5">

    <h2 class="mb-4 text-center">Contact Us</h2>

    <div class="row g-4">

        
<div class="col-md-6">
    <div class="card shadow-sm h-100">
        <div class="card-body">

            <h5 class="mb-3">📞 Get in Touch</h5>

            <p class="mb-2">
                <strong>Email:</strong>
                <a href="mailto:admin@luinsights.com">
                    admin@luinsights.com
                </a>
            </p>

            <p class="mb-2">
                <strong>Phone:</strong>
                <a href="tel:+8801234567890">
                    +880 1234 567890
                </a>
            </p>

            <p class="mb-2">
                <strong>Location:</strong>
                <a href="https://www.google.com/maps?q=Leading+University+Sylhet" target="_blank">
                    Sylhet, Bangladesh
                </a>
            </p>

            <hr>

            <p class="text-muted mb-0">
                Feel free to contact us for any queries, suggestions, or support.
            </p>

        </div>
    </div>
</div>

        
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">

                    <h5 class="mb-3">🏫 University Info</h5>

                    <p class="mb-2">
                        Leading University<br>
                        Ragibnagar, South Surma<br>
                        Sylhet, Bangladesh
                    </p>

                    <hr>

                    <h6 class="mb-2">Office Hours</h6>
                    <p class="mb-0">
                        Sunday - Thursday: 9 AM - 5 PM<br>
                        Friday & Saturday: Closed
                    </p>

                </div>
            </div>
        </div>

        
        <div class="col-12">
    <div class="card shadow-sm">
        <div class="card-body text-center">

            <h5 class="mb-3">🌐 Follow Us</h5>

            <p class="mb-1">
                <a href="https://facebook.com/luinsights" target="_blank">
                    Facebook
                </a>
            </p>

            <p class="mb-1">
                <a href="https://instagram.com/luinsights" target="_blank">
                    Instagram
                </a>
            </p>

            <p class="mb-0">
                <a href="https://linkedin.com/school/leading-university" target="_blank">
                    LinkedIn
                </a>
            </p>

        </div>
    </div>
</div>

    </div>

</div>

<?php include "includes/footer.php"; ?>

</body>
</html>