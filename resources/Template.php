<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$prefs = [
    'darkMode' => false,
    'largeFont' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['neuwiki_prefs'])) {
    header('Content-Type: application/json; charset=UTF-8');
    $decoded = json_decode($_POST['neuwiki_prefs'], true);

    if (is_array($decoded) && !empty($decoded['reset'])) {
        $_SESSION['neuwiki_prefs'] = $prefs;
    } elseif (is_array($decoded)) {
        $_SESSION['neuwiki_prefs'] = [
            'darkMode' => !empty($decoded['darkMode']),
            'largeFont' => !empty($decoded['largeFont']),
        ];
    }

    echo json_encode($_SESSION['neuwiki_prefs']);
    exit;
}

if (isset($_SESSION['neuwiki_prefs']) && is_array($_SESSION['neuwiki_prefs'])) {
    $prefs = array_merge($prefs, $_SESSION['neuwiki_prefs']);
}

$initialDark = !empty($prefs['darkMode']);
$initialLargeFont = !empty($prefs['largeFont']);
?>
<!DOCTYPE html>
<html lang="en" class="<?= $initialDark ? 'dark' : '' ?><?= $initialLargeFont ? ' large-font' : '' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeuWiki</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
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

        .markdown-body {
            font-size: 1rem;
            line-height: 1.65;
            color: #111827;
        }
        html.large-font .markdown-body {
            font-size: 1.1875rem;
            line-height: 1.75;
        }

        html.dark .markdown-body {
            color: #f3f4f6;
        }
        .markdown-body h1 {
            font-size: 2em;
            font-weight: 700;
            border-bottom: 2px solid #111827;
            padding-bottom: 0.35rem;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }
        html.dark .markdown-body h1 {
            border-bottom-color: #6b7280;
        }
        .markdown-body h2 {
            font-size: 1.5em;
            font-weight: 700;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 0.25rem;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
        }
        html.dark .markdown-body h2 {
            border-bottom-color: #374151;
        }
        .markdown-body h3 {
            font-size: 1.2em;
            font-weight: 700;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
        }
        .markdown-body p {
            margin-bottom: 1rem;
        }
        .markdown-body ul {
            list-style-type: square;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }
        .markdown-body ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }
        .markdown-body li {
            margin-bottom: 0.25rem;
        }
        .markdown-body code:not(pre code) {
            background-color: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 0.1rem 0.35rem;
            font-size: 0.875em;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #991b1b;
        }
        html.dark .markdown-body code:not(pre code) {
            background-color: #1f2937;
            border-color: #374151;
            color: #fca5a5;
        }
        .markdown-body pre {
            background-color: #111827;
            border: 1px solid #111827;
            color: #f9fafb;
            padding: 1rem;
            overflow-x: auto;
            margin-bottom: 1.25rem;
        }
        html.dark .markdown-body pre {
            background-color: #030712;
            border-color: #374151;
        }
        .markdown-body blockquote {
            border-left: 4px solid #1d4ed8;
            background-color: #f3f4f6;
            padding: 0.75rem 1rem;
            color: #1f2937;
            margin-bottom: 1rem;
        }
        html.dark .markdown-body blockquote {
            border-left-color: #3b82f6;
            background-color: #111827;
            color: #e5e7eb;
        }
        .markdown-body table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.25rem;
        }
        .markdown-body th,
        .markdown-body td {
            border: 1px solid #9ca3af;
            padding: 0.55rem 0.8rem;
            text-align: left;
        }
        html.dark .markdown-body th,
        html.dark .markdown-body td {
            border-color: #374151;
        }
        .markdown-body th {
            background-color: #e5e7eb;
            font-weight: 700;
            color: #111827;
        }
        html.dark .markdown-body th {
            background-color: #1f2937;
            color: #f9fafb;
        }
        .markdown-body a {
            color: #1d4ed8;
            text-decoration: underline;
        }
        html.dark .markdown-body a {
            color: #60a5fa;
        }
        .markdown-body a:hover {
            color: #111827;
        }
        html.dark .markdown-body a:hover {
            color: #ffffff;
        }
    </style>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 h-screen flex flex-col overflow-hidden antialiased">

    <!-- Top Navigation Bar -->
    <header class="h-12 border-b border-gray-300 dark:border-gray-800 bg-gray-100 dark:bg-gray-900 flex items-center justify-between px-4 shrink-0 gap-2">
        <div class="flex items-center gap-3 min-w-0">
            <button id="sidebar-toggle" type="button" class="md:hidden px-2 py-1 text-xs font-semibold uppercase tracking-wider border border-gray-400 dark:border-gray-700 bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 hover:bg-gray-900 hover:text-white">
                Menu
            </button>
            <a href="/" class="font-bold text-sm uppercase tracking-wider text-gray-900 dark:text-gray-100 truncate">NeuWiki</a>
            <span id="current-breadcrumb" class="text-xs font-mono text-gray-600 dark:text-gray-400 hidden lg:inline truncate"></span>
        </div>

        <!-- Preferences Controls -->
        <div class="flex items-center gap-1.5 shrink-0">
            <button
                id="toggle-font-btn"
                type="button"
                aria-pressed="<?= $initialLargeFont ? 'true' : 'false' ?>"
                class="px-2.5 py-1 text-xs font-semibold uppercase tracking-wider border border-gray-400 dark:border-gray-700 cursor-pointer <?= $initialLargeFont ? 'bg-blue-700 text-white border-blue-700' : 'bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800' ?>"
            >
                A+ Font
            </button>
            <button
                id="toggle-dark-btn"
                type="button"
                aria-pressed="<?= $initialDark ? 'true' : 'false' ?>"
                class="px-2.5 py-1 text-xs font-semibold uppercase tracking-wider border border-gray-400 dark:border-gray-700 cursor-pointer <?= $initialDark ? 'bg-blue-700 text-white border-blue-700' : 'bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800' ?>"
            >
                Dark
            </button>
            <button
                id="reset-prefs-btn"
                type="button"
                class="px-2.5 py-1 text-xs font-semibold uppercase tracking-wider border border-gray-400 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 hover:bg-red-700 hover:text-white hover:border-red-700 cursor-pointer"
            >
                Reset
            </button>
        </div>
    </header>

    <!-- Main Layout Container -->
    <div class="flex flex-1 overflow-hidden relative">

        <!-- Left Collapsible Sidebar -->
        <aside id="wiki-sidebar" class="w-72 bg-gray-100 dark:bg-gray-900 border-r border-gray-300 dark:border-gray-800 flex flex-col shrink-0 transition-transform duration-150 ease-linear absolute md:relative z-20 h-full -translate-x-full md:translate-x-0">
            <div class="p-3 border-b border-gray-300 dark:border-gray-800 bg-white dark:bg-gray-950">
                <input type="text" id="sidebar-search" placeholder="Filter pages..." class="w-full px-2.5 py-1.5 text-sm bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 border border-gray-400 dark:border-gray-700 focus:outline-none focus:border-blue-700 dark:focus:border-blue-500">
            </div>
            <nav id="sidebar-tree" class="flex-1 overflow-y-auto p-2.5 space-y-0.5 text-sm select-none"></nav>
        </aside>

        <!-- Mobile Backdrop -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-gray-950/60 z-10 hidden md:hidden"></div>

        <!-- Right Markdown Content Pane -->
        <main class="flex-1 overflow-y-auto p-6 md:p-10 lg:px-14 bg-white dark:bg-gray-950">
            <div class="max-w-4xl mx-auto">
                <article id="markdown-viewer" class="markdown-body"></article>
            </div>
        </main>

    </div>

    <script id="data-markdown-list" type="application/json"><?= is_string($markdown_list) ? $markdown_list : json_encode($markdown_list) ?></script>
    <script id="data-markdown-file" type="text/markdown"><?= htmlspecialchars($markdown_file ?? '', ENT_NOQUOTES, 'UTF-8') ?></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const htmlEl = document.documentElement;
            const fontBtn = document.getElementById('toggle-font-btn');
            const darkBtn = document.getElementById('toggle-dark-btn');
            const resetBtn = document.getElementById('reset-prefs-btn');

            const prefs = {
                darkMode: htmlEl.classList.contains('dark'),
                largeFont: htmlEl.classList.contains('large-font')
            };

            function syncButtonState(btn, active) {
                if (!btn) return;
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                btn.classList.toggle('bg-blue-700', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('border-blue-700', active);
                btn.classList.toggle('bg-white', !active);
                btn.classList.toggle('dark:bg-gray-950', !active);
                btn.classList.toggle('text-gray-900', !active);
                btn.classList.toggle('dark:text-gray-100', !active);
            }

            function applyPrefs(saveToSession = true) {
                htmlEl.classList.toggle('dark', prefs.darkMode);
                htmlEl.classList.toggle('large-font', prefs.largeFont);
                syncButtonState(darkBtn, prefs.darkMode);
                syncButtonState(fontBtn, prefs.largeFont);

                if (saveToSession) {
                    const body = new URLSearchParams();
                    body.set('neuwiki_prefs', JSON.stringify(prefs));
                    fetch(window.location.href, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                        body: body.toString(),
                        credentials: 'same-origin'
                    }).catch(() => {});
                }
            }

            syncButtonState(darkBtn, prefs.darkMode);
            syncButtonState(fontBtn, prefs.largeFont);

            darkBtn?.addEventListener('click', () => {
                prefs.darkMode = !prefs.darkMode;
                applyPrefs(true);
            });

            fontBtn?.addEventListener('click', () => {
                prefs.largeFont = !prefs.largeFont;
                applyPrefs(true);
            });

            resetBtn?.addEventListener('click', () => {
                prefs.darkMode = false;
                prefs.largeFont = false;
                htmlEl.classList.remove('dark', 'large-font');
                syncButtonState(darkBtn, false);
                syncButtonState(fontBtn, false);

                const body = new URLSearchParams();
                body.set('neuwiki_prefs', JSON.stringify({ reset: true }));
                fetch(window.location.href, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                    body: body.toString(),
                    credentials: 'same-origin'
                }).catch(() => {});
            });

            let sidebarData = [];
            try {
                const rawList = document.getElementById('data-markdown-list').textContent.trim();
                sidebarData = rawList ? JSON.parse(rawList) : [];
            } catch (e) {
                console.error("Invalid JSON in $markdown_list:", e);
            }

            const rawMarkdownEl = document.getElementById('data-markdown-file');
            const txtDecoder = document.createElement('textarea');
            txtDecoder.innerHTML = rawMarkdownEl.innerHTML;
            const initialMarkdown = txtDecoder.value;

            marked.setOptions({
                highlight: function(code, lang) {
                    const language = hljs.getLanguage(lang) ? lang : 'plaintext';
                    return hljs.highlight(code, { language }).value;
                },
                langPrefix: 'hljs language-',
                breaks: true,
                gfm: true
            });

            const viewerEl = document.getElementById('markdown-viewer');
            function renderMarkdown(mdContent) {
                viewerEl.innerHTML = marked.parse(mdContent || '# Empty Page\nNo content available.');
                viewerEl.querySelectorAll('pre code').forEach((block) => {
                    hljs.highlightElement(block);
                });
            }

            renderMarkdown(initialMarkdown);

            const treeContainer = document.getElementById('sidebar-tree');
            const currentPath = window.location.pathname + window.location.search;

            function buildTree(items, depth = 0) {
                const ul = document.createElement('ul');
                ul.className = depth > 0 ? 'pl-3 mt-0.5 space-y-0.5 border-l border-gray-300 dark:border-gray-700 ml-2' : 'space-y-0.5';

                items.forEach(item => {
                    const li = document.createElement('li');
                    const isFolder = item.type === 'folder' || Array.isArray(item.children);

                    if (isFolder) {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'w-full flex items-center justify-between px-2 py-1.5 text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-800 font-semibold text-left';

                        const leftSpan = document.createElement('span');
                        leftSpan.className = 'flex items-center gap-2 truncate';
                        leftSpan.innerHTML = `
                            <span class="text-xs font-mono text-gray-500 dark:text-gray-400 shrink-0">[+]</span>
                            <span class="truncate">${escapeHtml(item.title || item.name)}</span>
                        `;

                        const indicator = document.createElement('span');
                        indicator.className = 'text-xs font-mono text-gray-500 dark:text-gray-400 shrink-0';

                        const childContainer = document.createElement('div');
                        const isOpenByDefault = item.open === true || hasActiveChild(item.children);

                        indicator.textContent = isOpenByDefault ? '-' : '+';
                        leftSpan.firstElementChild.textContent = isOpenByDefault ? '[-]' : '[+]';

                        if (!isOpenByDefault) {
                            childContainer.classList.add('hidden');
                        }

                        if (item.children && item.children.length > 0) {
                            childContainer.appendChild(buildTree(item.children, depth + 1));
                        }

                        btn.appendChild(leftSpan);
                        btn.appendChild(indicator);
                        li.appendChild(btn);
                        li.appendChild(childContainer);

                        btn.addEventListener('click', () => {
                            const isHidden = childContainer.classList.toggle('hidden');
                            const symbol = isHidden ? '+' : '-';
                            indicator.textContent = symbol;
                            leftSpan.firstElementChild.textContent = `[${symbol}]`;
                        });
                    } else {
                        const a = document.createElement('a');
                        const href = item.url || `?file=${encodeURIComponent(item.path || item.file)}`;
                        const isActive = item.active === true || window.location.href.endsWith(href) || currentPath === href;

                        a.href = href;
                        a.className = `flex items-center gap-2 px-2 py-1.5 truncate ${
                            isActive
                                ? 'bg-blue-700 text-white font-semibold'
                                : 'text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-800 hover:text-gray-900 dark:hover:text-white'
                        }`;

                        a.innerHTML = `
                            <span class="text-xs font-mono ${isActive ? 'text-blue-200' : 'text-gray-400 dark:text-gray-500'} shrink-0">-</span>
                            <span class="truncate">${escapeHtml(item.title || item.name)}</span>
                        `;

                        if (isActive) {
                            document.getElementById('current-breadcrumb').textContent = item.path || item.title;
                        }

                        li.appendChild(a);
                    }

                    ul.appendChild(li);
                });

                return ul;
            }

            function hasActiveChild(children) {
                if (!Array.isArray(children)) return false;
                return children.some(child => {
                    if (child.active) return true;
                    const href = child.url || `?file=${encodeURIComponent(child.path || child.file)}`;
                    if (window.location.href.endsWith(href) || currentPath === href) return true;
                    if (child.children) return hasActiveChild(child.children);
                    return false;
                });
            }

            function escapeHtml(str) {
                return String(str || '').replace(/[&<>"']/g, m => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[m]));
            }

            treeContainer.appendChild(buildTree(sidebarData));

            document.getElementById('sidebar-search').addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase().trim();
                const allItems = treeContainer.querySelectorAll('li');

                if (!term) {
                    allItems.forEach(li => li.classList.remove('hidden'));
                    return;
                }

                allItems.forEach(li => {
                    const text = li.textContent.toLowerCase();
                    const matches = text.includes(term);
                    li.classList.toggle('hidden', !matches);
                    if (matches) {
                        const childDiv = li.querySelector(':scope > div');
                        if (childDiv) childDiv.classList.remove('hidden');
                    }
                });
            });

            const sidebar = document.getElementById('wiki-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const toggleBtn = document.getElementById('sidebar-toggle');

            function toggleMobileSidebar() {
                const isClosed = sidebar.classList.contains('-translate-x-full');
                sidebar.classList.toggle('-translate-x-full', !isClosed);
                backdrop.classList.toggle('hidden', !isClosed);
            }

            toggleBtn.addEventListener('click', toggleMobileSidebar);
            backdrop.addEventListener('click', toggleMobileSidebar);
        });
    </script>
</body>
</html>