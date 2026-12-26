<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicInquiryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_a_quote_with_product_items_and_a_private_attachment(): void
    {
        Queue::fake();
        Storage::fake('private');
        Storage::fake('public');
        $product = Product::factory()->create([
            'is_published' => true,
            'status' => 'active',
        ]);

        $response = $this->post('/api/public/inquiries', [
            'type' => 'quote',
            'name' => 'Buyer Example',
            'company_name' => 'Example Outfitters',
            'email' => 'buyer@example.com',
            'phone' => '+1 555 0100',
            'country' => 'United States',
            'message' => 'Please share a quote for this product.',
            'items' => [
                ['product_slug' => $product->slug, 'quantity' => 250],
            ],
            'attachment' => UploadedFile::fake()->createWithContent(
                'reference.png',
                $this->pngImageContent()
            ),
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'new')
            ->assertJsonMissingPath('data.email')
            ->assertJsonMissingPath('data.attachment_path');

        $inquiry = Inquiry::query()->with('items')->firstOrFail();
        $this->assertSame('quote', $inquiry->type);
        $this->assertSame('Buyer Example', $inquiry->name);
        $this->assertSame(250, $inquiry->items->sole()->quantity);
        $this->assertSame($product->product_name, $inquiry->items->sole()->product_name);

        Storage::disk('private')->assertExists($inquiry->attachment_path);
        Storage::disk('public')->assertMissing($inquiry->attachment_path);
        Queue::assertPushed(SendQueuedNotifications::class);
    }

    public function test_contact_submission_does_not_require_a_company_or_product(): void
    {
        Queue::fake();

        $this->postJson('/api/public/inquiries', [
            'type' => 'contact',
            'name' => 'Buyer Example',
            'email' => 'buyer@example.com',
            'message' => 'I have a general question.',
        ])->assertCreated()
            ->assertJsonPath('data.status', 'new');

        $this->assertDatabaseCount('inquiries', 1);
        $this->assertDatabaseCount('inquiry_items', 0);
    }

    public function test_submission_validation_rejects_bad_email_product_and_attachment(): void
    {
        Queue::fake();

        $this->post('/api/public/inquiries', [
            'type' => 'quote',
            'name' => 'Buyer Example',
            'company_name' => 'Example Outfitters',
            'email' => 'not-an-email',
            'message' => 'Please send a quote.',
            'items' => [
                ['product_slug' => 'unpublished-product', 'quantity' => 0],
            ],
            'attachment' => UploadedFile::fake()->create('script.txt', 10, 'text/plain'),
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email',
                'items.0.product_slug',
                'items.0.quantity',
                'attachment',
            ]);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_public_submission_is_rate_limited(): void
    {
        Queue::fake();
        $payload = [
            'type' => 'contact',
            'name' => 'Buyer Example',
            'email' => 'buyer@example.com',
            'message' => 'A general question.',
        ];

        for ($submission = 0; $submission < 5; $submission++) {
            $this->postJson('/api/public/inquiries', $payload)->assertCreated();
        }

        $this->postJson('/api/public/inquiries', $payload)->assertTooManyRequests();

        $this->assertDatabaseCount('inquiries', 5);
    }

    private function pngImageContent(): string
    {
        return (string) base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');
    }
}
