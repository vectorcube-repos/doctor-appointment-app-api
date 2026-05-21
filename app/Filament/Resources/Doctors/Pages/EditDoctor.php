<?php

namespace App\Filament\Resources\Doctors\Pages;

use App\Filament\Resources\Doctors\DoctorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDoctor extends EditRecord
{
    protected static string $resource = DoctorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $doctor = $this->getRecord();
        $user = $doctor->user;

        if ($user) {
            $data['name'] = $user->name;
            $data['phone'] = $user->phone;
        }
        $data['experience'] = $doctor->experience;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $doctor = $this->getRecord();
        $user = $doctor->user;

        if ($user) {
            $user->update([
                'name' => $data['name'],
                'phone' => $data['phone'],
            ]);
        }

        unset($data['name'], $data['phone']);

        return $data;
    }
}
