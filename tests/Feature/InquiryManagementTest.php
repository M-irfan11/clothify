<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InquiryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_review_an_inquiry_and_change_its_status(): void
    {
        $admin = $this->userWithRole('admin');
        $inquiry = Inquiry::factory()->create();

        $this->actingAs($admin)
            ->get(route('inquiries.index'))
            ->assertOk()
            ->assertSee($inquiry->inquiry_number)
            ->assertSee($inquiry->name);

        $this->get(route('inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee($inquiry->message)
            ->assertSee($inquiry->email);

        $this->patch(route('inquiries.status.update', $inquiry), ['status' => 'contacted'])
            ->assertRedirect(route('inquiries.show', $inquiry));

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'contacted',
            'handled_by' => $admin->id,
        ]);
    }

    public function test_editor_can_download_private_buyer_attachment(): void
    {
        $editor = $this->userWithRole('editor');
        Storage::fake('private');
        $path = 'inquiry-attachments/reference.pdf';
        Storage::disk('private')->put($path, '%PDF-1.4 private buyer file');
        $inquiry = Inquiry::factory()->create(['attachment_path' => $path]);

        $this->actingAs($editor)
            ->get(route('inquiries.attachment', $inquiry))
            ->assertOk()
            ->assertHeader('content-disposition');
    }

    public function test_guest_and_unprivileged_user_cannot_review_inquiries(): void
    {
        $inquiry = Inquiry::factory()->create();

        $this->get(route('inquiries.index'))->assertRedirect(route('login', absolute: false));

        $this->actingAs(User::factory()->create())
            ->get(route('inquiries.index'))
            ->assertForbidden();

        $this->actingAs(User::factory()->create())
            ->patch(route('inquiries.status.update', $inquiry), ['status' => 'closed'])
            ->assertForbidden();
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
}
