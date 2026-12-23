<main class="max-w-5xl mx-auto flex flex-col items-center p-4 sm:p-6 md:p-10 space-y-6 overflow-x-auto">
    <h2 class="text-2xl font-bold">Équipements</h2>
    <table class="w-full min-w-[600px] border border-gray-300 text-left bg-white text-sm sm:text-base">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3">Référence</th>
                <th class="p-3">Désignation</th>
                <th class="p-3">État</th>
                <th class="p-3">Action</th>
            </tr>
        </thead>


        <tbody class="divide-y divide-gray-300">
            <?php foreach ($equipements as $eq): ?>
                <tr class="hover:bg-gray-50">
                    <td class="p-3"><?= e($eq['reference']) ?></td>
                    <td class="p-3"><?= e($eq['designation']) ?></td>
                    <td class="p-3">
                        <span class=" px-3 py-1 rounded <?= classe_etat($eq['etat']) ?>">
                            <?= e($eq['etat']) ?>
                        </span>
                    </td>
                    <td class="p-3"><a class="border border-blue-600 text-blue-600 px-3 py-1 rounded" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</main>
