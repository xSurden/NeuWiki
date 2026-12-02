<?php

    namespace App\Web;

    class Server {
        public function maintenance_on(): string {
            $dir = WEBROOT . '/../server';
            $file = $dir . '/maintenance.php';

            if (file_exists($file)) {
                return 'Maintenance mode is already enabled.';
            }

            if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
                return 'Failed to create server directory.';
            }

            if (file_put_contents($file, '<?php exit; ?>') === false) {
                return 'Failed to enable maintenance mode.';
            }

            return 'Maintenance mode enabled.';
        }

        public function maintenance_off(): string {
            $file = WEBROOT . '/../server/maintenance.php';

            if (!file_exists($file)) {
                return 'Maintenance mode is already disabled.';
            }

            if (!unlink($file)) {
                return 'Failed to disable maintenance mode.';
            }

            return 'Maintenance mode disabled.';
        }
    }