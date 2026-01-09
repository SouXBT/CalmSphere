<?php

$dirs = [
    'app',
    'config',
    'database',
    'resources',
    'routes',
    'public',
];

$rootFiles = [
    'vite.config.js',
    'tailwind.config.js',
    'postcss.config.js',
];

function stripPhp($source) {
    if (empty($source)) return $source;
    $tokens = token_get_all($source);
    $output = '';
    foreach ($tokens as $token) {
        if (is_string($token)) {
            $output .= $token;
        } else {
            list($id, $text) = $token;
            if ($id !== T_COMMENT && $id !== T_DOC_COMMENT) {
                $output .= $text;
            }
        }
    }
    return $output;
}

function stripSlashComments($content) {
    // Remove /* ... */
    $content = preg_replace('!/\*.*?\*/!s', '', $content);
    // Remove // ... (handle protocol https:// correctly)
    // Negative lookbehind for : to avoid matching https://
    $content = preg_replace('#(?<!:)\/\/.*#', '', $content);
    return $content;
}

function stripBlade($content) {
    // Blade comments
    $content = preg_replace('/\{\{--.*?--\}\}/s', '', $content);
    // HTML comments
    $content = preg_replace('/<!--.*?-->/s', '', $content);
    return $content;
}

function cleanWhitespace($content) {
    // Remove multiple empty lines
    return preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $content);
}

function processFile($filePath) {
    if (!file_exists($filePath)) return;
    
    $ext = pathinfo($filePath, PATHINFO_EXTENSION);
    $content = file_get_contents($filePath);
    $original = $content;
    
    if ($ext === 'php') {
        // Check if it's blade
        if (str_ends_with($filePath, '.blade.php')) {
            $content = stripBlade($content);
        } else {
            $content = stripPhp($content);
        }
    } elseif ($ext === 'js' || $ext === 'css' || $ext === 'vue') {
        $content = stripSlashComments($content);
    }
    
    $content = cleanWhitespace($content);
    
    if ($content !== $original) {
        file_put_contents($filePath, $content);
        echo "Cleaned: $filePath\n";
    }
}

// Process Directories
foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $ext = $file->getExtension();
            if (in_array($ext, ['php', 'js', 'css', 'vue'])) {
                processFile($file->getPathname());
            }
        }
    }
}

// Process Root Files
foreach ($rootFiles as $file) {
    processFile($file);
}
