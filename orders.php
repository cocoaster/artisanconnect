<?php
include 'header.php';

$orders = [
    [
        'id' => 1,
        'client' => 'Dupond',
        'date' => '05/05/2025',
        'statut' => 'En attente',
        'total' => 45.90,
        'adresse' => '12 rue des Fleurs, Paris'
    ],
    [
        'id' => 2,
        'client' => 'Moreau',
        'date' => '23/05/2025',
        'statut' => 'Expédié',
        'total' => 23.30,
        'adresse' => '8 avenue de la Gare, Lyon'
    ],
    [
        'id' => 3,
        'client' => 'Poulain',
        'date' => '05/06/2025',
        'statut' => 'Livrée',
        'total' => 105.05,
        'adresse' => '35 bd St Michel, Marseille'
    ],
    [
        'id' => 4,
        'client' => 'Jason',
        'date' => '09/09/2025',
        'statut' => 'Annulée',
        'total' => 35.80,
        'adresse' => '21 rue Tronquée, Nantes'
    ],
    [
        'id' => 5,
        'client' => 'Bernard',
        'date' => '14/09/2025',
        'statut' => 'En attente',
        'total' => 67.40,
        'adresse' => '7 impasse des Lilas, Lille'
    ],
    [
        'id' => 6,
        'client' => 'Nguyen',
        'date' => '15/10/2025',
        'statut' => 'Livrée',
        'total' => 120.00,
        'adresse' => '45 avenue Pasteur, Toulouse'
    ],
    [
        'id' => 7,
        'client' => 'Lemoine',
        'date' => '28/10/2025',
        'statut' => 'Expédié',
        'total' => 88.99,
        'adresse' => '19 rue de la Liberté, Bordeaux'
    ],
    [
        'id' => 8,
        'client' => 'Martin',
        'date' => '04/11/2025',
        'statut' => 'En attente',
        'total' => 34.00,
        'adresse' => '2 place des Halles, Strasbourg'
    ],
    [
        'id' => 9,
        'client' => 'Leclerc',
        'date' => '17/11/2025',
        'statut' => 'Annulée',
        'total' => 59.50,
        'adresse' => '8 allée des Peupliers, Montpellier'
    ],
    [
        'id' => 10,
        'client' => 'Rousseau',
        'date' => '29/11/2025',
        'statut' => 'Expédié',
        'total' => 75.20,
        'adresse' => '33 avenue Jean Jaurès, Rennes'
    ],
    [
        'id' => 11,
        'client' => 'Dupuis',
        'date' => '10/12/2025',
        'statut' => 'Livrée',
        'total' => 99.00,
        'adresse' => '10 chemin des Ecoliers, Dijon'
    ],
    [
        'id' => 12,
        'client' => 'Petit',
        'date' => '16/12/2025',
        'statut' => 'En attente',
        'total' => 22.75,
        'adresse' => '5 rue du Faubourg, Nice'
    ],
];

// Filter orders based on search and status
$search = $_GET['search'] ?? '';
if ($search !== '') {
    $search_clean = str_replace('#', '', trim($search));
    $orders = array_filter($orders, function($o) use ($search_clean) {
        return strpos((string)$o['id'], $search_clean) !== false;
    });
}



// Filter by status
$statut = $_GET['statut'] ?? '';
if ($statut !== '') {
    if ($statut === 'En attente') {
        $orders = array_filter($orders, function($o) {
            return $o['statut'] === 'En attente' || $o['statut'] === 'Livrée';
        });
    } else {
        $orders = array_filter($orders, function($o) use ($statut) {
            return $o['statut'] === $statut;
        });
    }
}

