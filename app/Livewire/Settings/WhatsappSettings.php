<?php

namespace App\Livewire\Settings;

use App\Models\AppSetting;
use App\Models\Hotel;
use App\Models\WhatsappRecipient;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('WhatsApp Settings')]
class WhatsappSettings extends Component
{
    public bool $directSendEnabled = true;

    public ?int $editingId = null;

    public string $name = '';

    public string $phone = '';

    public ?int $hotelId = null;

    public string $statusMessage = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        $this->directSendEnabled = AppSetting::getBool('whatsapp_direct_send_enabled', true);
    }

    public function toggleDirectSend(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $this->directSendEnabled = ! $this->directSendEnabled;
        AppSetting::setValue('whatsapp_direct_send_enabled', $this->directSendEnabled);

        $this->statusMessage = $this->directSendEnabled
            ? 'Fitur Send WA langsung diaktifkan.'
            : 'Fitur Send WA langsung dimatikan.';
    }

    public function editRecipient(int $id): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $recipient = WhatsappRecipient::query()->findOrFail($id);
        $this->editingId = $recipient->id;
        $this->name = $recipient->name;
        $this->phone = $recipient->phone;
        $this->hotelId = $recipient->hotel_id;
        $this->resetValidation();
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->phone = '';
        $this->hotelId = null;
        $this->resetValidation();
    }

    public function saveRecipient(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:32'],
            'hotelId' => ['nullable', 'integer', 'exists:hotels,id'],
        ], [
            'name.required' => 'Nama penerima wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $normalized = WhatsappRecipient::normalizePhone($validated['phone']);
        if (strlen($normalized) < 8) {
            $this->addError('phone', 'Format nomor WhatsApp tidak valid.');

            return;
        }

        $payload = [
            'name' => trim($validated['name']),
            'phone' => $normalized,
            'hotel_id' => $validated['hotelId'] ?: null,
        ];

        if ($this->editingId) {
            WhatsappRecipient::query()->findOrFail($this->editingId)->update($payload);
            $this->statusMessage = 'Nomor WhatsApp berhasil diperbarui.';
        } else {
            WhatsappRecipient::query()->create(array_merge($payload, ['is_active' => true]));
            $this->statusMessage = 'Nomor WhatsApp berhasil ditambahkan.';
        }

        $this->resetForm();
    }

    public function toggleRecipientActive(int $id): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $recipient = WhatsappRecipient::query()->findOrFail($id);
        $recipient->update(['is_active' => ! $recipient->is_active]);
        $this->statusMessage = $recipient->is_active
            ? "{$recipient->name} diaktifkan."
            : "{$recipient->name} dinonaktifkan.";
    }

    public function deleteRecipient(int $id): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        WhatsappRecipient::query()->findOrFail($id)->delete();
        if ($this->editingId === $id) {
            $this->resetForm();
        }
        $this->statusMessage = 'Nomor WhatsApp dihapus.';
    }

    public function render()
    {
        return view('livewire.settings.whatsapp-settings', [
            'recipients' => WhatsappRecipient::with('hotel')->orderBy('name')->get(),
            'hotels' => Hotel::query()->orderBy('name')->get(),
        ]);
    }
}
