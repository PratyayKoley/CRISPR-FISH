<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRISPR CIFE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="transparent-bg min-h-screen relative overflow-x-hidden text-crispr-text">
    <!-- Fish Canvas Background -->
    <canvas id="fishCanvas" class="fish-canvas"></canvas>

    <div class="max-w-6xl container mx-auto px-6 py-12 relative z-10">

        <!-- Header Section -->
        <div class="text-center mb-16">
            <div class="mb-8">
                <h1 class="text-7xl md:text-8xl font-black mb-4 tracking-wider">
                    CRISPR FISH
                </h1>
                <div class="h-1 w-32 bg-crispr-text mx-auto rounded-full"></div>
            </div>

            <p class="text-xl text-crispr-subtext mb-12 max-w-2xl mx-auto leading-relaxed">
                Advanced Gene Editing Dashboard - Precision at the Molecular Level
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-6 mb-12">
                <button class="group relative cursor-pointer transition-all duration-300 ease-in-out">
                    <div
                        class="relative bg-white border border-glass-border hover:border-2 hover:border-crispr-purple px-4 py-3 rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300 flex items-center gap-3">
                        <x-heroicon-s-funnel
                            class="w-5 h-5 text-crispr-subtext group-hover:scale-110 transition-transform duration-300" />
                        <span class="text-crispr-text font-medium">Filter Results</span>
                    </div>
                </button>

                <div class="flex gap-4">
                    <button onclick="openModal()"
                        class="btn-primary px-4 py-3 rounded-xl text-white font-semibold flex items-center gap-3 group cursor-pointer">
                        <x-heroicon-s-plus
                            class="w-5 h-5 text-white group-hover:scale-110 transition-transform duration-300" />
                        Add Guide Sequence
                    </button>

                    <button
                        class="btn-secondary px-4 py-3 rounded-xl font-semibold flex items-center gap-3 group cursor-pointer">
                        <x-heroicon-s-plus
                            class="w-5 h-5 text-blue-400 group-hover:scale-110 transition-transform duration-300" />
                        Search Pattern
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8 mb-16" x-data="{ fishCards: [] }"
            x-init="getAllFishes().then(data => {
                fishCards = data
                    .sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt))
                    .map(item => ({
                        fishImage: item.fishImageLink || 'https://via.placeholder.com/300x200',
                        scientificName: item.scientificName || 'Unknown Species',
                        nameOfFish: item.fishName || 'Unnamed Fish',
                        req_id: item.req_id,
                        genome: item.genomeSeq || 'Not Available',
                        status: 'Ready',
                        date: new Date(item.createdAt).toLocaleDateString(),
                        time: new Date(item.createdAt).toLocaleTimeString()
                    }));
            }).catch(error => console.error('Error loading cards:', error));">
            <template x-for="item in fishCards" :key="item.nameOfFish + item.date + item.time">
                <div class="glass-card rounded-2xl p-4 sm:p-6 lg:p-8 relative overflow-hidden group cursor-pointer"
                    x-on:click="item.status === 'Ready' ? openResultModal(item.req_id) : openProcessingModal(item)">

                    <button
                        class="absolute top-3 right-3 sm:top-4 sm:right-4 z-10 p-2 rounded-lg border border-red-400 hover:bg-red-500/20 transition-all duration-300 cursor-pointer"
                        title="Delete" x-on:click="handleDelete(item.req_id)">
                        <x-heroicon-o-trash class="w-4 h-4 sm:w-5 sm:h-5 text-red-400" />
                    </button>

                    <div class="flex flex-col sm:flex-row gap-4 sm:gap-6 mb-4 sm:mb-6 mt-5">
                        <div class="relative group/img flex-shrink-0 self-center sm:self-start">
                            <img :alt="item.nameOfFish" :src="item.fishImage"
                                class="w-16 h-16 sm:w-20 sm:h-20 lg:w-24 lg:h-24 rounded-2xl object-cover ring transition-all duration-300 hover:scale-105" />
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-purple-500/20 to-transparent rounded-2xl">
                            </div>
                        </div>

                        <div class="flex-1 text-center sm:text-left">
                            <h3 class="text-xl sm:text-2xl font-bold text-crispr-text mb-1 sm:mb-2 transition-colors duration-300"
                                x-text="item.scientificName">
                            </h3>
                            <p class="text-base sm:text-lg text-crispr-subtext font-medium" x-text="item.nameOfFish">
                            </p>
                        </div>
                    </div>

                    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-crispr-surface/50 rounded-xl border border-glass-border">
                        <p class="text-xs sm:text-sm text-crispr-subtext font-mono leading-relaxed tracking-wider break-all"
                            x-text="item.genome">
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 sm:gap-4">
                        <div class="flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2 bg-crispr-surface/50 rounded-xl">
                            <x-heroicon-s-check-circle class="w-3 h-3 sm:w-4 sm:h-4 text-crispr-green flex-shrink-0" />
                            <span class="text-xs sm:text-sm text-crispr-text font-medium capitalize"
                                x-text="item.status"></span>
                        </div>

                        <div class="flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2 bg-crispr-surface/50 rounded-xl">
                            <x-heroicon-s-calendar class="w-3 h-3 sm:w-4 sm:h-4 text-crispr-green flex-shrink-0" />
                            <span class="text-xs sm:text-sm text-crispr-subtext" x-text="item.date"></span>
                        </div>

                        <div class="flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2 bg-crispr-surface/50 rounded-xl">
                            <x-heroicon-s-clock class="w-3 h-3 sm:w-4 sm:h-4 text-crispr-green flex-shrink-0" />
                            <span class="text-xs sm:text-sm text-crispr-subtext" x-text="item.time"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <x-modal />
        <x-resultModal />
        <x-processingModal />
    </div>
    </div>
</body>

</html>

<script>
    const channel = new BroadcastChannel('fishQueueChanges');
    async function getAllFishes() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open('FishQueueDB', 1);

            request.onsuccess = () => {
                const db = request.result;
                const tx = db.transaction('requests', 'readonly');
                const store = tx.objectStore('requests');
                const all = store.getAll();

                all.onsuccess = () => resolve(all.result);
                all.onerror = () => reject(all.error);
            };

            request.onerror = () => reject(request.error);
        });
    }

    async function handleDelete(req_id) {
        const confirmed = confirm("Are you sure you want to delete this request?");
        if (!confirmed) return;

        const request = indexedDB.open('FishQueueDB', 1);
        const channel = new BroadcastChannel('fishQueueChanges');
        request.onsuccess = () => {
            const db = request.result;
            const tx = db.transaction('requests', 'readwrite');
            const store = tx.objectStore('requests');
            const deleteRequest = store.delete(req_id);

            deleteRequest.onsuccess = () => {
                console.log(`Request ${req_id} deleted successfully`);
                console.log("hello");
                channel.postMessage('refresh');
                console.log("world");
            };

            deleteRequest.onerror = () => {
                console.error(`Failed to delete request ${req_id}`);
            };
        };

        request.onerror = () => {
            console.error("Failed to open database");
        };
    }

    channel.onmessage = (event) => {
        if (event.data === 'refresh') {
            window.location.reload();
        }
    }
</script>
