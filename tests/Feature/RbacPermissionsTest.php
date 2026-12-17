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

    public function test_aduan_permissions_are_each_individually_isolated(): void
    {
        $complaintsUser = $this->userWithPermissions(['manage_complaints']);
        $this->actingAs($complaintsUser)->get(route('admin.complaints.index'))->assertOk();
        $this->actingAs($complaintsUser)->get(route('admin.inquiries.index'))->assertForbidden();
        $this->actingAs($complaintsUser)->get(route('admin.conflict-reports.index'))->assertForbidden();

        $inquiriesUser = $this->userWithPermissions(['manage_inquiries']);
        $this->actingAs($inquiriesUser)->get(route('admin.inquiries.index'))->assertOk();
        $this->actingAs($inquiriesUser)->get(route('admin.complaints.index'))->assertForbidden();

        $coiUser = $this->userWithPermissions(['manage_conflict_of_interest']);
        $this->actingAs($coiUser)->get(route('admin.conflict-reports.index'))->assertOk();
        $this->actingAs($coiUser)->get(route('admin.wbs-reports.index'))->assertForbidden();
        $this->actingAs($coiUser)->get(route('admin.gratification-reports.index'))->assertForbidden();

        $wbsUser = $this->userWithPermissions(['manage_wbs']);
        $this->actingAs($wbsUser)->get(route('admin.wbs-reports.index'))->assertOk();
        $this->actingAs($wbsUser)->get(route('admin.conflict-reports.index'))->assertForbidden();
        $this->actingAs($wbsUser)->get(route('admin.gratification-reports.index'))->assertForbidden();

        $upgUser = $this->userWithPermissions(['manage_gratification']);
        $this->actingAs($upgUser)->get(route('admin.gratification-reports.index'))->assertOk();
        $this->actingAs($upgUser)->get(route('admin.wbs-reports.index'))->assertForbidden();
    }

    public function test_ppid_permissions_are_each_individually_isolated(): void
    {
        $publicInfoUser = $this->userWithPermissions(['manage_ppid_public_info']);
        $this->actingAs($publicInfoUser)->get(route('admin.pages.index', ['tab' => 'sections']))->assertOk();
        $this->actingAs($publicInfoUser)->get(route('admin.pages.index'))->assertForbidden();
        $this->actingAs($publicInfoUser)->get(route('admin.ppid.information.index'))->assertForbidden();
        $this->actingAs($publicInfoUser)->get(route('admin.ppid.objections.index'))->assertForbidden();

        $requestsUser = $this->userWithPermissions(['manage_ppid_requests']);
        $this->actingAs($requestsUser)->get(route('admin.ppid.information.index'))->assertOk();
        $this->actingAs($requestsUser)->get(route('admin.ppid.objections.index'))->assertForbidden();

        $objectionsUser = $this->userWithPermissions(['manage_ppid_objections']);
        $this->actingAs($objectionsUser)->get(route('admin.ppid.objections.index'))->assertOk();
        $this->actingAs($objectionsUser)->get(route('admin.ppid.information.index'))->assertForbidden();
    }

    public function test_diklat_permissions_are_each_individually_isolated(): void
    {
        $eduUser = $this->userWithPermissions(['manage_diklat_education']);
        $this->actingAs($eduUser)->get(route('admin.diklat.registrations.education.index'))->assertOk();
        $this->actingAs($eduUser)->get(route('admin.diklat.registrations.training.index'))->assertForbidden();
        $this->actingAs($eduUser)->get(route('admin.diklat.attendances.index'))->assertForbidden();

        $trainingUser = $this->userWithPermissions(['manage_diklat_training']);
        $this->actingAs($trainingUser)->get(route('admin.diklat.registrations.training.index'))->assertOk();
        $this->actingAs($trainingUser)->get(route('admin.diklat.registrations.education.index'))->assertForbidden();

        $attendanceUser = $this->userWithPermissions(['manage_diklat_attendance']);
        $this->actingAs($attendanceUser)->get(route('admin.diklat.attendances.index'))->assertOk();
        $this->actingAs($attendanceUser)->get(route('admin.diklat.registrations.training.index'))->assertForbidden();
    }

    public function test_content_and_master_permissions_are_individually_isolated(): void
    {
        $aboutUser = $this->userWithPermissions(['manage_about']);
        $this->actingAs($aboutUser)->get(route('admin.about.index'))->assertOk();
        $this->actingAs($aboutUser)->get(route('admin.settings.index'))->assertForbidden();

        $menusUser = $this->userWithPermissions(['manage_menus']);
        $this->actingAs($menusUser)
            ->get(route('admin.menus.index'))
            ->assertOk()
            ->assertSee('Menu Web Publik')
            ->assertSee('Menu Sidebar Admin');
        $this->actingAs($menusUser)->get(route('admin.settings.index'))->assertForbidden();

        $usersUser = $this->userWithPermissions(['manage_users']);
        $this->actingAs($usersUser)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($usersUser)->get(route('admin.roles.index'))->assertForbidden();

        $rolesUser = $this->userWithPermissions(['manage_roles']);
        $this->actingAs($rolesUser)->get(route('admin.roles.index'))->assertOk();
        $this->actingAs($rolesUser)->get(route('admin.users.index'))->assertForbidden();

        $siputriUser = $this->userWithPermissions(['manage_siputri']);
        $this->actingAs($siputriUser)->get(route('admin.siputri.index'))->assertOk();
        $this->actingAs($siputriUser)->get(route('admin.pages.index'))->assertForbidden();
    }
}
