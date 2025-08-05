<?php
// create_product.php
// This file allows users to create a product with specific input requirements.
// The category is optional, the price field accepts text input, and the description can be empty.
// The form will be submitted via POST even if there are JavaScript validation errors.

include 'header.php';
?>
<div class="flex-1 flex flex-col">
    <main class="container mx-auto flex flex-1 items-center">
        <!-- Colonne left -->
        <aside class="hidden md:flex flex-col items-center justify-center w-1/3 pr-8">
            <img src="assets/logo.png" alt="Logo ArtisanConnect" class="w-32 mb-8" />
            <p class="text-red-500 text-center text-lg font-montserrat leading-tight">
                <?php if (!empty($error)) echo $error; ?>
            </p>
        </aside>
        <!-- Colonne right -->
        <section class="flex-1 max-w-xl w-full mx-auto bg-white rounded-lg shadow p-8">
            <h1 class="font-montserrat text-3xl font-bold mb-8">Créer un produit</h1>
            <form action="product.php" method="POST" id="createProductForm" enctype="multipart/form-data" class="space-y-5">
                <div>
                    <label for="name" class="block text-xs font-bold text-white bg-brun px-2 py-1 rounded-t uppercase tracking-wider">Nom du produit</label>
                    <input type="text" id="name" name="name"
                        class="block w-full px-4 py-2 rounded-b border-0 bg-brun text-white placeholder-white focus:ring-2 focus:ring-taupe transition"
                        placeholder="Nom..." required>
                    <span id="error-name" class="text-red-500 text-xs"></span>
                </div>
                <div>
                    <label for="description" class="block text-xs font-bold text-white bg-brun px-2 py-1 rounded-t uppercase tracking-wider">Description</label>
                    <textarea id="description" name="description"
                        class="block w-full px-4 py-2 rounded-b border-0 bg-brun text-white placeholder-white focus:ring-2 focus:ring-taupe transition"
                        placeholder="Description (optionnel)"></textarea>
                    <span id="error-description" class="text-red-500 text-xs"></span>
                </div>
                <div>
                    <label for="category" class="block text-xs font-bold text-white bg-brun px-2 py-1 rounded-t uppercase tracking-wider">Catégorie</label>
                    <div class="relative">
                        <input type="text" id="category" name="category"
                            class="block w-full px-4 py-2 rounded-b border-0 bg-brun text-white placeholder-white focus:ring-2 focus:ring-taupe transition pr-8"
                            placeholder="Catégorie...">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg width="20" height="20" fill="currentColor" class="text-black"><path d="M5 8l5 5 5-5"/></svg>
                        </span>
                    </div>
                    <span id="error-category" class="text-red-500 text-xs"></span>
                </div>
                <div>
                    <label for="price" class="block text-xs font-bold text-white bg-brun px-2 py-1 rounded-t uppercase tracking-wider">Prix</label>
                    <input type="text" id="price" name="price"
                        class="block w-full px-4 py-2 rounded-b border-0 bg-brun text-white placeholder-white focus:ring-2 focus:ring-taupe transition"
                        placeholder="0,00" required>
                    <span id="error-price" class="text-red-500 text-xs"></span>
                </div>
                <div>
                    <label for="stock" class="block text-xs font-bold text-white bg-brun px-2 py-1 rounded-t uppercase tracking-wider">Stock</label>
                    <input type="number" id="stock" name="stock"
                        class="block w-full px-4 py-2 rounded-b border-0 bg-brun text-white placeholder-white focus:ring-2 focus:ring-taupe transition"
                        placeholder="Quantité..." required>
                    <span id="error-stock" class="text-red-500 text-xs"></span>
                </div>
                <div>
                    <label for="photo" class="block text-xs font-bold text-white bg-brun px-2 py-1 rounded-t uppercase tracking-wider">Photo</label>
                    <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png"
                        class="block w-full px-4 py-2 rounded-b border-0 bg-brun text-white focus:ring-2 focus:ring-taupe transition" />
                    <span id="error-photo" class="text-red-500 text-xs"></span>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 py-2 bg-brun text-white font-bold rounded uppercase tracking-wider hover:bg-taupe transition">Enregistrer</button>
                    <a href="product.php"
                        class="flex-1 py-2 bg-white border-2 border-brun text-brun font-bold rounded uppercase tracking-wider text-center hover:bg-beige transition">Annuler</a>
                </div>
            </form>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</div>
<script src="js/app.js"></script>