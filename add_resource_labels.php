<?php
$directory = __DIR__ . '/app/Filament';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php' && str_ends_with($file->getFilename(), 'Resource.php')) {
        $content = file_get_contents($file->getPathname());
        
        $classNameMatch = [];
        preg_match('/class\s+([A-Za-z0-9_]+)\s+extends\s+Resource/', $content, $classNameMatch);
        if (!$classNameMatch) continue;
        
        $className = $classNameMatch[1];
        
        // Derive human readable label from class name: e.g. "SellerProfileResource" -> "Seller Profile"
        $baseName = str_replace('Resource', '', $className);
        $humanReadable = preg_replace('/(?<!^)([A-Z])/', ' $1', $baseName);
        $pluralHumanReadable = $humanReadable . 's'; // simplistic
        if (substr($humanReadable, -1) === 'y') {
            $pluralHumanReadable = substr($humanReadable, 0, -1) . 'ies';
        }
        
        if (strpos($content, 'getModelLabel()') === false) {
            $methods = <<<PHP

    public static function getModelLabel(): string
    {
        return __('{$humanReadable}');
    }

    public static function getPluralModelLabel(): string
    {
        return __('{$pluralHumanReadable}');
    }

    public static function getNavigationLabel(): string
    {
        return __('{$pluralHumanReadable}');
    }
PHP;
            
            $newContent = preg_replace('/(protected static \?string \$model = [^;]+;)/', "$1\n$methods", $content);
            
            if ($newContent !== $content) {
                file_put_contents($file->getPathname(), $newContent);
                echo "Added labels to: " . $file->getPathname() . "\n";
            }
        }
    }
}
echo "Done.\n";
