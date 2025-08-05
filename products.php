<?php
include 'header.php';

// Product data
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
?>

<div class="flex-1 flex flex-col">
    <main class="container mx-auto flex-1 pt-12 pb-12">
        <div class="flex-1 flex flex-col">
        <div class="flex justify-end mb-8">
            <a href="create_product.php"
               class="bg-brun text-white font-bold uppercase py-2 px-8 rounded tracking-wider shadow hover:bg-taupe transition">
                Ajouter un produit +
            </a>
        </div>
        <h1 class="font-montserrat text-3xl font-bold mb-10 text-center">Nos produits</h1>
        <div class="grid gap-10 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 max-w-6xl mx-auto">
            <?php foreach ($products as $product): ?>
            <div class="bg-brun rounded-2xl shadow-xl flex flex-col items-center p-8">
                <img src="<?php echo htmlspecialchars($product['photo']); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     class="w-60 h-60 object-cover rounded-xl bg-beige border border-beige shadow mb-6"
                     onerror="this.src='assets/produits/default.png'">
                <div class="text-beige text-sm uppercase tracking-wider font-semibold mb-2">
                    <?php echo htmlspecialchars($product['category']); ?>
                </div>
                <h2 class="font-montserrat text-2xl font-bold text-white mb-2 text-center">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h2>
                <div class="text-white text-base mb-4 text-center min-h-[48px]">
                    <?php echo htmlspecialchars($product['description']); ?>
                </div>
                <div class="flex items-center gap-4 mb-4">
                    <span class="text-xl font-bold text-white">
                        <?php echo number_format($product['price'], 2, ',', ' '); ?> €
                    </span>
                    <span class="bg-beige text-brun font-bold px-4 py-2 rounded text-base shadow">
                        <?php echo $product['stock']; ?> en stock
                    </span>
                </div>
                <a href="product.php?name=<?php echo urlencode($product['name']); ?>"
                   class="py-2 px-8 bg-taupe text-white font-bold rounded uppercase tracking-wider hover:bg-brun transition w-full text-center">
                    Voir la fiche
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</div>
