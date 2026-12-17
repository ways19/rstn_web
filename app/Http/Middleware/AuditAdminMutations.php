<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AuditAdminMutations
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            !$request->is('admin/*') ||
            !in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
        ) {
            return $next($request);
        }

        $actorId = $request->user()?->getAuthIdentifier();
        $routeName = $request->route()?->getName();
        $action = match ($routeName) {
            'admin.login.submit' => 'login',
            'admin.logout' => 'logout',
            default => 'mutation',
        };
        $auditId = DB::table('admin_audit_logs')->insertGetId([
            'actor_id' => $actorId,
            'action' => $action,
            'route_name' => $routeName,
            'ip_address' => $request->ip(),
            'outcome' => 'attempted',
            'status_code' => null,
            'subject_type' => null,
            'subject_id' => null,
            'created_at' => now(),
        ]);

        $response = $next($request);

        $subject = collect($request->route()?->parameters() ?? [])
            ->first(fn ($parameter) => $parameter instanceof Model);
        $subjectId = $subject?->getKey();
        $subjectType = $subject ? $subject::class : null;

        if (!$subject) {
            $subjectId = collect($request->route()?->parameters() ?? [])
                ->first(fn ($parameter) => is_scalar($parameter) && ctype_digit((string) $parameter));
        }

        $mfaPending = $action === 'login' && $request->session()->has('mfa.pending_user_id');
        $loginSucceeded = $action !== 'login' || Auth::check() || $mfaPending;
        $outcome = ! $loginSucceeded || $response->getStatusCode() >= 400
            ? 'failed'
            : ($mfaPending ? 'pending_mfa' : 'succeeded');

        DB::table('admin_audit_logs')
            ->where('id', $auditId)
            ->update([
                'outcome' => $outcome,
                'status_code' => $response->getStatusCode(),
                'subject_type' => $subjectType,
                'subject_id' => $subjectId === null ? null : (string) $subjectId,
            ]);

        return $response;
    }
}
