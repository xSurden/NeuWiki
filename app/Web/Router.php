<?php

    namespace App\Web;

    use Exception;

    class Router
    {
        public function __construct()
        {
            try {
                $this->capture();
            } catch (Exception $e) {
                http_response_code(404);
                $this->loadTemplate('Server/Exceptions', [
                    'errorMsg' => $e->getMessage(),
                ]);
            }
        }

        public function capture()
        {
            $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
            $rawPath = parse_url($requestUri, PHP_URL_PATH) ?? '';
            $path = str_replace("\0", '', rawurldecode($rawPath));
            $slug = trim($path, '/');

            if ($slug === '') {
                $slug = 'index';
            }

            $contentsRoot = realpath(WEBROOT . '/contents');
            $targetFile = realpath($contentsRoot . DIRECTORY_SEPARATOR . $slug . '.md');

            if (
                $contentsRoot === false ||
                $targetFile === false ||
                !str_starts_with($targetFile, $contentsRoot . DIRECTORY_SEPARATOR) ||
                !is_file($targetFile)
            ) {
                throw new Exception('Wiki Markdown file not found');
            }

            $markdownContent = file_get_contents($targetFile);
            $markdownList = $this->buildMarkdownTree($contentsRoot, $contentsRoot);

            $this->renderMarkdown($markdownContent, $markdownList);
        }

        public function loadTemplate(?string $template = null, array $data = [])
        {
            if ($template === null) {
                throw new Exception('No path provided for rendering');
            }

            $templateFile = WEBROOT . '/resources/' . $template . '.php';

            if (!is_file($templateFile)) {
                throw new Exception("Template not found: {$template}");
            }

            extract($data, EXTR_SKIP);

            ob_start();
            include $templateFile;
            echo ob_get_clean();
        }

        private function renderMarkdown(string $markdownFile, array $markdownList)
        {
            $this->loadTemplate('Template', [
                'markdown_file' => $markdownFile,
                'markdown_list' => json_encode($markdownList, JSON_UNESCAPED_SLASHES),
            ]);
        }

        private function buildMarkdownTree(string $dir, string $rootDir): array
        {
            $items = [];
            $seen = [];
            $entries = scandir($dir);

            if ($entries === false) {
                return $items;
            }

            foreach ($entries as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }

                $fullPath = $dir . DIRECTORY_SEPARATOR . $entry;
                $relativeFromRoot = ltrim(str_replace($rootDir, '', $fullPath), DIRECTORY_SEPARATOR);
                $normalizedPath = str_replace(DIRECTORY_SEPARATOR, '/', $relativeFromRoot);
                $dedupeKey = strtolower($normalizedPath);

                if (isset($seen[$dedupeKey])) {
                    continue;
                }
                $seen[$dedupeKey] = true;

                if (is_dir($fullPath)) {
                    $items[] = [
                        'title'    => ucwords(str_replace(['-', '_'], ' ', $entry)),
                        'type'     => 'folder',
                        'children' => $this->buildMarkdownTree($fullPath, $rootDir),
                    ];
                } elseif (is_file($fullPath) && strtolower(pathinfo($entry, PATHINFO_EXTENSION)) === 'md') {
                    $slug = preg_replace('/\.md$/i', '', $normalizedPath);
                    $urlPath = ($slug === 'index') ? '/' : '/' . $slug;

                    $items[] = [
                        'title' => ucwords(str_replace(['-', '_'], ' ', pathinfo($entry, PATHINFO_FILENAME))),
                        'type'  => 'file',
                        'path'  => $normalizedPath,
                        'url'   => $urlPath,
                    ];
                }
            }

            return $items;
        }
    }