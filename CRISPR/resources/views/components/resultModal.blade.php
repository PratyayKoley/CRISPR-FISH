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
                class="w-full md:w-[90%] lg:w-[80%] xl:w-[70%] bg-white rounded-t-xl md:rounded-xl shadow-2xl overflow-y-auto flex flex-col h-[85vh] md:h-[80vh] p-6 space-y-6 transition-all duration-300">

                <div class="sticky top-0 bg-white z-10 pb-4 border-b border-gray-200">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3">
                        <textarea class="w-full h-24 font-mono focus:outline-none resize-none text-sm" readonly>ATGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGCTAGC</textarea>
                    </div>
                </div>

                <div class="space-y-4">

                    <!-- gRNA 1 -->
                    <div class="border border-gray-300 rounded-lg">
                        <div class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-50 transition-colors"
                            onclick="toggleDropdown('dropdown1')">
                            <div class="flex items-center space-x-3">
                                <span class="text-lg font-mono">></span>
                                <span class="font-mono font-medium">atgcatgc</span>
                                <span class="text-sm text-gray-500">mit: 90 doench: 80 gc: 60</span>
                            </div>
                            <svg id="arrow1" class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>

                        <div id="dropdown1" class="hidden">
                            <div class="px-4 pb-4">
                                <div class="bg-gray-50 rounded-lg p-3 mb-3 text-sm font-mono">
                                    <div>mit:</div>
                                    <div>doench:</div>
                                    <div>cfd:</div>
                                    <div>gc:</div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-xs border border-gray-300">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">mismatch</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">header</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">location</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">scores(if
                                                    exists)</th>
                                                <th class="px-2 py-2 text-left">...</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-2 py-2 border-r border-gray-300">0</td>
                                                <td class="px-2 py-2 border-r border-gray-300">chr1:12345</td>
                                                <td class="px-2 py-2 border-r border-gray-300">Exonic</td>
                                                <td class="px-2 py-2 border-r border-gray-300">0.95</td>
                                                <td class="px-2 py-2">...</td>
                                            </tr>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-2 py-2 border-r border-gray-300">1</td>
                                                <td class="px-2 py-2 border-r border-gray-300">chr2:67890</td>
                                                <td class="px-2 py-2 border-r border-gray-300">Intronic</td>
                                                <td class="px-2 py-2 border-r border-gray-300">0.85</td>
                                                <td class="px-2 py-2">...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- gRNA 2 -->
                    <div class="border border-gray-300 rounded-lg">
                        <div class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-50 transition-colors"
                            onclick="toggleDropdown('dropdown2')">
                            <div class="flex items-center space-x-3">
                                <span class="text-lg font-mono">></span>
                                <span class="font-mono font-medium">atgcatgc</span>
                                <span class="text-sm text-gray-500">mit: 75 doench: 65 gc: 55</span>
                            </div>
                            <svg id="arrow2" class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>

                        <div id="dropdown2" class="hidden">
                            <div class="px-4 pb-4">
                                <div class="bg-gray-50 rounded-lg p-3 mb-3 text-sm font-mono">
                                    <div>mit:</div>
                                    <div>doench:</div>
                                    <div>cfd:</div>
                                    <div>gc:</div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-xs border border-gray-300">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">mismatch</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">header</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">location</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">scores(if
                                                    exists)</th>
                                                <th class="px-2 py-2 text-left">...</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-2 py-2 border-r border-gray-300">0</td>
                                                <td class="px-2 py-2 border-r border-gray-300">chr3:54321</td>
                                                <td class="px-2 py-2 border-r border-gray-300">Promoter</td>
                                                <td class="px-2 py-2 border-r border-gray-300">0.78</td>
                                                <td class="px-2 py-2">...</td>
                                            </tr>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-2 py-2 border-r border-gray-300">1</td>
                                                <td class="px-2 py-2 border-r border-gray-300">chr4:98765</td>
                                                <td class="px-2 py-2 border-r border-gray-300">Intergenic</td>
                                                <td class="px-2 py-2 border-r border-gray-300">0.62</td>
                                                <td class="px-2 py-2">...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- gRNA 3 -->
                    <div class="border border-gray-300 rounded-lg">
                        <div class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-50 transition-colors"
                            onclick="toggleDropdown('dropdown3')">
                            <div class="flex items-center space-x-3">
                                <span class="text-lg font-mono">></span>
                                <span class="font-mono font-medium">atgcatgc</span>
                                <span class="text-sm text-gray-500">mit: 85 doench: 70 gc: 58</span>
                            </div>
                            <svg id="arrow3" class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>

                        <div id="dropdown3" class="hidden">
                            <div class="px-4 pb-4">
                                <div class="bg-gray-50 rounded-lg p-3 mb-3 text-sm font-mono">
                                    <div>mit:</div>
                                    <div>doench:</div>
                                    <div>cfd:</div>
                                    <div>gc:</div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-xs border border-gray-300">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">mismatch</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">header</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">location</th>
                                                <th class="px-2 py-2 text-left border-r border-gray-300">scores(if
                                                    exists)</th>
                                                <th class="px-2 py-2 text-left">...</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-2 py-2 border-r border-gray-300">0</td>
                                                <td class="px-2 py-2 border-r border-gray-300">chr5:11111</td>
                                                <td class="px-2 py-2 border-r border-gray-300">Exonic</td>
                                                <td class="px-2 py-2 border-r border-gray-300">0.92</td>
                                                <td class="px-2 py-2">...</td>
                                            </tr>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-2 py-2 border-r border-gray-300">2</td>
                                                <td class="px-2 py-2 border-r border-gray-300">chr6:22222</td>
                                                <td class="px-2 py-2 border-r border-gray-300">Intronic</td>
                                                <td class="px-2 py-2 border-r border-gray-300">0.71</td>
                                                <td class="px-2 py-2">...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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

    function toggleDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        const arrow = document.getElementById('arrow' + dropdownId.slice(-1));

        if (dropdown.classList.contains('hidden')) {
            dropdown.classList.remove('hidden');
            arrow.style.transform = 'rotate(180deg)';
        } else {
            dropdown.classList.add('hidden');
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    // Make the header sticky on scroll
    window.addEventListener('scroll', function() {
        const stickyElement = document.querySelector('.sticky');
        if (window.scrollY > 100) {
            stickyElement.classList.add('shadow-md');
        } else {
            stickyElement.classList.remove('shadow-md');
        }
    });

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
