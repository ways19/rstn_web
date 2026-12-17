<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Auth\Notifications\ResetPassword;
use App\Models\Permission;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        ResetPassword::createUrlUsing(static function ($user, string $token): string {
            return route('admin.password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ]);
        });

        Blade::directive('cmsHtml', static function (string $expression): string {
            return "<?php echo app(\\App\\Support\\CmsHtmlSanitizer::class)->sanitize({$expression}); ?>";
        });

        RateLimiter::for('admin-login', function (Request $request) {
            $email = strtolower(trim((string) $request->input('email')));

            return [
                Limit::perMinute(5)->by('admin-login-ip:' . $request->ip()),
                Limit::perMinute(5)->by('admin-login-email:' . hash('sha256', $email)),
            ];
        });

        RateLimiter::for('captcha-refresh', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        RateLimiter::for('admin-mfa', function (Request $request) {
            $userId = (string) $request->session()->get('mfa.pending_user_id');

            return [
                Limit::perMinute(5)->by('admin-mfa-ip:'.$request->ip()),
                Limit::perMinute(5)->by('admin-mfa-user:'.hash('sha256', $userId)),
            ];
        });

        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip().':'.hash('sha256', strtolower(trim((string) $request->input('email')))));
        });

        RateLimiter::for('public-forms', function (Request $request) {
            $route = $request->route()?->uri() ?? $request->path();

            return Limit::perMinute(10)->by($request->ip() . ':' . $route);
        });

        RateLimiter::for('public-uploads', function (Request $request) {
            $route = $request->route()?->uri() ?? $request->path();

            return Limit::perMinute(5)->by($request->ip() . ':' . $route);
        });

        RateLimiter::for('public-lookups', function (Request $request) {
            $route = $request->route()?->uri() ?? $request->path();

            return Limit::perMinute(5)->by($request->ip() . ':' . $route);
        });

        if (app()->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('vendor.pagination.rsud');
        Paginator::defaultSimpleView('vendor.pagination.rsud');
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('superadmin')) {
                return true;
            }
        });
        Gate::define('manage_diklat_programs', function ($user) {
            return $user->can('manage_diklat_education')
                || $user->can('manage_diklat_training');
        });
        Gate::define('access_page_index', function ($user) {
            return $user->can('manage_pages') || $user->can('manage_ppid_public_info');
        });

        if (Schema::hasTable('permissions')) {
            try {
                $permissions = Permission::all();
                foreach ($permissions as $permission) {
                    Gate::define($permission->name, function ($user) use ($permission) {
                        return $user->hasPermission($permission->name);
                    });
                }
            } catch (\Exception $e) {
                // Ignore during early bootstrap
            }
        }

        View::composer('*', function ($view) {
            static $siteContact = null;

            if ($siteContact === null) {
                $raw = [];
                if (Schema::hasTable('settings')) {
                    try {
                        $raw = Setting::whereIn('key', [
                            'site_name',
                            'site_tagline',
                            'address',
                            'phone',
                            'emergency_phone',
                            'whatsapp',
                            'email',
                            'ppid_email',
                            'ppid_phone',
                            'igd_whatsapp',
                            'humas_whatsapp',
                            'visiting_whatsapp',
                            'diklat_whatsapp',
                            'siputri_whatsapp',
                            'siputri_whatsapp_message',
                            'extra_contacts',
                        ])->pluck('value', 'key')->toArray();
                    } catch (\Exception $e) {
                        $raw = [];
                    }
                }

                $phone = !empty($raw['phone']) ? $raw['phone'] : '(0275) 2973040';
                $emergencyPhone = !empty($raw['emergency_phone']) ? $raw['emergency_phone'] : $phone;
                $whatsapp = !empty($raw['whatsapp']) ? $raw['whatsapp'] : '08112521118';
                $waClean = preg_replace('/[^0-9]/', '', $whatsapp);
                $waHref = str_starts_with($waClean, '0') ? ('62' . substr($waClean, 1)) : $waClean;

                $extraContacts = [];
                $contactsByPlacement = [
                    'footer_contact' => [],
                    'igd' => [],
                    'pendaftaran' => [],
                    'aduan' => [],
                    'ppid' => [],
                    'diklat' => [],
                    'siputri' => [],
                ];
                $decodedExtras = json_decode((string) ($raw['extra_contacts'] ?? '[]'), true);
                if (is_array($decodedExtras)) {
                    foreach ($decodedExtras as $item) {
                        if (!is_array($item)) {
                            continue;
                        }
                        $label = trim((string) ($item['label'] ?? ''));
                        $type = trim((string) ($item['type'] ?? 'whatsapp'));
                        $value = trim((string) ($item['value'] ?? ''));
                        $placement = trim((string) ($item['placement'] ?? 'footer_contact'));
                        if (!array_key_exists($placement, $contactsByPlacement)) {
                            $placement = 'footer_contact';
                        }
                        if ($label === '' || $value === '') {
                            continue;
                        }

                        if ($type === 'whatsapp') {
                            $digits = preg_replace('/[^0-9]/', '', $value);
                            $waTarget = str_starts_with($digits, '0') ? ('62' . substr($digits, 1)) : $digits;
                            $href = 'https://wa.me/' . $waTarget;
                            $isExternal = true;
                        } elseif ($type === 'phone') {
                            $href = 'tel:' . preg_replace('/[^0-9+]/', '', $value);
                            $isExternal = false;
                        } elseif ($type === 'email') {
                            $href = 'mailto:' . $value;
                            $isExternal = false;
                        } else {
                            $href = preg_match('#^https?://#i', $value) ? $value : ('https://' . $value);
                            $isExternal = true;
                        }

                        $contactItem = [
                            'label' => $label,
                            'type' => $type,
                            'value' => $value,
                            'placement' => $placement,
                            'href' => $href,
                            'is_external' => $isExternal,
                        ];

                        $contactsByPlacement[$placement][] = $contactItem;
                        if ($placement === 'footer_contact') {
                            $extraContacts[] = $contactItem;
                        }
                    }
                }

                $email = !empty($raw['email']) ? $raw['email'] : 'rsud.tjokronegoro@purworejokab.go.id';
                $ppidEmail = !empty($raw['ppid_email']) ? $raw['ppid_email'] : $email;
                $ppidPhone = !empty($raw['ppid_phone']) ? $raw['ppid_phone'] : $phone;

                $igdWa = trim((string) ($raw['igd_whatsapp'] ?? ''));
                $igdWaDigits = $igdWa !== '' ? preg_replace('/[^0-9]/', '', $igdWa) : '';
                $igdWaHref = $igdWaDigits !== '' ? (str_starts_with($igdWaDigits, '0') ? ('62' . substr($igdWaDigits, 1)) : $igdWaDigits) : '';

                $humasWa = !empty($raw['humas_whatsapp']) ? trim((string) $raw['humas_whatsapp']) : '0853-2937-8495';
                $humasWaDigits = preg_replace('/[^0-9]/', '', $humasWa);
                $humasWaHref = str_starts_with($humasWaDigits, '0') ? ('62' . substr($humasWaDigits, 1)) : $humasWaDigits;

                $visitingWa = trim((string) ($raw['visiting_whatsapp'] ?? ''));
                $visitingWaDigits = $visitingWa !== '' ? preg_replace('/[^0-9]/', '', $visitingWa) : '';
                $visitingWaHref = $visitingWaDigits !== '' ? (str_starts_with($visitingWaDigits, '0') ? ('62' . substr($visitingWaDigits, 1)) : $visitingWaDigits) : '';

                $diklatWa = !empty($raw['diklat_whatsapp']) ? $raw['diklat_whatsapp'] : $whatsapp;
                $diklatWaDigits = preg_replace('/[^0-9]/', '', $diklatWa);
                $diklatWaHref = str_starts_with($diklatWaDigits, '0') ? ('62' . substr($diklatWaDigits, 1)) : $diklatWaDigits;

                $siputriWa = !empty($raw['siputri_whatsapp']) ? $raw['siputri_whatsapp'] : $whatsapp;
                $siputriWaDigits = preg_replace('/[^0-9]/', '', $siputriWa);
                $siputriWaHref = str_starts_with($siputriWaDigits, '0') ? ('62' . substr($siputriWaDigits, 1)) : $siputriWaDigits;
                $siputriWaMsg = !empty($raw['siputri_whatsapp_message'])
                    ? $raw['siputri_whatsapp_message']
                    : 'Halo Arsiparis RSUD R.A.A. Tjokronegoro, saya ingin berkonsultasi terkait dokumen arsip di SI PUTRI.';

                $siteContact = [
                    'site_name' => !empty($raw['site_name']) ? $raw['site_name'] : 'RSUD R.A.A. Tjokronegoro',
                    'site_tagline' => $raw['site_tagline'] ?? '',
                    'address' => !empty($raw['address']) ? $raw['address'] : 'Jl. Soekarno Hatta No. 12, Borokulon, Banyuurip, Kabupaten Purworejo, Jawa Tengah 54171',
                    'phone' => $phone,
                    'phone_href' => preg_replace('/[^0-9+]/', '', $phone),
                    'emergency_phone' => $emergencyPhone,
                    'emergency_href' => preg_replace('/[^0-9+]/', '', $emergencyPhone),
                    'whatsapp' => $whatsapp,
                    'whatsapp_href' => $waHref,
                    'email' => $email,
                    'ppid_email' => $ppidEmail,
                    'ppid_phone' => $ppidPhone,
                    'ppid_phone_href' => preg_replace('/[^0-9+]/', '', $ppidPhone),
                    'igd_whatsapp' => $igdWa,
                    'igd_whatsapp_href' => $igdWaHref,
                    'humas_whatsapp' => $humasWa,
                    'humas_whatsapp_href' => $humasWaHref,
                    'visiting_whatsapp' => $visitingWa,
                    'visiting_whatsapp_href' => $visitingWaHref,
                    'diklat_whatsapp' => $diklatWa,
                    'diklat_whatsapp_href' => $diklatWaHref,
                    'siputri_whatsapp' => $siputriWa,
                    'siputri_whatsapp_href' => $siputriWaHref,
                    'siputri_whatsapp_url' => 'https://wa.me/' . $siputriWaHref . '?text=' . rawurlencode($siputriWaMsg),
                    'extra_contacts' => $extraContacts,
                    'contacts_by_placement' => $contactsByPlacement,
                ];
            }

            $view->with('siteContact', $siteContact);
        });
    }
}