<?php

namespace Tests\Feature;

use App\Livewire\Hotels\Index as HotelsIndex;
use App\Models\DailyReport;
use App\Models\Hotel;
use App\Models\ReportTemplate;
use App\Models\User;
use App\Services\DocxGeneratorService;
use App\Services\ReportTemplateFormatterService;
use App\Services\WhatsAppReportFormatterService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HotelsSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_hotels_and_settings_page_and_staff_cannot(): void
    {
        $hotel = Hotel::create(['name' => 'Komaneka at Bisma', 'code' => 'KAB']);
        $admin = User::factory()->create(['hotel_id' => $hotel->id, 'role' => 'admin']);
        $staff = User::factory()->create(['hotel_id' => $hotel->id, 'role' => 'staff']);

        $this->actingAs($staff)->get(route('hotels.index'))->assertForbidden();

        $this->actingAs($admin)
            ->get(route('hotels.index'))
            ->assertOk()
            ->assertSee('Nama Hotel')
            ->assertSee('Template Header')
            ->assertSee('Auto Backup Database')
            ->assertSee('Komaneka at Bisma');
    }

    public function test_template_formatter_renders_date_tokens_and_hotel_name(): void
    {
        $formatter = app(ReportTemplateFormatterService::class);
        $date = Carbon::parse('2026-11-29');

        $template = "Dear Bapak and Ibu,\n\nWe are pleased to share daily report from {{hotel_name}} on {{ dd, DD MM YYYY}} as below:";
        $rendered = $formatter->render($template, $date, 'Komaneka at Bisma');

        $this->assertStringContainsString('Komaneka at Bisma', $rendered);
        $this->assertStringContainsString('Sunday, 29 11 2026', $rendered);

        $ordinalTemplate = 'Report on {{dd, MMMM Do YYYY}}';
        $this->assertSame('Report on Sunday, November 29th 2026', $formatter->render($ordinalTemplate, $date, 'Komaneka at Bisma'));
    }

    public function test_custom_header_and_footer_apply_to_whatsapp_and_docx(): void
    {
        $hotel = Hotel::create([
            'name' => 'Komaneka at Bisma',
            'code' => 'KAB',
            'whatsapp_header_template' => "Hello Team,\n\nReport from {{hotel_name}} on {{dd, DD MMMM YYYY}}:",
            'whatsapp_footer_template' => "Warm regards,\nDuty Manager",
        ]);
        $user = User::factory()->create(['hotel_id' => $hotel->id, 'role' => 'admin']);
        $template = ReportTemplate::create([
            'hotel_id' => $hotel->id,
            'name' => 'Default Template',
            'is_active' => true,
            'config' => ['tabs' => []],
        ]);
        $report = DailyReport::create([
            'hotel_id' => $hotel->id,
            'template_id' => $template->id,
            'created_by' => $user->id,
            'report_date' => '2026-11-29',
            'status' => 'draft',
        ]);

        $wa = app(WhatsAppReportFormatterService::class)->format($report);
        $this->assertStringContainsString('Hello Team,', $wa);
        $this->assertStringContainsString('Report from Komaneka at Bisma on Sunday, 29 November 2026:', $wa);
        $this->assertStringContainsString("Warm regards,\nDuty Manager", $wa);

        $tempDocx = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_hotel_header_footer_' . uniqid() . '.docx';
        app(DocxGeneratorService::class)->saveToFile($report, $tempDocx);
        $this->assertFileExists($tempDocx);

        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($tempDocx) === true);
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        @unlink($tempDocx);

        $this->assertStringContainsString('Hello Team,', $xml);
        $this->assertStringContainsString('Sunday, 29 November 2026', $xml);
        $this->assertStringContainsString('Duty Manager', $xml);
    }

    public function test_admin_can_update_hotel_settings_and_live_preview_updates(): void
    {
        $hotel = Hotel::create(['name' => 'Komaneka at Bisma', 'code' => 'KAB']);
        $admin = User::factory()->create(['hotel_id' => $hotel->id, 'role' => 'admin']);

        $this->actingAs($admin);

        Livewire::test(HotelsIndex::class)
            ->call('openEditModal', $hotel->id)
            ->set('name', 'Komaneka at Tanggayuda')
            ->set('whatsappHeaderTemplate', 'Header {{hotel_name}} {{dd, DD MM YYYY}}')
            ->set('whatsappFooterTemplate', 'Footer {{hotel_name}}')
            ->set('autoBackupEnabled', true)
            ->set('autoBackupFrequency', 'daily')
            ->set('autoBackupTime', '22:30')
            ->set('autoBackupRetention', 14)
            ->call('save')
            ->assertHasNoErrors();

        $hotel->refresh();
        $this->assertSame('Komaneka at Tanggayuda', $hotel->name);
        $this->assertTrue($hotel->auto_backup_enabled);
        $this->assertSame('22:30', $hotel->auto_backup_time);
        $this->assertSame(14, $hotel->auto_backup_retention);
    }
}
