<?php

namespace App\Filament\Resources\Banners\Pages;

use App\Filament\Resources\Banners\BannerResource;
use App\Models\Banner;
use Filament\Resources\Pages\CreateRecord;

class CreateBanner extends CreateRecord
{
    protected static string $resource = BannerResource::class;

    public function mount(): void
    {
        $existing = Banner::first();
        if ($existing) {
            $this->redirect(BannerResource::getUrl('edit', ['record' => $existing]));
        }
    }
}
