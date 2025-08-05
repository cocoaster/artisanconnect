<?php
include 'header.php';

// Product data
// This is a sample product data array. In a real application, this data would typically come from a database.
$products = [
    [
        'name' => 'Lampe artisanale',
        'description' => 'Lampe de chevet en bois recyclé, chaque pièce est unique et réalisée à la main. Douille E27, câble tissu. Fabrication locale.',
        'category' => 'Décoration',
        'price' => '49.90',
        'stock' => 7,
        'photo' => 'assets/produits/lampe.jpg'
    ],
    [
        'name' => 'Sac en lin naturel',
        'description' => 'Sac à main fait main, 100% lin, avec poche intérieure et anses renforcées. Lavable à 30°C. Couleur sable.',
        'category' => 'Accessoires',
        'price' => '35.00',
        'stock' => 3,
        'photo' => 'assets/produits/sac.jpg'
    ],
    [
        'name' => 'Tasse céramique',
        'description' => 'Tasse artisanale, émaillée à la main, contenance 25cl. Passe au lave-vaisselle et micro-ondes.',
        'category' => 'Cuisine',
        'price' => '14.00',
        'stock' => 15,
        'photo' => 'assets/produits/tasse.jpg'
    ],
];

// Randomly select a product to display
// In a real application, you would typically fetch this data from a database based on the product ID passed in the URL.
$product = $products[array_rand($products)];
?>

<div class="flex-1 flex flex-col">
    <main class="container mx-auto flex-1 pt-12 pb-12">
        <h1 class="font-montserrat text-3xl font-bold mb-10 text-center">Fiche Produit</h1>
        <div class="max-w-2xl mx-auto bg-brun rounded-2xl shadow-xl flex flex-col md:flex-row items-center md:items-start p-8 gap-8">
            <div class="flex-shrink-0 w-full md:w-1/2 flex justify-center">
                <img src="<?php echo htmlspecialchars($product['photo']); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     class="w-72 h-72 object-cover rounded-xl bg-beige border border-beige shadow"
                     onerror="this.src='assets/produits/default.png'">
            </div>
            <div class="flex flex-col w-full md:w-1/2">
                <div class="text-beige text-base uppercase tracking-wider font-semibold mb-2">
                    <?php echo htmlspecialchars($product['category']); ?>
                </div>
                <h2 class="font-montserrat text-3xl font-bold text-white mb-4">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h2>
                <div class="text-white text-lg mb-6">
                    <?php echo htmlspecialchars($product['description']); ?>
                </div>
                <div class="flex items-center gap-6 mb-6">
                    <span class="text-2xl font-bold text-white">
                        <?php echo number_format($product['price'], 2, ',', ' '); ?> €
                    </span>
                    <span class="bg-beige text-brun font-bold px-4 py-2 rounded text-base shadow">
                        <?php echo $product['stock']; ?> en stock
                    </span>
                </div>
                <div class="flex gap-4">
                    <a href="products.php" class="py-2 px-8 bg-white border-2 border-brun text-brun font-bold rounded uppercase tracking-wider text-center hover:bg-beige transition">
                        Retour
                    </a>
                    <button class="py-2 px-8 bg-taupe text-white font-bold rounded uppercase tracking-wider hover:bg-brun transition" disabled>
                        Ajouter au panier
                    </button>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</div>
