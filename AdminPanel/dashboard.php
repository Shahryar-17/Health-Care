<?php
session_start();
// Check if the user is logged in AND is an administrator
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
//     header("Location: AdminPanel/dashboard.php");
//     exit();
// }

include 'includes/header.php';
?>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-secondary rounded h-100 p-4">
                <p>This is the admin dashboard. You have special permissions here.</p>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>