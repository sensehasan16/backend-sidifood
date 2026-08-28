<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SidiFood — Katalog & Pencarian Nutrisi Kalori Makanan</title>

    <!-- Google Fonts & Font Awesome Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-dark: #0f172a;
            --bg-card: rgba(30, 41, 59, 0.7);
            --bg-card-hover: rgba(51, 65, 85, 0.8);
            --border-color: rgba(255, 255, 255, 0.1);
            --primary: #10b981;
            --primary-glow: rgba(16, 185, 129, 0.4);
            --accent-orange: #f59e0b;
            --accent-red: #ef4444;
            --accent-blue: #3b82f6;
            --accent-purple: #8b5cf6;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: radial-gradient(circle at 50% -20%, #1e1b4b 0%, #0f172a 60%, #090d16 100%);
            color: var(--text-main);
            min-height: 100vh;
            padding-bottom: 60px;
        }

        /* Glassmorphism Container */
        .glass-panel {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }

        header {
            padding: 30px 20px;
            text-align: center;
            position: relative;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #34d399 0%, #10b981 50%, #059669 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .brand-logo i {
            font-size: 32px;
            color: #34d399;
            -webkit-text-fill-color: initial;
            filter: drop-shadow(0 0 10px rgba(52, 211, 153, 0.5));
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 15px;
            margin-top: 8px;
            font-weight: 400;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Search Section */
        .search-box-wrapper {
            position: relative;
            max-width: 680px;
            margin: 30px auto;
        }

        .search-input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input-group i.search-icon {
            position: absolute;
            left: 20px;
            font-size: 20px;
            color: var(--primary);
        }

        .search-input {
            width: 100%;
            padding: 18px 20px 18px 56px;
            font-size: 17px;
            background: rgba(30, 41, 59, 0.85);
            border: 2px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            color: #fff;
            outline: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 25px var(--primary-glow);
            background: rgba(30, 41, 59, 0.95);
        }

        .search-input::placeholder {
            color: #64748b;
        }

        .btn-add-food {
            position: absolute;
            right: 10px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-add-food:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        }

        /* Filter Pills */
        .filter-container {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 10px 5px 20px 5px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-muted);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .filter-btn:hover {
            background: rgba(51, 65, 85, 0.8);
            color: #fff;
            transform: translateY(-1px);
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #fff;
            border-color: #34d399;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);
        }

        /* Stats Bar */
        .stats-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 15px 0;
            padding: 0 5px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .stats-summary strong {
            color: var(--primary);
        }

        /* Food Card Grid */
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 22px;
            margin-top: 10px;
        }

        .food-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            position: relative;
            cursor: pointer;
        }

        .food-card:hover {
            transform: translateY(-6px);
            background: var(--bg-card-hover);
            border-color: rgba(52, 211, 153, 0.3);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }

        .card-image-wrapper {
            position: relative;
            height: 160px;
            width: 100%;
            overflow: hidden;
            background: #1e293b;
        }

        .card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .food-card:hover .card-image {
            transform: scale(1.08);
        }

        .health-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .health-badge.healthy {
            background: rgba(16, 185, 129, 0.85);
            color: #fff;
        }

        .health-badge.unhealthy {
            background: rgba(239, 68, 68, 0.85);
            color: #fff;
        }

        .category-tag {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.85);
            color: #cbd5e1;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .food-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .calorie-badge {
            background: rgba(245, 158, 11, 0.15);
            color: var(--accent-orange);
            border: 1px solid rgba(245, 158, 11, 0.3);
            padding: 4px 10px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .macros-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin: 14px 0 10px 0;
            background: rgba(15, 23, 42, 0.5);
            padding: 10px;
            border-radius: 12px;
            text-align: center;
        }

        .macro-item {
            display: flex;
            flex-direction: column;
        }

        .macro-label {
            font-size: 10px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .macro-value {
            font-size: 13px;
            font-weight: 700;
        }

        .macro-val-p { color: #60a5fa; }
        .macro-val-c { color: #f59e0b; }
        .macro-val-f { color: #f43f5e; }
        .macro-val-fib { color: #34d399; }

        .card-notes {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 8px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-footer-btns {
            margin-top: 14px;
            display: flex;
            gap: 8px;
        }

        .btn-calc-portion {
            flex: 1;
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 8px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-calc-portion:hover {
            background: rgba(16, 185, 129, 0.3);
            color: #fff;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(9, 13, 22, 0.8);
            backdrop-filter: blur(10px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-card {
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            width: 100%;
            max-width: 580px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 28px;
            position: relative;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .modal-overlay.active .modal-card {
            transform: translateY(0);
        }

        .modal-close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .modal-close-btn:hover {
            background: rgba(239, 68, 68, 0.6);
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 6px;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 12px 14px;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            color: #fff;
            font-size: 14px;
            outline: none;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--primary);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }

        .btn-submit:hover {
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6);
        }

        /* Calculator Display in Modal */
        .calc-portion-slider {
            width: 100%;
            margin: 15px 0;
            accent-color: var(--primary);
        }

        .calc-nutrients-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 20px;
        }

        .calc-nutri-box {
            background: rgba(15, 23, 42, 0.6);
            padding: 14px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .calc-nutri-label {
            font-size: 13px;
            color: var(--text-muted);
        }

        .calc-nutri-val {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
        }

        /* Empty & Loading States */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            color: #475569;
        }

        .pulse-loader {
            text-align: center;
            padding: 50px 0;
            color: var(--primary);
        }

        /* Notification Toast */
        .toast {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #10b981;
            color: white;
            padding: 14px 24px;
            border-radius: 14px;
            font-weight: 600;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            z-index: 2000;
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body>

    <header>
        <div class="brand-logo">
            <i class="fa-solid fa-leaf"></i>
            <span>SidiFood</span>
        </div>
        <p class="subtitle">Katalog & Kalkulator Kalori Nutrisi Makanan Indonesia & Internasional</p>
    </header>

    <div class="container">
        <!-- Main Search Input Bar -->
        <div class="search-box-wrapper">
            <div class="search-input-group">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" id="searchInput" class="search-input" style="padding-right:20px;" placeholder="Ketik makanan yang Anda makan... (contoh: Ayam Geprek, Nasi Padang, Seblak, Kwetiau, Es Cendol)" autocomplete="off">
            </div>
        </div>

        <!-- Category Filters -->
        <div class="filter-container">
            <button class="filter-btn active" data-category="all"><i class="fa-solid fa-border-all"></i> Semua</button>
            <button class="filter-btn" data-category="healthy"><i class="fa-solid fa-heart-pulse"></i> Makanan Sehat</button>
            <button class="filter-btn" data-category="unhealthy"><i class="fa-solid fa-triangle-exclamation"></i> Kurang Sehat</button>
            <button class="filter-btn" data-category="lauk"><i class="fa-solid fa-drumstick-bite"></i> Lauk Pauk</button>
            <button class="filter-btn" data-category="sayur"><i class="fa-solid fa-carrot"></i> Sayuran</button>
            <button class="filter-btn" data-category="buah"><i class="fa-solid fa-apple-whole"></i> Buah-Buahan</button>
            <button class="filter-btn" data-category="minuman"><i class="fa-solid fa-mug-hot"></i> Minuman</button>
            <button class="filter-btn" data-category="snack"><i class="fa-solid fa-cookie-bite"></i> Snack & Camilan</button>
            <button class="filter-btn" data-category="karbohidrat"><i class="fa-solid fa-bowl-rice"></i> Karbohidrat</button>
            <button class="filter-btn" data-category="protein"><i class="fa-solid fa-egg"></i> Tinggi Protein</button>
        </div>

        <!-- Stats Counter -->
        <div class="stats-summary">
            <div>Menampilkan <strong id="foodCount">0</strong> data makanan</div>
            <div><i class="fa-solid fa-database"></i> Database Terkoneksi API</div>
        </div>

        <!-- Food List Cards Grid -->
        <div id="foodGrid" class="food-grid">
            <div class="pulse-loader"><i class="fa-solid fa-circle-notch fa-spin fa-2x"></i><p style="margin-top:10px;">Memuat data makanan...</p></div>
        </div>
    </div>

    <!-- Modal Kalkulator Porsi -->
    <div class="modal-overlay" id="calcModal">
        <div class="modal-card">
            <button class="modal-close-btn" onclick="closeCalcModal()"><i class="fa-solid fa-xmark"></i></button>
            <h3 style="font-size:20px; font-weight:700; color:#fff;" id="modalFoodName">Hitung Nutrisi Porsi</h3>
            <p style="font-size:13px; color:var(--text-muted); margin-top:4px;" id="modalFoodCategory">Kategori</p>
            
            <div style="margin-top:20px;">
                <label class="form-label" style="display:flex; justify-between; align-items:center;">
                    <span>Ukuran Porsi (Gram / Servings)</span>
                    <strong style="color:var(--primary); font-size:16px;" id="portionLabel">100 gram (1 porsi standar)</strong>
                </label>
                <input type="range" id="portionRange" class="calc-portion-slider" min="25" max="500" step="25" value="100">
            </div>

            <div class="calc-nutrients-grid">
                <div class="calc-nutri-box">
                    <span class="calc-nutri-label"><i class="fa-solid fa-fire" style="color:var(--accent-orange)"></i> Total Kalori</span>
                    <span class="calc-nutri-val" style="color:var(--accent-orange)" id="calcCal">0 kcal</span>
                </div>
                <div class="calc-nutri-box">
                    <span class="calc-nutri-label"><i class="fa-solid fa-child" style="color:#60a5fa"></i> Protein</span>
                    <span class="calc-nutri-val" style="color:#60a5fa" id="calcProtein">0 g</span>
                </div>
                <div class="calc-nutri-box">
                    <span class="calc-nutri-label"><i class="fa-solid fa-wheat-awn" style="color:#f59e0b"></i> Karbohidrat</span>
                    <span class="calc-nutri-val" style="color:#f59e0b" id="calcCarb">0 g</span>
                </div>
                <div class="calc-nutri-box">
                    <span class="calc-nutri-label"><i class="fa-solid fa-droplet" style="color:#f43f5e"></i> Lemak</span>
                    <span class="calc-nutri-val" style="color:#f43f5e" id="calcFat">0 g</span>
                </div>
                <div class="calc-nutri-box">
                    <span class="calc-nutri-label"><i class="fa-solid fa-seedling" style="color:#34d399"></i> Serat</span>
                    <span class="calc-nutri-val" style="color:#34d399" id="calcFiber">0 g</span>
                </div>
                <div class="calc-nutri-box">
                    <span class="calc-nutri-label"><i class="fa-solid fa-cube" style="color:#a78bfa"></i> Gula</span>
                    <span class="calc-nutri-val" style="color:#a78bfa" id="calcSugar">0 g</span>
                </div>
                <div class="calc-nutri-box">
                    <span class="calc-nutri-label"><i class="fa-solid fa-vial" style="color:#cbd5e1"></i> Natrium</span>
                    <span class="calc-nutri-val" style="color:#cbd5e1" id="calcSodium">0 mg</span>
                </div>
                <div class="calc-nutri-box">
                    <span class="calc-nutri-label"><i class="fa-solid fa-pills" style="color:#38bdf8"></i> Vitamin</span>
                    <span class="calc-nutri-val" style="font-size:12px; color:#38bdf8;" id="calcVitamins">-</span>
                </div>
            </div>

            <div style="background:rgba(15,23,42,0.6); padding:14px; border-radius:14px; margin-top:16px; border:1px solid rgba(255,255,255,0.08);">
                <div style="font-size:12px; color:var(--text-muted); font-weight:600;"><i class="fa-solid fa-lightbulb" style="color:#f59e0b"></i> Catatan & Rekomendasi Kesehatan:</div>
                <div style="font-size:13px; color:#e2e8f0; margin-top:4px;" id="calcNotes">--</div>
            </div>
        </div>
    </div>

    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast"><i class="fa-solid fa-circle-check"></i> <span id="toastMsg">Berhasil!</span></div>

    <script>
        let allFoods = [];
        let currentFilter = 'all';
        let selectedFoodForCalc = null;

        // Fetch Foods from API
        async function fetchFoods(searchQuery = '') {
            try {
                let url = '/api/foods';
                if (searchQuery) {
                    url += '?search=' + encodeURIComponent(searchQuery);
                }
                const res = await fetch(url);
                const result = await res.json();

                if (result.success) {
                    allFoods = result.data;
                    renderFoods();
                }
            } catch (err) {
                console.error('Error fetching foods:', err);
                document.getElementById('foodGrid').innerHTML = `
                    <div class="empty-state">
                        <i class="fa-solid fa-triangle-exclamation" style="color:#ef4444;"></i>
                        <p>Gagal memuat data makanan dari server API.</p>
                    </div>`;
            }
        }

        // Render Food Cards
        function renderFoods() {
            const grid = document.getElementById('foodGrid');
            const searchVal = document.getElementById('searchInput').value.toLowerCase().trim();

            let filtered = allFoods.filter(food => {
                // Category Filter
                if (currentFilter === 'healthy' && !food.is_healthy) return false;
                if (currentFilter === 'unhealthy' && food.is_healthy) return false;
                if (currentFilter !== 'all' && currentFilter !== 'healthy' && currentFilter !== 'unhealthy') {
                    if (food.category !== currentFilter) return false;
                }
                // Text Search Filter
                if (searchVal && !food.name.toLowerCase().includes(searchVal) && !(food.notes && food.notes.toLowerCase().includes(searchVal))) {
                    return false;
                }
                return true;
            });

            document.getElementById('foodCount').innerText = filtered.length;

            if (filtered.length === 0) {
                grid.innerHTML = `
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <i class="fa-solid fa-bowl-rice"></i>
                        <h3>Makanan tidak ditemukan</h3>
                        <p style="margin-top:6px;">Coba gunakan kata kunci pencarian lain atau klik "Input Makanan Baru".</p>
                    </div>`;
                return;
            }

            const defaultImg = 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=600&auto=format&fit=crop&q=80';

            grid.innerHTML = filtered.map(food => {
                const img = food.image_url || food.image || defaultImg;
                const isHealthy = food.is_healthy;
                const healthBadgeClass = isHealthy ? 'healthy' : 'unhealthy';
                const healthText = isHealthy ? '<i class="fa-solid fa-leaf"></i> Sehat' : '<i class="fa-solid fa-triangle-exclamation"></i> Kurang Sehat';

                return `
                <div class="food-card" onclick="openCalcModal(${food.id})">
                    <div class="card-image-wrapper">
                        <img src="${img}" alt="${food.name}" class="card-image" onerror="this.src='${defaultImg}'">
                        <span class="health-badge ${healthBadgeClass}">${healthText}</span>
                        <span class="category-tag">${food.category || 'makanan'}</span>
                    </div>
                    <div class="card-body">
                        <div class="food-title">
                            <span>${food.name}</span>
                            <span class="calorie-badge">${food.calories} kcal</span>
                        </div>
                        <div class="macros-row">
                            <div class="macro-item">
                                <span class="macro-label">Protein</span>
                                <span class="macro-value macro-val-p">${food.protein || 0}g</span>
                            </div>
                            <div class="macro-item">
                                <span class="macro-label">Karbo</span>
                                <span class="macro-value macro-val-c">${food.carbohydrate || 0}g</span>
                            </div>
                            <div class="macro-item">
                                <span class="macro-label">Lemak</span>
                                <span class="macro-value macro-val-f">${food.fat || 0}g</span>
                            </div>
                            <div class="macro-item">
                                <span class="macro-label">Serat</span>
                                <span class="macro-value macro-val-fib">${food.fiber || 0}g</span>
                            </div>
                        </div>
                        <div class="card-notes">${food.notes || 'Nutrisi seimbang.'}</div>
                        <div class="card-footer-btns">
                            <button class="btn-calc-portion" onclick="event.stopPropagation(); openCalcModal(${food.id})">
                                <i class="fa-solid fa-calculator"></i> Hitung Porsi
                            </button>
                        </div>
                    </div>
                </div>`;
            }).join('');
        }

        // Live Search Input Listener
        document.getElementById('searchInput').addEventListener('input', () => {
            renderFoods();
        });

        // Filter Pills Event Listeners
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentFilter = btn.getAttribute('data-category');
                renderFoods();
            });
        });

        // Open Portion Calc Modal
        function openCalcModal(foodId) {
            selectedFoodForCalc = allFoods.find(f => f.id === foodId);
            if (!selectedFoodForCalc) return;

            document.getElementById('modalFoodName').innerText = selectedFoodForCalc.name;
            document.getElementById('modalFoodCategory').innerText = 'Kategori: ' + (selectedFoodForCalc.category || 'Umum') + ' | ' + (selectedFoodForCalc.is_healthy ? 'Makanan Sehat 🌿' : 'Kurang Sehat ⚠️');
            document.getElementById('portionRange').value = 100;
            
            updateCalcValues();
            document.getElementById('calcModal').classList.add('active');
        }

        function closeCalcModal() {
            document.getElementById('calcModal').classList.remove('active');
        }

        // Portion Slider Listener
        document.getElementById('portionRange').addEventListener('input', updateCalcValues);

        function updateCalcValues() {
            if (!selectedFoodForCalc) return;
            const grams = parseFloat(document.getElementById('portionRange').value);
            const ratio = grams / 100;

            document.getElementById('portionLabel').innerText = `${grams} gram (${(grams/100).toFixed(1)} porsi)`;
            document.getElementById('calcCal').innerText = Math.round(selectedFoodForCalc.calories * ratio) + ' kcal';
            document.getElementById('calcProtein').innerText = (selectedFoodForCalc.protein * ratio).toFixed(1) + ' g';
            document.getElementById('calcCarb').innerText = (selectedFoodForCalc.carbohydrate * ratio).toFixed(1) + ' g';
            document.getElementById('calcFat').innerText = (selectedFoodForCalc.fat * ratio).toFixed(1) + ' g';
            document.getElementById('calcFiber').innerText = (selectedFoodForCalc.fiber * ratio).toFixed(1) + ' g';
            document.getElementById('calcSugar').innerText = (selectedFoodForCalc.sugar * ratio).toFixed(1) + ' g';
            document.getElementById('calcSodium').innerText = Math.round(selectedFoodForCalc.sodium * ratio) + ' mg';
            document.getElementById('calcVitamins').innerText = selectedFoodForCalc.vitamins || 'A, C, Mineral Alami';
            document.getElementById('calcNotes').innerText = selectedFoodForCalc.notes || 'Catatan gizi seimbang untuk kesehatan tubuh.';
        }

        // Toast Notification
        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMsg').innerText = msg;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3500);
        }

        // Initial Load
        fetchFoods();
    </script>
</body>
</html>
