<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('tests/'));
$count = 0;
foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $c = file_get_contents($file->getPathname());
        $c2 = str_replace('Role::create', 'Role::firstOrCreate', $c);
        if ($c !== $c2) {
            file_put_contents($file->getPathname(), $c2);
            $count++;
        }
    }
}
echo "Fixed $count files.\n";
