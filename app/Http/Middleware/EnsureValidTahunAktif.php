<?php

namespace App\Http\Middleware;

use App\Services\TahunAktifService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidTahunAktif
{
    public function __construct(
        protected TahunAktifService $tahunAktifService
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tahun = $this->tahunAktifService->getTahunAktif();
        view()->share('tahunAktif', $tahun);

        return $next($request);
    }
}
