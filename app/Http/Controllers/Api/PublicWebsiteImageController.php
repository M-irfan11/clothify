<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicWebsiteImageResource;
use App\Models\WebsiteImage;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicWebsiteImageController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $images = WebsiteImage::query()
            ->whereIn('slot', array_keys(WebsiteImage::SLOTS))
            ->orderBy('slot')
            ->get();

        return PublicWebsiteImageResource::collection($images);
    }
}
