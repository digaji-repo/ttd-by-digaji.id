<?php /* TTD Digital by Digaji.id */ ?>
<!DOCTYPE html>
<html lang="id" class="antialiased">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta http-equiv="Content-Security-Policy" content="object-src 'none'; base-uri 'self'; form-action 'self';" />
  <title>TTD Digital — Studio Tanda Tangan</title>

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="/logo/favicon.ico" />
  <link rel="icon" type="image/png" sizes="32x32" href="/logo/favicon-32x32.png" />
  <link rel="icon" type="image/png" sizes="192x192" href="/logo/icon-192.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="/logo/apple-touch-icon.png" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', '"SF Pro Display"', 'Inter', 'system-ui', 'sans-serif'],
          },
          colors: {
            ios: {
              bg: '#F2F2F7',
              bgDark: '#000000',
              card: '#FFFFFF',
              cardDark: '#1C1C1E',
              elevatedDark: '#2C2C2E',
              blue: '#007AFF',
              blueDark: '#0A84FF',
              red: '#FF3B30',
              redDark: '#FF453A',
              green: '#34C759',
              greenDark: '#30D158',
              wa: '#25D366',
              sep: 'rgba(60, 60, 67, 0.12)',
              sepDark: 'rgba(84, 84, 88, 0.48)',
            }
          }
        }
      }
    };
  </script>

  <!-- Authentic Handwriting Fonts for "Ketik" Mode & Inter Fallback -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Dancing+Script:wght@500;700&family=Great+Vibes&family=Homemade+Apple&family=Inter:wght@400;500;600;700&family=Sacramento&display=swap" rel="stylesheet" />

  <style>
    /* Minimal native iOS primitives that complement Tailwind utilities */
    :root {
      --safe-top: env(safe-area-inset-top, 0px);
      --safe-bottom: env(safe-area-inset-bottom, 0px);
    }

    html, body {
      height: 100%;
      overscroll-behavior: none;
      -webkit-tap-highlight-color: transparent;
      user-select: none;
      -webkit-user-select: none;
    }

    input, textarea {
      user-select: text;
      -webkit-user-select: text;
    }

    /* Authentic iOS Frosted Glass */
    .ios-glass {
      background: rgba(255, 255, 255, 0.78);
      backdrop-filter: blur(22px) saturate(185%);
      -webkit-backdrop-filter: blur(22px) saturate(185%);
    }
    .dark .ios-glass {
      background: rgba(28, 28, 30, 0.80);
      backdrop-filter: blur(22px) saturate(185%);
      -webkit-backdrop-filter: blur(22px) saturate(185%);
    }

    /* Subtle Transparency Checkerboard */
    .bg-checkerboard {
      background-color: #ffffff;
      background-image:
        linear-gradient(45deg, #ececf0 25%, transparent 25%),
        linear-gradient(-45deg, #ececf0 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #ececf0 75%),
        linear-gradient(-45deg, transparent 75%, #ececf0 75%);
      background-size: 16px 16px;
      background-position: 0 0, 0 8px, 8px -8px, -8px 0;
    }
    .dark .bg-checkerboard {
      background-color: #161618;
      background-image:
        linear-gradient(45deg, #222226 25%, transparent 25%),
        linear-gradient(-45deg, #222226 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #222226 75%),
        linear-gradient(-45deg, transparent 75%, #222226 75%);
      background-size: 16px 16px;
      background-position: 0 0, 0 8px, 8px -8px, -8px 0;
    }

    /* iOS Precision Range Slider */
    input[type="range"].ios-slider {
      -webkit-appearance: none;
      appearance: none;
      height: 4px;
      border-radius: 9999px;
      background: rgba(120, 120, 128, 0.24);
      outline: none;
    }
    .dark input[type="range"].ios-slider {
      background: rgba(120, 120, 128, 0.42);
    }
    input[type="range"].ios-slider::-webkit-slider-thumb {
      -webkit-appearance: none;
      appearance: none;
      width: 24px;
      height: 24px;
      border-radius: 9999px;
      background: #ffffff;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.22), 0 0 0 0.5px rgba(0, 0, 0, 0.08);
      cursor: pointer;
      transition: transform 0.14s cubic-bezier(0.25, 1, 0.5, 1);
    }
    input[type="range"].ios-slider::-webkit-slider-thumb:active {
      transform: scale(1.12);
    }
    input[type="range"].ios-slider::-moz-range-thumb {
      width: 24px;
      height: 24px;
      border: none;
      border-radius: 9999px;
      background: #ffffff;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.22), 0 0 0 0.5px rgba(0, 0, 0, 0.08);
      cursor: pointer;
    }

    /* Spring-like Bottom Sheet, Modal & Backdrop Transitions */
    .ios-sheet-panel {
      transition: transform 0.38s cubic-bezier(0.32, 0.72, 0, 1);
      will-change: transform;
    }
    .ios-sheet-backdrop {
      transition: opacity 0.32s cubic-bezier(0.32, 0.72, 0, 1);
      will-change: opacity;
    }
    .is-dragging {
      transition: none !important;
    }
    #sheetDragHandle {
      touch-action: none;
    }
    .ios-confirm-backdrop {
      transition: opacity 0.24s cubic-bezier(0.32, 0.72, 0, 1);
    }
    .ios-confirm-card {
      transition: transform 0.26s cubic-bezier(0.32, 0.72, 0, 1), opacity 0.22s ease;
    }

    /* Drawing Canvas Touch Lock */
    #mainCanvas {
      touch-action: none;
      cursor: crosshair;
    }

    /* Hide scrollbars cleanly in horizontal strips */
    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
  </style>
</head>

<body class="bg-ios-bg dark:bg-ios-bgDark text-neutral-900 dark:text-neutral-50 font-sans h-[100dvh] w-full overflow-hidden flex flex-col transition-colors duration-200">

  <!-- ==================== TOP NAVIGATION BAR ==================== -->
  <header id="topBar" class="shrink-0 z-30 ios-glass border-b border-black/[0.08] dark:border-white/[0.10] px-3 sm:px-5 pt-2 pb-2.5 transition-all duration-200" style="padding-top: max(0.5rem, var(--safe-top));">
    <div class="max-w-3xl mx-auto flex flex-col gap-2">
      <!-- Row 1: Action Controls + Title/Export -->
      <div class="flex items-center justify-between gap-2">
        <!-- Left: Undo / Redo / Clear -->
        <div class="flex items-center gap-1">
          <button id="btnUndo" type="button" title="Urungkan" aria-label="Urungkan"
            class="w-9 h-9 rounded-full flex items-center justify-center text-neutral-800 dark:text-neutral-200 hover:bg-black/[0.05] dark:hover:bg-white/[0.08] active:scale-90 transition disabled:opacity-30 disabled:pointer-events-none">
            <svg class="w-[19px] h-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 14L4 9l5-5" />
              <path d="M20 20v-7a4 4 0 0 0-4-4H4" />
            </svg>
          </button>
          <button id="btnRedo" type="button" title="Ulangi" aria-label="Ulangi"
            class="w-9 h-9 rounded-full flex items-center justify-center text-neutral-800 dark:text-neutral-200 hover:bg-black/[0.05] dark:hover:bg-white/[0.08] active:scale-90 transition disabled:opacity-30 disabled:pointer-events-none">
            <svg class="w-[19px] h-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 14l5-5-5-5" />
              <path d="M4 20v-7a4 4 0 0 1 4-4h12" />
            </svg>
          </button>
          <button id="btnClear" type="button" title="Bersihkan" aria-label="Bersihkan"
            class="px-2.5 h-9 rounded-full text-[14px] font-medium text-ios-red dark:text-ios-redDark hover:bg-red-500/10 active:scale-95 transition disabled:opacity-30 disabled:pointer-events-none">
            Hapus
          </button>
        </div>

        <!-- Center Brand Label (Desktop / Subtle on Mobile) -->
        <div class="hidden sm:flex items-center gap-1.5 text-[15px] font-semibold tracking-tight text-neutral-900 dark:text-white">
          <span>TTD Digital</span>
        </div>

        <!-- Right: Theme Toggle + Primary Share/Export Pill -->
        <div class="flex items-center gap-1.5">
          <button id="btnTheme" type="button" title="Ubah Tema" aria-label="Ubah Tema Terang atau Gelap"
            class="w-9 h-9 rounded-full flex items-center justify-center text-neutral-700 dark:text-neutral-300 hover:bg-black/[0.05] dark:hover:bg-white/[0.08] active:scale-90 transition">
            <!-- Sun Icon (shown in dark) -->
            <svg id="iconSun" class="w-[19px] h-[19px] hidden dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="4" />
              <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
            </svg>
            <!-- Moon Icon (shown in light) -->
            <svg id="iconMoon" class="w-[18px] h-[18px] block dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
            </svg>
          </button>

          <button id="btnTopExport" type="button"
            class="h-9 px-3.5 rounded-full bg-ios-blue dark:bg-ios-blueDark text-white text-[14px] font-semibold flex items-center gap-1.5 shadow-sm active:scale-95 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3v12" />
              <path d="M8 7l4-4 4 4" />
              <path d="M4 13v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6" />
            </svg>
            <span>Ekspor</span>
          </button>
        </div>
      </div>

      <!-- Row 2: Authentic iOS Segmented Control -->
      <div class="relative bg-black/[0.06] dark:bg-white/[0.11] p-[3px] rounded-[11px] grid grid-cols-3 text-[13px] font-medium select-none" role="tablist" aria-label="Mode Pembuatan TTD">
        <div id="segmentThumb" class="absolute top-[3px] bottom-[3px] left-[3px] w-[calc(33.333%-2px)] bg-white dark:bg-[#3A3A3C] rounded-[8.5px] shadow-[0_1px_3px_rgba(0,0,0,0.12),0_0.5px_1px_rgba(0,0,0,0.06)] transition-transform duration-200 ease-out pointer-events-none"></div>
        <button data-mode="draw" role="tab" aria-selected="true"
          class="mode-tab relative z-10 py-1.5 rounded-[8.5px] text-center transition-colors text-neutral-900 dark:text-white font-semibold">
          Gambar
        </button>
        <button data-mode="type" role="tab" aria-selected="false"
          class="mode-tab relative z-10 py-1.5 rounded-[8.5px] text-center transition-colors text-neutral-600 dark:text-neutral-300">
          Ketik
        </button>
        <button data-mode="scan" role="tab" aria-selected="false"
          class="mode-tab relative z-10 py-1.5 rounded-[8.5px] text-center transition-colors text-neutral-600 dark:text-neutral-300">
          Scan / Hapus BG
        </button>
      </div>
    </div>
  </header>

  <!-- ==================== MAIN CANVAS WORKSPACE ==================== -->
  <main class="flex-1 min-h-0 w-full flex flex-col items-center justify-center px-3 sm:px-5 py-3 relative overflow-hidden">
    <div class="w-full max-w-3xl h-full flex flex-col gap-2.5 min-h-0">

      <!-- Mode-specific Quick Bar: TYPE Input -->
      <div id="typeInputBar" class="hidden shrink-0">
        <div class="flex items-center gap-2 bg-white dark:bg-ios-cardDark rounded-2xl px-3.5 py-2 shadow-[0_1px_3px_rgba(0,0,0,0.06)] border border-black/[0.06] dark:border-white/[0.09]">
          <svg class="w-4 h-4 text-neutral-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="4 7 4 4 20 4 20 7" /><line x1="9" y1="20" x2="15" y2="20" /><line x1="12" y1="4" x2="12" y2="20" />
          </svg>
          <input id="inputSignatureText" type="text" maxlength="42" placeholder="Ketik nama atau paraf Anda..."
            class="w-full bg-transparent text-[15px] text-neutral-900 dark:text-white placeholder:text-neutral-400 focus:outline-none" />
          <button id="btnClearTyped" type="button" class="hidden text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-200 p-1">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm3.54 12.12a1 1 0 0 1-1.42 1.42L12 13.41l-2.12 2.13a1 1 0 0 1-1.42-1.42L10.59 12 8.46 9.88a1 1 0 0 1 1.42-1.42L12 10.59l2.12-2.13a1 1 0 1 1 1.42 1.42L13.41 12z"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- Mode-specific Quick Bar: SCAN Controls (shown when photo loaded) -->
      <div id="scanQuickBar" class="hidden shrink-0">
        <div class="flex items-center justify-between gap-2 bg-white dark:bg-ios-cardDark rounded-2xl px-3 py-2 shadow-[0_1px_3px_rgba(0,0,0,0.06)] border border-black/[0.06] dark:border-white/[0.09]">
          <div class="flex items-center gap-1.5">
            <button id="btnScanRotate" type="button" class="px-2.5 py-1.5 rounded-xl bg-black/[0.05] dark:bg-white/[0.09] text-[12.5px] font-medium flex items-center gap-1 active:scale-95 transition">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8" /><path d="M21 3v5h-5" />
              </svg>
              <span>Putar</span>
            </button>
            <button id="btnScanRecolorQuick" type="button" class="px-2.5 py-1.5 rounded-xl bg-black/[0.05] dark:bg-white/[0.09] text-[12.5px] font-medium active:scale-95 transition">
              Warna Tinta: Asli
            </button>
          </div>
          <button id="btnScanChangePhoto" type="button" class="px-2.5 py-1.5 rounded-xl text-ios-blue dark:text-ios-blueDark text-[12.5px] font-semibold active:scale-95 transition">
            Ganti Foto
          </button>
        </div>
      </div>

      <!-- Canvas Frame Container -->
      <div id="canvasCard" class="relative flex-1 min-h-0 w-full rounded-[24px] overflow-hidden shadow-[0_2px_16px_rgba(0,0,0,0.06)] dark:shadow-[0_2px_20px_rgba(0,0,0,0.45)] border border-black/[0.08] dark:border-white/[0.11] bg-checkerboard transition-colors duration-200">

        <!-- Interactive Drawing / Preview Canvas -->
        <canvas id="mainCanvas" class="w-full h-full block relative z-10"></canvas>

        <!-- Non-exported Signature Baseline Guide Overlay -->
        <div id="guideOverlay" class="pointer-events-none absolute inset-0 z-20 flex flex-col justify-end px-7 sm:px-12 pb-[22%] transition-opacity duration-200">
          <div class="flex items-end gap-2.5 opacity-40 dark:opacity-35">
            <span class="text-[20px] leading-none font-light text-neutral-500 dark:text-neutral-400 select-none pb-0.5">&times;</span>
            <div class="flex-1 border-b border-dashed border-neutral-400 dark:border-neutral-500 mb-1.5"></div>
          </div>
        </div>

        <!-- Subtle Empty Hint for Draw Mode -->
        <div id="drawEmptyHint" class="pointer-events-none absolute inset-0 z-20 flex flex-col items-center justify-center text-center px-6 transition-opacity duration-200">
          <div class="w-11 h-11 rounded-2xl bg-black/[0.04] dark:bg-white/[0.06] flex items-center justify-center mb-2.5 text-neutral-400 dark:text-neutral-500">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
              <path d="m15 5 4 4" />
            </svg>
          </div>
          <p class="text-[14px] font-medium text-neutral-400 dark:text-neutral-500">Goreskan tanda tangan di sini</p>
          <p class="text-[12px] text-neutral-400/80 dark:text-neutral-500/80 mt-0.5">Mendukung jari, stylus &amp; Apple Pencil</p>
        </div>

        <!-- Scan Mode Upload / Camera Empty State -->
        <div id="scanEmptyState" class="hidden absolute inset-0 z-30 flex flex-col items-center justify-center p-5 text-center bg-white/92 dark:bg-ios-cardDark/95 backdrop-blur-md">
          <div class="w-14 h-14 rounded-[18px] bg-ios-blue/10 dark:bg-ios-blueDark/15 text-ios-blue dark:text-ios-blueDark flex items-center justify-center mb-3.5">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
              <path d="M7 14c1.5-3 3.5-5 5-2s2.5 2 5-2" />
            </svg>
          </div>
          <h2 class="text-[16px] font-semibold text-neutral-900 dark:text-white tracking-tight">Hapus Latar Foto TTD Kertas</h2>
          <p class="text-[13px] text-neutral-500 dark:text-neutral-400 max-w-xs mt-1 leading-relaxed">
            Ambil foto tanda tangan di kertas putih. Latar kertas dihapus otomatis menjadi transparan langsung di perangkat Anda.
          </p>

          <div class="mt-5 flex flex-col sm:flex-row items-center gap-2.5 w-full max-w-xs">
            <label for="inputScanCamera" class="w-full py-2.5 px-4 rounded-xl bg-ios-blue dark:bg-ios-blueDark text-white text-[14px] font-semibold flex items-center justify-center gap-2 cursor-pointer active:scale-[0.98] transition shadow-sm">
              <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z" /><circle cx="12" cy="13" r="3" />
              </svg>
              <span>Kamera</span>
            </label>
            <label for="inputScanGallery" class="w-full py-2.5 px-4 rounded-xl bg-black/[0.06] dark:bg-white/[0.11] text-neutral-900 dark:text-white text-[14px] font-semibold flex items-center justify-center gap-2 cursor-pointer active:scale-[0.98] transition">
              <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2" /><circle cx="8.5" cy="8.5" r="1.5" /><polyline points="21 15 16 10 5 21" />
              </svg>
              <span>Galeri</span>
            </label>
          </div>

          <button id="btnScanDemo" type="button" class="mt-3.5 text-[13px] font-medium text-ios-blue dark:text-ios-blueDark hover:underline active:opacity-70">
            Coba simulasi kertas scan
          </button>

          <!-- Hidden File Inputs -->
          <input id="inputScanCamera" type="file" accept="image/*" capture="environment" class="hidden" />
          <input id="inputScanGallery" type="file" accept="image/*" class="hidden" />
        </div>

        <!-- Top-Left Canvas Floating Pill: Quick Remove BG Status Toggle -->
        <div class="absolute top-3 left-3 z-20 flex items-center gap-1.5">
          <button id="btnQuickBgToggle" type="button"
            class="ios-glass h-8 px-2.5 rounded-full border border-black/[0.08] dark:border-white/[0.12] text-[12px] font-medium flex items-center gap-1.5 shadow-sm active:scale-95 transition">
            <span id="bgStatusDot" class="w-2.5 h-2.5 rounded-full border border-black/20 dark:border-white/30 bg-checkerboard"></span>
            <span id="bgStatusLabel">Transparan</span>
          </button>
        </div>

        <!-- Top-Right Canvas Floating Pills: Guide & Focus Mode -->
        <div class="absolute top-3 right-3 z-20 flex items-center gap-1.5">
          <button id="btnToggleGuide" type="button" title="Tampilkan / Sembunyikan Garis Bantu" aria-label="Garis Bantu"
            class="ios-glass w-8 h-8 rounded-full border border-black/[0.08] dark:border-white/[0.12] flex items-center justify-center text-neutral-700 dark:text-neutral-200 shadow-sm active:scale-90 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <line x1="3" y1="18" x2="21" y2="18" stroke-dasharray="3 3" />
              <path d="M5 13l3 3M8 13l-3 3" />
            </svg>
          </button>
          <button id="btnFocusMode" type="button" title="Mode Fokus Kanvas" aria-label="Mode Fokus Kanvas"
            class="ios-glass w-8 h-8 rounded-full border border-black/[0.08] dark:border-white/[0.12] flex items-center justify-center text-neutral-700 dark:text-neutral-200 shadow-sm active:scale-90 transition">
            <svg id="iconExpand" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="15 3 21 3 21 9" /><polyline points="9 21 3 21 3 15" /><line x1="21" y1="3" x2="14" y2="10" /><line x1="3" y1="21" x2="10" y2="14" />
            </svg>
            <svg id="iconCollapse" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="4 14 10 14 10 20" /><polyline points="20 10 14 10 14 4" /><line x1="14" y1="10" x2="21" y2="3" /><line x1="3" y1="21" x2="10" y2="14" />
            </svg>
          </button>
        </div>

        <!-- Live Optional Name & Date Preview Footer inside Canvas Card (visual preview) -->
        <div id="metaPreviewOverlay" class="hidden pointer-events-none absolute bottom-3 left-0 right-0 z-20 text-center px-6">
          <div class="inline-flex flex-col items-center">
            <span id="metaPreviewName" class="text-[13px] font-semibold tracking-wide"></span>
            <span id="metaPreviewDate" class="text-[11px] opacity-70"></span>
          </div>
        </div>
      </div>

      <!-- Quick Inline Color Strip (Thumb Convenience on Mobile without opening sheet) -->
      <div id="quickInkStrip" class="shrink-0 flex items-center justify-between gap-2 px-1">
        <div class="flex items-center gap-2">
          <span class="text-[12px] font-medium text-neutral-500 dark:text-neutral-400">Tinta</span>
          <div id="quickSwatches" class="flex items-center gap-2">
            <!-- Populated via JS -->
          </div>
        </div>
        <div class="flex items-center gap-1.5 text-[12px] text-neutral-500 dark:text-neutral-400">
          <span id="activeStyleBadge" class="px-2 py-0.5 rounded-full bg-black/[0.05] dark:bg-white/[0.09] font-medium text-neutral-700 dark:text-neutral-300">Pena Tinta</span>
        </div>
      </div>
    </div>
  </main>

  <!-- ==================== BOTTOM FLOATING DOCK (THUMB ZONE) ==================== -->
  <nav id="bottomDock" class="shrink-0 z-30 px-3 sm:px-5 pt-1 pb-2.5 transition-all duration-200" style="padding-bottom: max(0.65rem, var(--safe-bottom));">
    <div class="max-w-lg mx-auto ios-glass rounded-[22px] border border-black/[0.08] dark:border-white/[0.12] shadow-[0_6px_24px_rgba(0,0,0,0.08)] dark:shadow-[0_6px_28px_rgba(0,0,0,0.5)] p-1.5 grid grid-cols-5 gap-1">

      <!-- 1. Gaya / Pen / Font / Scan Tuning -->
      <button data-sheet="style" type="button" class="dock-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-2xl text-neutral-700 dark:text-neutral-200 hover:bg-black/[0.05] dark:hover:bg-white/[0.08] active:scale-95 transition">
        <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 19l7-7 3 3-7 7-3-3z" /><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z" /><path d="M2 2l7.586 7.586" /><circle cx="11" cy="11" r="2" />
        </svg>
        <span id="dockStyleLabel" class="text-[10.5px] font-medium mt-1 leading-none">Gaya</span>
      </button>

      <!-- 2. Warna & Ukuran -->
      <button data-sheet="color" type="button" class="dock-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-2xl text-neutral-700 dark:text-neutral-200 hover:bg-black/[0.05] dark:hover:bg-white/[0.08] active:scale-95 transition">
        <span id="dockColorCircle" class="w-[20px] h-[20px] rounded-full border-2 border-white dark:border-neutral-700 shadow-[0_0_0_1.5px_rgba(0,0,0,0.18)] dark:shadow-[0_0_0_1.5px_rgba(255,255,255,0.25)]" style="background-color:#000000;"></span>
        <span class="text-[10.5px] font-medium mt-1 leading-none">Warna</span>
      </button>

      <!-- 3. Latar / Remove BG & Nama/Tanggal -->
      <button data-sheet="bg" type="button" class="dock-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-2xl text-neutral-700 dark:text-neutral-200 hover:bg-black/[0.05] dark:hover:bg-white/[0.08] active:scale-95 transition">
        <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="3" width="18" height="18" rx="3" />
          <path d="M3 9h18M3 15h18M9 3v18M15 3v18" stroke-opacity="0.45" />
        </svg>
        <span class="text-[10.5px] font-medium mt-1 leading-none">Latar</span>
      </button>

      <!-- 4. Dompet TTD -->
      <button data-sheet="wallet" type="button" class="dock-btn relative flex flex-col items-center justify-center py-1.5 px-1 rounded-2xl text-neutral-700 dark:text-neutral-200 hover:bg-black/[0.05] dark:hover:bg-white/[0.08] active:scale-95 transition">
        <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
        </svg>
        <span id="walletBadge" class="hidden absolute top-1 right-2.5 min-w-[15px] h-[15px] px-1 rounded-full bg-ios-blue dark:bg-ios-blueDark text-white text-[9.5px] font-bold flex items-center justify-center">0</span>
        <span class="text-[10.5px] font-medium mt-1 leading-none">Tersimpan</span>
      </button>

      <!-- 5. Bagikan WA / Unduh -->
      <button data-sheet="export" type="button" class="dock-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-2xl bg-ios-blue dark:bg-ios-blueDark text-white shadow-sm active:scale-95 transition">
        <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" /><polyline points="7 10 12 15 17 10" /><line x1="12" y1="15" x2="12" y2="3" />
        </svg>
        <span class="text-[10.5px] font-semibold mt-1 leading-none">Unduh / WA</span>
      </button>
    </div>
  </nav>

  <!-- ==================== FOOTER ==================== -->
  <footer id="appFooter" class="shrink-0 px-3 pb-1.5 pt-0.5 text-center text-[10.5px] leading-tight text-neutral-500/85 dark:text-neutral-400/80" style="padding-bottom: max(0.35rem, var(--safe-bottom));">
    <div class="max-w-lg mx-auto flex flex-wrap items-center justify-center gap-x-2 gap-y-0.5">
      <span class="font-medium">TTD Digital by Digaji.id @2026</span>
      <span class="opacity-45" aria-hidden="true">&bull;</span>
      <span class="inline-flex items-center gap-1.5">
        <span>Aplikasi ini dikembangkan oleh</span>
        <a href="https://digaji.id" target="_blank" rel="noopener noreferrer" aria-label="digaji.id" class="inline-flex items-center hover:opacity-80 transition-opacity">
          <img src="/logo/logo-tulisan-digaji.png" alt="digaji.id" class="h-3.5 w-auto block dark:hidden object-contain" />
          <img src="/logo/logo-tulisan-digaji-dark.png" alt="digaji.id" class="h-3.5 w-auto hidden dark:block object-contain" />
        </a>
      </span>
    </div>
  </footer>

  <!-- ==================== IOS BOTTOM SHEET SYSTEM ==================== -->
  <div id="sheetBackdrop" class="ios-sheet-backdrop fixed inset-0 z-40 bg-black/30 dark:bg-black/55 backdrop-blur-[2px] opacity-0 pointer-events-none"></div>

  <section id="bottomSheet" aria-modal="true" role="dialog"
    class="ios-sheet-panel fixed inset-x-0 bottom-0 z-50 translate-y-full pointer-events-none flex justify-center px-0 sm:px-4">
    <div id="sheetCard" class="pointer-events-none w-full max-w-lg ios-glass bg-white/95 dark:bg-ios-cardDark/95 rounded-t-[26px] sm:rounded-[26px] sm:mb-4 border-t sm:border border-black/[0.08] dark:border-white/[0.12] shadow-[0_-10px_40px_rgba(0,0,0,0.14)] dark:shadow-[0_-10px_40px_rgba(0,0,0,0.65)] max-h-[82dvh] flex flex-col overflow-hidden" style="padding-bottom: max(0.75rem, var(--safe-bottom));">

      <!-- Drag Grabber + Sheet Header -->
      <div id="sheetDragHandle" class="shrink-0 pt-2.5 pb-2 px-5 cursor-grab active:cursor-grabbing select-none">
        <div id="sheetGrabberPill" class="w-10 h-1.5 rounded-full bg-black/15 dark:bg-white/25 mx-auto mb-2.5 transition-all duration-150"></div>
        <div class="flex items-center justify-between">
          <h3 id="sheetTitle" class="text-[16px] font-semibold tracking-tight text-neutral-900 dark:text-white">Pengaturan</h3>
          <button id="btnCloseSheet" type="button" class="text-[15px] font-semibold text-ios-blue dark:text-ios-blueDark px-2 py-1 -mr-2 rounded-lg active:opacity-60">
            Selesai
          </button>
        </div>
      </div>

      <!-- Scrollable Sheet Body -->
      <div id="sheetBody" class="flex-1 overflow-y-auto overscroll-contain px-5 pb-3 space-y-4">

        <!-- ===== PANEL 1: GAYA (Dynamic by Mode: Draw / Type / Scan) ===== -->
        <div id="panel-style" class="sheet-panel hidden space-y-4">
          <!-- Draw Pen Styles -->
          <div id="styleDrawSection" class="space-y-4">
            <div>
              <p class="text-[12px] font-semibold uppercase tracking-wider text-neutral-500 dark:text-neutral-400 mb-2">Jenis Pena</p>
              <div class="grid grid-cols-2 gap-2">
                <button data-pen="fountain" type="button" class="pen-option p-3 rounded-2xl border text-left transition active:scale-[0.98]">
                  <div class="text-[14px] font-semibold">Pena Tinta</div>
                  <div class="text-[11.5px] opacity-65 mt-0.5">Kaligrafi halus &amp; elegan</div>
                </button>
                <button data-pen="ballpoint" type="button" class="pen-option p-3 rounded-2xl border text-left transition active:scale-[0.98]">
                  <div class="text-[14px] font-semibold">Pulpen</div>
                  <div class="text-[11.5px] opacity-65 mt-0.5">Tegas &amp; konsisten</div>
                </button>
                <button data-pen="marker" type="button" class="pen-option p-3 rounded-2xl border text-left transition active:scale-[0.98]">
                  <div class="text-[14px] font-semibold">Spidol Halus</div>
                  <div class="text-[11.5px] opacity-65 mt-0.5">Tebal &amp; ujung membulat</div>
                </button>
                <button data-pen="monoline" type="button" class="pen-option p-3 rounded-2xl border text-left transition active:scale-[0.98]">
                  <div class="text-[14px] font-semibold">Monoline</div>
                  <div class="text-[11.5px] opacity-65 mt-0.5">Tipis presisi untuk paraf</div>
                </button>
              </div>
            </div>

            <!-- Stroke Thickness -->
            <div class="bg-black/[0.035] dark:bg-white/[0.06] rounded-2xl p-3.5 space-y-3">
              <div>
                <div class="flex justify-between text-[13px] mb-1.5">
                  <span class="font-medium">Ketebalan Goresan</span>
                  <span id="valStrokeSize" class="text-neutral-500 dark:text-neutral-400 tabular-nums">3.6 px</span>
                </div>
                <input id="sliderStrokeSize" type="range" min="1.2" max="10" step="0.2" value="3.6" class="ios-slider w-full" />
              </div>

              <div class="pt-1 border-t border-black/[0.06] dark:border-white/[0.08]">
                <div class="flex justify-between text-[13px] mb-1.5">
                  <span class="font-medium">Kehalusan Kurva</span>
                  <span id="valSmoothing" class="text-neutral-500 dark:text-neutral-400 tabular-nums">65%</span>
                </div>
                <input id="sliderSmoothing" type="range" min="15" max="92" step="1" value="65" class="ios-slider w-full" />
              </div>
            </div>
          </div>

          <!-- Type Font Styles -->
          <div id="styleTypeSection" class="hidden space-y-4">
            <div>
              <p class="text-[12px] font-semibold uppercase tracking-wider text-neutral-500 dark:text-neutral-400 mb-2">Gaya Tulisan Tangan</p>
              <div id="fontList" class="grid grid-cols-1 gap-2">
                <!-- Populated by JS -->
              </div>
            </div>
            <div class="bg-black/[0.035] dark:bg-white/[0.06] rounded-2xl p-3.5 space-y-3">
              <div>
                <div class="flex justify-between text-[13px] mb-1.5">
                  <span class="font-medium">Ukuran Huruf</span>
                  <span id="valFontSize" class="text-neutral-500 dark:text-neutral-400 tabular-nums">68 px</span>
                </div>
                <input id="sliderFontSize" type="range" min="32" max="120" step="2" value="68" class="ios-slider w-full" />
              </div>
              <div class="pt-1 border-t border-black/[0.06] dark:border-white/[0.08]">
                <div class="flex justify-between text-[13px] mb-1.5">
                  <span class="font-medium">Kemiringan (Slant)</span>
                  <span id="valSlant" class="text-neutral-500 dark:text-neutral-400 tabular-nums">-4&deg;</span>
                </div>
                <input id="sliderSlant" type="range" min="-18" max="12" step="1" value="-4" class="ios-slider w-full" />
              </div>
            </div>
          </div>

          <!-- Scan Remove BG Tuning -->
          <div id="styleScanSection" class="hidden space-y-4">
            <div class="bg-black/[0.035] dark:bg-white/[0.06] rounded-2xl p-3.5 space-y-3.5">
              <div>
                <div class="flex justify-between text-[13px] mb-1.5">
                  <span class="font-medium">Sensitivitas Hapus Kertas</span>
                  <span id="valScanThreshold" class="text-neutral-500 dark:text-neutral-400 tabular-nums">185</span>
                </div>
                <input id="sliderScanThreshold" type="range" min="80" max="245" step="1" value="185" class="ios-slider w-full" />
                <p class="text-[11px] text-neutral-500 dark:text-neutral-400 mt-1">Geser ke kanan jika bayangan abu-abu kertas masih tersisa.</p>
              </div>

              <div class="pt-2 border-t border-black/[0.06] dark:border-white/[0.08]">
                <div class="flex justify-between text-[13px] mb-1.5">
                  <span class="font-medium">Ketajaman Tinta</span>
                  <span id="valScanContrast" class="text-neutral-500 dark:text-neutral-400 tabular-nums">1.5x</span>
                </div>
                <input id="sliderScanContrast" type="range" min="0.8" max="3.0" step="0.1" value="1.5" class="ios-slider w-full" />
              </div>

              <div class="pt-2 border-t border-black/[0.06] dark:border-white/[0.08]">
                <div class="flex justify-between text-[13px] mb-1.5">
                  <span class="font-medium">Zoom Gambar</span>
                  <span id="valScanZoom" class="text-neutral-500 dark:text-neutral-400 tabular-nums">100%</span>
                </div>
                <input id="sliderScanZoom" type="range" min="50" max="180" step="5" value="100" class="ios-slider w-full" />
              </div>

              <div class="pt-2 border-t border-black/[0.06] dark:border-white/[0.08] flex items-center justify-between">
                <div>
                  <div class="text-[13.5px] font-medium">Ubah ke Warna Tinta Pilihan</div>
                  <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400">Ganti tinta scan menjadi hitam/biru dokumen</div>
                </div>
                <button id="toggleScanRecolor" type="button" role="switch" aria-checked="false"
                  class="ios-switch w-[50px] h-[30px] rounded-full bg-neutral-300 dark:bg-neutral-600 p-0.5 transition-colors relative shrink-0">
                  <span class="ios-switch-knob block w-[26px] h-[26px] rounded-full bg-white shadow transition-transform"></span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== PANEL 2: WARNA TINTA ===== -->
        <div id="panel-color" class="sheet-panel hidden space-y-4">
          <div>
            <p class="text-[12px] font-semibold uppercase tracking-wider text-neutral-500 dark:text-neutral-400 mb-2.5">Palet Tinta Profesional</p>
            <div id="sheetColorGrid" class="grid grid-cols-3 gap-2.5">
              <!-- Populated by JS -->
            </div>
          </div>

          <div class="bg-black/[0.035] dark:bg-white/[0.06] rounded-2xl p-3.5 flex items-center justify-between">
            <div>
              <div class="text-[14px] font-medium">Warna Kustom</div>
              <div id="customColorHex" class="text-[12px] text-neutral-500 dark:text-neutral-400 font-mono">#000000</div>
            </div>
            <label class="relative w-11 h-11 rounded-full overflow-hidden border-2 border-white dark:border-neutral-700 shadow cursor-pointer">
              <input id="inputCustomColor" type="color" value="#000000" class="absolute -inset-2 w-16 h-16 cursor-pointer" />
            </label>
          </div>

          <button id="btnRecolorAllStrokes" type="button"
            class="w-full py-2.5 px-4 rounded-xl bg-black/[0.05] dark:bg-white/[0.09] text-[13.5px] font-medium text-neutral-800 dark:text-neutral-200 active:scale-[0.98] transition">
            Terapkan warna ini ke seluruh goresan
          </button>
        </div>

        <!-- ===== PANEL 3: LATAR (REMOVE BG) & NAMA/TANGGAL ===== -->
        <div id="panel-bg" class="sheet-panel hidden space-y-4">
          <!-- Remove BG Toggle Card -->
          <div class="bg-black/[0.035] dark:bg-white/[0.06] rounded-2xl p-3.5 space-y-3">
            <div class="flex items-center justify-between gap-3">
              <div>
                <div class="text-[14px] font-semibold">Latar Transparan (Remove BG)</div>
                <div class="text-[12px] text-neutral-500 dark:text-neutral-400">Siap tempel ke Word, Google Docs &amp; PDF</div>
              </div>
              <button id="toggleTransparentBg" type="button" role="switch" aria-checked="true"
                class="ios-switch w-[50px] h-[30px] rounded-full bg-ios-green dark:bg-ios-greenDark p-0.5 transition-colors relative shrink-0">
                <span class="ios-switch-knob block w-[26px] h-[26px] rounded-full bg-white shadow transition-transform translate-x-5"></span>
              </button>
            </div>

            <!-- Solid Background Color Choices (shown when Transparent is OFF) -->
            <div id="solidBgOptions" class="hidden pt-2.5 border-t border-black/[0.06] dark:border-white/[0.08]">
              <p class="text-[12px] font-medium text-neutral-500 dark:text-neutral-400 mb-2">Warna Latar Solid</p>
              <div class="flex items-center gap-2.5">
                <button data-bg="#FFFFFF" type="button" class="bg-swatch w-9 h-9 rounded-full bg-white border border-black/15 shadow-sm"></button>
                <button data-bg="#FAF8F5" type="button" class="bg-swatch w-9 h-9 rounded-full bg-[#FAF8F5] border border-black/15 shadow-sm" title="Kertas Kream"></button>
                <button data-bg="#F2F4F8" type="button" class="bg-swatch w-9 h-9 rounded-full bg-[#F2F4F8] border border-black/15 shadow-sm" title="Abu Kertas"></button>
                <button data-bg="#111111" type="button" class="bg-swatch w-9 h-9 rounded-full bg-[#111111] border border-white/20 shadow-sm" title="Gelap"></button>
              </div>
            </div>
          </div>

          <!-- Optional Name & Date Stamp -->
          <div class="bg-black/[0.035] dark:bg-white/[0.06] rounded-2xl p-3.5 space-y-3">
            <div class="flex items-center justify-between gap-3">
              <div>
                <div class="text-[14px] font-semibold">Tambahkan Nama Terang</div>
                <div class="text-[12px] text-neutral-500 dark:text-neutral-400">Muncul rapi di bawah tanda tangan</div>
              </div>
              <button id="toggleIncludeName" type="button" role="switch" aria-checked="false"
                class="ios-switch w-[50px] h-[30px] rounded-full bg-neutral-300 dark:bg-neutral-600 p-0.5 transition-colors relative shrink-0">
                <span class="ios-switch-knob block w-[26px] h-[26px] rounded-full bg-white shadow transition-transform"></span>
              </button>
            </div>
            <input id="inputSignerName" type="text" placeholder="Contoh: Dr. Andi Pratama, S.Kom."
              class="hidden w-full rounded-xl bg-white dark:bg-ios-elevatedDark border border-black/[0.08] dark:border-white/[0.1] px-3 py-2 text-[14px] focus:outline-none focus:ring-2 focus:ring-ios-blue/40" />

            <div class="pt-2.5 border-t border-black/[0.06] dark:border-white/[0.08] flex items-center justify-between gap-3">
              <div>
                <div class="text-[14px] font-semibold">Tambahkan Tanggal</div>
                <div class="text-[12px] text-neutral-500 dark:text-neutral-400">Format otomatis bahasa Indonesia</div>
              </div>
              <button id="toggleIncludeDate" type="button" role="switch" aria-checked="false"
                class="ios-switch w-[50px] h-[30px] rounded-full bg-neutral-300 dark:bg-neutral-600 p-0.5 transition-colors relative shrink-0">
                <span class="ios-switch-knob block w-[26px] h-[26px] rounded-full bg-white shadow transition-transform"></span>
              </button>
            </div>
            <input id="inputSignerDate" type="text"
              class="hidden w-full rounded-xl bg-white dark:bg-ios-elevatedDark border border-black/[0.08] dark:border-white/[0.1] px-3 py-2 text-[14px] focus:outline-none focus:ring-2 focus:ring-ios-blue/40" />
          </div>
        </div>

        <!-- ===== PANEL 4: DOMPET TTD (LOCAL STORAGE) ===== -->
        <div id="panel-wallet" class="sheet-panel hidden space-y-3.5">
          <div class="flex items-center gap-2">
            <input id="inputWalletLabel" type="text" maxlength="28" placeholder="Label (mis. TTD Resmi, Paraf)"
              class="flex-1 rounded-xl bg-black/[0.04] dark:bg-white/[0.08] border border-black/[0.07] dark:border-white/[0.1] px-3 py-2.5 text-[14px] focus:outline-none focus:ring-2 focus:ring-ios-blue/40" />
            <button id="btnSaveToWallet" type="button"
              class="shrink-0 px-4 py-2.5 rounded-xl bg-ios-blue dark:bg-ios-blueDark text-white text-[13.5px] font-semibold active:scale-95 transition">
              Simpan
            </button>
          </div>

          <p class="text-[11.5px] text-neutral-500 dark:text-neutral-400 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 shrink-0 text-ios-green dark:text-ios-greenDark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
            <span>Tersimpan 100% lokal di perangkat Anda, tidak dikirim ke server.</span>
          </p>

          <div id="walletList" class="space-y-2.5">
            <!-- Populated by JS -->
          </div>
        </div>

        <!-- ===== PANEL 5: EKSPOR & BAGIKAN WHATSAPP ===== -->
        <div id="panel-export" class="sheet-panel hidden space-y-4">
          <!-- Live Cropped Export Preview -->
          <div class="rounded-2xl border border-black/[0.08] dark:border-white/[0.1] overflow-hidden bg-checkerboard p-3 flex flex-col items-center justify-center min-h-[120px] relative">
            <img id="exportPreviewImg" alt="Pratinjau Ekspor TTD" class="max-h-[130px] max-w-full object-contain" />
            <div id="exportEmptyNotice" class="hidden text-[13px] text-neutral-500 py-6">Kanvas masih kosong. Buat tanda tangan terlebih dahulu.</div>
            <span id="exportMetaInfo" class="absolute bottom-2 right-2.5 text-[10.5px] font-medium px-2 py-0.5 rounded-full bg-black/60 text-white backdrop-blur-sm"></span>
          </div>

          <!-- Format Selector (PNG / JPG / WEBP) -->
          <div>
            <p class="text-[12px] font-semibold uppercase tracking-wider text-neutral-500 dark:text-neutral-400 mb-2">Format File</p>
            <div class="grid grid-cols-3 gap-2">
              <button data-format="png" type="button" class="format-option py-2.5 px-2 rounded-xl border text-center transition active:scale-95">
                <div class="text-[14px] font-bold">PNG</div>
                <div class="text-[10.5px] opacity-65">Transparan</div>
              </button>
              <button data-format="jpeg" type="button" class="format-option py-2.5 px-2 rounded-xl border text-center transition active:scale-95">
                <div class="text-[14px] font-bold">JPG</div>
                <div class="text-[10.5px] opacity-65">Latar Putih</div>
              </button>
              <button data-format="webp" type="button" class="format-option py-2.5 px-2 rounded-xl border text-center transition active:scale-95">
                <div class="text-[14px] font-bold">WEBP</div>
                <div class="text-[10.5px] opacity-65">Super Ringan</div>
              </button>
            </div>
          </div>

          <!-- Resolution & Auto-Crop Controls -->
          <div class="bg-black/[0.035] dark:bg-white/[0.06] rounded-2xl p-3.5 space-y-3">
            <div class="flex items-center justify-between">
              <div>
                <div class="text-[13.5px] font-medium">Auto-Crop Rapi</div>
                <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400">Potong ruang kosong otomatis</div>
              </div>
              <button id="toggleAutoCrop" type="button" role="switch" aria-checked="true"
                class="ios-switch w-[50px] h-[30px] rounded-full bg-ios-green dark:bg-ios-greenDark p-0.5 transition-colors relative shrink-0">
                <span class="ios-switch-knob block w-[26px] h-[26px] rounded-full bg-white shadow transition-transform translate-x-5"></span>
              </button>
            </div>

            <div class="pt-2.5 border-t border-black/[0.06] dark:border-white/[0.08] flex items-center justify-between">
              <span class="text-[13.5px] font-medium">Resolusi Ekspor</span>
              <div class="inline-flex bg-black/[0.06] dark:bg-white/[0.1] p-0.5 rounded-lg text-[12px] font-semibold">
                <button data-scale="1" type="button" class="scale-option px-2.5 py-1 rounded-md transition">1x</button>
                <button data-scale="2" type="button" class="scale-option px-2.5 py-1 rounded-md transition">2x HD</button>
                <button data-scale="3" type="button" class="scale-option px-2.5 py-1 rounded-md transition">3x Ultra</button>
              </div>
            </div>
          </div>

          <!-- Primary Action Buttons: WhatsApp Share + Download + Copy -->
          <div class="space-y-2.5 pt-1">
            <button id="btnShareWhatsApp" type="button"
              class="w-full py-3.5 px-4 rounded-2xl bg-[#25D366] hover:bg-[#20bd5a] text-white text-[15px] font-semibold flex items-center justify-center gap-2 shadow-sm active:scale-[0.98] transition">
              <!-- Minimalist WhatsApp Bubble SVG -->
              <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                <path d="M12.03 2C6.5 2 2 6.48 2 12c0 1.95.56 3.77 1.52 5.31L2 22l4.83-1.48A9.97 9.97 0 0 0 12.03 22C17.56 22 22 17.52 22 12S17.56 2 12.03 2zm5.82 14.12c-.24.68-1.42 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.14-.96-.32-1.66-.62-2.92-1.26-4.82-4.21-4.96-4.4-.15-.19-1.19-1.58-1.19-3.02 0-1.43.75-2.14 1.02-2.43.27-.29.58-.36.78-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.17.07.14.12.31.02.5-.1.19-.15.31-.29.48-.15.17-.3.38-.44.51-.15.14-.3.3-.13.59.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.19.73-.85.92-1.14.2-.29.39-.24.66-.14.27.1 1.7.8 1.99.95.29.14.49.22.56.34.07.12.07.7-.17 1.38z"/>
              </svg>
              <span>Bagikan ke WhatsApp</span>
            </button>

            <div class="grid grid-cols-2 gap-2">
              <button id="btnDownloadFile" type="button"
                class="py-3 px-4 rounded-2xl bg-ios-blue dark:bg-ios-blueDark text-white text-[14.5px] font-semibold flex items-center justify-center gap-1.5 shadow-sm active:scale-[0.98] transition">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" /><polyline points="7 10 12 15 17 10" /><line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                <span id="btnDownloadLabel">Unduh PNG</span>
              </button>

              <button id="btnCopyImage" type="button"
                class="py-3 px-4 rounded-2xl bg-black/[0.06] dark:bg-white/[0.11] text-neutral-900 dark:text-white text-[14.5px] font-semibold flex items-center justify-center gap-1.5 active:scale-[0.98] transition">
                <svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="9" y="9" width="13" height="13" rx="2" ry="2" /><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                </svg>
                <span>Salin Gambar</span>
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==================== IOS CONFIRMATION MODAL (NO NATIVE CONFIRM) ==================== -->
  <div id="confirmModal" class="ios-confirm-backdrop opacity-0 pointer-events-none fixed inset-0 z-[60] flex items-center justify-center p-6 bg-black/40 backdrop-blur-[2px]">
    <div id="confirmModalCard" class="ios-confirm-card scale-95 opacity-0 w-full max-w-[280px] rounded-[18px] ios-glass bg-white/95 dark:bg-[#2C2C2E]/95 shadow-2xl overflow-hidden text-center border border-black/[0.06] dark:border-white/[0.1]">
      <div class="px-5 pt-5 pb-4">
        <h4 id="confirmTitle" class="text-[16px] font-semibold text-neutral-900 dark:text-white">Bersihkan Kanvas?</h4>
        <p id="confirmMessage" class="text-[13px] text-neutral-600 dark:text-neutral-300 mt-1 leading-snug">Goresan saat ini akan dihapus.</p>
      </div>
      <div class="grid grid-cols-2 border-t border-black/[0.1] dark:border-white/[0.12] text-[15px]">
        <button id="confirmCancel" type="button" class="py-3 font-normal text-ios-blue dark:text-ios-blueDark border-r border-black/[0.1] dark:border-white/[0.12] active:bg-black/5 dark:active:bg-white/10">
          Batal
        </button>
        <button id="confirmOk" type="button" class="py-3 font-semibold text-ios-red dark:text-ios-redDark active:bg-black/5 dark:active:bg-white/10">
          Hapus
        </button>
      </div>
    </div>
  </div>

  <!-- ==================== IOS FLOATING TOAST (NO NATIVE ALERT) ==================== -->
  <div id="toastContainer" class="pointer-events-none fixed top-16 inset-x-0 z-[70] flex justify-center px-4">
    <div id="toastPill" class="opacity-0 -translate-y-3 transition-all duration-200 ios-glass bg-neutral-900/90 dark:bg-white/95 text-white dark:text-neutral-900 text-[13px] font-medium px-4 py-2.5 rounded-full shadow-lg flex items-center gap-2 max-w-sm text-center">
      <span id="toastText"></span>
    </div>
  </div>

  <!-- ==================== APPLICATION SCRIPT ==================== -->
  <script>
    (() => {
      'use strict';

      /* ---------------------------------------------------------------
         1. CONSTANTS & PRESETS
      --------------------------------------------------------------- */
      const STORAGE_WALLET_KEY = 'ios_ttd_wallet_v1';
      const STORAGE_THEME_KEY = 'ios_ttd_theme_v1';

      const INK_PRESETS = [
        { name: 'Hitam Pekat', hex: '#000000' },
        { name: 'Biru Dokumen', hex: '#0B3B8C' },
        { name: 'Biru Pulpen', hex: '#1D4ED8' },
        { name: 'Abu Grafit', hex: '#334155' },
        { name: 'Merah Stempel', hex: '#C81E1E' },
        { name: 'Hijau Resmi', hex: '#166534' },
      ];

      const PEN_META = {
        fountain: { label: 'Pena Tinta' },
        ballpoint: { label: 'Pulpen' },
        marker: { label: 'Spidol Halus' },
        monoline: { label: 'Monoline' },
      };

      const FONT_PRESETS = [
        { id: 'Great Vibes', label: 'Eksekutif Formal', sample: 'Budi Santoso' },
        { id: 'Dancing Script', label: 'Elegan Modern', sample: 'Budi Santoso' },
        { id: 'Sacramento', label: 'Kaligrafi Tipis', sample: 'Budi Santoso' },
        { id: 'Caveat', label: 'Santai Natural', sample: 'Budi Santoso' },
        { id: 'Homemade Apple', label: 'Pulpen Klasik', sample: 'Budi Santoso' },
      ];

      /* ---------------------------------------------------------------
         2. APPLICATION STATE
      --------------------------------------------------------------- */
      const todayFormatted = new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      }).format(new Date());

      const state = {
        mode: 'draw',            // 'draw' | 'type' | 'scan'
        activeSheet: null,       // 'style' | 'color' | 'bg' | 'wallet' | 'export' | null
        focusMode: false,
        showGuide: true,

        // Universal appearance
        inkColor: '#000000',
        transparentBg: true,
        bgColor: '#FFFFFF',

        // Draw mode state (coordinates stored relative to canvas center in CSS px)
        penStyle: 'fountain',
        strokeSize: 3.6,
        smoothing: 0.65,
        strokes: [],
        redoStack: [],
        isDrawing: false,
        currentStroke: null,

        // Type mode state
        typedText: '',
        fontFamily: 'Great Vibes',
        fontSize: 68,
        slant: -4,

        // Scan / Remove BG photo state
        scanImg: null,
        scanThreshold: 185,
        scanContrast: 1.5,
        scanZoom: 1.0,
        scanRotation: 0,
        scanRecolor: false,
        scanProcessedCanvas: null,

        // Optional printed name & date
        includeName: false,
        signerName: '',
        includeDate: false,
        signerDate: todayFormatted,

        // Export preferences
        exportFormat: 'png',     // 'png' | 'jpeg' | 'webp'
        exportScale: 2,          // 1 | 2 | 3
        autoCrop: true,

        // Local wallet
        wallet: [],
      };

      /* ---------------------------------------------------------------
         3. DOM REFERENCES
      --------------------------------------------------------------- */
      const dom = {
        topBar: document.getElementById('topBar'),
        bottomDock: document.getElementById('bottomDock'),
        quickInkStrip: document.getElementById('quickInkStrip'),
        canvasCard: document.getElementById('canvasCard'),
        canvas: document.getElementById('mainCanvas'),
        guideOverlay: document.getElementById('guideOverlay'),
        drawEmptyHint: document.getElementById('drawEmptyHint'),
        scanEmptyState: document.getElementById('scanEmptyState'),

        // Top controls
        btnUndo: document.getElementById('btnUndo'),
        btnRedo: document.getElementById('btnRedo'),
        btnClear: document.getElementById('btnClear'),
        btnTheme: document.getElementById('btnTheme'),
        btnTopExport: document.getElementById('btnTopExport'),
        segmentThumb: document.getElementById('segmentThumb'),
        modeTabs: document.querySelectorAll('.mode-tab'),

        // Canvas overlay pills
        btnQuickBgToggle: document.getElementById('btnQuickBgToggle'),
        bgStatusDot: document.getElementById('bgStatusDot'),
        bgStatusLabel: document.getElementById('bgStatusLabel'),
        btnToggleGuide: document.getElementById('btnToggleGuide'),
        btnFocusMode: document.getElementById('btnFocusMode'),
        iconExpand: document.getElementById('iconExpand'),
        iconCollapse: document.getElementById('iconCollapse'),
        metaPreviewOverlay: document.getElementById('metaPreviewOverlay'),
        metaPreviewName: document.getElementById('metaPreviewName'),
        metaPreviewDate: document.getElementById('metaPreviewDate'),

        // Mode quick bars
        typeInputBar: document.getElementById('typeInputBar'),
        inputSignatureText: document.getElementById('inputSignatureText'),
        btnClearTyped: document.getElementById('btnClearTyped'),
        scanQuickBar: document.getElementById('scanQuickBar'),
        btnScanRotate: document.getElementById('btnScanRotate'),
        btnScanRecolorQuick: document.getElementById('btnScanRecolorQuick'),
        btnScanChangePhoto: document.getElementById('btnScanChangePhoto'),
        inputScanCamera: document.getElementById('inputScanCamera'),
        inputScanGallery: document.getElementById('inputScanGallery'),
        btnScanDemo: document.getElementById('btnScanDemo'),

        // Quick ink strip & dock
        quickSwatches: document.getElementById('quickSwatches'),
        activeStyleBadge: document.getElementById('activeStyleBadge'),
        dockBtns: document.querySelectorAll('.dock-btn'),
        dockColorCircle: document.getElementById('dockColorCircle'),
        dockStyleLabel: document.getElementById('dockStyleLabel'),
        walletBadge: document.getElementById('walletBadge'),

        // Bottom sheet & Footer
        appFooter: document.getElementById('appFooter'),
        sheetBackdrop: document.getElementById('sheetBackdrop'),
        bottomSheet: document.getElementById('bottomSheet'),
        sheetCard: document.getElementById('sheetCard'),
        sheetDragHandle: document.getElementById('sheetDragHandle'),
        sheetGrabberPill: document.getElementById('sheetGrabberPill'),
        sheetBody: document.getElementById('sheetBody'),
        sheetTitle: document.getElementById('sheetTitle'),
        btnCloseSheet: document.getElementById('btnCloseSheet'),
        sheetPanels: document.querySelectorAll('.sheet-panel'),

        // Style panel controls
        styleDrawSection: document.getElementById('styleDrawSection'),
        styleTypeSection: document.getElementById('styleTypeSection'),
        styleScanSection: document.getElementById('styleScanSection'),
        penOptions: document.querySelectorAll('.pen-option'),
        sliderStrokeSize: document.getElementById('sliderStrokeSize'),
        valStrokeSize: document.getElementById('valStrokeSize'),
        sliderSmoothing: document.getElementById('sliderSmoothing'),
        valSmoothing: document.getElementById('valSmoothing'),
        fontList: document.getElementById('fontList'),
        sliderFontSize: document.getElementById('sliderFontSize'),
        valFontSize: document.getElementById('valFontSize'),
        sliderSlant: document.getElementById('sliderSlant'),
        valSlant: document.getElementById('valSlant'),
        sliderScanThreshold: document.getElementById('sliderScanThreshold'),
        valScanThreshold: document.getElementById('valScanThreshold'),
        sliderScanContrast: document.getElementById('sliderScanContrast'),
        valScanContrast: document.getElementById('valScanContrast'),
        sliderScanZoom: document.getElementById('sliderScanZoom'),
        valScanZoom: document.getElementById('valScanZoom'),
        toggleScanRecolor: document.getElementById('toggleScanRecolor'),

        // Color panel controls
        sheetColorGrid: document.getElementById('sheetColorGrid'),
        inputCustomColor: document.getElementById('inputCustomColor'),
        customColorHex: document.getElementById('customColorHex'),
        btnRecolorAllStrokes: document.getElementById('btnRecolorAllStrokes'),

        // Background & Metadata panel controls
        toggleTransparentBg: document.getElementById('toggleTransparentBg'),
        solidBgOptions: document.getElementById('solidBgOptions'),
        bgSwatches: document.querySelectorAll('.bg-swatch'),
        toggleIncludeName: document.getElementById('toggleIncludeName'),
        inputSignerName: document.getElementById('inputSignerName'),
        toggleIncludeDate: document.getElementById('toggleIncludeDate'),
        inputSignerDate: document.getElementById('inputSignerDate'),

        // Wallet panel controls
        inputWalletLabel: document.getElementById('inputWalletLabel'),
        btnSaveToWallet: document.getElementById('btnSaveToWallet'),
        walletList: document.getElementById('walletList'),

        // Export panel controls
        exportPreviewImg: document.getElementById('exportPreviewImg'),
        exportEmptyNotice: document.getElementById('exportEmptyNotice'),
        exportMetaInfo: document.getElementById('exportMetaInfo'),
        formatOptions: document.querySelectorAll('.format-option'),
        toggleAutoCrop: document.getElementById('toggleAutoCrop'),
        scaleOptions: document.querySelectorAll('.scale-option'),
        btnShareWhatsApp: document.getElementById('btnShareWhatsApp'),
        btnDownloadFile: document.getElementById('btnDownloadFile'),
        btnDownloadLabel: document.getElementById('btnDownloadLabel'),
        btnCopyImage: document.getElementById('btnCopyImage'),

        // Modal & Toast
        confirmModal: document.getElementById('confirmModal'),
        confirmModalCard: document.getElementById('confirmModalCard'),
        confirmTitle: document.getElementById('confirmTitle'),
        confirmMessage: document.getElementById('confirmMessage'),
        confirmCancel: document.getElementById('confirmCancel'),
        confirmOk: document.getElementById('confirmOk'),
        toastPill: document.getElementById('toastPill'),
        toastText: document.getElementById('toastText'),
      };

      const ctx = dom.canvas.getContext('2d', { willReadFrequently: true });
      let canvasLogicalW = 300;
      let canvasLogicalH = 200;
      let toastTimer = null;
      let confirmCallback = null;

      /* ---------------------------------------------------------------
         4. UTILITY HELPERS (TOAST, CONFIRM, SWITCHES, COLORS)
      --------------------------------------------------------------- */
      function showToast(message, duration = 2300) {
        dom.toastText.textContent = message;
        dom.toastPill.classList.remove('opacity-0', '-translate-y-3');
        dom.toastPill.classList.add('opacity-100', 'translate-y-0');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
          dom.toastPill.classList.remove('opacity-100', 'translate-y-0');
          dom.toastPill.classList.add('opacity-0', '-translate-y-3');
        }, duration);
      }

      function showConfirm(title, message, okLabel, onConfirm) {
        dom.confirmTitle.textContent = title;
        dom.confirmMessage.textContent = message;
        dom.confirmOk.textContent = okLabel || 'Ya';
        confirmCallback = onConfirm;
        dom.confirmModal.classList.remove('opacity-0', 'pointer-events-none');
        dom.confirmModal.classList.add('opacity-100', 'pointer-events-auto');
        dom.confirmModalCard.classList.remove('scale-95', 'opacity-0');
        dom.confirmModalCard.classList.add('scale-100', 'opacity-100');
      }

      function closeConfirm() {
        dom.confirmModal.classList.add('opacity-0', 'pointer-events-none');
        dom.confirmModal.classList.remove('opacity-100', 'pointer-events-auto');
        dom.confirmModalCard.classList.add('scale-95', 'opacity-0');
        dom.confirmModalCard.classList.remove('scale-100', 'opacity-100');
        confirmCallback = null;
      }

      function setSwitchVisual(el, checked) {
        el.setAttribute('aria-checked', String(checked));
        const knob = el.querySelector('.ios-switch-knob');
        if (checked) {
          el.classList.remove('bg-neutral-300', 'dark:bg-neutral-600');
          el.classList.add('bg-ios-green', 'dark:bg-ios-greenDark');
          knob.classList.add('translate-x-5');
        } else {
          el.classList.add('bg-neutral-300', 'dark:bg-neutral-600');
          el.classList.remove('bg-ios-green', 'dark:bg-ios-greenDark');
          knob.classList.remove('translate-x-5');
        }
      }

      function hexToRgb(hex) {
        const clean = hex.replace('#', '');
        const bigint = parseInt(clean.length === 3
          ? clean.split('').map(c => c + c).join('')
          : clean, 16);
        return {
          r: (bigint >> 16) & 255,
          g: (bigint >> 8) & 255,
          b: bigint & 255
        };
      }

      function formatBytes(bytes) {
        if (bytes < 1024) return `${bytes} B`;
        if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
        return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
      }

      function hasSignatureContent() {
        if (state.mode === 'draw') return state.strokes.length > 0;
        if (state.mode === 'type') return state.typedText.trim().length > 0;
        if (state.mode === 'scan') return state.scanImg !== null;
        return false;
      }

      /* ---------------------------------------------------------------
         5. THEME MANAGEMENT (LIGHT / DARK)
      --------------------------------------------------------------- */
      function initTheme() {
        const saved = localStorage.getItem(STORAGE_THEME_KEY);
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        const isDark = saved ? saved === 'dark' : prefersDark;
        document.documentElement.classList.toggle('dark', isDark);
      }

      function toggleTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        try {
          localStorage.setItem(STORAGE_THEME_KEY, isDark ? 'dark' : 'light');
        } catch (_) {}
        renderCanvas();
      }

      /* ---------------------------------------------------------------
         6. RESPONSIVE CANVAS SIZING & RENDER PIPELINE
      --------------------------------------------------------------- */
      function resizeCanvas() {
        const rect = dom.canvasCard.getBoundingClientRect();
        if (rect.width <= 0 || rect.height <= 0) return;

        const dpr = Math.min(window.devicePixelRatio || 1, 3);
        canvasLogicalW = rect.width;
        canvasLogicalH = rect.height;

        dom.canvas.width = Math.round(canvasLogicalW * dpr);
        dom.canvas.height = Math.round(canvasLogicalH * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        renderCanvas();
      }

      function renderCanvas() {
        ctx.clearRect(0, 0, canvasLogicalW, canvasLogicalH);

        // Apply canvas container background styling
        if (state.transparentBg) {
          dom.canvasCard.classList.add('bg-checkerboard');
          dom.canvasCard.style.backgroundColor = '';
        } else {
          dom.canvasCard.classList.remove('bg-checkerboard');
          dom.canvasCard.style.backgroundColor = state.bgColor;
        }

        // Render active mode content onto display canvas
        if (state.mode === 'draw') {
          drawAllStrokes(ctx, canvasLogicalW / 2, canvasLogicalH / 2, 1);
          if (state.currentStroke) {
            drawSingleStroke(ctx, state.currentStroke, canvasLogicalW / 2, canvasLogicalH / 2, 1);
          }
        } else if (state.mode === 'type') {
          drawTypedSignature(ctx, canvasLogicalW, canvasLogicalH, 1);
        } else if (state.mode === 'scan' && state.scanProcessedCanvas) {
          drawScannedSignature(ctx, canvasLogicalW, canvasLogicalH);
        }

        updateVisibilityIndicators();
      }

      function updateVisibilityIndicators() {
        const hasContent = hasSignatureContent();

        // Draw empty hint
        dom.drawEmptyHint.classList.toggle('opacity-0', state.mode !== 'draw' || hasContent);

        // Guide line (hidden when scan empty state is covering or user turned off guide)
        const showGuideNow = state.showGuide && !(state.mode === 'scan' && !state.scanImg);
        dom.guideOverlay.classList.toggle('opacity-0', !showGuideNow);

        // Scan empty state vs quick bar
        const scanHasImg = state.scanImg !== null;
        dom.scanEmptyState.classList.toggle('hidden', state.mode !== 'scan' || scanHasImg);
        dom.scanQuickBar.classList.toggle('hidden', state.mode !== 'scan' || !scanHasImg);

        // Undo / Redo / Clear buttons
        if (state.mode === 'draw') {
          dom.btnUndo.disabled = state.strokes.length === 0;
          dom.btnRedo.disabled = state.redoStack.length === 0;
        } else {
          dom.btnUndo.disabled = true;
          dom.btnRedo.disabled = true;
        }
        dom.btnClear.disabled = !hasContent;

        // Live name & date preview overlay
        const showMeta = (state.includeName && state.signerName.trim()) || (state.includeDate && state.signerDate.trim());
        dom.metaPreviewOverlay.classList.toggle('hidden', !showMeta || (state.mode === 'scan' && !scanHasImg));
        dom.metaPreviewName.textContent = state.includeName ? state.signerName.trim() : '';
        dom.metaPreviewDate.textContent = state.includeDate ? state.signerDate.trim() : '';

        // Make preview text legible on dark canvas or white canvas
        const isDarkSolidBg = !state.transparentBg && state.bgColor.toLowerCase() === '#111111';
        dom.metaPreviewOverlay.style.color = isDarkSolidBg ? '#F5F5F7' : state.inkColor;
      }

      /* ---------------------------------------------------------------
         7. REALISTIC VELOCITY-SENSITIVE INK ENGINE (DRAW MODE)
      --------------------------------------------------------------- */
      function computePointWidth(style, baseSize, velocity, angle, pressure) {
        // Normalize velocity (px/ms)
        const v = Math.min(Math.max(velocity, 0), 3.2);
        const pFactor = (pressure && pressure > 0 && pressure !== 0.5) ? (0.65 + pressure * 0.7) : 1.0;

        if (style === 'monoline') {
          return Math.max(0.9, baseSize * 0.68);
        }
        if (style === 'ballpoint') {
          const factor = 1.06 - v * 0.08;
          return Math.max(1.0, baseSize * factor * pFactor);
        }
        if (style === 'marker') {
          const factor = 1.48 - v * 0.07;
          return Math.max(1.8, baseSize * factor * pFactor);
        }
        // Fountain pen: velocity tapering + subtle 45-deg nib angle flair
        const speedWeight = 1.38 - Math.min(v * 0.34, 0.88);
        const nibAngle = 0.76 + 0.32 * Math.abs(Math.sin(angle - Math.PI / 4));
        return Math.max(0.85, baseSize * speedWeight * nibAngle * pFactor);
      }

      function drawAllStrokes(targetCtx, centerX, centerY, scale) {
        for (let i = 0; i < state.strokes.length; i++) {
          drawSingleStroke(targetCtx, state.strokes[i], centerX, centerY, scale);
        }
      }

      function drawSingleStroke(targetCtx, stroke, centerX, centerY, scale) {
        const pts = stroke.points;
        if (!pts || pts.length === 0) return;

        targetCtx.save();
        targetCtx.fillStyle = stroke.color;
        targetCtx.strokeStyle = stroke.color;
        targetCtx.lineCap = 'round';
        targetCtx.lineJoin = 'round';

        if (stroke.style === 'marker') {
          targetCtx.globalAlpha = 0.90;
        } else if (stroke.style === 'ballpoint') {
          targetCtx.globalAlpha = 0.96;
        } else {
          targetCtx.globalAlpha = 1.0;
        }

        // Single dot tap
        if (pts.length === 1) {
          const p = pts[0];
          const r = (p.w * scale) / 2;
          targetCtx.beginPath();
          targetCtx.arc(centerX + p.x * scale, centerY + p.y * scale, Math.max(0.7, r), 0, Math.PI * 2);
          targetCtx.fill();
          targetCtx.restore();
          return;
        }

        // Smooth variable-width Quadratic Bezier rendering
        for (let i = 1; i < pts.length; i++) {
          const p0 = pts[i - 1];
          const p1 = pts[i];
          const prev = i > 1 ? pts[i - 2] : p0;

          const startX = centerX + ((prev.x + p0.x) / 2) * scale;
          const startY = centerY + ((prev.y + p0.y) / 2) * scale;
          const ctrlX = centerX + p0.x * scale;
          const ctrlY = centerY + p0.y * scale;
          const endX = centerX + ((p0.x + p1.x) / 2) * scale;
          const endY = centerY + ((p0.y + p1.y) / 2) * scale;

          const startW = ((prev.w + p0.w) / 2) * scale;
          const endW = ((p0.w + p1.w) / 2) * scale;

          const segDist = Math.hypot(endX - startX, endY - startY);
          const steps = Math.max(2, Math.ceil(segDist / 1.4));

          for (let s = 0; s <= steps; s++) {
            const t = s / steps;
            const inv = 1 - t;
            const x = inv * inv * startX + 2 * inv * t * ctrlX + t * t * endX;
            const y = inv * inv * startY + 2 * inv * t * ctrlY + t * t * endY;
            const w = startW + (endW - startW) * t;

            targetCtx.beginPath();
            targetCtx.arc(x, y, Math.max(0.45, w / 2), 0, Math.PI * 2);
            targetCtx.fill();
          }
        }

        // Taper finish to final point
        const last = pts[pts.length - 1];
        const beforeLast = pts[pts.length - 2];
        const midX = centerX + ((beforeLast.x + last.x) / 2) * scale;
        const midY = centerY + ((beforeLast.y + last.y) / 2) * scale;
        const finX = centerX + last.x * scale;
        const finY = centerY + last.y * scale;
        const dFin = Math.hypot(finX - midX, finY - midY);
        const finSteps = Math.max(2, Math.ceil(dFin / 1.4));
        const wStart = ((beforeLast.w + last.w) / 2) * scale;
        const wEnd = last.w * (stroke.style === 'fountain' ? 0.65 : 0.92) * scale;

        for (let s = 0; s <= finSteps; s++) {
          const t = s / finSteps;
          const x = midX + (finX - midX) * t;
          const y = midY + (finY - midY) * t;
          const w = wStart + (wEnd - wStart) * t;
          targetCtx.beginPath();
          targetCtx.arc(x, y, Math.max(0.4, w / 2), 0, Math.PI * 2);
          targetCtx.fill();
        }

        targetCtx.restore();
      }

      // Pointer Events for Touch, Mouse, Stylus
      function getPointerLocalPos(e) {
        const rect = dom.canvas.getBoundingClientRect();
        return {
          x: (e.clientX - rect.left) - canvasLogicalW / 2,
          y: (e.clientY - rect.top) - canvasLogicalH / 2,
          t: performance.now(),
          p: e.pressure || 0.5
        };
      }

      dom.canvas.addEventListener('pointerdown', (e) => {
        if (state.mode !== 'draw') return;
        if (e.button !== 0 && e.pointerType === 'mouse') return;

        e.preventDefault();
        if (state.activeSheet) closeSheet();

        dom.canvas.setPointerCapture(e.pointerId);
        const pt = getPointerLocalPos(e);
        const initialW = computePointWidth(state.penStyle, state.strokeSize, 0.35, 0, pt.p);

        state.isDrawing = true;
        state.currentStroke = {
          style: state.penStyle,
          color: state.inkColor,
          size: state.strokeSize,
          points: [{ x: pt.x, y: pt.y, t: pt.t, p: pt.p, w: initialW, v: 0.35 }]
        };
        renderCanvas();
      });

      dom.canvas.addEventListener('pointermove', (e) => {
        if (!state.isDrawing || !state.currentStroke) return;
        e.preventDefault();

        const raw = getPointerLocalPos(e);
        const pts = state.currentStroke.points;
        const last = pts[pts.length - 1];

        const dxRaw = raw.x - last.x;
        const dyRaw = raw.y - last.y;
        const distRaw = Math.hypot(dxRaw, dyRaw);
        if (distRaw < 1.2) return;

        // Smooth pointer coordinates to remove finger jitter
        const alpha = 1 - Math.min(Math.max(state.smoothing * 0.72, 0.08), 0.72);
        const sx = last.x + dxRaw * alpha;
        const sy = last.y + dyRaw * alpha;

        const dt = Math.max(raw.t - last.t, 1);
        const dist = Math.hypot(sx - last.x, sy - last.y);
        const instV = dist / dt;
        const smoothV = last.v * 0.65 + instV * 0.35;
        const angle = Math.atan2(sy - last.y, sx - last.x);

        const targetW = computePointWidth(state.currentStroke.style, state.currentStroke.size, smoothV, angle, raw.p);
        const smoothW = last.w * 0.55 + targetW * 0.45;

        pts.push({ x: sx, y: sy, t: raw.t, p: raw.p, w: smoothW, v: smoothV });
        renderCanvas();
      });

      function finishStroke(e) {
        if (!state.isDrawing || !state.currentStroke) return;
        try {
          dom.canvas.releasePointerCapture(e.pointerId);
        } catch (_) {}
        state.strokes.push(state.currentStroke);
        state.redoStack = [];
        state.currentStroke = null;
        state.isDrawing = false;
        renderCanvas();
      }

      dom.canvas.addEventListener('pointerup', finishStroke);
      dom.canvas.addEventListener('pointercancel', finishStroke);

      /* ---------------------------------------------------------------
         8. TYPED SIGNATURE RENDERER (KETIK MODE)
      --------------------------------------------------------------- */
      function drawTypedSignature(targetCtx, width, height, scale) {
        const text = state.typedText.trim();
        if (!text) return;

        targetCtx.save();
        targetCtx.fillStyle = state.inkColor;
        targetCtx.textAlign = 'center';
        targetCtx.textBaseline = 'middle';

        let fontPx = state.fontSize * scale;
        const maxWidth = width * 0.84;

        // Auto-fit font size so long names never clip outside canvas
        targetCtx.font = `400 ${fontPx}px "${state.fontFamily}", cursive`;
        let measured = targetCtx.measureText(text).width;
        if (measured > maxWidth && measured > 0) {
          fontPx = fontPx * (maxWidth / measured);
          targetCtx.font = `400 ${fontPx}px "${state.fontFamily}", cursive`;
        }

        const cx = width / 2;
        const cy = height * 0.48;
        const skewRad = (state.slant * Math.PI) / 180;

        targetCtx.translate(cx, cy);
        targetCtx.transform(1, 0, Math.tan(skewRad), 1, 0, 0);
        targetCtx.fillText(text, 0, 0);
        targetCtx.restore();
      }

      /* ---------------------------------------------------------------
         9. PHOTO SCAN & CLIENT-SIDE REMOVE BG ENGINE
      --------------------------------------------------------------- */
      function processScanImage() {
        if (!state.scanImg) {
          state.scanProcessedCanvas = null;
          renderCanvas();
          return;
        }

        const img = state.scanImg;
        const rot = ((state.scanRotation % 360) + 360) % 360;
        const swapDims = rot === 90 || rot === 270;

        // Cap processing size for smooth real-time sliders on mobile
        const maxSide = 1280;
        const srcW = swapDims ? img.naturalHeight : img.naturalWidth;
        const srcH = swapDims ? img.naturalWidth : img.naturalHeight;
        const ratio = Math.min(1, maxSide / Math.max(srcW, srcH));

        const outW = Math.max(1, Math.round(srcW * ratio));
        const outH = Math.max(1, Math.round(srcH * ratio));

        const off = document.createElement('canvas');
        off.width = outW;
        off.height = outH;
        const octx = off.getContext('2d', { willReadFrequently: true });

        octx.save();
        octx.translate(outW / 2, outH / 2);
        octx.rotate((rot * Math.PI) / 180);
        const drawW = img.naturalWidth * ratio;
        const drawH = img.naturalHeight * ratio;
        octx.drawImage(img, -drawW / 2, -drawH / 2, drawW, drawH);
        octx.restore();

        const imgData = octx.getImageData(0, 0, outW, outH);
        const data = imgData.data;

        const threshold = state.scanThreshold;
        const softness = 28;
        const contrast = state.scanContrast;
        const recolor = state.scanRecolor;
        const targetRgb = hexToRgb(state.inkColor);

        for (let i = 0; i < data.length; i += 4) {
          const r = data[i];
          const g = data[i + 1];
          const b = data[i + 2];
          const a = data[i + 3];
          if (a === 0) continue;

          // Perceptual luminance
          const lum = 0.299 * r + 0.587 * g + 0.114 * b;

          if (lum >= threshold) {
            // Pure paper background -> transparent
            data[i + 3] = 0;
          } else {
            // Smooth feathered alpha edge
            let alphaNorm = 1;
            if (lum > threshold - softness) {
              alphaNorm = (threshold - lum) / softness;
              // Smoothstep curve for cleaner anti-aliased strokes
              alphaNorm = alphaNorm * alphaNorm * (3 - 2 * alphaNorm);
            }

            // Boost ink contrast / darkness
            const darkness = 1 - lum / Math.max(threshold, 1);
            const boostedDarkness = Math.min(1, Math.pow(darkness, 1 / contrast) * 1.15);
            const finalAlpha = Math.round(Math.min(255, alphaNorm * Math.min(1, boostedDarkness * 1.45) * 255));

            if (recolor) {
              data[i] = targetRgb.r;
              data[i + 1] = targetRgb.g;
              data[i + 2] = targetRgb.b;
              data[i + 3] = finalAlpha;
            } else {
              // Darken ink slightly so faded pen looks crisp on digital docs
              const darkFactor = Math.max(0.25, 1 - (contrast - 1) * 0.28);
              data[i] = Math.max(0, Math.min(255, Math.round(r * darkFactor)));
              data[i + 1] = Math.max(0, Math.min(255, Math.round(g * darkFactor)));
              data[i + 2] = Math.max(0, Math.min(255, Math.round(b * darkFactor)));
              data[i + 3] = finalAlpha;
            }
          }
        }

        octx.putImageData(imgData, 0, 0);
        state.scanProcessedCanvas = off;
        renderCanvas();
      }

      function drawScannedSignature(targetCtx, width, height) {
        const src = state.scanProcessedCanvas;
        if (!src) return;

        const pad = 20;
        const availW = Math.max(10, width - pad * 2);
        const availH = Math.max(10, height - pad * 2);
        const fitScale = Math.min(availW / src.width, availH / src.height) * state.scanZoom;

        const dw = src.width * fitScale;
        const dh = src.height * fitScale;
        const dx = (width - dw) / 2;
        const dy = (height - dh) / 2;

        targetCtx.save();
        targetCtx.imageSmoothingEnabled = true;
        targetCtx.imageSmoothingQuality = 'high';
        targetCtx.drawImage(src, dx, dy, dw, dh);
        targetCtx.restore();
      }

      function handleScanFileUpload(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
          const img = new Image();
          img.onload = () => {
            state.scanImg = img;
            state.scanRotation = 0;
            state.scanZoom = 1.0;
            dom.sliderScanZoom.value = '100';
            dom.valScanZoom.textContent = '100%';
            processScanImage();
            showToast('Latar kertas dihapus otomatis');
          };
          img.onerror = () => showToast('Gagal memuat gambar');
          img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
      }

      // Generate a realistic photographed paper signature so users can test Remove BG instantly
      function generateDemoPaperScan() {
        const c = document.createElement('canvas');
        c.width = 900;
        c.height = 520;
        const g = c.getContext('2d');

        // Simulated uneven smartphone lighting on paper
        const grad = g.createLinearGradient(0, 0, 900, 520);
        grad.addColorStop(0, '#E8E6DF');
        grad.addColorStop(0.5, '#D7D4CC');
        grad.addColorStop(1, '#C5C2B8');
        g.fillStyle = grad;
        g.fillRect(0, 0, 900, 520);

        // Subtle paper grain
        g.fillStyle = 'rgba(0,0,0,0.025)';
        for (let i = 0; i < 1600; i++) {
          g.fillRect(Math.random() * 900, Math.random() * 520, 2, 2);
        }

        // Simulated pen ink signature on paper
        g.save();
        g.strokeStyle = '#18243E';
        g.lineWidth = 6.5;
        g.lineCap = 'round';
        g.lineJoin = 'round';
        g.beginPath();
        g.moveTo(190, 320);
        g.bezierCurveTo(230, 120, 310, 110, 285, 290);
        g.bezierCurveTo(265, 360, 355, 210, 395, 240);
        g.bezierCurveTo(435, 270, 405, 310, 465, 245);
        g.bezierCurveTo(510, 195, 515, 295, 565, 245);
        g.bezierCurveTo(605, 205, 620, 290, 710, 225);
        g.stroke();

        // Signature flourish underline
        g.lineWidth = 4.2;
        g.beginPath();
        g.moveTo(220, 355);
        g.quadraticCurveTo(460, 310, 695, 335);
        g.stroke();
        g.restore();

        const img = new Image();
        img.onload = () => {
          state.scanImg = img;
          state.scanRotation = 0;
          state.scanZoom = 1.0;
          processScanImage();
          showToast('Simulasi kertas scan dimuat — latar dihapus');
        };
        img.src = c.toDataURL('image/png');
      }

      /* ---------------------------------------------------------------
         10. SMART EXPORT PIPELINE (AUTO-CROP + HD SCALE + FORMAT)
      --------------------------------------------------------------- */
      function buildExportCanvas(scaleOverride) {
        const scale = scaleOverride || state.exportScale;
        const rawW = Math.max(1, Math.round(canvasLogicalW * scale));
        const rawH = Math.max(1, Math.round(canvasLogicalH * scale));

        // Step 1: Render signature cleanly on transparent work canvas
        const work = document.createElement('canvas');
        work.width = rawW;
        work.height = rawH;
        const wctx = work.getContext('2d', { willReadFrequently: true });

        if (state.mode === 'draw') {
          drawAllStrokes(wctx, rawW / 2, rawH / 2, scale);
        } else if (state.mode === 'type') {
          drawTypedSignature(wctx, rawW, rawH, scale);
        } else if (state.mode === 'scan' && state.scanProcessedCanvas) {
          drawScannedSignature(wctx, rawW, rawH);
        }

        // Step 2: Detect bounding box for Auto-Crop
        let cropX = 0, cropY = 0, cropW = rawW, cropH = rawH;

        if (state.autoCrop) {
          const pixels = wctx.getImageData(0, 0, rawW, rawH).data;
          let minX = rawW, minY = rawH, maxX = -1, maxY = -1;

          for (let y = 0; y < rawH; y++) {
            const rowOffset = y * rawW * 4;
            for (let x = 0; x < rawW; x++) {
              const alpha = pixels[rowOffset + x * 4 + 3];
              if (alpha > 10) {
                if (x < minX) minX = x;
                if (x > maxX) maxX = x;
                if (y < minY) minY = y;
                if (y > maxY) maxY = y;
              }
            }
          }

          if (maxX >= minX && maxY >= minY) {
            cropX = minX;
            cropY = minY;
            cropW = maxX - minX + 1;
            cropH = maxY - minY + 1;
          }
        }

        // Step 3: Calculate optional Name & Date footer dimensions
        const pad = Math.round(24 * scale);
        const nameStr = state.includeName ? state.signerName.trim() : '';
        const dateStr = state.includeDate ? state.signerDate.trim() : '';
        const hasFooter = Boolean(nameStr || dateStr);

        let footerHeight = 0;
        let minFooterW = 0;
        const nameFontPx = Math.round(15 * scale);
        const dateFontPx = Math.round(12 * scale);

        if (hasFooter) {
          footerHeight = Math.round(16 * scale) + (nameStr ? Math.round(22 * scale) : 0) + (dateStr ? Math.round(18 * scale) : 0);
          wctx.font = `600 ${nameFontPx}px -apple-system, BlinkMacSystemFont, "Inter", sans-serif`;
          const nw = nameStr ? wctx.measureText(nameStr).width : 0;
          wctx.font = `400 ${dateFontPx}px -apple-system, BlinkMacSystemFont, "Inter", sans-serif`;
          const dw = dateStr ? wctx.measureText(dateStr).width : 0;
          minFooterW = Math.ceil(Math.max(nw, dw));
        }

        const contentW = Math.max(cropW, minFooterW);
        const finalW = contentW + pad * 2;
        const finalH = cropH + footerHeight + pad * 2;

        // Step 4: Composite onto final canvas (with solid BG if JPG or Transparent OFF)
        const out = document.createElement('canvas');
        out.width = finalW;
        out.height = finalH;
        const octx = out.getContext('2d');

        const mustSolidBg = !state.transparentBg || state.exportFormat === 'jpeg';
        if (mustSolidBg) {
          octx.fillStyle = state.transparentBg ? '#FFFFFF' : state.bgColor;
          octx.fillRect(0, 0, finalW, finalH);
        }

        // Draw cropped signature centered horizontally
        const sigDestX = Math.round((finalW - cropW) / 2);
        octx.drawImage(work, cropX, cropY, cropW, cropH, sigDestX, pad, cropW, cropH);

        // Draw footer metadata cleanly
        if (hasFooter) {
          const isDarkBg = mustSolidBg && (!state.transparentBg && state.bgColor.toLowerCase() === '#111111');
          octx.fillStyle = isDarkBg ? '#F5F5F7' : state.inkColor;
          octx.textAlign = 'center';
          octx.textBaseline = 'top';

          let curY = pad + cropH + Math.round(14 * scale);

          if (nameStr) {
            octx.font = `600 ${nameFontPx}px -apple-system, BlinkMacSystemFont, "Inter", sans-serif`;
            octx.fillText(nameStr, finalW / 2, curY);
            curY += Math.round(22 * scale);
          }
          if (dateStr) {
            octx.globalAlpha = 0.72;
            octx.font = `400 ${dateFontPx}px -apple-system, BlinkMacSystemFont, "Inter", sans-serif`;
            octx.fillText(dateStr, finalW / 2, curY);
            octx.globalAlpha = 1.0;
          }
        }

        return out;
      }

      function exportToBlob(canvas, format) {
        const mime = format === 'jpeg' ? 'image/jpeg' : format === 'webp' ? 'image/webp' : 'image/png';
        const quality = format === 'png' ? undefined : 0.94;
        return new Promise((resolve) => {
          canvas.toBlob((blob) => resolve({ blob, mime }), mime, quality);
        });
      }

      async function refreshExportPreview() {
        const hasContent = hasSignatureContent();
        dom.exportEmptyNotice.classList.toggle('hidden', hasContent);
        dom.exportPreviewImg.classList.toggle('hidden', !hasContent);
        dom.exportMetaInfo.classList.toggle('hidden', !hasContent);

        dom.btnDownloadFile.disabled = !hasContent;
        dom.btnShareWhatsApp.disabled = !hasContent;
        dom.btnCopyImage.disabled = !hasContent;

        const extLabel = state.exportFormat === 'jpeg' ? 'JPG' : state.exportFormat.toUpperCase();
        dom.btnDownloadLabel.textContent = `Unduh ${extLabel}`;

        if (!hasContent) return;

        const exportCanvas = buildExportCanvas();
        const { blob } = await exportToBlob(exportCanvas, state.exportFormat);
        if (!blob) return;

        const url = URL.createObjectURL(blob);
        if (dom.exportPreviewImg.dataset.prevUrl) {
          URL.revokeObjectURL(dom.exportPreviewImg.dataset.prevUrl);
        }
        dom.exportPreviewImg.src = url;
        dom.exportPreviewImg.dataset.prevUrl = url;

        dom.exportMetaInfo.textContent = `${exportCanvas.width}×${exportCanvas.height}px • ${formatBytes(blob.size)}`;
      }

      async function downloadExportFile() {
        if (!hasSignatureContent()) {
          showToast('Buat tanda tangan terlebih dahulu');
          return;
        }
        const exportCanvas = buildExportCanvas();
        const { blob } = await exportToBlob(exportCanvas, state.exportFormat);
        if (!blob) return;

        const ext = state.exportFormat === 'jpeg' ? 'jpg' : state.exportFormat;
        const stamp = new Date().toISOString().slice(0, 10).replace(/-/g, '');
        const filename = `ttd-digital-${stamp}.${ext}`;

        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1500);

        showToast(`Berhasil mengunduh ${filename}`);
      }

      async function shareToWhatsApp() {
        if (!hasSignatureContent()) {
          showToast('Buat tanda tangan terlebih dahulu');
          return;
        }
        const exportCanvas = buildExportCanvas();
        const { blob, mime } = await exportToBlob(exportCanvas, state.exportFormat);
        if (!blob) return;

        const ext = state.exportFormat === 'jpeg' ? 'jpg' : state.exportFormat;
        const filename = `tanda-tangan.${ext}`;
        const file = new File([blob], filename, { type: mime });

        // Primary: Native Mobile Share Sheet (iOS Safari / Android Chrome -> WhatsApp)
        if (navigator.canShare && navigator.canShare({ files: [file] })) {
          try {
            await navigator.share({
              files: [file],
              title: 'Tanda Tangan Digital',
              text: 'Berikut tanda tangan digital saya.',
            });
            showToast('Siap dibagikan');
            return;
          } catch (err) {
            if (err && err.name === 'AbortError') return;
          }
        }

        // Smart Fallback (Desktop / Embedded Preview): Copy image or download + open WhatsApp
        let copied = false;
        try {
          if (navigator.clipboard && window.ClipboardItem) {
            const pngCanvas = state.exportFormat === 'png' ? exportCanvas : buildExportCanvas();
            const pngRes = await exportToBlob(pngCanvas, 'png');
            await navigator.clipboard.write([new ClipboardItem({ 'image/png': pngRes.blob })]);
            copied = true;
          }
        } catch (_) {}

        if (copied) {
          showToast('Gambar disalin! Tempel (Paste) langsung di chat WhatsApp', 3400);
          setTimeout(() => {
            window.open('https://web.whatsapp.com/', '_blank', 'noopener,noreferrer');
          }, 650);
        } else {
          await downloadExportFile();
          showToast('File diunduh — lampirkan file di WhatsApp Anda', 3200);
          setTimeout(() => {
            window.open('https://api.whatsapp.com/send?text=Berikut%20tanda%20tangan%20digital%20saya.', '_blank', 'noopener,noreferrer');
          }, 700);
        }
      }

      async function copyImageToClipboard() {
        if (!hasSignatureContent()) {
          showToast('Kanvas masih kosong');
          return;
        }
        try {
          const exportCanvas = buildExportCanvas();
          const { blob } = await exportToBlob(exportCanvas, 'png');
          if (navigator.clipboard && window.ClipboardItem) {
            await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
            showToast('Gambar TTD disalin — siap tempel di WA / Docs');
            return;
          }
          throw new Error('Clipboard image unsupported');
        } catch (_) {
          // Graceful fallback download
          showToast('Browser tidak mendukung salin gambar, gunakan Unduh');
        }
      }

      /* ---------------------------------------------------------------
         11. LOCAL SIGNATURE WALLET (LOCALSTORAGE)
      --------------------------------------------------------------- */
      function loadWallet() {
        try {
          const raw = localStorage.getItem(STORAGE_WALLET_KEY);
          state.wallet = raw ? JSON.parse(raw) : [];
        } catch (_) {
          state.wallet = [];
        }
        renderWalletList();
      }

      function persistWallet() {
        try {
          localStorage.setItem(STORAGE_WALLET_KEY, JSON.stringify(state.wallet));
        } catch (_) {
          showToast('Penyimpanan lokal penuh — hapus sebagian TTD lama');
        }
        renderWalletList();
      }

      function saveCurrentToWallet() {
        if (!hasSignatureContent()) {
          showToast('Buat tanda tangan terlebih dahulu');
          return;
        }

        const prevFormat = state.exportFormat;
        const prevAutoCrop = state.autoCrop;
        state.exportFormat = 'png';
        state.autoCrop = true;
        const c = buildExportCanvas(1.5);
        state.exportFormat = prevFormat;
        state.autoCrop = prevAutoCrop;

        const label = dom.inputWalletLabel.value.trim() || `TTD ${state.wallet.length + 1}`;
        const item = {
          id: Date.now().toString(36),
          label,
          date: todayFormatted,
          dataUrl: c.toDataURL('image/png'),
        };

        state.wallet.unshift(item);
        if (state.wallet.length > 12) state.wallet.pop();
        dom.inputWalletLabel.value = '';
        persistWallet();
        showToast(`"${label}" disimpan di perangkat`);
      }

      function isSafeRasterDataUrl(url) {
        return typeof url === 'string' && /^data:image\/(png|jpeg|jpg|webp|gif);base64,[A-Za-z0-9+/=]+$/i.test(url);
      }

      function renderWalletList() {
        const count = state.wallet.length;
        dom.walletBadge.textContent = String(count);
        dom.walletBadge.classList.toggle('hidden', count === 0);

        if (count === 0) {
          dom.walletList.innerHTML = `
            <div class="rounded-2xl border border-dashed border-black/15 dark:border-white/15 py-8 px-4 text-center">
              <p class="text-[13.5px] font-medium text-neutral-500 dark:text-neutral-400">Belum ada TTD tersimpan</p>
              <p class="text-[12px] text-neutral-400 dark:text-neutral-500 mt-0.5">Simpan variasi TTD resmi atau paraf untuk akses cepat.</p>
            </div>
          `;
          return;
        }

        dom.walletList.innerHTML = '';
        state.wallet.forEach((item) => {
          const card = document.createElement('div');
          card.className = 'rounded-2xl border border-black/[0.08] dark:border-white/[0.1] bg-white dark:bg-ios-elevatedDark p-3 flex items-center gap-3';

          const thumbWrap = document.createElement('div');
          thumbWrap.className = 'w-24 h-14 rounded-xl bg-checkerboard border border-black/[0.06] dark:border-white/[0.08] flex items-center justify-center p-1.5 shrink-0 overflow-hidden';
          const thumbImg = document.createElement('img');
          thumbImg.className = 'max-w-full max-h-full object-contain';
          thumbImg.alt = String(item.label || 'TTD');
          if (isSafeRasterDataUrl(item.dataUrl)) {
            thumbImg.src = item.dataUrl;
          }
          thumbWrap.appendChild(thumbImg);

          const metaWrap = document.createElement('div');
          metaWrap.className = 'flex-1 min-w-0';
          const titleEl = document.createElement('div');
          titleEl.className = 'text-[14px] font-semibold truncate text-neutral-900 dark:text-white';
          titleEl.textContent = String(item.label || 'TTD');
          const dateEl = document.createElement('div');
          dateEl.className = 'text-[11.5px] text-neutral-500 dark:text-neutral-400 mt-0.5';
          dateEl.textContent = String(item.date || '');
          metaWrap.appendChild(titleEl);
          metaWrap.appendChild(dateEl);

          const actionsWrap = document.createElement('div');
          actionsWrap.className = 'flex items-center gap-1 shrink-0';

          const loadBtn = document.createElement('button');
          loadBtn.type = 'button';
          loadBtn.dataset.action = 'load';
          loadBtn.className = 'px-2.5 py-1.5 rounded-lg bg-ios-blue/10 dark:bg-ios-blueDark/15 text-ios-blue dark:text-ios-blueDark text-[12px] font-semibold active:scale-95';
          loadBtn.textContent = 'Pakai';

          const delBtn = document.createElement('button');
          delBtn.type = 'button';
          delBtn.dataset.action = 'delete';
          delBtn.setAttribute('aria-label', 'Hapus');
          delBtn.className = 'w-8 h-8 rounded-lg flex items-center justify-center text-ios-red dark:text-ios-redDark hover:bg-red-500/10 active:scale-90';
          delBtn.innerHTML = '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6" /><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" /><path d="M10 11v6M14 11v6" /></svg>';

          actionsWrap.appendChild(loadBtn);
          actionsWrap.appendChild(delBtn);
          card.appendChild(thumbWrap);
          card.appendChild(metaWrap);
          card.appendChild(actionsWrap);

          loadBtn.addEventListener('click', () => {
            if (!isSafeRasterDataUrl(item.dataUrl)) {
              showToast('Format TTD tersimpan tidak valid');
              return;
            }
            const img = new Image();
            img.onload = () => {
              state.scanImg = img;
              state.scanRotation = 0;
              state.scanZoom = 1.0;
              state.scanThreshold = 254;
              // Use the saved transparent image directly in scan stage
              const off = document.createElement('canvas');
              off.width = img.naturalWidth;
              off.height = img.naturalHeight;
              off.getContext('2d').drawImage(img, 0, 0);
              state.scanProcessedCanvas = off;
              setMode('scan');
              closeSheet();
              renderCanvas();
              showToast(`Memuat "${item.label}"`);
            };
            img.src = item.dataUrl;
          });

          delBtn.addEventListener('click', () => {
            state.wallet = state.wallet.filter(w => w.id !== item.id);
            persistWallet();
            showToast('TTD dihapus dari penyimpanan');
          });

          dom.walletList.appendChild(card);
        });
      }

      /* ---------------------------------------------------------------
         12. MODE SWITCHING & BOTTOM SHEET NAVIGATION
      --------------------------------------------------------------- */
      function setMode(newMode) {
        state.mode = newMode;

        // Animate iOS segmented control thumb
        const idx = newMode === 'draw' ? 0 : newMode === 'type' ? 1 : 2;
        dom.segmentThumb.style.transform = `translateX(${idx * 100}%)`;

        dom.modeTabs.forEach((tab) => {
          const active = tab.dataset.mode === newMode;
          tab.setAttribute('aria-selected', String(active));
          tab.classList.toggle('font-semibold', active);
          tab.classList.toggle('text-neutral-900', active);
          tab.classList.toggle('dark:text-white', active);
          tab.classList.toggle('text-neutral-600', !active);
          tab.classList.toggle('dark:text-neutral-300', !active);
        });

        // Show/hide mode-specific UI bars
        dom.typeInputBar.classList.toggle('hidden', newMode !== 'type');
        dom.canvas.style.cursor = newMode === 'draw' ? 'crosshair' : 'default';

        // Update dock label and style panel subsections
        dom.styleDrawSection.classList.toggle('hidden', newMode !== 'draw');
        dom.styleTypeSection.classList.toggle('hidden', newMode !== 'type');
        dom.styleScanSection.classList.toggle('hidden', newMode !== 'scan');

        dom.dockStyleLabel.textContent = newMode === 'draw' ? 'Gaya Pena' : newMode === 'type' ? 'Font' : 'Atur Scan';
        updateActiveStyleBadge();

        // Focus input nicely if entering type mode with empty text
        if (newMode === 'type' && !state.typedText) {
          setTimeout(() => dom.inputSignatureText.focus(), 120);
        }

        requestAnimationFrame(() => resizeCanvas());
      }

      function updateActiveStyleBadge() {
        if (state.mode === 'draw') {
          dom.activeStyleBadge.textContent = PEN_META[state.penStyle].label;
        } else if (state.mode === 'type') {
          const found = FONT_PRESETS.find(f => f.id === state.fontFamily);
          dom.activeStyleBadge.textContent = found ? found.label : state.fontFamily;
        } else {
          dom.activeStyleBadge.textContent = state.scanImg ? 'Remove BG Aktif' : 'Mode Scan';
        }
      }

      function openSheet(sheetId) {
        const titles = {
          style: state.mode === 'draw' ? 'Gaya Pena' : state.mode === 'type' ? 'Gaya Font TTD' : 'Pengaturan Hapus BG',
          color: 'Warna Tinta',
          bg: 'Latar & Identitas',
          wallet: 'TTD Tersimpan',
          export: 'Ekspor & Bagikan',
        };

        state.activeSheet = sheetId;
        dom.sheetTitle.textContent = titles[sheetId] || 'Pengaturan';

        dom.sheetPanels.forEach((panel) => {
          panel.classList.toggle('hidden', panel.id !== `panel-${sheetId}`);
        });
        dom.sheetBody.scrollTop = 0;

        dom.bottomSheet.classList.remove('is-dragging');
        dom.sheetBackdrop.classList.remove('is-dragging');
        dom.bottomSheet.style.transform = '';
        dom.sheetBackdrop.style.opacity = '';

        dom.sheetBackdrop.classList.remove('opacity-0', 'pointer-events-none');
        dom.sheetBackdrop.classList.add('opacity-100', 'pointer-events-auto');
        dom.bottomSheet.classList.remove('translate-y-full');
        dom.bottomSheet.classList.add('translate-y-0');
        dom.sheetCard.classList.remove('pointer-events-none');
        dom.sheetCard.classList.add('pointer-events-auto');

        if (sheetId === 'export') {
          refreshExportPreview();
        }
      }

      function closeSheet() {
        state.activeSheet = null;
        dom.bottomSheet.classList.remove('is-dragging');
        dom.sheetBackdrop.classList.remove('is-dragging');
        void dom.bottomSheet.offsetHeight;

        dom.bottomSheet.style.transform = '';
        dom.sheetBackdrop.style.opacity = '';

        dom.sheetBackdrop.classList.add('opacity-0', 'pointer-events-none');
        dom.sheetBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
        dom.bottomSheet.classList.add('translate-y-full');
        dom.bottomSheet.classList.remove('translate-y-0');
        dom.sheetCard.classList.add('pointer-events-none');
        dom.sheetCard.classList.remove('pointer-events-auto');
      }

      // Interactive 1:1 iOS Draggable Bottom Sheet (Pointer + Touch + Mouse Pull-to-Dismiss)
      let lastDragEndAt = 0;

      function setupDraggableSheet() {
        let dragging = false;
        let activePointerId = null;
        let startY = 0;
        let lastY = 0;
        let lastTime = 0;
        let currentDy = 0;
        let velocityY = 0;

        function setGrabberActive(active) {
          dom.sheetGrabberPill.classList.toggle('w-12', active);
          dom.sheetGrabberPill.classList.toggle('w-10', !active);
          dom.sheetGrabberPill.classList.toggle('bg-black/30', active);
          dom.sheetGrabberPill.classList.toggle('dark:bg-white/45', active);
        }

        function startDrag(clientY) {
          if (!state.activeSheet) return;
          dragging = true;
          startY = clientY;
          lastY = clientY;
          lastTime = performance.now();
          currentDy = 0;
          velocityY = 0;

          dom.bottomSheet.classList.add('is-dragging');
          dom.sheetBackdrop.classList.add('is-dragging');
          setGrabberActive(true);
        }

        function moveDrag(clientY) {
          if (!dragging) return;
          const now = performance.now();
          const dt = Math.max(now - lastTime, 1);
          const instV = (clientY - lastY) / dt;
          velocityY = velocityY * 0.55 + instV * 0.45;
          lastY = clientY;
          lastTime = now;

          const rawDy = clientY - startY;
          const sheetH = dom.sheetCard.offsetHeight || 360;

          if (rawDy >= 0) {
            currentDy = rawDy;
            const progress = Math.min(1, currentDy / Math.max(sheetH, 240));
            dom.bottomSheet.style.transform = `translate3d(0, ${currentDy}px, 0)`;
            dom.sheetBackdrop.style.opacity = String(Math.max(0, 1 - progress * 0.92));
          } else {
            currentDy = -Math.min(22, Math.pow(Math.abs(rawDy), 0.72) * 0.55);
            dom.bottomSheet.style.transform = `translate3d(0, ${currentDy}px, 0)`;
            dom.sheetBackdrop.style.opacity = '1';
          }
        }

        function endDrag() {
          if (!dragging) return;
          dragging = false;
          lastDragEndAt = performance.now();
          setGrabberActive(false);

          const sheetH = dom.sheetCard.offsetHeight || 360;
          const shouldClose = currentDy > Math.min(125, sheetH * 0.27) || (velocityY > 0.42 && currentDy > 24);

          if (shouldClose) {
            closeSheet();
          } else {
            dom.bottomSheet.classList.remove('is-dragging');
            dom.sheetBackdrop.classList.remove('is-dragging');
            void dom.bottomSheet.offsetHeight;
            dom.bottomSheet.style.transform = '';
            dom.sheetBackdrop.style.opacity = '';
          }
        }

        dom.sheetDragHandle.addEventListener('pointerdown', (e) => {
          if (e.pointerType === 'mouse' && e.button !== 0) return;
          if (e.target.closest('button')) return;
          activePointerId = e.pointerId;
          try { dom.sheetDragHandle.setPointerCapture(e.pointerId); } catch (_) {}
          startDrag(e.clientY);
        });

        dom.sheetDragHandle.addEventListener('pointermove', (e) => {
          if (!dragging || e.pointerId !== activePointerId) return;
          e.preventDefault();
          moveDrag(e.clientY);
        });

        const releasePointerDrag = (e) => {
          if (e.pointerId !== activePointerId) return;
          activePointerId = null;
          try { dom.sheetDragHandle.releasePointerCapture(e.pointerId); } catch (_) {}
          endDrag();
        };
        dom.sheetDragHandle.addEventListener('pointerup', releasePointerDrag);
        dom.sheetDragHandle.addEventListener('pointercancel', releasePointerDrag);

        let bodyTouchArmed = false;
        let bodyStartX = 0;
        let bodyStartY = 0;

        dom.sheetBody.addEventListener('touchstart', (e) => {
          if (!state.activeSheet || e.touches.length !== 1) return;
          if (e.target.closest('input, textarea, select, button, label, a')) {
            bodyTouchArmed = false;
            return;
          }
          if (dom.sheetBody.scrollTop <= 0) {
            bodyTouchArmed = true;
            bodyStartX = e.touches[0].clientX;
            bodyStartY = e.touches[0].clientY;
          } else {
            bodyTouchArmed = false;
          }
        }, { passive: true });

        dom.sheetBody.addEventListener('touchmove', (e) => {
          if (!bodyTouchArmed || e.touches.length !== 1) return;
          const dx = e.touches[0].clientX - bodyStartX;
          const dy = e.touches[0].clientY - bodyStartY;

          if (!dragging) {
            if (dy > 8 && Math.abs(dy) > Math.abs(dx) && dom.sheetBody.scrollTop <= 0) {
              startDrag(e.touches[0].clientY);
            } else if (dy < -6 || Math.abs(dx) > 12) {
              bodyTouchArmed = false;
              return;
            }
          }

          if (dragging) {
            e.preventDefault();
            moveDrag(e.touches[0].clientY);
          }
        }, { passive: false });

        const releaseBodyTouch = () => {
          bodyTouchArmed = false;
          if (dragging) endDrag();
        };
        dom.sheetBody.addEventListener('touchend', releaseBodyTouch, { passive: true });
        dom.sheetBody.addEventListener('touchcancel', releaseBodyTouch, { passive: true });

        let mouseBodyArmed = false;
        let mouseStartX = 0;
        let mouseStartY = 0;

        dom.sheetBody.addEventListener('mousedown', (e) => {
          if (!state.activeSheet || e.button !== 0) return;
          if (e.target.closest('input, textarea, select, button, label, a')) {
            mouseBodyArmed = false;
            return;
          }
          if (dom.sheetBody.scrollTop <= 0) {
            mouseBodyArmed = true;
            mouseStartX = e.clientX;
            mouseStartY = e.clientY;
          }
        });

        window.addEventListener('mousemove', (e) => {
          if (!mouseBodyArmed) return;
          const dx = e.clientX - mouseStartX;
          const dy = e.clientY - mouseStartY;

          if (!dragging) {
            if (dy > 6 && Math.abs(dy) > Math.abs(dx) && dom.sheetBody.scrollTop <= 0) {
              startDrag(e.clientY);
            } else if (dy < -6 || Math.abs(dx) > 12) {
              mouseBodyArmed = false;
              return;
            }
          }

          if (dragging) {
            e.preventDefault();
            moveDrag(e.clientY);
          }
        });

        window.addEventListener('mouseup', () => {
          if (!mouseBodyArmed && !dragging) return;
          mouseBodyArmed = false;
          if (dragging) endDrag();
        });
      }

      /* ---------------------------------------------------------------
         13. UI SYNC BUILDERS (SWATCHES, FONTS, OPTIONS)
      --------------------------------------------------------------- */
      function setInkColor(hex) {
        state.inkColor = hex;
        dom.dockColorCircle.style.backgroundColor = hex;
        dom.inputCustomColor.value = hex;
        dom.customColorHex.textContent = hex.toUpperCase();
        renderColorSwatches();

        if (state.mode === 'scan' && state.scanImg && state.scanRecolor) {
          processScanImage();
        } else {
          renderCanvas();
        }
      }

      function renderColorSwatches() {
        // Inline quick swatches
        dom.quickSwatches.innerHTML = '';
        INK_PRESETS.slice(0, 5).forEach((preset) => {
          const active = state.inkColor.toLowerCase() === preset.hex.toLowerCase();
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.title = preset.name;
          btn.setAttribute('aria-label', preset.name);
          btn.className = `w-6 h-6 rounded-full transition-transform active:scale-90 ${active ? 'ring-2 ring-offset-2 ring-ios-blue dark:ring-ios-blueDark dark:ring-offset-black scale-105' : 'border border-black/15 dark:border-white/25'}`;
          btn.style.backgroundColor = preset.hex;
          btn.addEventListener('click', () => setInkColor(preset.hex));
          dom.quickSwatches.appendChild(btn);
        });

        // Sheet grid swatches
        dom.sheetColorGrid.innerHTML = '';
        INK_PRESETS.forEach((preset) => {
          const active = state.inkColor.toLowerCase() === preset.hex.toLowerCase();
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = `p-2.5 rounded-2xl border flex items-center gap-2.5 text-left transition active:scale-[0.98] ${
            active
              ? 'border-ios-blue dark:border-ios-blueDark bg-ios-blue/[0.08] dark:bg-ios-blueDark/[0.15]'
              : 'border-black/[0.08] dark:border-white/[0.1] bg-black/[0.02] dark:bg-white/[0.04]'
          }`;
          btn.innerHTML = `
            <span class="w-6 h-6 rounded-full shrink-0 border border-black/15 dark:border-white/20" style="background:${preset.hex}"></span>
            <span class="text-[12.5px] font-medium leading-tight">${preset.name}</span>
          `;
          btn.addEventListener('click', () => setInkColor(preset.hex));
          dom.sheetColorGrid.appendChild(btn);
        });
      }

      function renderPenOptions() {
        dom.penOptions.forEach((btn) => {
          const active = btn.dataset.pen === state.penStyle;
          btn.classList.toggle('border-ios-blue', active);
          btn.classList.toggle('dark:border-ios-blueDark', active);
          btn.classList.toggle('bg-ios-blue/[0.08]', active);
          btn.classList.toggle('dark:bg-ios-blueDark/[0.16]', active);
          btn.classList.toggle('border-black/[0.08]', !active);
          btn.classList.toggle('dark:border-white/[0.1]', !active);
          btn.classList.toggle('bg-black/[0.02]', !active);
          btn.classList.toggle('dark:bg-white/[0.04]', !active);
        });
        updateActiveStyleBadge();
      }

      function renderFontList() {
        dom.fontList.innerHTML = '';
        const previewStr = state.typedText.trim() || 'Budi Santoso';
        FONT_PRESETS.forEach((font) => {
          const active = state.fontFamily === font.id;
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = `w-full px-4 py-2.5 rounded-2xl border flex items-center justify-between gap-3 transition active:scale-[0.99] ${
            active
              ? 'border-ios-blue dark:border-ios-blueDark bg-ios-blue/[0.08] dark:bg-ios-blueDark/[0.16]'
              : 'border-black/[0.08] dark:border-white/[0.1] bg-black/[0.02] dark:bg-white/[0.04]'
          }`;
          btn.innerHTML = `
            <span class="text-[12px] font-medium text-neutral-500 dark:text-neutral-400 shrink-0">${font.label}</span>
            <span class="text-[28px] leading-tight truncate text-neutral-900 dark:text-white" style="font-family: '${font.id}', cursive;"></span>
          `;
          btn.querySelector('.truncate').textContent = previewStr;
          btn.addEventListener('click', () => {
            state.fontFamily = font.id;
            renderFontList();
            updateActiveStyleBadge();
            renderCanvas();
          });
          dom.fontList.appendChild(btn);
        });
      }

      function syncBackgroundControls() {
        setSwitchVisual(dom.toggleTransparentBg, state.transparentBg);
        dom.solidBgOptions.classList.toggle('hidden', state.transparentBg);

        dom.bgStatusLabel.textContent = state.transparentBg ? 'Transparan' : 'Latar Solid';
        if (state.transparentBg) {
          dom.bgStatusDot.classList.add('bg-checkerboard');
          dom.bgStatusDot.style.backgroundColor = '';
        } else {
          dom.bgStatusDot.classList.remove('bg-checkerboard');
          dom.bgStatusDot.style.backgroundColor = state.bgColor;
        }

        dom.bgSwatches.forEach((btn) => {
          const active = btn.dataset.bg.toLowerCase() === state.bgColor.toLowerCase();
          btn.classList.toggle('ring-2', active);
          btn.classList.toggle('ring-ios-blue', active);
          btn.classList.toggle('ring-offset-2', active);
        });

        renderCanvas();
      }

      function syncExportControls() {
        dom.formatOptions.forEach((btn) => {
          const active = btn.dataset.format === state.exportFormat;
          btn.classList.toggle('border-ios-blue', active);
          btn.classList.toggle('dark:border-ios-blueDark', active);
          btn.classList.toggle('bg-ios-blue/[0.09]', active);
          btn.classList.toggle('dark:bg-ios-blueDark/[0.16]', active);
          btn.classList.toggle('text-ios-blue', active);
          btn.classList.toggle('dark:text-ios-blueDark', active);
          btn.classList.toggle('border-black/[0.08]', !active);
          btn.classList.toggle('dark:border-white/[0.1]', !active);
        });

        dom.scaleOptions.forEach((btn) => {
          const active = Number(btn.dataset.scale) === state.exportScale;
          btn.classList.toggle('bg-white', active);
          btn.classList.toggle('dark:bg-[#3A3A3C]', active);
          btn.classList.toggle('shadow-sm', active);
          btn.classList.toggle('text-neutral-900', active);
          btn.classList.toggle('dark:text-white', active);
          btn.classList.toggle('text-neutral-500', !active);
        });

        setSwitchVisual(dom.toggleAutoCrop, state.autoCrop);
        if (state.activeSheet === 'export') refreshExportPreview();
      }

      /* ---------------------------------------------------------------
         14. EVENT LISTENERS WIRING
      --------------------------------------------------------------- */
      function bindEvents() {
        // Theme
        dom.btnTheme.addEventListener('click', toggleTheme);

        // Mode tabs
        dom.modeTabs.forEach((tab) => {
          tab.addEventListener('click', () => setMode(tab.dataset.mode));
        });

        // Undo / Redo / Clear
        dom.btnUndo.addEventListener('click', () => {
          if (state.mode !== 'draw' || state.strokes.length === 0) return;
          state.redoStack.push(state.strokes.pop());
          renderCanvas();
        });

        dom.btnRedo.addEventListener('click', () => {
          if (state.mode !== 'draw' || state.redoStack.length === 0) return;
          state.strokes.push(state.redoStack.pop());
          renderCanvas();
        });

        dom.btnClear.addEventListener('click', () => {
          if (!hasSignatureContent()) return;
          showConfirm('Bersihkan Kanvas?', 'Tanda tangan yang sedang dibuat akan dihapus.', 'Hapus', () => {
            if (state.mode === 'draw') {
              state.strokes = [];
              state.redoStack = [];
            } else if (state.mode === 'type') {
              state.typedText = '';
              dom.inputSignatureText.value = '';
              dom.btnClearTyped.classList.add('hidden');
            } else if (state.mode === 'scan') {
              state.scanImg = null;
              state.scanProcessedCanvas = null;
              dom.inputScanCamera.value = '';
              dom.inputScanGallery.value = '';
            }
            renderCanvas();
            showToast('Kanvas dibersihkan');
          });
        });

        // Top export button & dock buttons
        dom.btnTopExport.addEventListener('click', () => openSheet('export'));
        dom.dockBtns.forEach((btn) => {
          btn.addEventListener('click', () => openSheet(btn.dataset.sheet));
        });
        dom.btnCloseSheet.addEventListener('click', closeSheet);
        dom.sheetBackdrop.addEventListener('click', () => {
          if (performance.now() - lastDragEndAt < 120) return;
          closeSheet();
        });
        dom.bottomSheet.addEventListener('click', (e) => {
          if (e.target === dom.bottomSheet && performance.now() - lastDragEndAt >= 120) {
            closeSheet();
          }
        });
        setupDraggableSheet();

        // Quick BG toggle pill on canvas
        dom.btnQuickBgToggle.addEventListener('click', () => {
          state.transparentBg = !state.transparentBg;
          syncBackgroundControls();
          showToast(state.transparentBg ? 'Latar transparan aktif' : 'Latar solid aktif');
        });

        // Guide line toggle
        dom.btnToggleGuide.addEventListener('click', () => {
          state.showGuide = !state.showGuide;
          dom.btnToggleGuide.classList.toggle('text-ios-blue', state.showGuide);
          dom.btnToggleGuide.classList.toggle('dark:text-ios-blueDark', state.showGuide);
          updateVisibilityIndicators();
        });

        // Focus mode (maximizes canvas on mobile)
        dom.btnFocusMode.addEventListener('click', () => {
          state.focusMode = !state.focusMode;
          dom.topBar.classList.toggle('hidden', state.focusMode);
          dom.bottomDock.classList.toggle('hidden', state.focusMode);
          dom.appFooter?.classList.toggle('hidden', state.focusMode);
          dom.quickInkStrip.classList.toggle('hidden', state.focusMode);
          dom.iconExpand.classList.toggle('hidden', state.focusMode);
          dom.iconCollapse.classList.toggle('hidden', !state.focusMode);
          requestAnimationFrame(() => resizeCanvas());
        });

        // Draw pen options & sliders
        dom.penOptions.forEach((btn) => {
          btn.addEventListener('click', () => {
            state.penStyle = btn.dataset.pen;
            renderPenOptions();
          });
        });

        dom.sliderStrokeSize.addEventListener('input', (e) => {
          state.strokeSize = parseFloat(e.target.value);
          dom.valStrokeSize.textContent = `${state.strokeSize.toFixed(1)} px`;
        });

        dom.sliderSmoothing.addEventListener('input', (e) => {
          const pct = parseInt(e.target.value, 10);
          state.smoothing = pct / 100;
          dom.valSmoothing.textContent = `${pct}%`;
        });

        // Type mode controls
        dom.inputSignatureText.addEventListener('input', (e) => {
          state.typedText = e.target.value;
          dom.btnClearTyped.classList.toggle('hidden', !state.typedText);
          renderFontList();
          renderCanvas();
        });

        dom.btnClearTyped.addEventListener('click', () => {
          state.typedText = '';
          dom.inputSignatureText.value = '';
          dom.btnClearTyped.classList.add('hidden');
          renderCanvas();
        });

        dom.sliderFontSize.addEventListener('input', (e) => {
          state.fontSize = parseInt(e.target.value, 10);
          dom.valFontSize.textContent = `${state.fontSize} px`;
          renderCanvas();
        });

        dom.sliderSlant.addEventListener('input', (e) => {
          state.slant = parseInt(e.target.value, 10);
          dom.valSlant.textContent = `${state.slant}°`;
          renderCanvas();
        });

        // Scan mode controls
        dom.inputScanCamera.addEventListener('change', (e) => handleScanFileUpload(e.target.files[0]));
        dom.inputScanGallery.addEventListener('change', (e) => handleScanFileUpload(e.target.files[0]));
        dom.btnScanDemo.addEventListener('click', generateDemoPaperScan);

        dom.btnScanChangePhoto.addEventListener('click', () => {
          dom.inputScanGallery.value = '';
          dom.inputScanGallery.click();
        });

        dom.btnScanRotate.addEventListener('click', () => {
          if (!state.scanImg) return;
          state.scanRotation = (state.scanRotation + 90) % 360;
          processScanImage();
        });

        const toggleRecolorAction = () => {
          state.scanRecolor = !state.scanRecolor;
          setSwitchVisual(dom.toggleScanRecolor, state.scanRecolor);
          dom.btnScanRecolorQuick.textContent = state.scanRecolor ? 'Warna Tinta: Kustom' : 'Warna Tinta: Asli';
          if (state.scanImg) processScanImage();
        };
        dom.toggleScanRecolor.addEventListener('click', toggleRecolorAction);
        dom.btnScanRecolorQuick.addEventListener('click', toggleRecolorAction);

        dom.sliderScanThreshold.addEventListener('input', (e) => {
          state.scanThreshold = parseInt(e.target.value, 10);
          dom.valScanThreshold.textContent = String(state.scanThreshold);
          if (state.scanImg) processScanImage();
        });

        dom.sliderScanContrast.addEventListener('input', (e) => {
          state.scanContrast = parseFloat(e.target.value);
          dom.valScanContrast.textContent = `${state.scanContrast.toFixed(1)}x`;
          if (state.scanImg) processScanImage();
        });

        dom.sliderScanZoom.addEventListener('input', (e) => {
          const pct = parseInt(e.target.value, 10);
          state.scanZoom = pct / 100;
          dom.valScanZoom.textContent = `${pct}%`;
          renderCanvas();
        });

        // Color panel controls
        dom.inputCustomColor.addEventListener('input', (e) => setInkColor(e.target.value));
        dom.btnRecolorAllStrokes.addEventListener('click', () => {
          if (state.strokes.length === 0) {
            showToast('Belum ada goresan di kanvas');
            return;
          }
          state.strokes.forEach(s => { s.color = state.inkColor; });
          renderCanvas();
          showToast('Warna seluruh goresan diperbarui');
        });

        // Background & Metadata panel controls
        dom.toggleTransparentBg.addEventListener('click', () => {
          state.transparentBg = !state.transparentBg;
          syncBackgroundControls();
        });

        dom.bgSwatches.forEach((btn) => {
          btn.addEventListener('click', () => {
            state.bgColor = btn.dataset.bg;
            state.transparentBg = false;
            syncBackgroundControls();
          });
        });

        dom.toggleIncludeName.addEventListener('click', () => {
          state.includeName = !state.includeName;
          setSwitchVisual(dom.toggleIncludeName, state.includeName);
          dom.inputSignerName.classList.toggle('hidden', !state.includeName);
          if (state.includeName) dom.inputSignerName.focus();
          updateVisibilityIndicators();
        });

        dom.inputSignerName.addEventListener('input', (e) => {
          state.signerName = e.target.value;
          updateVisibilityIndicators();
        });

        dom.toggleIncludeDate.addEventListener('click', () => {
          state.includeDate = !state.includeDate;
          setSwitchVisual(dom.toggleIncludeDate, state.includeDate);
          dom.inputSignerDate.classList.toggle('hidden', !state.includeDate);
          updateVisibilityIndicators();
        });

        dom.inputSignerDate.value = state.signerDate;
        dom.inputSignerDate.addEventListener('input', (e) => {
          state.signerDate = e.target.value;
          updateVisibilityIndicators();
        });

        // Wallet save
        dom.btnSaveToWallet.addEventListener('click', saveCurrentToWallet);

        // Export controls
        dom.formatOptions.forEach((btn) => {
          btn.addEventListener('click', () => {
            state.exportFormat = btn.dataset.format;
            syncExportControls();
          });
        });

        dom.scaleOptions.forEach((btn) => {
          btn.addEventListener('click', () => {
            state.exportScale = Number(btn.dataset.scale);
            syncExportControls();
          });
        });

        dom.toggleAutoCrop.addEventListener('click', () => {
          state.autoCrop = !state.autoCrop;
          syncExportControls();
        });

        dom.btnDownloadFile.addEventListener('click', downloadExportFile);
        dom.btnShareWhatsApp.addEventListener('click', shareToWhatsApp);
        dom.btnCopyImage.addEventListener('click', copyImageToClipboard);

        // Confirm modal
        dom.confirmCancel.addEventListener('click', closeConfirm);
        dom.confirmModal.addEventListener('click', (e) => {
          if (e.target === dom.confirmModal) closeConfirm();
        });
        dom.confirmOk.addEventListener('click', () => {
          const cb = confirmCallback;
          closeConfirm();
          if (cb) cb();
        });

        // Keyboard shortcuts (Desktop bonus)
        window.addEventListener('keydown', (e) => {
          if (e.key === 'Escape') {
            if (confirmCallback) closeConfirm();
            else if (state.activeSheet) closeSheet();
          }
          if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'z' && state.mode === 'draw') {
            if (document.activeElement.tagName === 'INPUT') return;
            e.preventDefault();
            if (e.shiftKey) dom.btnRedo.click();
            else dom.btnUndo.click();
          }
        });

        // Responsive Resize
        window.addEventListener('resize', () => {
          requestAnimationFrame(resizeCanvas);
        });
      }

      /* ---------------------------------------------------------------
         15. INITIALIZATION
      --------------------------------------------------------------- */
      function init() {
        initTheme();
        renderColorSwatches();
        renderPenOptions();
        renderFontList();
        syncBackgroundControls();
        syncExportControls();
        loadWallet();
        bindEvents();
        setMode('draw');

        // Re-render once handwriting fonts finish loading
        if (document.fonts && document.fonts.ready) {
          document.fonts.ready.then(() => {
            if (state.mode === 'type') renderCanvas();
          });
        }
      }

      window.addEventListener('DOMContentLoaded', init);
    })();
  </script>
</body>
</html>