<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user'] != 'customer') {
    header('location: ../index.html');
    exit;
}

require_once '../classes/database.php';

$db = new Database();
$pdo = $db->connect();

if (isset($_GET['incubatorNo'])) {
    $_SESSION['incubatorNo'] = $_GET['incubatorNo'];
}

$week = $_GET['week'] ?? '1st Week';

// Map week names to the day offset
$weekOffsets = [
    '1st Week' => 6,
    '2nd Week' => 13,
    '3rd Week' => 20,
];

// Calculate the target date based on the week selected
$dayOffset = $weekOffsets[$week] ?? 7; // Default to 1st week if not matched

// Fetch the start_date from the calendar table for the specific incubator
$incubatorNo = $_SESSION['incubatorNo'];
$query = "SELECT start_date FROM calendar WHERE incubatorNo = :incubatorNo LIMIT 1";
$stmt = $pdo->prepare($query);
$stmt->execute(['incubatorNo' => $incubatorNo]);
$startDate = $stmt->fetchColumn();

$image = false;

if ($startDate) {
    // Calculate the target date for the image
    $targetDate = date('Y-m-d', strtotime($startDate . " +$dayOffset days"));
    // Fetch the image for the calculated date
    $imageQuery = "SELECT annotated_image FROM fertility_status WHERE incubatorNo = :incubatorNo AND DATE(detection_date) = :targetDate LIMIT 1";
    $imageStmt = $pdo->prepare($imageQuery);
    $imageStmt->execute(['incubatorNo' => $incubatorNo, 'targetDate' => $targetDate]);
    $image = $imageStmt->fetchColumn();

    // Debugging output: print image data
    if ($image) {
    } else {
    }
} else {
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Intelli-Egg</title>
  <link rel="icon" type="image/x-icon" href="../images/logo-home.png">
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../vendor/aos/aos.css" rel="stylesheet">
  <link href="../vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="../css/main.css" rel="stylesheet">
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      background-color: #FDD9A4;
    }

    .image-container {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 20px;
      border: 5px solid #FFA458;
      border-radius: 10px;
      padding: 10px;
      background-color: white;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    }

    .image-container img {
      max-width: 100%;
      max-height: 100%;
      border-radius: 5px;
      width:100%;
    }
  </style>
</head>

<body class="index-page">
  <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px; background-color: #A27C5A; margin: 0;">
    <div style="display: flex; align-items: center; justify-content: center; flex-grow: 1;">
      <img src="../images/logo-home.png" alt="logo" style="width: 60px; height: 30px; margin-right: 10px;">
      <h3 style="color: #FFA458; margin: 0;">Intelli-Egg</h3>
    </div>
  </div>
  <header id="header" class="header d-flex flex-column justify-content-center">
    <i class="header-toggle d-xl-none bi bi-list"></i>
    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="home.php?incubatorNo=<?php echo $incubatorNo; ?>" class="active"><i class="bi bi-house navicon"></i><span>Home</span></a></li>
        <li><a href="calendar.php?incubatorNo=<?php echo $incubatorNo; ?>"><i class="bi bi-calendar-check navicon"></i><span>Calendar</span></a></li>
        <li><a href="temp_humid.php?incubatorNo=<?php echo $incubatorNo; ?>"><i class="bi bi-thermometer navicon"></i><span>Temp & Humid</span></a></li>
        <li><a href="camera.php?incubatorNo=<?php echo $incubatorNo; ?>"><i class="bi bi-camera-fill navicon"></i><span>Camera</span></a></li>
        <li><a href="settings.php?incubatorNo=<?php echo $incubatorNo; ?>"><i class="bi bi-gear-fill navicon"></i><span>Settings</span></a></li>
        <li><a href="#" id="logoutLink"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a></li>
      </ul>
    </nav>
  </header>

  <main class="main">
    <div class="container">
      <h2 style="color:#FFA458; background-color:white; border-radius:50px; padding:5px 20px 5px 20px;text-align:center;margin-top:5%;">Egg Fertility - <?php echo htmlspecialchars($week); ?></h2>
      <?php if ($image): ?>
        <div class="image-container">
          <img src="data:image/png;base64,<?php echo base64_encode($image); ?>" alt="Camera Image">
        </div>
      <?php else: ?>
        <div class="col text-center" style="grid-column: 1 / -1; grid-row: 1;">
          No image for this date yet.
        </div>
      <?php endif; ?>
    </div>
  </main>

  <script src="../vendor/waypoints/noframework.waypoints.js"></script>
  <script src="../vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="../vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="../vendor/swiper/swiper-bundle.min.js"></script>
  <script>
    const logoutLink = document.getElementById('logoutLink');
    logoutLink.addEventListener('click', (event) => {
      event.preventDefault();
      Swal.fire({
        title: "Log out?",
        text: "Are you sure you want to log out?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "../logout.php";
        }
      });
    });
  </script>
</body>
</html>