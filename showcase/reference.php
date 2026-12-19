<?php

// Reads each component's @props block so the showcase's API reference is generated from the source and can't drift.

use Lifnaio\LifnaUi\LifnaUiServiceProvider;

return function (): array {
    $root = dirname(__DIR__) . '/resources/views';
    $sets = [];
    foreach (LifnaUiServiceProvider::LAYERS as $layer) {
        $sets[$layer] = ['prefix' => 'lifna', 'dir' => "$root/components/$layer"];
    }
    $sets['brand'] = ['prefix' => 'lifna-brand', 'dir' => "$root/brand"];

    $out = [];
    foreach ($sets as $layer => $set) {
        foreach (glob($set['dir'] . '/*.blade.php') as $file) {
            $src = file_get_contents($file);
            $name = basename($file, '.blade.php');
            $props = [];
            if (preg_match('/@props\(\[(.*?)\n\]\)/s', $src, $m) || preg_match('/@props\(\[(.*?)\]\)/s', $src, $m)) {
                $pending = '';
                $shape = null;
                foreach (preg_split('/\n/', $m[1]) as $line) {
                    $line = trim($line);
                    if ($line === '') {
                        continue;
                    }
                    // A comment on its own line (or a /* */ block) describes the prop that follows it.
                    if (preg_match('#^(//|/\*|\*)\s?(.*?)(\*/)?$#', $line, $c)) {
                        $text = trim($c[2], ' */');
                        if (str_starts_with($text, '[[') && $c[1] === '//') {
                            $shape = $text;
                        } elseif ($text !== '' && ! preg_match('/^[\[\]\'\)]/', $text)) {
                            $pending = trim($pending . ' ' . $text);
                        }

                        continue;
                    }
                    if (preg_match("#^'([\w-]+)'(?:\s*=>\s*(.*?))?,?\s*(?://\s*(.*))?$#", $line, $p)) {
                        $default = isset($p[2]) && $p[2] !== '' ? rtrim(trim($p[2]), ',') : null;
                        $props[] = [
                            'name' => $p[1],
                            'default' => $default,
                            'required' => $default === null,
                            'note' => trim(($p[3] ?? '') . ($pending ? ' ' . $pending : '')),
                            'shape' => $shape,
                        ];
                        $pending = '';
                        $shape = null;
                    } elseif (preg_match("#^\['([\w-]+)'(\s*=>\s*(.*?))?\]\)?$#", $line, $p)) {
                        $props[] = ['name' => $p[1], 'default' => $p[3] ?? null, 'required' => empty($p[2]), 'note' => '', 'shape' => null];
                    }
                }
            }
            preg_match_all('/@isset\(\$(\w+)\)|\$slot\b/', $src, $s);
            $slots = array_values(array_unique(array_filter($s[1])));
            preg_match('/\{\{--\s*(.*?)\s*--\}\}/s', $src, $d);
            $out[$layer][] = [
                'tag' => "<x-{$set['prefix']}::$name>",
                'name' => $name,
                'summary' => isset($d[1]) ? preg_replace('/\s+/', ' ', $d[1]) : null,
                'props' => $props,
                'slots' => $slots,
                'body' => str_contains($src, '$slot'),
            ];
        }
    }

    return $out;
};
