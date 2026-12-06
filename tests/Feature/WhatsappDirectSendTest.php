<?php

namespace Tests\Feature;

use App\Livewire\Dashboard;
use App\Livewire\Reports\Index as ReportsIndex;
use App\Livewire\Settings\WhatsappSettings;
use App\Models\AppSetting;
use App\Models\DailyReport;
use App\Models\Hotel;
use App\Models\ReportTemplate;
use App\Models\User;
use App\Models\WhatsappRecipient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WhatsappDirectSendTest extends TestCase
{
    use RefreshDatabase;

    private function createHotelAndUsers(): array
    {
        $hotel = Hotel::create([
            'name' => 'Komaneka at Bisma',
            'code' => 'KB',
            'is_active' => true,
        ]);

        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@hotel.test',
            'password' => bcrypt('1234'),
            'hotel_id' => $hotel->id,
            'role' => 'staff',
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@hotel.test',
            'password' => bcrypt('1234'),
            'hotel_id' => $hotel->id,
            'role' => 'admin',
            'is_active' => true,
        ]);

        return [$hotel, $staff, $admin];
    }

    public function test_only_admin_can_access_whatsapp_settings(): void
    {
        [, $staff, $admin] = $this->createHotelAndUsers();

        $this->actingAs($staff)
            ->get(route('settings.whatsapp'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('settings.whatsapp'))
            ->assertOk();
    }

    public function test_admin_can_manage_recipients_and_toggle_direct_send(): void
    {
        [, , $admin] = $this->createHotelAndUsers();

        Livewire::actingAs($admin)
            ->test(WhatsappSettings::class)
            ->set('name', 'General Manager')
            ->set('phone', '0812-3456-7890')
            ->call('saveRecipient')
            ->assertHasNoErrors();

        $recipient = WhatsappRecipient::query()->firstOrFail();
        $this->assertSame('General Manager', $recipient->name);
        $this->assertSame('6281234567890', $recipient->phone);
        $this->assertTrue($recipient->is_active);

        Livewire::actingAs($admin)
            ->test(WhatsappSettings::class)
            ->call('toggleDirectSend')
            ->assertSet('directSendEnabled', false);

        $this->assertFalse(AppSetting::getBool('whatsapp_direct_send_enabled', true));
    }

    public function test_dashboard_and_reports_show_direct_send_only_when_enabled(): void
    {
        [$hotel, , $admin] = $this->createHotelAndUsers();

        $template = ReportTemplate::create([
            'hotel_id' => $hotel->id,
            'name' => 'Default',
            'config' => [],
            'is_active' => true,
        ]);

        $report = DailyReport::create([
            'hotel_id' => $hotel->id,
            'template_id' => $template->id,
            'report_date' => now()->toDateString(),
            'status' => 'draft',
            'created_by' => $admin->id,
        ]);

        WhatsappRecipient::query()->create([
            'hotel_id' => $hotel->id,
            'name' => 'Duty Manager',
            'phone' => '628111222333',
            'is_active' => true,
        ]);

        AppSetting::setValue('whatsapp_direct_send_enabled', true);

        Livewire::actingAs($admin)
            ->test(Dashboard::class)
            ->call('openWhatsAppModal', $report->id)
            ->assertSee('Kirim Langsung ke WhatsApp')
            ->assertSee('Duty Manager (+628111222333)');

        Livewire::actingAs($admin)
            ->test(ReportsIndex::class)
            ->call('openWhatsAppModal', $report->id)
            ->assertSee('Kirim Langsung ke WhatsApp')
            ->assertSee('Duty Manager (+628111222333)');

        AppSetting::setValue('whatsapp_direct_send_enabled', false);

        Livewire::actingAs($admin)
            ->test(Dashboard::class)
            ->call('openWhatsAppModal', $report->id)
            ->assertDontSee('Kirim Langsung ke WhatsApp');

        Livewire::actingAs($admin)
            ->test(ReportsIndex::class)
            ->call('openWhatsAppModal', $report->id)
            ->assertDontSee('Kirim Langsung ke WhatsApp');
    }
}
