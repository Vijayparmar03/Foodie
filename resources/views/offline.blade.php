<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"
    >

    <title>No Internet Connection</title>

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- Google Font --}}
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>

        /* =========================================
           ROOT
        ========================================== */

        :root {
            --primary: #ff5a36;
            --primary-light: #fff0eb;
            --dark: #171717;
            --text: #171717;
            --muted: #6b7280;
            --light-muted: #9ca3af;
            --border: #f0f0f0;
            --background: #fafafa;
            --white: #ffffff;
        }


        /* =========================================
           RESET
        ========================================== */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        html,
        body {
            width: 100%;
            min-height: 100%;
        }


        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }


        button {
            font-family: inherit;
        }


        /* =========================================
           MAIN
        ========================================== */

        .offline-page {
            min-height: 100vh;
            width: 100%;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 40px 20px;
        }


        .offline-container {
            width: 100%;
            max-width: 420px;

            text-align: center;
        }


        /* =========================================
           OFFLINE ICON
        ========================================== */

        .offline-icon-wrapper {
            opacity: 0;
            transform: translateY(15px);

            animation: fadeUp 0.6s ease forwards;
        }


        .offline-icon {
            width: 80px;
            height: 80px;

            margin: 0 auto 24px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: var(--primary-light);
            color: var(--primary);

            animation: pulseIcon 2s infinite;
        }


        .offline-icon svg {
            width: 40px;
            height: 40px;
            stroke-width: 2;
        }


        /* =========================================
           CONTENT
        ========================================== */

        .offline-content {
            opacity: 0;
            transform: translateY(15px);

            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.1s;
        }


        .offline-title {
            font-size: 30px;
            line-height: 1.2;

            font-weight: 800;

            margin-bottom: 12px;

            color: var(--dark);
        }


        .offline-description {
            font-size: 15px;
            line-height: 1.7;

            color: var(--muted);

            max-width: 370px;
            margin: 0 auto;
        }


        /* =========================================
           STATUS CARD
        ========================================== */

        .offline-status-card {
            margin-top: 28px;

            padding: 20px;

            background: var(--white);

            border: 1px solid var(--border);
            border-radius: 24px;

            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);

            opacity: 0;
            transform: translateY(15px);

            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.2s;
        }


        .status-content {
            display: flex;
            align-items: center;

            gap: 16px;

            text-align: left;
        }


        .status-icon {
            width: 48px;
            height: 48px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 16px;

            background: #fff5f1;
            color: var(--primary);
        }


        .status-icon svg {
            width: 24px;
            height: 24px;
        }


        .status-title {
            font-size: 14px;
            font-weight: 700;

            color: var(--dark);

            margin-bottom: 4px;
        }


        .status-description {
            font-size: 12px;

            color: var(--light-muted);
        }


        /* =========================================
           RETRY BUTTON
        ========================================== */

        .retry-button {
            width: 100%;

            margin-top: 20px;

            padding: 15px 20px;

            border: none;
            border-radius: 12px;

            background: var(--dark);
            color: white;

            font-size: 14px;
            font-weight: 700;

            display: flex;
            align-items: center;
            justify-content: center;

            gap: 8px;

            cursor: pointer;

            box-shadow: 0 8px 20px rgba(23, 23, 23, 0.15);

            transition:
                background 0.25s ease,
                transform 0.2s ease,
                box-shadow 0.25s ease;

            opacity: 0;
            transform: translateY(15px);

            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.3s;
        }


        .retry-button:hover {
            background: var(--primary);

            box-shadow: 0 8px 20px rgba(255, 90, 54, 0.25);

            transform: translateY(-1px);
        }


        .retry-button:active {
            transform: scale(0.98);
        }


        .retry-button:disabled {
            opacity: 0.7;

            cursor: not-allowed;

            transform: none;
        }


        .retry-button svg {
            width: 17px;
            height: 17px;
        }


        /* =========================================
           FOOTER MESSAGE
        ========================================== */

        .offline-footer {
            margin-top: 20px;

            font-size: 12px;
            line-height: 1.6;

            color: var(--light-muted);

            opacity: 0;
            transform: translateY(15px);

            animation: fadeUp 0.6s ease forwards;
            animation-delay: 0.4s;
        }


        /* =========================================
           ANIMATIONS
        ========================================== */

        @keyframes fadeUp {

            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        @keyframes pulseIcon {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.06);
            }

        }


        /* =========================================
           LOADING ANIMATION
        ========================================== */

        .spin {
            animation: spin 0.8s linear infinite;
        }


        @keyframes spin {

            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }

        }


        /* =========================================
           MOBILE
        ========================================== */

        @media (max-width: 480px) {

            .offline-page {
                padding: 30px 20px;
            }


            .offline-title {
                font-size: 26px;
            }


            .offline-description {
                font-size: 14px;
            }


            .offline-icon {
                width: 72px;
                height: 72px;

                margin-bottom: 20px;
            }


            .offline-icon svg {
                width: 34px;
                height: 34px;
            }


            .offline-status-card {
                padding: 18px;
                border-radius: 20px;
            }


            .status-icon {
                width: 46px;
                height: 46px;
                border-radius: 14px;
            }

        }

    </style>
