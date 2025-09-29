<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
</head>

<body class="bg-gray-100 p-4 min-h-screen">
    <!-- Modal -->
    <div id="modal" class="fixed inset-0 z-50 hidden">
        <!-- Backdrop -->
        <div id="backdrop" class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity duration-300"></div>

        <!-- Modal Content - Responsive: Drawer on mobile, centered modal on desktop -->
        <div class="fixed inset-0 flex items-end md:items-center justify-center md:justify-center">
            <div id="modalContent"
                class="w-full md:w-4xl md:max-w-3xl bg-white rounded-t-xl md:rounded-xl shadow-2xl overflow-hidden relative flex flex-col h-[85vh] md:h-[70vh]">
                <!-- Header with Back Arrow and Search -->
                <!-- Header for Stage 1 (Search Fishes) -->
                <div id="header-stage-1" class="bg-white mb-2 px-4 py-3 justify-between flex items-center gap-4">
                    <!-- Back Arrow -->
                    <div class="flex items-center gap-4">
                        <button onclick="goBack()"
                            class="text-gray-600 hover:text-gray-800 p-1 rounded-md hover:bg-gray-100 transition-colors cursor-pointer mt-1">
                            <x-heroicon-s-arrow-left-circle class="w-6 h-6 text-gray-400" />
                        </button>
                        <h3 class="font-semibold text-md md:text-xl">
                            Search Fishes
                        </h3>
                    </div>

                    <!-- Search Bar -->
                    <div class="relative max-w-md">
                        <input type="text" id="searchInput" placeholder="Search for fishes"
                            class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors placeholder-sm md:placeholder-xl"
                            oninput="filterFish(this.value)" />
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <x-heroicon-s-magnifying-glass class="w-5 h-5 text-gray-400" />
                        </div>
                    </div>
                </div>

                <!-- Header for Stage 2 (Input the Genome Seq) -->
                <div id="header-stage-2" class="hidden bg-white px-4 py-4">
                    <div class="flex items-center gap-4">
                        <button onclick="goBack()"
                            class="text-gray-600 hover:text-gray-800 p-1 rounded-md hover:bg-gray-100 transition-colors cursor-pointer">
                            <x-heroicon-s-arrow-left-circle class="w-6 h-6 text-gray-400" />
                        </button>
                        <h3 class="font-semibold text-md md:text-xl">
                            Input the Genome Sequence
                        </h3>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="loadingState" class="flex-1 flex items-center justify-center">
                    <div class="text-center">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                        <p class="text-gray-600">Loading fish data...</p>
                    </div>
                </div>

                <!-- Error State -->
                <div id="errorState" class="flex-1 flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-red-500 text-6xl mb-4">⚠️</div>
                        <p class="text-red-600 text-lg mb-2">
                            Failed to load fish data
                        </p>
                        <p class="text-gray-500 text-sm">
                            Please check if public/data/fishInfo.json exists
                        </p>
                        <button onclick="loadFishData()"
                            class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Retry
                        </button>
                    </div>
                </div>

                <!-- Stage 1: Fish Cards -->
                <div id="fish-selection" class="hidden flex-1 overflow-y-auto p-4 md:p-6 transition-all duration-300">
                    <div id="fishGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Fish cards will be dynamically generated here -->
                    </div>

                    <!-- No Results Message -->
                    <div id="noResults" class="hidden text-center py-8">
                        <div class="text-gray-400 text-6xl mb-4">🐟</div>
                        <p class="text-gray-500 text-lg">
                            No fish found matching your search
                        </p>
                        <p class="text-gray-400 text-sm mt-2">
                            Try a different search term
                        </p>
                    </div>
                </div>

                <!-- Stage 2: Form -->
                <div id="fish-form" class="hidden flex-1 overflow-y-auto px-4 md:p-6 transition-all duration-300">
                    <form class="space-y-6" onsubmit="handleSubmit(event)">
                        <input type="hidden" name="fish_name" id="selectedFishName" />
                        <input type="hidden" name="fish_type" id="selectedFishType" />

                        <div class="flex flex-col md:flex-row gap-6">
                            <!-- Left: Card with image and names -->
                            <div
                                class="bg-blue-50 border border-blue-200 rounded-lg p-4 w-full md:w-1/2 cursor-pointer">
                                <img id="fishImage"
                                    src="https://via.placeholder.com/300x200/e5e7eb/6b7280?text=Fish+Image"
                                    alt="Fish Image" class="w-full h-48 object-cover rounded-lg mb-3" />
                                <h4 class="text-lg font-semibold text-gray-800" id="fishCommonName">
                                    Fish Name
                                </h4>
                                <p class="text-sm italic text-gray-600" id="fishScientificName">
                                    Scientific Name
                                </p>
                            </div>

                            <!-- Right: Genome Input & File Upload -->
                            <div class="w-full md:w-1/2 flex flex-col justify-between">
                                <!-- Genome Sequence Input -->
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Genome
                                            Sequence</label>
                                        <div class="relative inline-block">
                                            <input type="file" id="file_upload" name="file_upload"
                                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" />
                                            <label for="file_upload"
                                                class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 text-sm font-medium relative z-0 cursor-pointer">
                                                Choose file
                                            </label>
                                        </div>
                                    </div>
                                    <textarea name="genome_sequence" rows="9" required
                                        class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                        placeholder="ATGCGACAGATGATCGATA..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Scoring Options and Buttons -->
                        <div class="mt-2 border-t pt-2 border-gray-200">
                            <h4 class="text-md font-semibold mb-3">
                                Scoring Options
                            </h4>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                                <!-- MIT SCORE -->
                                <div>
                                    <input type="hidden" name="score_mit" id="score_mit_input" value="false">
                                    <button type="button" onclick="toggleScoreOption('score_mit')" id="score_mit_btn"
                                        class="w-full text-sm font-medium border rounded-lg px-4 py-2 text-gray-700 border-gray-300 hover:bg-gray-100 transition-colors cursor-pointer">
                                        MIT
                                    </button>
                                </div>

                                <!-- DOENCH -->
                                <div>
                                    <input type="hidden" name="score_doench" id="score_doench_input"
                                        value="false">
                                    <button type="button" onclick="toggleScoreOption('score_doench')"
                                        id="score_doench_btn"
                                        class="w-full text-sm font-medium border rounded-lg px-4 py-2 text-gray-700 border-gray-300 hover:bg-gray-100 transition-colors cursor-pointer">
                                        Doench
                                    </button>
                                </div>

                                <!-- CFD -->
                                <div>
                                    <input type="hidden" name="score_cfd" id="score_cfd_input" value="false">
                                    <button type="button" onclick="toggleScoreOption('score_cfd')"
                                        id="score_cfd_btn"
                                        class="w-full text-sm font-medium border rounded-lg px-4 py-2 text-gray-700 border-gray-300 hover:bg-gray-100 transition-colors cursor-pointer">
                                        CFD
                                    </button>
                                </div>

                                <!-- GC CONTENT -->
                                <div>
                                    <input type="hidden" name="score_gc" id="score_gc_input" value="false">
                                    <button type="button" onclick="toggleScoreOption('score_gc')" id="score_gc_btn"
                                        class="w-full text-sm font-medium border rounded-lg px-4 py-2 text-gray-700 border-gray-300 hover:bg-gray-100 transition-colors cursor-pointer">
                                        GC Content
                                    </button>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex flex-col-reverse md:flex-row justify-between gap-3">
                                <button type="button" onclick="goBack()"
                                    class="px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition-colors cursor-pointer">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors shadow-lg hover:shadow-xl cursor-pointer">
                                    Submit Sequence →
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<script>
    let selectedFish = {};
    let isClosing = false;
    let fishData = [];

    // Load fish data from JSON file
    async function loadFishData() {
        try {
            showLoadingState();
            const response = await fetch("/data/fishInfo.json");

            if (!response.ok) {
                throw new Error(
                    `HTTP error! status: ${response.status}`
                );
            }

            fishData = await response.json();
            renderFishCards();
            showFishSelection();
        } catch (error) {
            console.error("Error loading fish data:", error);
            showErrorState();
        }
    }

    // Show different states
    function showLoadingState() {
        document
            .getElementById("loadingState")
            .classList.remove("hidden");
        document.getElementById("errorState").classList.add("hidden");
        document
            .getElementById("fish-selection")
            .classList.add("hidden");
    }

    function showErrorState() {
        document.getElementById("loadingState").classList.add("hidden");
        document
            .getElementById("errorState")
            .classList.remove("hidden");
        document
            .getElementById("fish-selection")
            .classList.add("hidden");
    }

    function showFishSelection() {
        document.getElementById("loadingState").classList.add("hidden");
        document.getElementById("errorState").classList.add("hidden");
        document
            .getElementById("fish-selection")
            .classList.remove("hidden");
    }

    // Render fish cards from JSON data
    function renderFishCards() {
        const fishGrid = document.getElementById("fishGrid");
        fishGrid.innerHTML = "";

        fishData.forEach((fish, index) => {
            const fishCard = document.createElement("div");
            fishCard.className =
                "fish-card bg-white rounded-lg overflow-hidden shadow hover:shadow-lg border-2 border-transparent transition-all duration-300 cursor-pointer transform hover:scale-98 hover:border-blue-300";
            fishCard.setAttribute("data-fish-name", fish.name);
            fishCard.onclick = () =>
                selectFish({
                    name: fish.name,
                    type: fish.scientific_name,
                    description: `A beautiful ${fish.name} (${fish.scientific_name})`,
                    image: fish.fish_url,
                });

            fishCard.innerHTML = `
                        <div class="relative">
                            <img
                                src="${fish.fish_url}"
                                alt="${fish.name}"
                                class="w-full h-32 object-cover"
                                onerror="this.src='https://via.placeholder.com/300x200/e5e7eb/6b7280?text=Fish+Image'"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                        <div class="p-4">
                            <h4 class="font-semibold text-lg text-gray-800 mb-1">
                                ${fish.name}
                            </h4>
                            <p class="text-gray-600 text-sm italic">
                                ${fish.scientific_name}
                            </p>
                        </div>
                    `;

            fishGrid.appendChild(fishCard);
        });
    }

    function openModal() {
        const modal = document.getElementById("modal");
        const modalContent = document.getElementById("modalContent");
        const backdrop = document.getElementById("backdrop");

        modal.classList.remove("hidden");
        document.body.style.overflow = "hidden";

        // Reset any closing state
        modalContent.classList.remove("closing");
        backdrop.classList.remove("fade-out");

        // Load fish data if not already loaded
        if (fishData.length === 0) {
            loadFishData();
        } else {
            showFishSelection();
        }

        // Trigger entrance animations
        setTimeout(() => {
            modalContent.classList.add("fade-in");
        }, 10);
    }

    function closeModal() {
        if (isClosing) return;
        isClosing = true;

        const modal = document.getElementById("modal");
        const modalContent = document.getElementById("modalContent");
        const backdrop = document.getElementById("backdrop");

        // Add closing animations
        modalContent.classList.add("closing");
        backdrop.classList.add("fade-out");

        // Hide modal after animation
        setTimeout(() => {
            modal.classList.add("hidden");
            document.body.style.overflow = "auto";
            goBack(); // reset to stage 1 when closed
            isClosing = false;

            // Clean up animation classes
            modalContent.classList.remove("closing", "fade-in");
            backdrop.classList.remove("fade-out");

            // Clear search when closing
            document.getElementById("searchInput").value = "";
            filterFish("");
        }, 300);
    }

    function toggleScoreOption(id) {
        const btn = document.getElementById(`${id}_btn`);
        const input = document.getElementById(`${id}_input`);
        const isActive = btn.classList.contains('bg-blue-100');

        if (isActive) {
            // Uncheck
            btn.classList.remove('bg-blue-100', 'border-blue-500', 'text-blue-700');
            btn.classList.add('border-gray-300', 'text-gray-700');
            input.value = 'false';
        } else {
            // Check
            btn.classList.add('bg-blue-100', 'border-blue-500', 'text-blue-700');
            btn.classList.remove('border-gray-300', 'text-gray-700');
            input.value = 'true';
        }
    }


    function selectFish(fish) {
        selectedFish = fish;

        document.getElementById("selectedFishName").value = fish.name;
        document.getElementById("selectedFishType").value = fish.type;
        document.getElementById("fishImage").src = fish.image;
        document.getElementById("fishCommonName").textContent =
            fish.name;
        document.getElementById("fishScientificName").textContent =
            fish.type;

        // Hide stage 1 and show stage 2
        document
            .getElementById("fish-selection")
            .classList.add("slide-out-left");
        document
            .getElementById("header-stage-1")
            .classList.add("hidden");
        document
            .getElementById("header-stage-2")
            .classList.remove("hidden");

        setTimeout(() => {
            document
                .getElementById("fish-selection")
                .classList.add("hidden");
            document
                .getElementById("fish-selection")
                .classList.remove("slide-out-left");

            const form = document.getElementById("fish-form");
            form.classList.remove("hidden");
            form.classList.add("slide-in-right");
        }, 300);
    }

    function goBack() {
        const selection = document.getElementById("fish-selection");
        const form = document.getElementById("fish-form");

        form.classList.add("slide-out-left");

        // Restore headers
        document
            .getElementById("header-stage-1")
            .classList.remove("hidden");
        document
            .getElementById("header-stage-2")
            .classList.add("hidden");

        setTimeout(() => {
            form.classList.add("hidden");
            form.classList.remove("slide-out-left", "slide-in-right");

            selection.classList.remove("hidden");
            selection.classList.add("slide-in-right");

            setTimeout(() => {
                selection.classList.remove("slide-in-right");
            }, 400);
        }, 300);
    }

    function filterFish(searchTerm) {
        const fishCards = document.querySelectorAll(".fish-card");
        const noResults = document.getElementById("noResults");
        let visibleCount = 0;

        const search = searchTerm.toLowerCase().trim();

        fishCards.forEach((card) => {
            const fishName = card
                .getAttribute("data-fish-name")
                .toLowerCase();
            const fishTitle = card
                .querySelector("h4")
                .textContent.toLowerCase();
            const fishType = card
                .querySelector("p")
                .textContent.toLowerCase();

            if (
                search === "" ||
                fishName.includes(search) ||
                fishTitle.includes(search) ||
                fishType.includes(search)
            ) {
                card.style.display = "block";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        // Show/hide no results message
        if (visibleCount === 0 && search !== "") {
            noResults.classList.remove("hidden");
        } else {
            noResults.classList.add("hidden");
        }
    }

    async function handleSubmit(event) {
        event.preventDefault();

        // Get form data
        const formData = new FormData(event.target);
        const fishImageLink = document.getElementById('fishImage').src;
        const fishName = formData.get('fish_name');
        const parseBool = (val) => val === 'true';

        const customData = {
            scientificName: formData.get('fish_type'),
            genomeSequence: formData.get('genome_sequence'),
            scores: {
                mit: parseBool(formData.get('score_mit')),
                doench: parseBool(formData.get('score_doench')),
                cfd: parseBool(formData.get('score_cfd')),
                gc: parseBool(formData.get('score_gc'))
            }
        };

        try {
            const response = await axios.post('/add-guide-seq', customData);

            if (response.data.status === "queued" && response.data.req_id) {
                const entry = {
                    fishName: fishName,
                    scientificName: customData.scientificName,
                    genomeSeq: customData.genomeSequence,
                    scoring: customData.scores,
                    fishImageLink: fishImageLink,
                    status: 'Queued',
                    req_id: response.data.req_id,
                    createdAt: new Date().toISOString()
                };
                await saveToIndexedDB(entry);
            } else {
                alert('Error from backend: ' + JSON.stringify(response.data));
            }
        } catch (error) {
            console.error('Submission error:', error);
            alert('Submission failed. Check console.');
        }

        // Close modal
        closeModal();

        // Reset form
        event.target.reset();
    }

    function saveToIndexedDB(entry) {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open("FishQueueDB", 1);
            const channel = new BroadcastChannel('fishQueueChanges');

            request.onupgradeneeded = function(event) {
                const db = event.target.result;
                if (!db.objectStoreNames.contains("requests")) {
                    db.createObjectStore("requests", {
                        keyPath: "req_id"
                    });
                }
            };

            request.onsuccess = function(event) {
                const db = event.target.result;
                const tx = db.transaction("requests", "readwrite");
                const store = tx.objectStore("requests");

                store.put(entry);

                tx.oncomplete = () => {
                    channel.postMessage('refresh');
                    resolve();
                };
                tx.onerror = () => reject(tx.error);
            };

            request.onerror = function() {
                reject(request.error);
            };
        });
    }

    // ESC key handler
    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape" && !isClosing) {
            closeModal();
        }
    });

    // Prevent backdrop clicks during closing animation
    document
        .getElementById("backdrop")
        .addEventListener("click", function(e) {
            if (!isClosing) {
                closeModal();
            }
        });

    // Add CSS animations
    const style = document.createElement("style");
    style.textContent = `
                .fade-in {
                    animation: fadeIn 0.3s ease-out;
                }
                
                .closing {
                    animation: slideDown 0.3s ease-in;
                }
                
                .fade-out {
                    animation: fadeOut 0.3s ease-in;
                }
                
                .slide-out-left {
                    animation: slideOutLeft 0.3s ease-in;
                }
                
                .slide-in-right {
                    animation: slideInRight 0.3s ease-out;
                }
                
                @keyframes fadeIn {
                    from { opacity: 0; transform: scale(0.95); }
                    to { opacity: 1; transform: scale(1); }
                }
                
                @keyframes slideDown {
                    from { opacity: 1; transform: scale(1); }
                    to { opacity: 0; transform: scale(0.95); }
                }
                
                @keyframes fadeOut {
                    from { opacity: 1; }
                    to { opacity: 0; }
                }
                
                @keyframes slideOutLeft {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(-100%); opacity: 0; }
                }
                
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
    document.head.appendChild(style);
</script>
