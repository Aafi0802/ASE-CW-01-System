<?php
// update_models.php
$modelsPath = __DIR__ . '/app/Models';
$models = scandir($modelsPath);

foreach ($models as $modelFile) {
    if ($modelFile === '.' || $modelFile === '..') continue;
    $filePath = "$modelsPath/$modelFile";
    $content = file_get_contents($filePath);

    $changed = false;

    // Add HasFactory import if missing
    if (!str_contains($content, 'Illuminate\Database\Eloquent\Factories\HasFactory')) {
        $content = str_replace(
            'use Illuminate\Database\Eloquent\Model;',
            "use Illuminate\Database\Eloquent\Model;\nuse Illuminate\Database\Eloquent\Factories\HasFactory;",
            $content
        );
        $changed = true;
    }

    // Add use HasFactory inside class if missing
    $className = str_replace('.php', '', $modelFile);
    if (preg_match("/class\s+$className\s+extends\s+Model/", $content) && !str_contains($content, 'use HasFactory;')) {
        // Find the opening brace of the class
        $content = preg_replace(
            "/(class\s+$className\s+extends\s+Model\s*\{)/",
            "$1\n    use HasFactory;",
            $content
        );
        $changed = true;
    } elseif (preg_match("/class\s+$className\s+extends\s+Authenticatable/", $content) && !str_contains($content, 'use HasFactory;')) {
        // User model check
        $content = preg_replace(
            "/(class\s+$className\s+extends\s+Authenticatable\s*([^{]*)\{)/",
            "$1\n    use HasFactory;",
            $content
        );
        $changed = true;
    }

    if ($changed) {
        file_get_contents($filePath, false, null, 0, 0); // Clear any odd state (not really needed in PHP)
        file_put_contents($filePath, $content);
        echo "Updated $modelFile\n";
    }
}
?>
