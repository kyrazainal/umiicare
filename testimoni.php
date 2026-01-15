<?php
include "backend/config/database.php";
$result = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Testimoni Umicare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<!-- HEADER -->
<header class="header">
    <div class="logo">
        <img src="assets/logoumicare.jpg" alt="Umicare Logo">
        <h2>UMICARE</h2>
    </div>

    <nav>
        <a href="index.html">Home</a>
        <a href="company.html">Tentang Kami</a>
        <a href="galeri.html">Galeri</a>
        <a href="booking.html">Tempahan</a>
    </nav>
</header>

<!-- TESTIMONI -->
<div class="container">

    <div class="card">
        <h1>Testimoni Pelanggan Umicare</h1>
        <p class="booking-subtitle">
            Pengalaman pelanggan yang telah menggunakan perkhidmatan Umicare.
        </p>

        <div class="testimonial-grid">

            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <div class="testimonial-box">
                    <img src="assets/uploads/<?php echo $row['image']; ?>" alt="Testimoni Umicare">
                    <p>"<?php echo $row['message']; ?>"</p>
                    <h4>- <?php echo $row['name']; ?></h4>
                </div>
            <?php } ?>

        </div>
    </div>

</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 Umicare. All Rights Reserved.</p>
</footer>

</body>
</html>
