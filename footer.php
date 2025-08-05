<!-- This file contains the footer of the site with copyright information or additional links. -->
            
<footer class="relative bg-brun/90 mt-16 w-full">
    <div style="padding: 20px; text-align: center;">
        <p >&copy; <?php echo date("Y"); ?> Artisan Connect. Tous droits réservés.</p>
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
        <p>
            <a href="dashboard.php" >Tableau de bord</a> |
            <a href="create_product.php" >Créer un produit</a> |
            <a href="orders.php">Commandes</a>
        </p>
        <?php endif; ?>
    </div>
</footer>
