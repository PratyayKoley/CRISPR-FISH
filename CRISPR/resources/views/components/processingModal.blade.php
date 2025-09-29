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

                <div class="flex-1 overflow-y-auto px-4 md:p-5 transition-all duration-300">
                    <div class="flex flex-col md:flex-row gap-4 mt-3">
                        <!-- Left: Card with image -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 w-full md:w-3/5">
                            <img id="processingModalFishImage"
                                src="https://via.placeholder.com/300x200/e5e7eb/6b7280?text=Fish+Image" alt="Fish Image"
                                class="w-full h-52 object-cover rounded-lg mb-3" />
                        </div>

                        <!-- Right: Metadata and scores -->
                        <div class="w-full md:w-2/5 flex flex-col justify-between space-y-4">
                            <!-- Metadata -->
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-2">
                                <p><span class="text-sm font-medium text-gray-600">Fish Name:</span>
                                    <span id="processingModalFishCommonName"
                                        class="italic text-gray-800">Zebrafish</span>
                                </p>
                                <p><span class="text-sm font-medium text-gray-600">Scientific Name:</span>
                                    <span id="processingModalFishScientificName" class="italic text-gray-800">Danio
                                        rerio</span>
                                </p>
                                <p><span class="text-sm font-medium text-gray-600">Protein:</span>
                                    <span id="processingModalProteinName" class="italic text-gray-800">CAS-9</span>
                                </p>
                            </div>

                            <!-- Score buttons -->
                            <div>
                                <div class="grid grid-cols-2 gap-2">
                                    <button id="scoreDoench" disabled
                                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-300 rounded-lg">
                                        Doench
                                    </button>
                                    <button id="scoreCfd" disabled
                                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-300 rounded-lg">
                                        CFD
                                    </button>
                                    <button id="scoreGc" disabled
                                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-300 rounded-lg">
                                        GC
                                    </button>
                                    <button id="scoreMit" disabled
                                        class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-300 rounded-lg">
                                        MIT
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Genome sequence -->
                    <div class="mt-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Genome Sequence</label>
                        <textarea name="processingModalGenomeSequence" rows="4" readonly
                            class="w-full border border-dashed border-gray-300 px-4 py-3 rounded-lg bg-gray-50 resize-none focus:outline-none"
                            placeholder="ATGCGACAGATGATCGATA..."></textarea>
                    </div>
                </div>

                <!-- Bottom status and action -->
                <div
                    class="border-t border-gray-200 bg-white px-4 md:px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-3">
                    <!-- Status message -->
                    <div class="text-sm text-gray-600 italic flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin text-gray-500" fill="none" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        Processing request...
                    </div>

                    <!-- Cancel button -->
                    <button type="button" onclick="cancelProcessing(currentReqID)"
                        class="px-5 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 text-sm font-medium text-gray-700 transition-colors cursor-pointer">
                        Cancel Processing
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<script>
    let isClosingProcessingModal = false;
    let currentReqID = null;

    async function cancelProcessing(req_id) {
        const request = indexedDB.open('FishQueueDB', 1);
        const channel = new BroadcastChannel('fishQueueChanges');

        request.onerror = function(event) {
            console.error("Error opening IndexedDB:", event);
        }

        request.onsuccess = function() {
            const db = request.result;
            const tx = db.transaction('requests', 'readwrite');
            const store = tx.objectStore('requests');
            const getRequest = store.get(req_id);

            getRequest.onsuccess = function(event) {
                const data = event.target.result;

                if (!data) {
                    console.warn("Request not found:", req_id);
                    return;
                }

                data.status = 'Cancelled';

                const updateRequest = store.put(data);

                updateRequest.onsuccess = function() {
                    console.log("Status updated to 'Cancelled' for req_id:", req_id);
                    channel.postMessage('refresh');
                    closeProcessingModal();
                }

                updateRequest.onerror = function(event) {
                    console.error("Error updating request status:", event);
                };
            }

            getRequest.onerror = function(event) {
                console.error("Error getting request from store:", event);
            };
        }
    }


    function openProcessingModal(data) {
        console.log(data);
        currentReqID = data.req_id || null;
        const modal = document.getElementById("processingModal");
        const modalContent = document.getElementById("processingModalContent");
        const backdrop = document.getElementById("processingBackdrop");

        document.getElementById("processingModalFishImage").src = data.fishImage ||
            'https://via.placeholder.com/300x200';
        document.getElementById("processingModalFishCommonName").textContent = data.nameOfFish || 'Unnamed Fish';
        document.getElementById("processingModalFishScientificName").textContent = data.scientificName ||
            'Unknown Species';

        // If you want to prefill genome sequence
        const genomeTextarea = document.querySelector("textarea[name='processingModalGenomeSequence']");
        genomeTextarea.value = data.genome || '';

        highlightScorePills(data.scoring || {
            doench: false,
            cfd: false,
            gc: false,
            mit: false
        });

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

    function highlightScorePills(scoring) {
        const scoreMap = {
            scoreDoench: scoring.doench,
            scoreCfd: scoring.cfd,
            scoreGc: scoring.gc,
            scoreMit: scoring.mit
        };

        Object.entries(scoreMap).forEach(([id, isActive]) => {
            const el = document.getElementById(id);
            if (el) {
                if (isActive) {
                    el.className =
                        "px-4 py-2 text-sm font-medium border rounded-lg disabled:opacity-100 disabled:cursor-default bg-blue-100 text-blue-800 border-blue-500";
                    el.classList.remove("hidden");
                } else {
                    el.classList.add("hidden");
                }
            }
        });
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
