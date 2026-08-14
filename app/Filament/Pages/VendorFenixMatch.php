<?php

namespace App\Filament\Pages;

use App\Models\Vendor;
use App\Services\FenixLookupService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class VendorFenixMatch extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static ?string $navigationLabel = 'Cruce Speede / Fenix';

    protected static ?string $title = 'Cruce de cuentas Speede ↔ Fenix';

    protected string $view = 'filament.pages.vendor-fenix-match';

    // Búsqueda del proveedor en Speede
    public ?string $vendorSearch = null;
    public array $vendorResults = [];
    public ?Vendor $vendor = null;

    // Lado Fenix
    public ?object $fenixAccount = null;
    public ?string $fenixSearch = null;
    public array $fenixResults = [];

    // Valores editables antes de guardar
    public ?string $newNit = null;
    public ?string $newAdVendor10 = null;

    // public static function canAccess(): bool
    // {
    //     return auth()->user()->can('cruzar-cuentas-fenix'); // o el check que uses hoy
    // }


    public function searchVendors(): void
    {
        if (blank($this->vendorSearch)) {
            $this->vendorResults = [];
            return;
        }

        $this->vendorResults = Vendor::query()
            ->where('COMPANY', 'like', "%{$this->vendorSearch}%")
            ->orWhere('NIT', 'like', "%{$this->vendorSearch}%")
            ->orWhere('VENDORID', 'like', "%{$this->vendorSearch}%")
            ->orderBy('COMPANY')
            ->limit(15)
            ->get(['VENDORID', 'COMPANY', 'NIT'])
            ->toArray();
    }

    public function selectVendor(int $vendorId): void
    {
        $this->vendor = Vendor::findOrFail($vendorId);
        $this->vendorResults = [];
        $this->vendorSearch = null;

        $this->fenixAccount = FenixLookupService::findByNit($this->vendor->NIT);
        $this->fenixResults = [];
        $this->fenixSearch = null;

        $this->newNit = $this->fenixAccount->identificationValue ?? $this->vendor->NIT;
        $this->newAdVendor10 = $this->fenixAccount->account_Id ?? $this->vendor->AD_VENDOR10;
    }

    public function searchFenix(): void
    {
        if (blank($this->fenixSearch)) {
            $this->fenixResults = [];
            return;
        }

        $this->fenixResults = FenixLookupService::search($this->fenixSearch)->toArray();
    }

    public function pickFenixAccount(int $accountId): void
    {
        $this->fenixAccount = FenixLookupService::find($accountId);
        $this->fenixResults = [];
        $this->fenixSearch = null;

        $this->newNit = $this->fenixAccount->identificationValue ?? $this->newNit;
        $this->newAdVendor10 = $this->fenixAccount->account_Id ?? $this->newAdVendor10;
    }

    public function clearFenixMatch(): void
    {
        $this->fenixAccount = null;
    }

    public function nitMatches(): bool
    {
        if (! $this->vendor || ! $this->fenixAccount) {
            return false;
        }

        return FenixLookupService::normalizeNit($this->vendor->NIT)
            === FenixLookupService::normalizeNit($this->fenixAccount->identificationValue);
    }

    public function save(): void
    {
        $this->vendor->update([
            'NIT' => $this->newNit,
            'AD_VENDOR10' => $this->newAdVendor10,
        ]);

        Notification::make()
            ->title('Proveedor actualizado en Speede')
            ->success()
            ->send();

        $this->vendor->refresh();
    }
}