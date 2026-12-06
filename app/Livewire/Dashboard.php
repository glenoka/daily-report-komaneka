<?php

namespace App\Livewire;

use App\Actions\CreateDailyReport;
use App\Models\AppSetting;
use App\Models\DailyReport;
use App\Models\GuestFollowUpEntry;
use App\Models\Hotel;
use App\Models\WhatsappRecipient;
use App\Services\WhatsAppReportFormatterService;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    use AuthorizesRequests;

    public int $totalThisMonth = 0;
    public int $draftsCount = 0;
    public int $completedCount = 0;

    public ?int $selectedReportId = null;
    public string $whatsAppMarkdown = '';
    public bool $showWhatsAppModal = false;

    public function mount(): void
    {
        $user = auth()->user();
        $hotelId = $user->hotel_id;

        $query = DailyReport::query();
        if ($hotelId) {
            $query->where('hotel_id', $hotelId);
        }

        $this->totalThisMonth = (clone $query)->whereMonth('report_date', Carbon::today()->month)
            ->whereYear('report_date', Carbon::today()->year)
            ->count();
        $this->draftsCount = (clone $query)->where('status', 'draft')->count();
        $this->completedCount = (clone $query)->where('status', 'completed')->count();
    }

    public function createTodayReport(CreateDailyReport $action)
    {
        $user = auth()->user();
        $hotel = $user->hotel ?? Hotel::first();

        if (!$hotel) {
            session()->flash('info', 'No active hotel available.');
            return null;
        }

        $report = $action->execute($hotel, $user);

        return redirect()->route('reports.wizard', $report);
    }

    public function openWhatsAppModal(int|string $reportId, WhatsAppReportFormatterService $formatter): void
    {
        $report = DailyReport::with(['hotel', 'template', 'creator', 'sections.items'])
            ->where('id', $reportId)
            ->orWhere('uid', $reportId)
            ->firstOrFail();
        $this->authorize('view', $report);

        $this->selectedReportId = $report->id;
        $this->whatsAppMarkdown = $formatter->format($report);
        $this->showWhatsAppModal = true;
    }

    public function closeWhatsAppModal(): void
    {
        $this->showWhatsAppModal = false;
        $this->selectedReportId = null;
        $this->whatsAppMarkdown = '';
    }

    public function render()
    {
        $user = auth()->user();
        $hotelId = $user->hotel_id;

        $reportsQuery = DailyReport::with(['hotel', 'creator'])->latest('report_date');
        if ($hotelId) {
            $reportsQuery->where('hotel_id', $hotelId);
        }

        $recentReports = $reportsQuery->take(5)->get();

        $todayIssues = GuestFollowUpEntry::query()
            ->whereHas('guestFollowUp', function ($q) use ($hotelId) {
                $q->whereDate('follow_up_date', Carbon::today());
                if ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                }
            })
            ->where(function ($q) {
                $q->where('flag_danger', true)
                    ->orWhere('flag_warning', true);
            })
            ->orderByDesc('flag_danger')
            ->orderByDesc('flag_warning')
            ->orderBy('sort_order')
            ->get();

        $waDirectSendEnabled = AppSetting::getBool('whatsapp_direct_send_enabled', true);
        $waRecipients = $waDirectSendEnabled
            ? WhatsappRecipient::query()->active()->forHotel($hotelId)->orderBy('name')->get()
            : collect();

        return view('livewire.dashboard', [
            'recentReports' => $recentReports,
            'todayIssues'   => $todayIssues,
            'waDirectSendEnabled' => $waDirectSendEnabled,
            'waRecipients' => $waRecipients,
        ]);
    }
}
