<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class PreventDuplicateSubmission
{
    /**
     * Cegah pengiriman form/request ganda (double-submit & race condition) pada request mutasi data.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $next($request);
        }

        // Abaikan route logout agar selalu bisa keluar kapan saja
        if ($request->is('logout')) {
            return $next($request);
        }

        $store = $this->resolveCacheStore();

        $actor = $request->user()?->id
            ? 'u:' . $request->user()->id
            : ($request->hasSession() ? 's:' . $request->session()->getId() : 'ip:' . $request->ip());

        $payload = $request->except(['_token']);
        ksort($payload);
        $payloadHash = hash('sha256', json_encode($payload) ?: '');

        $actionScope = $actor . '|' . $request->method() . '|' . $request->path();
        $lockKey = 'dup_lock:' . sha1($actionScope);
        $doneKey = 'dup_done:' . sha1($actionScope . '|' . $payloadHash);

        // 1. Tolak jika payload identik baru saja berhasil diproses dalam 3 detik terakhir
        if ($request->isMethod('POST') && $store->has($doneKey)) {
            return $this->duplicateResponse($request, 'Permintaan yang sama baru saja diproses. Mohon tidak menekan tombol berulang kali.');
        }

        // 2. Kunci eksekusi paralel pada endpoint yang sama untuk user/sesi ini (maks 10 detik)
        $lock = method_exists($store, 'lock')
            ? $store->lock($lockKey, 10)
            : Cache::store('file')->lock($lockKey, 10);

        if (! $lock->get()) {
            return $this->duplicateResponse($request, 'Permintaan sebelumnya masih sedang diproses. Mohon tunggu sebentar.');
        }

        try {
            $response = $next($request);

            // Tandai selesai selama 3 detik hanya jika request POST berhasil (tanpa error validasi/flash error)
            $hasErrors = $request->hasSession() && (
                $request->session()->has('errors') || $request->session()->has('error')
            );

            if ($request->isMethod('POST') && ! $hasErrors && $response->getStatusCode() < 400) {
                $store->put($doneKey, true, 3);
            }

            return $response;
        } finally {
            optional($lock)->release();
        }
    }

    protected function resolveCacheStore(): CacheRepository
    {
        // Gunakan file cache lokal (<1ms) agar penguncian double-click instan tanpa menambah beban query ke remote DB
        return Cache::store('file');
    }

    protected function duplicateResponse(Request $request, string $message): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 429);
        }

        return back()
            ->with('error', $message)
            ->withInput($request->except(['password', 'password_confirmation']));
    }
}
