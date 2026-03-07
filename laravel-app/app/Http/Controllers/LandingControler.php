<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingControler extends Controller
{
    public function index()
    {
        return view('search');
    }

    public function search(Request $request)
    {
        $query   = $request->get('q');
        $n       = $request->get('rank', 10);
        $results = [];

        if ($query) {
            $indexPath  = public_path('book.index');
            $scriptPath = base_path('query.py');

            $command = "python \"$scriptPath\" \"$indexPath\" $n " . escapeshellarg($query);
            $output  = shell_exec($command);
            

            foreach (explode("\n", trim($output)) as $line) {
                if (!empty($line)) {
                    $data = json_decode($line, true);
                    if ($data) {
                        $results[] = [
                            'url'   => $data['url']   ?? '#',
                            'title' => $data['title'] ?? $data['url'] ?? 'Tanpa Judul',
                            'image' => $data['image'] ?? null,
                            'price' => is_numeric($data['price']) ? (float)$data['price'] : (float)preg_replace('/[^0-9]/', '', $data['price'] ?? '0'),
                            'score' => round($data['score'] ?? 0, 4),
                        ];
                    }
                }
            }
        }

        return view('search', compact('query', 'results'));
    }
}