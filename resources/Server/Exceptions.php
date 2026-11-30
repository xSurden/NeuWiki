<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeuWiki — Exception</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    borderRadius: {
                        none: '0px',
                        sm: '0px',
                        md: '0px',
                        lg: '0px',
                        xl: '0px',
                        '2xl': '0px',
                        full: '0px'
                    },
                    boxShadow: {
                        none: 'none',
                        sm: 'none',
                        md: 'none',
                        lg: 'none',
                        xl: 'none',
                        '2xl': 'none'
                    }
                }
            }
        };
    </script>
    <style>
        * {
            border-radius: 0 !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 flex items-center justify-center p-6 antialiased">
    <main class="w-full max-w-xl bg-white border border-gray-300">
        <!-- Flat Top Rule -->
        <div class="h-1.5 w-full bg-red-700"></div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Header -->
            <div class="border-b border-gray-200 pb-4">
                <p class="text-xs font-bold uppercase tracking-widest text-red-700">NeuWiki // Exception</p>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 mt-1">Request Failed</h1>
                <p class="text-sm text-gray-600 mt-1">An error occurred while processing your request.</p>
            </div>

            <!-- Error Details -->
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-gray-700">Details</h2>
                    <button
                        type="button"
                        id="copy-error-btn"
                        class="text-xs font-semibold uppercase tracking-wider text-gray-800 hover:text-white bg-gray-100 hover:bg-gray-900 border border-gray-400 px-2.5 py-1 cursor-pointer"
                    >
                        <span id="copy-label">Copy</span>
                    </button>
                </div>

                <div class="bg-gray-950 border border-gray-900 p-4 overflow-x-auto">
                    <code id="error-detail" class="block font-mono text-sm text-red-300 whitespace-pre-wrap break-words"><?= htmlspecialchars((string) ($errorMsg ?? $errorMessage ?? 'No additional error details provided.'), ENT_QUOTES, 'UTF-8') ?></code>
                </div>
            </div>

            <!-- Actions -->
            <div class="pt-4 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <button
                    type="button"
                    onclick="history.back()"
                    class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-gray-100 hover:bg-gray-200 text-gray-900 border border-gray-400 cursor-pointer"
                >
                    Go Back
                </button>

                <a
                    href="/"
                    class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-blue-700 hover:bg-blue-800 text-white border border-blue-700"
                >
                    Wiki Home
                </a>
            </div>
        </div>
    </main>

    <script>
        (function () {
            const btn = document.getElementById('copy-error-btn');
            const label = document.getElementById('copy-label');
            const detail = document.getElementById('error-detail');

            if (!btn || !label || !detail) return;

            btn.addEventListener('click', async () => {
                const text = detail.textContent.trim();
                try {
                    await navigator.clipboard.writeText(text);
                    label.textContent = 'Copied';
                    setTimeout(() => { label.textContent = 'Copy'; }, 1800);
                } catch {
                    label.textContent = 'Failed';
                    setTimeout(() => { label.textContent = 'Copy'; }, 1800);
                }
            });
        })();
    </script>
</body>
</html>