<?php

declare(strict_types=1);

// Ensure writable view compilation directory exists on Vercel's read-only filesystem.
$compiledViewsPath = getenv('VIEW_COMPILED_PATH') ?: '/tmp/views';

if (! is_dir($compiledViewsPath)) {
    @mkdir($compiledViewsPath, 0755, true);
}

require __DIR__.'/../public/index.php';
