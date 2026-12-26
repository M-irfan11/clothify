<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePublicInquiryRequest;
use App\Http\Resources\PublicInquiryResource;
use App\Models\Inquiry;
use App\Models\Product;
use App\Notifications\NewInquiryNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class PublicInquiryController extends Controller
{
    public function store(StorePublicInquiryRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $attachmentPath = $request->file('attachment')?->store('inquiry-attachments', 'private');

        try {
            $inquiry = DB::transaction(function () use ($validated, $attachmentPath): Inquiry {
                $inquiry = Inquiry::query()->create([
                    'inquiry_number' => (string) Str::uuid(),
                    'type' => $validated['type'],
                    'name' => $validated['name'],
                    'company_name' => $validated['company_name'] ?? null,
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'country' => $validated['country'] ?? null,
                    'message' => $validated['message'],
                    'attachment_path' => $attachmentPath,
                    'status' => 'new',
                ]);

                foreach ($validated['items'] ?? [] as $item) {
                    $product = Product::query()
                        ->availableForPublicCatalog()
                        ->where('slug', $item['product_slug'])
                        ->firstOrFail();

                    $inquiry->items()->create([
                        'product_id' => $product->id,
                        'product_slug' => $product->slug,
                        'product_name' => $product->product_name,
                        'quantity' => $item['quantity'],
                    ]);
                }

                return $inquiry;
            });
        } catch (Throwable $exception) {
            if ($attachmentPath !== null) {
                Storage::disk('private')->delete($attachmentPath);
            }

            throw $exception;
        }

        Notification::route('mail', config('services.inquiries.notification_email'))
            ->notify(new NewInquiryNotification(
                inquiryId: $inquiry->id,
                inquiryNumber: $inquiry->inquiry_number,
                type: $inquiry->type,
                buyerName: $inquiry->name,
                companyName: $inquiry->company_name,
                buyerEmail: $inquiry->email,
            ));

        return (new PublicInquiryResource($inquiry))
            ->response()
            ->setStatusCode(201);
    }
}
