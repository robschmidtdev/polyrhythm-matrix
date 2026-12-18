<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BS 5 Custom CSS (JS in Footer.php) -->
    <link rel="stylesheet" href="css/styles.css">
    <!-- Fontawesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/png" href="./glider.svg">
    <title>Alert Kid</title>
</head>
<body class="container mt-3">
    <div class="mt-4 mb-3 p-5 bg-primary text-center rounded">
        <h1 class="display-1">ALERT KID</h1>
        <h5>...MAKING YOUR THING AND A LIVING</h5>
    </div>

    <ul class="nav nav-tabs nav-justified mb-5">
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="index.php">
                ALERT KID
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'polyrythm-matrix.php' ? 'active' : '' ?>" href="polyrythm-matrix.php">
                POLYRHYTHM MATRIX
            </a>
        </li>
    </ul>