?>
<div class="flex-1 flex flex-col">
    <main class="container mx-auto flex flex-1">
        <aside class="hidden md:flex flex-col items-center w-1/4 min-w-[220px] pt-4">
            <img src="assets/logo.png" alt="Logo ArtisanConnect" class="w-36 mb-8" />
            <form method="get" class="w-full flex flex-col gap-4 items-center">
                <input
                    type="text"
                    name="search"
                    placeholder="Recherche (#1, #2...)"
                    value="<?= htmlspecialchars($search) ?>"
                    class="w-full px-6 py-2 rounded bg-white border border-brun text-center font-montserrat font-bold uppercase text-brun tracking-wider shadow focus:ring-2 focus:ring-brun transition"
                >
                <select
                    name="statut"
                    class="w-full px-6 py-2 rounded bg-white border border-brun text-center font-montserrat font-bold uppercase text-brun tracking-wider shadow focus:ring-2 focus:ring-brun transition"
                >
                    <option value="">Filtrer par statut</option>
                    <option value="En attente" <?= $statut === 'En attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="Expédié" <?= $statut === 'Expédié' ? 'selected' : '' ?>>Expédié</option>
                    <option value="Livrée" <?= $statut === 'Livrée' ? 'selected' : '' ?>>Livrée</option>
                    <option value="Annulée" <?= $statut === 'Annulée' ? 'selected' : '' ?>>Annulée</option>
                </select>
                <button
                    type="submit"
                    class="w-full py-2 bg-[#FBB040] text-white font-montserrat font-bold uppercase rounded tracking-wider hover:bg-[#c28827] transition"
                >Recherche</button>
                <button
                    type="submit"
                    class="w-full py-2 bg-[#FBB040] text-white font-montserrat font-bold uppercase rounded tracking-wider hover:bg-[#c28827] transition"
                    name="filtre" value="1"
                >Filtre</button>
            </form>
        </aside>
        <section class="flex-1 px-2 md:px-8 pb-8">
            <h1 class="font-montserrat text-3xl font-bold mb-8 mt-4">Commandes</h1>
            <div class="bg-[#9C8C7A] rounded-t-md px-2 py-2 mb-2 max-w-3xl mx-auto text-center font-montserrat font-bold uppercase tracking-widest text-white text-base">
                Visualiser les commandes
            </div>
            <div class="overflow-x-auto">
                <table class="w-full max-w-3xl mx-auto text-center">
                    <thead>
                        <tr>
                            <th class="bg-[#FFE5BF] px-3 py-2 font-montserrat font-bold uppercase text-brun text-sm border-r border-white">ID</th>
                            <th class="bg-[#FFE5BF] px-3 py-2 font-montserrat font-bold uppercase text-brun text-sm border-r border-white">Client</th>
                            <th class="bg-[#FFE5BF] px-3 py-2 font-montserrat font-bold uppercase text-brun text-sm border-r border-white">Date</th>
                            <th class="bg-[#FFE5BF] px-3 py-2 font-montserrat font-bold uppercase text-brun text-sm border-r border-white">Statut</th>
                            <th class="bg-[#FFE5BF] px-3 py-2 font-montserrat font-bold uppercase text-brun text-sm border-r border-white">Total (€)</th>
                            <th class="bg-[#FFE5BF] px-3 py-2 font-montserrat font-bold uppercase text-brun text-sm">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="6" class="py-8 text-brun text-lg font-montserrat font-bold">Aucune commande trouvée</td>
                        </tr>
                        <?php endif; ?>
                        <?php foreach ($orders as $order): ?>
                        <tr class="bg-[#FFF6EA] border-b border-white">
                            <td class="px-3 py-2 font-bold">#<?php echo $order['id']; ?></td>
                            <td class="px-3 py-2"><?php echo htmlspecialchars($order['client']); ?></td>
                            <td class="px-3 py-2"><?php echo $order['date']; ?></td>
                            <td class="p-0 align-middle">
                                <select name="statut_<?php echo $order['id']; ?>"
                                    class="w-full h-full px-4 py-2 rounded bg-white border-0 text-brun font-montserrat font-bold uppercase tracking-wider shadow focus:ring-2 focus:ring-brun transition"
                                    
                                >
                                    <option value="En attente"  <?= $order['statut'] === 'En attente'  ? 'selected' : '' ?>>En attente</option>
                                    <option value="Expédié"     <?= $order['statut'] === 'Expédié'     ? 'selected' : '' ?>>Expédié</option>
                                    <option value="Livrée"      <?= $order['statut'] === 'Livrée'      ? 'selected' : '' ?>>Livrée</option>
                                    <option value="Annulée"     <?= $order['statut'] === 'Annulée'     ? 'selected' : '' ?>>Annulée</option>
                                </select>
                            </td>


                            <td class="px-3 py-2"><?php echo number_format($order['total'], 2, ',', ' '); ?></td>
                            <td class="px-3 py-2">
                                <a href="edit_order.php?id=<?php echo $order['id']; ?>" class="text-brun underline hover:text-taupe">Voir/éditer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Total orders -->
            <div class="flex justify-end max-w-3xl mx-auto mt-2">
                <div class="bg-[#FBB040] text-brun font-montserrat font-bold px-6 py-2 rounded-full text-lg tracking-wider uppercase shadow">
                    TOTAL : <?php echo count($orders) +1; ?>
                </div>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>

</div>
