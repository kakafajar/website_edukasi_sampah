import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Dark Mode Toggle Configuration
    const themeToggleBtn = document.getElementById('theme-toggle');
    
    // Check local storage or system preference
    if (localStorage.getItem('color-theme') === 'dark' || 
        (!localStorage.getItem('color-theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });
    }

    // 2. Animated Stats Counter
    const counters = document.querySelectorAll('.stat-counter');
    const speed = 200; // lower is faster

    const startCounters = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText.replace(/[^0-9]/g, '');
                const inc = target / speed;

                if (count < target) {
                    const nextVal = Math.ceil(count + inc);
                    if (nextVal >= target) {
                        counter.innerText = formatValue(target, counter.getAttribute('data-format'));
                    } else {
                        counter.innerText = formatValue(nextVal, counter.getAttribute('data-format'));
                        setTimeout(updateCount, 1);
                    }
                } else {
                    counter.innerText = formatValue(target, counter.getAttribute('data-format'));
                }
            };
            updateCount();
        });
    };

    const formatValue = (value, format) => {
        if (format === 'currency') {
            return value.toLocaleString('id-ID');
        }
        return value.toLocaleString('id-ID'); // default thousand separator
    };

    // Intersection Observer for running stats when in viewport
    const statsSection = document.getElementById('beranda');
    if (statsSection) {
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    startCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        observer.observe(statsSection);
    } else {
        // Fallback
        startCounters();
    }

    // 3. Mobile Menu Toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close menu when clicking links
        const mobileLinks = mobileMenu.querySelectorAll('.mobile-nav-link');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    }

    // 4. Waste Calculator Logic
    const calcInputs = {
        plastic: document.getElementById('calc-plastic'),
        paper: document.getElementById('calc-paper'),
        metal: document.getElementById('calc-metal'),
        glass: document.getElementById('calc-glass')
    };

    const calcLabels = {
        plastic: document.getElementById('val-plastic-lbl'),
        paper: document.getElementById('val-paper-lbl'),
        metal: document.getElementById('val-metal-lbl'),
        glass: document.getElementById('val-glass-lbl')
    };

    const resultMoney = document.getElementById('calc-result-money');
    const resultCo2 = document.getElementById('calc-result-co2');

    const prices = {
        plastic: 3000,
        paper: 2000,
        metal: 8000,
        glass: 1500
    };

    const co2Factors = {
        plastic: 1500, // 1.5kg or 1500g CO2 saved per kg
        paper: 900,   // 900g CO2 saved per kg
        metal: 3200,  // 3200g CO2 saved per kg
        glass: 300    // 300g CO2 saved per kg
    };

    const calculateSavings = () => {
        let totalMoney = 0;
        let totalCo2 = 0;

        Object.keys(calcInputs).forEach(key => {
            const input = calcInputs[key];
            if (input) {
                const val = parseFloat(input.value) || 0;
                if (calcLabels[key]) {
                    calcLabels[key].innerText = val;
                }
                totalMoney += val * prices[key];
                totalCo2 += val * co2Factors[key];
            }
        });

        if (resultMoney) resultMoney.innerText = totalMoney.toLocaleString('id-ID');
        if (resultCo2) resultCo2.innerText = totalCo2.toLocaleString('id-ID');
    };

    // Attach event listeners to ranges
    Object.keys(calcInputs).forEach(key => {
        const input = calcInputs[key];
        if (input) {
            input.addEventListener('input', calculateSavings);
        }
    });

    // Run initial calculation
    calculateSavings();

    // 5. Leaflet Map Initialization
    const mapContainer = document.getElementById('map');
    if (mapContainer && typeof L !== 'undefined') {
        // LatLong Sumbersari Pebayuran Village Center
        const villageCenter = [-6.1347, 107.2514]; 
        const map = L.map('map', {
            scrollWheelZoom: false
        }).setView(villageCenter, 15);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);

        // Custom Marker Styles (we will use simple, modern HTML division markers for vector look)
        const createCustomMarker = (color, iconName) => {
            return L.divIcon({
                html: `<div class="w-8 h-8 rounded-full bg-${color}-500 border-2 border-white shadow-lg flex items-center justify-center text-white"><i data-lucide="${iconName}" class="w-4 h-4"></i></div>`,
                className: 'custom-leaflet-marker',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });
        };

        // Main Bank Sampah Marker
        const mainIcon = L.divIcon({
            html: `<div class="w-9 h-9 rounded-full bg-emerald-600 border-2 border-white shadow-xl flex items-center justify-center text-white"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-leaf"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 3.58.9 9.2A7 7 0 0 1 11 20z"></path><path d="M19 2c-2.26 4.33-5.27 7.14-8 10"></path></svg></div>`,
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 36],
            popupAnchor: [0, -36]
        });

        const mainMarker = L.marker(villageCenter, { icon: mainIcon }).addTo(map);
        mainMarker.bindPopup(`
            <div class="p-2">
                <strong class="text-sm font-bold text-emerald-700 block">Bank Sampah Pusat EkoMaju</strong>
                <span class="text-xs text-slate-650 block mt-1">Gedung Serbaguna Balai Desa Sumbersari</span>
                <span class="text-[10px] text-slate-500 block mt-0.5">Operasional: Senin, Rabu, Sabtu (08:00 - 12:00)</span>
            </div>
        `).openPopup();

        // TPS Markers
        const tpsData = [
            { coords: [-6.1330, 107.2480], title: "TPS 01 - Dusun Sumbersari I", note: "Titik Jemput Rukun Dusun I" },
            { coords: [-6.1370, 107.2530], title: "TPS 02 - Dusun Sumbersari II", note: "Dekat Kantor Pos Pembantu" },
            { coords: [-6.1310, 107.2550], title: "TPS 03 - Dusun Sumbersari III", note: "Kompleks Masjid Al-Jihad" }
        ];

        tpsData.forEach(tps => {
            const tpsIcon = L.divIcon({
                html: `<div class="w-7 h-7 rounded-full bg-blue-500 border-2 border-white shadow-md flex items-center justify-center text-white"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>`,
                className: '',
                iconSize: [28, 28],
                iconAnchor: [14, 28],
                popupAnchor: [0, -28]
            });
            const marker = L.marker(tps.coords, { icon: tpsIcon }).addTo(map);
            marker.bindPopup(`
                <div class="p-1.5">
                    <strong class="text-xs font-bold text-blue-700 block">${tps.title}</strong>
                    <span class="text-[10px] text-slate-600 block mt-0.5">${tps.note}</span>
                </div>
            `);
        });
    }
});

