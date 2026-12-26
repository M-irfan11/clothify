<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WebsiteImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WebsiteImageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_upload_replace_and_remove_a_website_image(): void
    {
        Storage::fake('public');
        $editor = $this->userWithRole('editor');

        $this->actingAs($editor)
            ->put(route('website-images.update', 'home-hero'), [
                'image' => UploadedFile::fake()->createWithContent('hero.png', $this->pngImageContent()),
                'alt_text' => 'Clothify apparel display',
            ])
            ->assertRedirect(route('website-images.index'));

        $firstImage = WebsiteImage::query()->where('slot', 'home-hero')->firstOrFail();
        $firstPath = $firstImage->image_path;
        Storage::disk('public')->assertExists($firstPath);
        $this->assertSame($editor->id, $firstImage->uploaded_by);

        $this->put(route('website-images.update', 'home-hero'), [
            'image' => UploadedFile::fake()->createWithContent('replacement.png', $this->pngImageContent()),
            'alt_text' => 'Updated apparel display',
        ])->assertRedirect(route('website-images.index'));

        $replacement = WebsiteImage::query()->where('slot', 'home-hero')->firstOrFail();
        $this->assertSame('Updated apparel display', $replacement->alt_text);
        $this->assertNotSame($firstPath, $replacement->image_path);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($replacement->image_path);

        $this->delete(route('website-images.destroy', 'home-hero'))
            ->assertRedirect(route('website-images.index'));

        $this->assertDatabaseMissing('website_images', ['slot' => 'home-hero']);
        Storage::disk('public')->assertMissing($replacement->image_path);
    }

    public function test_website_image_upload_validates_image_type_and_alt_text(): void
    {
        Storage::fake('public');
        $this->actingAs($this->userWithRole('admin'))
            ->put(route('website-images.update', 'home-hero'), [
                'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
                'alt_text' => '',
            ])
            ->assertSessionHasErrors(['image', 'alt_text']);

        $this->assertDatabaseCount('website_images', 0);
    }

    public function test_website_image_management_is_limited_to_admin_and_editor(): void
    {
        $this->get(route('website-images.index'))
            ->assertRedirect(route('login', absolute: false));

        $this->actingAs(User::factory()->create())
            ->get(route('website-images.index'))
            ->assertForbidden();
    }

    public function test_public_api_returns_only_active_website_image_fields(): void
    {
        Storage::fake('public');
        $imagePath = 'website-images/home-hero.png';
        Storage::disk('public')->put($imagePath, $this->pngImageContent());
        WebsiteImage::query()->create([
            'slot' => 'home-hero',
            'image_path' => $imagePath,
            'alt_text' => 'Apparel display',
            'uploaded_by' => null,
        ]);

        $this->getJson('/api/public/website-images')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slot', 'home-hero')
            ->assertJsonPath('data.0.alt_text', 'Apparel display')
            ->assertJsonMissingPath('data.0.image_path')
            ->assertJsonMissingPath('data.0.uploaded_by');
    }

    private function userWithRole(string $name): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::create([
            'name' => $name,
            'guard_name' => 'web',
        ]));

        return $user;
    }

    private function pngImageContent(): string
    {
        return (string) base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');
    }
}
