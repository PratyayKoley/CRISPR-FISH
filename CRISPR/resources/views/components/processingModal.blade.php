<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
</head>

<body class="bg-gray-100 p-4 min-h-screen">
    <!-- Modal -->
    <div id="processingModal" class="fixed inset-0 z-50 hidden">
        <!-- Backdrop -->
        <div id="processingBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity duration-300">
        </div>

        <!-- Modal Content - Responsive: Drawer on mobile, centered modal on desktop -->
        <div class="fixed inset-0 flex items-end md:items-center justify-center md:justify-center">
            <div id="processingModalContent"
                class="w-full md:w-4xl md:max-w-3xl bg-white rounded-t-xl md:rounded-xl shadow-2xl overflow-hidden relative flex flex-col h-[85vh] md:h-[70vh]">
                <div class="flex-1 overflow-y-auto px-4 md:p-6 transition-all duration-300">
                    <div class="flex flex-col md:flex-row gap-6">
                        <!-- Left: Card with image and names -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 w-full md:w-1/2 cursor-pointer">
                            <img id="fishImage" src="https://via.placeholder.com/300x200/e5e7eb/6b7280?text=Fish+Image"
                                alt="Fish Image" class="w-full h-48 object-cover rounded-lg mb-3" />
                            <h4 class="text-lg font-semibold text-gray-800" id="fishCommonName">
                                Fish Name
                            </h4>
                            <p class="text-sm italic text-gray-600" id="fishScientificName">
                                Scientific Name
                            </p>
                        </div>

                        <div class="w-full md:w-1/2 flex flex-col justify-between">
                            <!-- Genome Sequence Input -->
                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Genome
                                        Sequence</label>
                                </div>
                                <textarea name="genome_sequence" rows="9" required
                                    class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                    placeholder="ATGCGACAGATGATCGATA..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 border-t pt-2 border-gray-200">
                        <h4 class="text-md font-semibold mb-3">
                            Scoring Options
                        </h4>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                            <label class="flex items-center space-x-2 text-sm">
                                <input type="checkbox" name="score_mit" class="accent-blue-600" />
                                <span>MIT SCORE</span>
                            </label>
                            <label class="flex items-center space-x-2 text-sm">
                                <input type="checkbox" name="score_doench" class="accent-blue-600" />
                                <span>DOENCH</span>
                            </label>
                            <label class="flex items-center space-x-2 text-sm">
                                <input type="checkbox" name="score_cfd" class="accent-blue-600" />
                                <span>CFD</span>
                            </label>
                            <label class="flex items-center space-x-2 text-sm">
                                <input type="checkbox" name="score_gc" class="accent-blue-600" />
                                <span>GC CONTENT</span>
                            </label>
                        </div>

                        <!-- Buttons -->
                        <div class="flex flex-col-reverse md:flex-row justify-between gap-3">
                            <button type="button" onclick="goBack()"
                                class="px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition-colors cursor-pointer">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<script>
    let isClosingProcessingModal = false;

    function openProcessingModal(data) {
        const modal = document.getElementById("processingModal");
        const modalContent = document.getElementById("processingModalContent");
        const backdrop = document.getElementById("processingBackdrop");

        document.getElementById("fishImage").src = data.fishImage || 'https://via.placeholder.com/300x200';
        document.getElementById("fishCommonName").textContent = data.nameOfFish || 'Unnamed Fish';
        document.getElementById("fishScientificName").textContent = data.scientificName || 'Unknown Species';

        // If you want to prefill genome sequence
        const genomeTextarea = document.querySelector("textarea[name='genome_sequence']");
        genomeTextarea.value = data.genome || '';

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

    function closeProcessingModal() {

        if (isClosingProcessingModal) return;
        isClosingProcessingModal = true;

        const modal = document.getElementById("processingModal");
        const modalContent = document.getElementById("processingModalContent");
        const backdrop = document.getElementById("processingBackdrop");

        // Add closing animations
        modalContent.classList.add("closing");
        backdrop.classList.add("fade-out");

        // Hide modal after animation
        setTimeout(() => {
            modal.classList.add("hidden");
            document.body.style.overflow = "auto";
            goBack(); // reset to stage 1 when closed
            isClosingProcessingModal = false;

            // Clean up animation classes
            modalContent.classList.remove("closing", "fade-in");
            backdrop.classList.remove("fade-out");

            // Clear search when closing
            document.getElementById("searchInput").value = "";
            filterFish("");
        }, 300);
    }

    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape" && !isClosingProcessingModal) {
            closeProcessingModal();
        }
    });

    // Prevent backdrop clicks during closing animation
    document
        .getElementById("processingBackdrop")
        .addEventListener("click", function(e) {
            if (!isClosingProcessingModal) {
                closeProcessingModal();
            }
        });
</script>
