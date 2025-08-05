<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
</head>

<body>
    <!-- Tailwind CSS required -->
    <div id="resultModal" class="fixed inset-0 z-50 hidden">
        <!-- Backdrop -->
        <div id="resultBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity duration-300"></div>
        <div class="fixed inset-0 flex items-end md:items-center justify-center">
            <div id="resultModalContent"
                class="w-full md:w-[90%] lg:w-[80%] xl:w-[70%] bg-white rounded-t-xl md:rounded-xl shadow-2xl overflow-hidden flex flex-col h-[85vh] md:h-[80vh] transition-all duration-300">

                <div class="overflow-auto h-full border border-gray-200 rounded-xl shadow-inner">
                    <table class="min-w-full divide-y divide-gray-300 table-auto text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left border-r border-gray-400">Position / Strand</th>
                                <th class="px-4 py-3 text-left border-r border-gray-400">Guide Sequence + PAM</th>
                                <th class="px-4 py-3 text-left border-r border-gray-400">MIT Specificity Score</th>
                                <th class="px-4 py-3 text-left border-r border-gray-400">CFD Specificity Score</th>
                                <th class="px-4 py-3 text-left border-r border-gray-400">Doench</th>
                                <th class="px-4 py-3 text-left border-r border-gray-400">GC Content</th>
                                <th class="px-4 py-3 text-left border-r border-gray-400">Off-targets<br>0-1-2-3-4 mismatches</th>
                                <th class="px-4 py-3 text-left">Off-targets Region</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-2 border-r border-gray-400">Nandor the Relentless</td>
                                <td class="px-4 py-2 border-r border-gray-400">04/06/1262</td>
                                <td class="px-4 py-2 border-r border-gray-400">Vampire Warrior</td>
                                <td class="px-4 py-2 border-r border-gray-400">High</td>
                                <td class="px-4 py-2 border-r border-gray-400">75%</td>
                                <td class="px-4 py-2 border-r border-gray-400">60%</td>
                                <td class="px-4 py-2 border-r border-gray-400">3-1-0-0-0</td>
                                <td class="px-4 py-2">Exonic</td>
                            </tr>
                            <tr class="bg-gray-50 hover:bg-gray-100 transition-colors">
                                <td class="px-4 py-2 border-r border-gray-400">Laszlo Cravensworth</td>
                                <td class="px-4 py-2 border-r border-gray-400">19/10/1678</td>
                                <td class="px-4 py-2 border-r border-gray-400">Vampire Gentleman</td>
                                <td class="px-4 py-2 border-r border-gray-400">Medium</td>
                                <td class="px-4 py-2 border-r border-gray-400">60%</td>
                                <td class="px-4 py-2 border-r border-gray-400">55%</td>
                                <td class="px-4 py-2 border-r border-gray-400">1-2-1-0-0</td>
                                <td class="px-4 py-2">Intronic</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-2 border-r border-gray-400">Nadja</td>
                                <td class="px-4 py-2 border-r border-gray-400">15/03/1593</td>
                                <td class="px-4 py-2 border-r border-gray-400">Vampire Seductress</td>
                                <td class="px-4 py-2 border-r border-gray-400">High</td>
                                <td class="px-4 py-2 border-r border-gray-400">85%</td>
                                <td class="px-4 py-2 border-r border-gray-400">66%</td>
                                <td class="px-4 py-2 border-r border-gray-400">4-0-0-0-0</td>
                                <td class="px-4 py-2">Exonic</td>
                            </tr>
                            <tr class="bg-gray-50 hover:bg-gray-100 transition-colors">
                                <td class="px-4 py-2 border-r border-gray-400">Colin Robinson</td>
                                <td class="px-4 py-2 border-r border-gray-400">01/09/1971</td>
                                <td class="px-4 py-2 border-r border-gray-400">Energy Vampire</td>
                                <td class="px-4 py-2 border-r border-gray-400">Low</td>
                                <td class="px-4 py-2 border-r border-gray-400">30%</td>
                                <td class="px-4 py-2 border-r border-gray-400">40%</td>
                                <td class="px-4 py-2 border-r border-gray-400">0-0-2-1-1</td>
                                <td class="px-4 py-2">Intergenic</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-2 border-r">Guillermo de la Cruz</td>
                                <td class="px-4 py-2 border-r">18/11/1991</td>
                                <td class="px-4 py-2 border-r">Familiar</td>
                                <td class="px-4 py-2 border-r">Medium</td>
                                <td class="px-4 py-2 border-r">65%</td>
                                <td class="px-4 py-2 border-r">50%</td>
                                <td class="px-4 py-2 border-r">2-1-1-0-0</td>
                                <td class="px-4 py-2">Promoter</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-2 border-r">Guillermo de la Cruz</td>
                                <td class="px-4 py-2 border-r">18/11/1991</td>
                                <td class="px-4 py-2 border-r">Familiar</td>
                                <td class="px-4 py-2 border-r">Medium</td>
                                <td class="px-4 py-2 border-r">65%</td>
                                <td class="px-4 py-2 border-r">50%</td>
                                <td class="px-4 py-2 border-r">2-1-1-0-0</td>
                                <td class="px-4 py-2">Promoter</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-2 border-r">Guillermo de la Cruz</td>
                                <td class="px-4 py-2 border-r">18/11/1991</td>
                                <td class="px-4 py-2 border-r">Familiar</td>
                                <td class="px-4 py-2 border-r">Medium</td>
                                <td class="px-4 py-2 border-r">65%</td>
                                <td class="px-4 py-2 border-r">50%</td>
                                <td class="px-4 py-2 border-r">2-1-1-0-0</td>
                                <td class="px-4 py-2">Promoter</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<script>
    let isClosingResultModal = false;

    function openResultModal(req_id) {
        const modal = document.getElementById("resultModal");
        const modalContent = document.getElementById("resultModalContent");
        const backdrop = document.getElementById("resultBackdrop");

        modal.classList.remove("hidden");
        document.body.style.overflow = "hidden";

        // Reset any closing state
        modalContent.classList.remove("closing");
        backdrop.classList.remove("fade-out");


        // Trigger entrance animations
        setTimeout(() => {
            modalContent.classList.add("fade-in");
        }, 10);
    }

    function closeResultModal() {

        if (isClosingResultModal) return;
        isClosingResultModal = true;

        const modal = document.getElementById("resultModal");
        const modalContent = document.getElementById("resultModalContent");
        const backdrop = document.getElementById("resultBackdrop");

        // Add closing animations
        modalContent.classList.add("closing");
        backdrop.classList.add("fade-out");

        // Hide modal after animation
        setTimeout(() => {
            modal.classList.add("hidden");
            document.body.style.overflow = "auto";
            goBack(); // reset to stage 1 when closed
            isClosingResultModal = false;

            // Clean up animation classes
            modalContent.classList.remove("closing", "fade-in");
            backdrop.classList.remove("fade-out");

            // Clear search when closing
            document.getElementById("searchInput").value = "";
            filterFish("");
        }, 300);
    }

    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape" && !isClosingResultModal) {
            closeResultModal();
        }
    });

    // Prevent backdrop clicks during closing animation
    document
        .getElementById("resultBackdrop")
        .addEventListener("click", function(e) {
            if (!isClosingResultModal) {
                closeResultModal();
            }
        });
</script>
