<?php

$directories = [
    'app/Http/Controllers',
    'app/Models',
    'database/migrations',
    'database/seeders',
    'routes',
    'resources/views',
];
$configFiles = ['tailwind.config.js', 'vite.config.js'];

$outputFile = __DIR__ . '/project_code_no_comments.md';
file_put_contents($outputFile, "# Project Code (No Comments)\n\n");

function appendFile($filePath, $outputFile) {
    // Relative path for display
    $relativePath = str_replace(getcwd() . DIRECTORY_SEPARATOR, '', $filePath);
    $relativePath = str_replace('\\', '/', $relativePath);
    
    $content = file_get_contents($filePath);
    $header = "File: " . $relativePath . "\n";
    $ext = pathinfo($filePath, PATHINFO_EXTENSION);
    // Handle blade.php double extension
    if (str_ends_with($filePath, '.blade.php')) {
        $lang = 'blade';
    } else {
        $lang = match($ext) {
            'php' => 'php',
            'js' => 'javascript',
            default => ''
        };
    }
    
    $codeBlock = "```$lang\n$content\n```\n\n";
    file_put_contents($outputFile, $header . $codeBlock, FILE_APPEND);
}

foreach ($directories as $dir) {
    if (!is_dir($dir)) continue;
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $ext = $file->getExtension();
            $name = $file->getFilename();
            // Include PHP files (including blade) and specific config files
            if ($ext === 'php' || $name === 'tailwind.config.js' || $name === 'vite.config.js') {
                 appendFile($file->getPathname(), $outputFile);
            }
        }
    }
}

foreach ($configFiles as $file) {
    if (file_exists($file)) {
        appendFile(realpath($file), $outputFile);
    }
}
