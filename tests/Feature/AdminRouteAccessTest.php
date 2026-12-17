<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminRouteAccessTest extends TestCase
{
    public function test_restored_admin_routes_require_authentication_and_feature_permissions(): void
    {
        $routes = [
            'admin.pages.index' => 'can:access_page_index',
            'admin.media.gallery' => 'can:manage_pages',
            'admin.offers.index' => 'can:manage_banners',
            'admin.ppid-documents.index' => 'can:manage_ppid_public_info',
            'admin.ppid.requests.index' => 'can:manage_ppid_requests',
            'admin.ppid.objections.index' => 'can:manage_ppid_objections',
            'admin.diklat.registrations.education.index' => 'can:manage_diklat_education',
            'admin.diklat.registrations.training.index' => 'can:manage_diklat_training',
            'admin.diklat.attendances.index' => 'can:manage_diklat_attendance',
            'admin.siputri.index' => 'can:manage_siputri',
            'admin.zona-integritas.edit' => 'can:manage_settings',
        ];

        foreach ($routes as $name => $permission) {
            $route = Route::getRoutes()->getByName($name);

            $this->assertNotNull($route, "Expected admin route [{$name}] to be registered.");
            $middleware = $route->gatherMiddleware();
            $this->assertContains('auth', $middleware, "Expected [{$name}] to require authentication.");
            $this->assertContains($permission, $middleware, "Expected [{$name}] to require [{$permission}].");
        }
    }
}
