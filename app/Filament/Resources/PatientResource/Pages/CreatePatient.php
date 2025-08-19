<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use Filament\Actions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Wizard\Step;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreatePatient extends CreateRecord
{
    use CreateRecord\Concerns\HasWizard;

    protected static string $resource = PatientResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Patient Created Successfully')
            ->body('The patient has been created successfully.');
    }

    protected function getSteps(): array
    {
        return [
            Step::make('Name')
                ->description('Give the patient name')
                ->schema([
                    PatientResource::getNameFormField(),
                ]),
            Step::make('Date of Birth')
                ->description('Add the patient\'s date of birth')
                ->schema([
                    PatientResource::getDateOfBirthFormField(),
                ]),
            Step::make('Type')
                ->description('Select the type of patient')
                ->schema([
                    PatientResource::getTypeFormField(),
                ]),
            Step::make('Owner')
                ->description('Select the owner of the patient')
                ->schema([
                    PatientResource::getOwnerFormField(),
                ]),
        ];
    }
}
