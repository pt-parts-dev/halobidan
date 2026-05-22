<?php

namespace App\Filament\Resources\AntenatalVisitResource\Pages;

use App\Filament\Resources\AntenatalVisitResource;
use App\Models\Schedule;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAntenatalVisit extends EditRecord
{
    protected static string $resource = AntenatalVisitResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return AntenatalVisitResource::prepareAutomatedAncData($data);
    }

    protected function afterSave(): void
    {
        if ($this->record->jadwal_kunjungan_berikutnya) {
            Schedule::query()->updateOrCreate(
                ['antenatal_visit_id' => $this->record->id],
                [
                    'patient_id' => $this->record->patient_id,
                    'layanan_id' => $this->record->layanan_id,
                    'bidan_id' => $this->record->bidan_id,
                    'tanggal_kunjungan' => $this->record->jadwal_kunjungan_berikutnya,
                    'jam_kunjungan' => '09:00',
                    'status' => 'menunggu',
                    'keterangan' => 'Jadwal otomatis dari kunjungan ANC.',
                ]
            );
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
