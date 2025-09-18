<?php

namespace App\Filament\Resources\TrustedCompanyResource\Pages;

use App\Filament\Resources\TrustedCompanyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrustedCompanies extends ListRecords
{
    protected static string $resource = TrustedCompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
