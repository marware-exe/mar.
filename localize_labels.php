<?php
$directory = __DIR__ . '/app/Filament';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        
        // Match ->label('Some String') and replace with ->label(__('Some String'))
        $newContent = preg_replace_callback('/->label\(\'([^\']+)\'\)/', function($matches) {
            return "->label(__('" . $matches[1] . "'))";
        }, $content);
        
        // Also match navigationGroup and pluralModelLabel etc
        $newContent = preg_replace_callback('/->navigationGroup\(\'([^\']+)\'\)/', function($matches) {
            return "->navigationGroup(__('" . $matches[1] . "'))";
        }, $newContent);

        $newContent = preg_replace_callback('/->navigationLabel\(\'([^\']+)\'\)/', function($matches) {
            return "->navigationLabel(__('" . $matches[1] . "'))";
        }, $newContent);

        $newContent = preg_replace_callback('/->pluralModelLabel\(\'([^\']+)\'\)/', function($matches) {
            return "->pluralModelLabel(__('" . $matches[1] . "'))";
        }, $newContent);

        if ($newContent !== $content) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Updated: " . $file->getPathname() . "\n";
        }
    }
}
echo "Done.\n";
