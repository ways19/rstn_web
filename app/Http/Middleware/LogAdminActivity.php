<?php

namespace App\Http\Middleware;

use App\Models\AdminActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class LogAdminActivity
{
    /** @var array<int, string> */
    private const MUTATING_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    /** @var array<int, string> */
    private const REDACTED_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        '_token',
        '_method',
        'captcha',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldLog($request)) {
            return $response;
        }

        try {
            if (! Schema::hasTable('admin_activity_logs')) {
                return $response;
            }

            $user = $request->user();

            AdminActivityLog::create([
                'user_id' => $user?->id,
                'user_name' => $user?->name,
                'method' => $request->method(),
                'route_name' => $request->route()?->getName(),
                'path' => '/'.ltrim($request->path(), '/'),
                'status_code' => $response->getStatusCode(),
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
                'payload' => $this->sanitizedPayload($request),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Jangan gagalkan aksi admin jika pencatatan log terkendala.
        }

        return $response;
    }

    private function shouldLog(Request $request): bool
    {
        if (! $request->is('admin') && ! $request->is('admin/*')) {
            return false;
        }

        if (! in_array($request->method(), self::MUTATING_METHODS, true)) {
            return false;
        }

        return $request->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    private function sanitizedPayload(Request $request): array
    {
        $data = $request->except(self::REDACTED_KEYS);
        $clean = [];

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $clean[$key] = Str::limit($value, 250);
            } elseif (is_scalar($value) || $value === null) {
                $clean[$key] = $value;
            } elseif (is_array($value)) {
                $clean[$key] = '[array:'.count($value).']';
            }
        }

        return $clean;
    }
}
