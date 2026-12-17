<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileUploadSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_profile_image_is_stored_with_a_generated_name_on_the_public_disk(): void
    {
        $user = User::factory()->create();
        Gate::define('manage_about', fn (User $actor): bool => $actor->is($user));
        Storage::fake('public');

        $this->actingAs($user)
            ->post(route('admin.about.update'), [
                'hospital_photo_file' => UploadedFile::fake()->image('building.jpg'),
            ])
            ->assertRedirect(route('admin.about.index'));

        $files = Storage::disk('public')->allFiles('uploads/profile');
        $this->assertCount(1, $files);
        $this->assertMatchesRegularExpression('/^uploads\/profile\/[A-Za-z0-9]{40}\.jpg$/', $files[0]);
        $this->assertStringContainsString('/storage/uploads/profile/', Setting::get('about_hospital_photo'));
    }

    public function test_profile_upload_rejects_executable_files(): void
    {
        $user = User::factory()->create();
        Gate::define('manage_about', fn (User $actor): bool => $actor->is($user));
        Storage::fake('public');

        $this->actingAs($user)
            ->post(route('admin.about.update'), [
                'hospital_photo_file' => UploadedFile::fake()->createWithContent('shell.php', '<?php echo "no";'),
            ])
            ->assertSessionHasErrors('hospital_photo_file');

        $this->assertSame([], Storage::disk('public')->allFiles('uploads/profile'));
    }
}
