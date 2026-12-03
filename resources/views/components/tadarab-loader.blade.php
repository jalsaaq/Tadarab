@persist('tadarab-global-loader')
    <div
        id="tadarab-loader"
        class="tadarab-loader fixed inset-0 z-[99999] w-screen h-screen flex items-center justify-center bg-white/40 dark:bg-black/50 backdrop-blur-md"
        aria-hidden="true"
    >
        <div class="tadarab-loader__rings">
            <span class="tadarab-loader__ring tadarab-loader__ring--outer"></span>
            <span class="tadarab-loader__ring tadarab-loader__ring--inner"></span>
        </div>
    </div>

    <style>
        /* Viewport lock — panels may not include these utilities in their theme build. */
        .tadarab-loader {
            position: fixed !important;
            inset: 0 !important;
            z-index: 99999 !important;
            width: 100vw !important;
            height: 100vh !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background-color: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            opacity: 1;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        html.dark .tadarab-loader {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .tadarab-loader.tadarab-loader-hidden {
            opacity: 0;
            pointer-events: none;
            visibility: hidden;
        }

        .tadarab-loader__rings {
            position: relative;
            width: 5.5rem;
            height: 5.5rem;
            margin: 0;
            flex-shrink: 0;
        }

        .tadarab-loader__ring {
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            border: 4px solid transparent;
        }

        .tadarab-loader__ring--outer {
            border-top-color: #005952;
            border-right-color: #005952;
            border-bottom-color: rgba(0, 89, 82, 0.12);
            border-left-color: rgba(0, 89, 82, 0.12);
            animation: tadarab-spin 1s linear infinite;
        }

        .tadarab-loader__ring--inner {
            inset: 0.65rem;
            border-bottom-color: #C49A6C;
            border-left-color: #C49A6C;
            animation: tadarab-spin-reverse 1.4s linear infinite;
        }

        html.dark .tadarab-loader__ring--outer {
            border-top-color: #95cfc6;
            border-right-color: #95cfc6;
            border-bottom-color: rgba(149, 207, 198, 0.15);
            border-left-color: rgba(149, 207, 198, 0.15);
        }

        @keyframes tadarab-spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes tadarab-spin-reverse {
            to {
                transform: rotate(-360deg);
            }
        }
    </style>

    <script>
        (function () {
            // Livewire re-runs this on every SPA navigation; guard so listeners attach once.
            if (window.__tadarabLoaderInit) {
                return;
            }
            window.__tadarabLoaderInit = true;

            // Minimum visible time so the overlay never flashes on instant loads.
            var MIN_VISIBLE_MS = 500;

            if (!window.__tadarabLoaderShownAt) {
                window.__tadarabLoaderShownAt = performance.now();
            }

            // In-flight navigation count: hide only after the last requested page settles.
            if (typeof window.__tadarabLoaderPending !== 'number') {
                window.__tadarabLoaderPending = 1;
            }

            function getLoader() {
                return document.getElementById('tadarab-loader');
            }

            function showTadarabLoader() {
                var loader = getLoader();

                window.__tadarabLoaderPending += 1;

                if (window.__tadarabLoaderPending === 1) {
                    window.__tadarabLoaderShownAt = performance.now();
                }

                if (loader) {
                    loader.classList.remove('tadarab-loader-hidden');
                }
            }

            function hideTadarabLoader() {
                window.__tadarabLoaderPending = Math.max(0, window.__tadarabLoaderPending - 1);

                if (window.__tadarabLoaderPending > 0) {
                    return;
                }

                var elapsed = performance.now() - window.__tadarabLoaderShownAt;
                var remaining = Math.max(0, MIN_VISIBLE_MS - elapsed);

                window.setTimeout(function () {
                    if (window.__tadarabLoaderPending > 0) {
                        return;
                    }

                    var loader = getLoader();

                    if (loader) {
                        loader.classList.add('tadarab-loader-hidden');
                    }
                }, remaining);
            }

            window.addEventListener('load', hideTadarabLoader);

            // Livewire SPA: show on navigate, hide once the destination has loaded.
            document.addEventListener('livewire:navigate', showTadarabLoader);
            document.addEventListener('livewire:navigated', hideTadarabLoader);
        })();
    </script>
@endpersist
