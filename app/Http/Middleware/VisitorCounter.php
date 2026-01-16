<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VisitorCounter
{
    public function handle(Request $request, Closure $next)
    {
        // Hitung hanya jika pengunjung belum dihitung
        if (!session()->has('visitor_counted')) {

            $file = 'visitor_counter.txt';

            // Jika file belum ada, buat dan isi 0
            if (!Storage::exists($file)) {
                Storage::put($file, 0);
            }

            // Ambil jumlah visitor sekarang
            $count = (int) Storage::get($file);

            // Tambah 1
            Storage::put($file, $count + 1);

            // Tandai session agar tidak double count
            session(['visitor_counted' => true]);
        }

        return $next($request);
    }
}
