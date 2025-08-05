<!-- This file contains the header of the site with the logo and links to the pages. -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisan Connect</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <!-- Google Fonts : Montserrat & Open Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        montserrat: ['Montserrat', 'sans-serif'],
                        opensans: ['Open Sans', 'sans-serif']
                    },
                    colors: {
                        beige: '#f4ede0',
                        brun: '#A57D54',
                        taupe: '#8B6440'
                    }
                }
            }
        }
    </script>

</head>
<body class="min-h-screen flex flex-col bg-beige text-noir font-opensans">
    <?php
    
    $current = basename($_SERVER['SCRIPT_NAME']);

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
        <header class="bg-beige w-full px-8 py-3 flex items-center">
            <!-- Left column -->
            <div class="flex flex-col flex-none text-noir text-xs font-montserrat tracking-wider leading-tight">
                <a href="dashboard.php">
                    <img src="assets/logo-min.png" alt="Logo ArtisanConnect" class="w-32 mx-auto" />                    
                </a>
            </div>
            <!-- Center menu -->
            <nav class="flex-1 flex justify-center items-center gap-10">
                <a href="dashboard.php"
                    class="font-montserrat text-sm tracking-wide font-bold uppercase <?=
                        $current === 'dashboard.php'
                        ? 'text-taupe border-b-2 border-taupe'
                        : 'text-noir'
                    ?>">
                    TABLEAU DE BORD
                </a>
                <a href="products.php"
                    class="font-montserrat text-sm tracking-wide font-bold uppercase <?=
                        $current === 'products.php' || $current === 'product.php' || $current === 'create_product.php'
                        ? 'text-taupe border-b-2 border-taupe'
                        : 'text-noir'
                    ?>">
                    PRODUITS
                </a>
                <a href="orders.php"
                    class="font-montserrat text-sm tracking-wide font-bold uppercase <?=
                        $current === 'orders.php'
                        ? 'text-taupe border-b-2 border-taupe'
                        : 'text-noir'
                    ?>">
                    COMMANDES
                </a>
                <a href="logout.php"
                    class="font-montserrat text-sm tracking-wide font-bold uppercase <?=
                        $current === 'logout.php'
                        ? 'text-taupe border-b-2 border-taupe'
                        : 'text-noir'
                    ?>">
                    DECONNEXION
                </a>
            </nav>
            <!-- Right icon -->
            <div class="flex-none ml-6">
                <img src="assets/aide.png" alt="Aide" class="w-8 h-8" />
            </div>
        </header>
    <?php else :?>

    <!-- else  -->
    <header class="bg-beige w-full px-8 py-3 flex items-center">
        <div class="flex flex-col flex-none text-noir text-xs font-montserrat tracking-wider leading-tight">
            <img src="assets/logo-min.png" alt="Logo ArtisanConnect" class="w-32 mx-auto" />
        </div>
    </header>
    <?php endif; ?>