// 6. Tab Switcher for Waste Sorting
window.switchTab = (tabId) => {
    // Hide all panels
    const panels = document.querySelectorAll('.tab-panel');
    panels.forEach(panel => {
        panel.classList.add('hidden');
    });

    // Deactivate all tab buttons
    const buttons = document.querySelectorAll('.tab-btn');
    buttons.forEach(btn => {
        btn.className = "tab-btn w-full text-left px-5 py-4 rounded-2xl flex items-center gap-3 border transition-all cursor-pointer snap-center shrink-0 lg:shrink-1 border-slate-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-850";
    });

    // Show selected panel
    const activePanel = document.getElementById(`tab-${tabId}`);
    if (activePanel) {
        activePanel.classList.remove('hidden');
    }

    // Activate selected button
    const activeBtn = document.getElementById(`btn-${tabId}`);
    if (activeBtn) {
        let themeColor = 'emerald';
        if (tabId === 'plastik') themeColor = 'blue';
        if (tabId === 'kertas') themeColor = 'amber';
        if (tabId === 'logam') themeColor = 'red';

        activeBtn.className = `tab-btn w-full text-left px-5 py-4 rounded-2xl flex items-center gap-3 border transition-all cursor-pointer snap-center shrink-0 lg:shrink-1 tab-active border-${themeColor}-600/20 bg-${themeColor}-500/10 text-${themeColor}-700 dark:text-${themeColor}-300`;
    }
};

