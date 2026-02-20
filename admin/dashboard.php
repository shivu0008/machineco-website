<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("layout.php");


$productCount =
    mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];

$galleryCount =
    mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM gallery"))['total'];

$careerCount =
    mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM career_applications"))['total'];

$contactCount =
    mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contact_messages"))['total'];

   

?>






<div class="main">

    <div class="topbar">

        <h4>Dashboard</h4>

        <div>

            Welcome, <b><?php echo $_SESSION['admin']; ?></b>

        </div>

    </div>


    <div class="row g-4">

        <!-- PRODUCTS -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card-box h-100">
                <h5>Products</h5>
                <div class="stat"><?php echo $productCount; ?></div>
                <a href="products.php" class="btn btn-info btn-sm mt-2">Manage</a>
            </div>
        </div>

        <!-- PARTNERS -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card-box h-100">
                <h5>Partners</h5>

                <div class="stat">
                    <?php
                    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM partners");
                    $row = mysqli_fetch_assoc($result);
                    echo $row['total'];
                    ?>
                </div>

                <a href="partners.php" class="btn btn-info btn-sm mt-2">
                    Manage
                </a>

            </div>
        </div>

        <!-- GALLERY -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card-box h-100">
                <h5>Gallery</h5>
                <div class="stat"><?php echo $galleryCount; ?></div>
                <a href="gallery.php" class="btn btn-info btn-sm mt-2">Manage</a>
            </div>
        </div>

        <!-- APPLICATIONS -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card-box h-100">
                <h5>Applications</h5>
                <div class="stat"><?php echo $careerCount; ?></div>
                <a href="career.php" class="btn btn-info btn-sm mt-2">View</a>
            </div>
        </div>

        <!-- MESSAGES -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card-box h-100">
                <h5>Messages</h5>
                <div class="stat"><?php echo $contactCount; ?></div>
                <a href="contact.php" class="btn btn-info btn-sm mt-2">View</a>
            </div>
        </div>

    </div>
</div>

<style>
    .card-box {

        min-height: 140px;

        display: flex;

        flex-direction: column;

        justify-content: center;

    }

    .card-box {

        animation: fadeInUp 0.5s ease;

    }

    @keyframes fadeInUp {

        from {

            opacity: 0;
            transform: translateY(20px);

        }

        to {

            opacity: 1;
            transform: translateY(0);

        }

    }
</style>

<?php include("layout/footer.php"); ?>