<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveWebsiteImageRequest;
use App\Models\WebsiteImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class WebsiteImageController extends Controller
{
    public function index(): View
    {
        $slots = WebsiteImage::SLOTS;
        $images = WebsiteImage::query()->get()->keyBy('slot');

        return view('website-images.index', compact('slots', 'images'));
    }

    public function update(SaveWebsiteImageRequest $request, string $slot): RedirectResponse
    {
        abort_unless(array_key_exists($slot, WebsiteImage::SLOTS), 404);

        $validated = $request->validated();
        $disk = Storage::disk('public');
        $newPath = $request->file('image')->store('website-images', 'public');

        if (! is_string($newPath)) {
            throw new RuntimeException('Could not store the website image file.');
        }

        $existingImage = WebsiteImage::query()->where('slot', $slot)->first();

        try {
            DB::transaction(function () use ($request, $slot, $newPath, $validated): void {
                WebsiteImage::query()->updateOrCreate(
                    ['slot' => $slot],
                    [
                        'image_path' => $newPath,
                        'alt_text' => $validated['alt_text'],
                        'uploaded_by' => $request->user()->id,
                    ]
                );
            });
        } catch (Throwable $exception) {
            $disk->delete($newPath);

            throw $exception;
        }

        if ($existingImage !== null && $existingImage->image_path !== $newPath
            && $disk->exists($existingImage->image_path)
            && ! $disk->delete($existingImage->image_path)) {
            throw new RuntimeException('The old website image could not be removed.');
        }

        return redirect()
            ->route('website-images.index')
            ->with('success', WebsiteImage::SLOTS[$slot].' saved.');
    }

    public function destroy(string $slot): RedirectResponse
    {
        abort_unless(array_key_exists($slot, WebsiteImage::SLOTS), 404);

        $image = WebsiteImage::query()->where('slot', $slot)->firstOrFail();
        $disk = Storage::disk('public');

        if ($disk->exists($image->image_path) && ! $disk->delete($image->image_path)) {
            throw new RuntimeException('The website image file could not be removed.');
        }

        $image->delete();

        return redirect()
            ->route('website-images.index')
            ->with('success', WebsiteImage::SLOTS[$slot].' removed.');
    }
}