</head>


<body>

    <main class="offline-page">

        <div class="offline-container">


            {{-- =========================================
                 OFFLINE ICON
            ========================================== --}}

            <div class="offline-icon-wrapper">

                <div class="offline-icon">

                    <i data-lucide="wifi-off"></i>

                </div>

            </div>


            {{-- =========================================
                 HEADING
            ========================================== --}}

            <div class="offline-content">

                <h1 class="offline-title">
                    No Internet Connection
                </h1>

                <p class="offline-description">
                    It looks like you're offline right now.
                    Please check your internet connection and try again.
                </p>

            </div>


            {{-- =========================================
                 STATUS CARD
            ========================================== --}}

            <div class="offline-status-card">

                <div class="status-content">

                    <div class="status-icon">

                        <i data-lucide="router"></i>

                    </div>

                    <div>

                        <h3 class="status-title">
                            You're offline
                        </h3>

                        <p class="status-description">
                            Check Wi-Fi or mobile data
                        </p>

                    </div>

                </div>

            </div>


            {{-- =========================================
                 RETRY BUTTON
            ========================================== --}}

            <button
                type="button"
                id="retryBtn"
                class="retry-button"
                onclick="checkConnection()"
            >

                <span>Try Again</span>

                <i data-lucide="refresh-cw"></i>

            </button>


            {{-- =========================================
                 FOOTER
            ========================================== --}}

            <p class="offline-footer">

                We'll automatically reconnect when your
                internet is available.

            </p>


        </div>

    </main>


    <script>

        /*
        |--------------------------------------------------------------------------
        | Initialize Icons
        |--------------------------------------------------------------------------
        */

        lucide.createIcons();


        /*
        |--------------------------------------------------------------------------
        | Check Connection
        |--------------------------------------------------------------------------
        */

        function checkConnection() {

            const button = document.getElementById('retryBtn');

            button.disabled = true;

            button.innerHTML = `
                <i data-lucide="loader-2" class="spin"></i>
                <span>Checking...</span>
            `;

            lucide.createIcons();


            setTimeout(function () {

                if (navigator.onLine) {

                    window.location.reload();

                } else {

                    button.disabled = false;

                    button.innerHTML = `
                        <span>Try Again</span>
                        <i data-lucide="refresh-cw"></i>
                    `;

                    lucide.createIcons();

                }

            }, 700);

        }


        /*
        |--------------------------------------------------------------------------
        | Internet Connected
        |--------------------------------------------------------------------------
        */

        window.addEventListener('online', function () {

            window.location.reload();

        });

    </script>

</body>

</html>