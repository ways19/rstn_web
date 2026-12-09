<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RbacPermissionsTest extends TestCase
{
    use RefreshDatabase;

    private function userWithPermissions(array $permissions): User
    {
        $user = User::factory()->create();

        foreach ($permissions as $permission) {
            Gate::define($permission, fn (User $authUser): bool => $authUser->id === $user->id);
        }

        return $user;
    }

    public function test_spi_permission_accesses_spi_reports_without_general_complaints(): void
    {
        $user = $this->userWithPermissions(['manage_conflict_of_interest']);

        $this->actingAs($user)->get(route('admin.conflict-reports.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.wbs-reports.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.gratification-reports.index'))->assertOk();

        $this->actingAs($user)->get(route('admin.complaints.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.inquiries.index'))->assertForbidden();
    }

    public function test_complaints_permission_is_isolated_from_spi_reports(): void
    {
        $user = $this->userWithPermissions(['manage_complaints']);

        $this->actingAs($user)->get(route('admin.complaints.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.inquiries.index'))->assertOk();

        $this->actingAs($user)->get(route('admin.conflict-reports.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.wbs-reports.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.gratification-reports.index'))->assertForbidden();
    }

    public function test_banners_permission_can_access_home_content(): void
    {
        $user = $this->userWithPermissions(['manage_banners']);

        $this->actingAs($user)->get(route('admin.home-content.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.settings.index'))->assertForbidden();
    }

    public function test_menus_permission_can_access_modules_and_menus_only(): void
    {
        $user = $this->userWithPermissions(['manage_menus']);

        $this->actingAs($user)->get(route('admin.modules.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.menus.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.settings.index'))->assertForbidden();
    }

    public function test_ppid_permission_is_isolated_from_pages_diklat_and_siputri(): void
    {
        $user = $this->userWithPermissions(['manage_ppid']);

        $this->actingAs($user)->get(route('admin.pages.index', ['tab' => 'sections']))->assertOk();
        $this->actingAs($user)->get(route('admin.ppid.information.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.ppid.objections.index'))->assertOk();

        $this->actingAs($user)->get(route('admin.pages.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.diklat.attendances.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.siputri.index'))->assertForbidden();
    }

    public function test_diklat_permission_is_isolated_from_ppid_and_siputri(): void
    {
        $user = $this->userWithPermissions(['manage_diklat']);

        $this->actingAs($user)->get(route('admin.diklat.registrations.education.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.diklat.registrations.training.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.diklat.attendances.index'))->assertOk();

        $this->actingAs($user)->get(route('admin.ppid.information.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.ppid.objections.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.siputri.index'))->assertForbidden();
    }

    public function test_siputri_permission_is_isolated_from_pages_ppid_and_diklat(): void
    {
        $user = $this->userWithPermissions(['manage_siputri']);

        $this->actingAs($user)->get(route('admin.siputri.index'))->assertOk();

        $this->actingAs($user)->get(route('admin.pages.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.ppid.information.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.diklat.attendances.index'))->assertForbidden();
    }
}
