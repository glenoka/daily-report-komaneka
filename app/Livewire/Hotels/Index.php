<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use App\Services\DatabaseBackupService;
use App\Services\ReportTemplateFormatterService;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Hotels & Settings')]
class Index extends Component
{
    public bool $showEditModal = false;
    public ?int $editingHotelId = null;

    public string $name = '';
    public string $whatsappHeaderTemplate = '';
    public string $whatsappFooterTemplate = '';

    public bool $autoBackupEnabled = false;
    public string $autoBackupFrequency = 'daily';
    public string $autoBackupTime = '23:00';
    public int $autoBackupRetention = 7;

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->editingHotelId = null;
        $this->name = '';
        $this->whatsappHeaderTemplate = Hotel::defaultHeaderTemplate();
        $this->whatsappFooterTemplate = '';
        $this->autoBackupEnabled = false;
        $this->autoBackupFrequency = 'daily';
        $this->autoBackupTime = '23:00';
        $this->autoBackupRetention = 7;
        $this->showEditModal = true;
    }

    public function openEditModal(int $hotelId): void
    {
        $hotel = Hotel::findOrFail($hotelId);

        $this->resetValidation();
        $this->editingHotelId = $hotel->id;
        $this->name = $hotel->name;
        $this->whatsappHeaderTemplate = $hotel->whatsapp_header_template ?: Hotel::defaultHeaderTemplate();
        $this->whatsappFooterTemplate = (string) ($hotel->whatsapp_footer_template ?? '');
        $this->autoBackupEnabled = (bool) $hotel->auto_backup_enabled;
        $this->autoBackupFrequency = $hotel->auto_backup_frequency ?: 'daily';
        $this->autoBackupTime = $hotel->auto_backup_time ?: '23:00';
        $this->autoBackupRetention = (int) ($hotel->auto_backup_retention ?: 7);
        $this->showEditModal = true;
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->resetValidation();
    }

    public function resetHeaderDefault(): void
    {
        $this->whatsappHeaderTemplate = Hotel::defaultHeaderTemplate();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'whatsappHeaderTemplate' => ['nullable', 'string', 'max:2000'],
            'whatsappFooterTemplate' => ['nullable', 'string', 'max:2000'],
            'autoBackupEnabled' => ['boolean'],
            'autoBackupFrequency' => ['required', 'in:hourly,daily,weekly'],
            'autoBackupTime' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'autoBackupRetention' => ['required', 'integer', 'min:1', 'max:90'],
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'whatsapp_header_template' => trim((string) $validated['whatsappHeaderTemplate']) ?: null,
            'whatsapp_footer_template' => trim((string) $validated['whatsappFooterTemplate']) ?: null,
            'auto_backup_enabled' => (bool) $validated['autoBackupEnabled'],
            'auto_backup_frequency' => $validated['autoBackupFrequency'],
            'auto_backup_time' => $validated['autoBackupTime'],
            'auto_backup_retention' => (int) $validated['autoBackupRetention'],
        ];

        if ($this->editingHotelId) {
            $hotel = Hotel::findOrFail($this->editingHotelId);
            $hotel->update($payload);
            session()->flash('success', "Settings for \"{$hotel->name}\" updated.");
        } else {
            $hotel = Hotel::create($payload);
            session()->flash('success', "Hotel \"{$hotel->name}\" created.");
        }

        $this->closeEditModal();
    }

    public function runBackupNow(int $hotelId, DatabaseBackupService $backupService): void
    {
        $hotel = Hotel::findOrFail($hotelId);

        try {
            $filename = $backupService->createBackup($hotel);
            session()->flash('success', "Database backup created: {$filename}");
        } catch (\Throwable $e) {
            session()->flash('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function downloadBackup(string $filename, DatabaseBackupService $backupService)
    {
        $path = $backupService->getBackupPath($filename);
        if (!$path) {
            session()->flash('error', 'Backup file not found.');
            return null;
        }

        return response()->download($path, basename($path));
    }

    public function deleteBackup(string $filename, DatabaseBackupService $backupService): void
    {
        $path = $backupService->getBackupPath($filename);
        if ($path) {
            File::delete($path);
            session()->flash('success', 'Backup file deleted.');
        }
    }

    #[Computed]
    public function headerPreview(): string
    {
        $formatter = app(ReportTemplateFormatterService::class);
        $hotelName = trim($this->name) !== '' ? trim($this->name) : 'Komaneka at Bisma';

        return $formatter->render($this->whatsappHeaderTemplate, now(), $hotelName);
    }

    #[Computed]
    public function footerPreview(): string
    {
        $formatter = app(ReportTemplateFormatterService::class);
        $hotelName = trim($this->name) !== '' ? trim($this->name) : 'Komaneka at Bisma';

        return $formatter->render($this->whatsappFooterTemplate, now(), $hotelName);
    }

    public function render(ReportTemplateFormatterService $formatter, DatabaseBackupService $backupService)
    {
        $hotels = Hotel::orderBy('id')->get();
        $backups = $backupService->listBackups();

        return view('livewire.hotels.index', [
            'hotels' => $hotels,
            'backups' => $backups,
            'formatter' => $formatter,
        ]);
    }
}
