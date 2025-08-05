<?php
// dashboard.php
// This file displays key performance indicators (KPIs) for the application.
// It includes a heading and a canvas for sales chart visualization.

include 'header.php';
?>
<div class="flex-1 flex flex-col">
    <main class="container mx-auto flex flex-1">
        <!-- logo -->
        <aside class="hidden md:flex flex-col justify-start items-center pt-8 w-1/4 min-w-[220px]">
            <img src="assets/logo.png" alt="ArtisanConnect" class="w-40 mb-6" />
        </aside>
        <section class="flex-1 px-2 md:px-8 py-8">
            <h1 class="font-montserrat text-3xl font-bold mb-8 text-center">Tableau de Bord</h1>
            <!-- KPI grid -->
            <div class="grid gap-6 grid-cols-1 md:grid-cols-2 max-w-2xl mx-auto mb-8">
                <div class="bg-brun text-white rounded p-6 text-center uppercase font-montserrat font-bold text-sm tracking-wide">
                    <div class="mb-2">Chiffres d'affaires du mois</div>
                    <div class="text-3xl font-bold not-italic normal-case">12K€</div>
                </div>
                <div class="bg-brun text-white rounded p-6 text-center uppercase font-montserrat font-bold text-sm tracking-wide">
                    <div class="mb-2">Commandes en cours</div>
                    <div class="text-3xl font-bold not-italic normal-case">25</div>
                </div>
                <div class="bg-brun text-white rounded p-6 text-center uppercase font-montserrat font-bold text-sm tracking-wide">
                    <div class="mb-2">Produit en rupture de stock</div>
                    <div class="text-3xl font-bold not-italic normal-case">12</div>
                </div>
                <div class="bg-brun text-white rounded p-6 text-center uppercase font-montserrat font-bold text-sm tracking-wide">
                    <div class="mb-2">Top produit</div>
                    <div class="text-lg font-bold not-italic normal-case">Lampe en boir REF:00000</div>
                </div>
            </div>
            <!-- selling chart -->
            <div class="bg-brun/90 rounded p-6 mt-4 max-w-3xl mx-auto">
                <div class="font-montserrat uppercase text-white font-bold mb-3 text-center text-sm tracking-wide">
                    Graphique : évolution des ventes
                </div>
                <img src="assets/graph.png" alt="">
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</div>