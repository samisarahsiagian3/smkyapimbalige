<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Schema;

/** Menyusun diagram Mermaid langsung dari skema database yang aktif. */
class ErdController extends Controller
{
    public function __invoke()
    {
        $erd = ['erDiagram'];
        $relasi = [];
        $tables = collect(Schema::getTables(schema: Schema::getCurrentSchemaName()))
            ->pluck('name')
            ->reject(fn ($t) => $t === 'migrations' || str_starts_with($t, 'sqlite_'))
            ->sort();

        foreach ($tables as $table) {
            $columns = collect(Schema::getColumns($table));
            $foreign = Schema::getForeignKeys($table);
            $primary = collect(Schema::getIndexes($table))->firstWhere('primary', true)['columns'] ?? [];
            $fkColumns = collect($foreign)->flatMap(fn ($f) => $f['columns'])->all();

            $erd[] = "    $table {";
            foreach ($columns as $c) {
                $type = preg_replace('/\W+/', '_', $c['type_name']);
                $key = in_array($c['name'], $primary) ? ' PK' : (in_array($c['name'], $fkColumns) ? ' FK' : '');
                $note = $table === 'users' && $c['name'] === 'role' ? ' "admin atau guest"' : '';
                $erd[] = "        $type {$c['name']}$key$note";
            }
            $erd[] = '    }';

            foreach ($foreign as $f) {
                $nullable = $columns->firstWhere('name', $f['columns'][0])['nullable'];
                $parent = $nullable ? '|o' : '||';
                $relasi[] = "    {$f['foreign_table']} $parent--o{ $table : \"{$f['columns'][0]}\"";
            }
        }

        // sessions.user_id hanya relasi logis (tanpa constraint di database).
        if ($tables->contains('sessions')) {
            $relasi[] = '    users |o..o{ sessions : "user_id"';
        }

        return view('admin.erd', ['erd' => implode("\n", [...$erd, ...$relasi])]);
    }
}