// 7. Check RT Pickup Schedule
window.checkRtSchedule = () => {
    const selector = document.getElementById('rt-selector');
    const resultDiv = document.getElementById('schedule-result');
    const dayTimeText = document.getElementById('schedule-day-time');
    const noteText = document.getElementById('schedule-note');

    if (!selector || !resultDiv) return;

    const val = selector.value;
    if (!val) {
        resultDiv.classList.add('hidden');
        return;
    }

    resultDiv.classList.remove('hidden');

    const schedules = {
        rt01: {
            dayTime: "Senin, Jam 09:00 - 11:00 WIB",
            note: "Dusun Krajan Barat. Harap letakkan wadah sampah anorganik (bersih & kering) di teras depan halaman rumah sebelum jam 09:00."
        },
        rt02: {
            dayTime: "Senin, Jam 13:00 - 15:00 WIB",
            note: "Dusun Krajan Timur. Harap letakkan wadah sampah anorganik (bersih & kering) di teras depan halaman rumah sebelum jam 13:00."
        },
        rt03: {
            dayTime: "Selasa, Jam 09:00 - 11:00 WIB",
            note: "Dusun Kebonagung Utara. Letakkan sampah Anda di titik kumpul sementara (TPS 02) dekat PAUD Tunas Bangsa."
        },
        rt04: {
            dayTime: "Selasa, Jam 13:00 - 15:00 WIB",
            note: "Dusun Kebonagung Selatan. Petugas akan berkeliling mengetuk pintu warga. Pastikan sampah siap ditimbang."
        },
        rt05: {
            dayTime: "Rabu, Jam 09:00 - 11:00 WIB",
            note: "Dusun Sidodadi Barat. Kumpulkan sampah di dekat pintu masuk Gang Masjid Al-Barokah (TPS 03)."
        },
        rt06: {
            dayTime: "Rabu, Jam 13:00 - 15:00 WIB",
            note: "Dusun Sidodadi Timur. Harap letakkan sampah anorganik di depan gerbang rumah masing-masing."
        }
    };

    const currentSchedule = schedules[val];
    if (currentSchedule) {
        dayTimeText.innerText = currentSchedule.dayTime;
        noteText.innerText = currentSchedule.note;
    }
};

// 8. FAQ Accordion Toggle
window.toggleFaq = (btn) => {
    const item = btn.closest('.faq-item');
    const content = item.querySelector('.faq-content');
    const iconSpan = btn.querySelector('span:last-child');

    // Toggle active item
    if (content.style.maxHeight && content.style.maxHeight !== '0px') {
        content.style.maxHeight = '0px';
        iconSpan.style.transform = 'rotate(0deg)';
        item.classList.remove('border-emerald-500/30', 'bg-emerald-50/10');
    } else {
        // Close other items
        const allContents = document.querySelectorAll('.faq-content');
        allContents.forEach(c => {
            c.style.maxHeight = '0px';
            const span = c.closest('.faq-item').querySelector('button span:last-child');
            span.style.transform = 'rotate(0deg)';
            c.closest('.faq-item').classList.remove('border-emerald-500/30', 'bg-emerald-50/10');
        });

        // Open current item
        content.style.maxHeight = content.scrollHeight + "px";
        iconSpan.style.transform = 'rotate(45deg)';
        item.classList.add('border-emerald-500/30', 'bg-emerald-50/10');
    }
};

// 9. Filter FAQs
window.filterFaqs = () => {
    const input = document.getElementById('faq-search');
    const filter = input.value.toLowerCase().trim();
    const items = document.querySelectorAll('.faq-item');
    const emptyState = document.getElementById('faq-empty-state');
    let visibleCount = 0;

    items.forEach(item => {
        const question = item.querySelector('button span').innerText.toLowerCase();
        const answer = item.querySelector('.faq-content').innerText.toLowerCase();
        const searchAttr = item.getAttribute('data-search').toLowerCase();

        if (question.includes(filter) || answer.includes(filter) || searchAttr.includes(filter)) {
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.classList.add('hidden');
            
            // Close if hidden
            const content = item.querySelector('.faq-content');
            content.style.maxHeight = '0px';
            const iconSpan = item.querySelector('button span:last-child');
            iconSpan.style.transform = 'rotate(0deg)';
            item.classList.remove('border-emerald-500/30', 'bg-emerald-50/10');
        }
    });

    if (emptyState) {
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }
};
