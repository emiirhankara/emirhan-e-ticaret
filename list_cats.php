<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cats = App\Models\Category::where('type','about')->with('children','pages')->get();
foreach($cats as $c) {
    echo $c->id.' | '.$c->name.' | parent:'.($c->parent_id ?? 'null').' | slug:'.$c->slug.' | pages:'.$c->pages->count()."\n";
}
