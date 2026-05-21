<?php

namespace App\Providers;

use App\Filament\Resources\Doctors\DoctorResource;
use Filament\Pages\Dashboard;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn (): string => \Illuminate\Support\Facades\Vite::useHotFile(public_path('hot'))->withEntryPoints(['resources/css/app.css'])->toHtml(),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::GLOBAL_SEARCH_AFTER,
            fn (): string => view('filament.partials.quick-menu', [
                'links' => [
                    [
                        'label' => 'Dashboard',
                        'url' => Dashboard::getUrl(),
                        'icon' => 'heroicon-o-home',
                    ],
                    [
                        'label' => 'Doctors',
                        'url' => DoctorResource::getUrl(),
                        'icon' => 'heroicon-o-user-group',
                    ],
                ],
            ])->render(),
        );
    }
}
