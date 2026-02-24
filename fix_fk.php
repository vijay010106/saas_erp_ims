<?php

$dir = __DIR__ . '/database/migrations/tenant';
$files = glob($dir . '/*.php');

foreach ($files as $file) {
    $content = file_get_contents($file);
    
    // Replace constrained('schools')->onDelete('cascade')
    // We still want the column to exist, just not the strict DB-level constraint.
    // e.g. $table->foreignUuid('school_id')->constrained('schools')->onDelete('cascade');
    // will become $table->uuid('school_id')->index(); // or something similar if it's already foreignUuid
    
    // Specifically, if it's foreignUuid('school_id') we can keep it, but Laravel's foreignUuid() 
    // without constrained() creates a standard UUID column. However, it's safer to just replace 
    // ->foreignUuid('school_id')->constrained('schools')->onDelete('cascade') 
    // with ->uuid('school_id')->index()
    $content = str_replace(
        "->foreignUuid('school_id')->constrained('schools')->onDelete('cascade')",
        "->uuid('school_id')->index()",
        $content
    );

    $content = str_replace(
        "->foreignUuid('school_id')->nullable()->constrained('schools')->onDelete('cascade')",
        "->uuid('school_id')->nullable()->index()",
        $content
    );

    file_put_contents($file, $content);
}

echo "Fixed cross-DB foreign keys in tenant migrations.\n";
