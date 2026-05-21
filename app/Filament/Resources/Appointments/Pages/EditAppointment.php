<?php

namespace App\Filament\Resources\Appointments\Pages;

use App\Filament\Resources\Appointments\AppointmentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

class EditAppointment extends EditRecord
{
    protected static string $resource = AppointmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->getRecord()->load(['doctor.user', 'user']);

        Arr::set($data, 'doctor.user.name', $record->doctor?->user?->name);
        Arr::set($data, 'user.name', $record->user?->name);
        Arr::set($data, 'user.phone', $record->user?->phone);

        return $data;
    }
}
