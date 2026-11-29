<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Guest Follow Up – {{ \Carbon\Carbon::parse($sheet->follow_up_date)->format('d M Y') }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 6mm 6mm 7mm 6mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 6pt;
            line-height: 1.08;
            color: #1a1a1a;
            margin: 0;
            padding: 0;
        }

        /* ── Header ── */
        .header {
            border-bottom: 0.8pt solid #1a1a1a;
            padding-bottom: 2pt;
            margin-bottom: 2.5pt;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
        }
        .hotel-name {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 0.2pt;
        }
        .doc-title {
            font-size: 6.2pt;
            font-weight: bold;
            margin-top: 0.5pt;
        }
        .header-right {
            text-align: right;
            font-size: 5.5pt;
            color: #666;
            white-space: nowrap;
        }

        /* ── Stats ── */
        .stats-row {
            margin-bottom: 2.5pt;
            font-size: 5.5pt;
        }
        .stat-pill {
            display: inline-block;
            background: #f0f0f0;
            border: 0.4pt solid #ccc;
            border-radius: 6pt;
            padding: 0.5pt 4pt;
            margin-right: 2.5pt;
        }
        .stat-warn { background: #fef3c7; border-color: #f59e0b; color: #d97706; }
        .stat-dang { background: #fee2e2; border-color: #ef4444; color: #dc2626; }

        /* ── Room Table ── */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
            margin-bottom: 3pt;
        }
        table.data-table thead tr {
            background: #1a1a1a;
            color: #ffffff;
        }
        table.data-table thead th {
            padding: 1.5pt 3pt;
            font-size: 5.8pt;
            font-weight: bold;
            text-align: left;
        }
        table.data-table tbody tr {
            border-bottom: 0.35pt solid #d8d8d8;
            page-break-inside: avoid;
        }
        table.data-table tbody tr:nth-child(even) {
            background: #f8f8f8;
        }
        table.data-table tbody td {
            padding: 0.6pt 3pt;
            vertical-align: top;
            font-size: 5.8pt;
            line-height: 1.08;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        th.room-no,
        td.room-no {
            width: 1%;
            white-space: nowrap;
        }
        td.room-no {
            font-weight: bold;
            font-size: 6.2pt;
        }
        .room-warn { color: #d97706; }
        .room-dang { color: #dc2626; }

        .flag-warn-icon {
            font-size: 6.5pt;
            font-weight: bold;
            color: #d97706;
            margin-left: 1.5pt;
        }
        .flag-dang-icon {
            font-size: 6.5pt;
            font-weight: bold;
            color: #dc2626;
            margin-left: 1.5pt;
        }

        .empty-note {
            color: #bbb;
            font-style: italic;
        }

        /* ── Special Notes ── */
        .special-notes-wrap {
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 6pt;
            font-weight: bold;
            border-bottom: 0.6pt solid #1a1a1a;
            padding-bottom: 1pt;
            margin-bottom: 1.5pt;
            letter-spacing: 0.2pt;
            text-transform: uppercase;
        }
        .sn-item {
            padding: 0.6pt 0;
            border-bottom: 0.35pt solid #e8e8e8;
            font-size: 5.8pt;
            line-height: 1.08;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .sn-item:last-child {
            border-bottom: none;
        }
        .bullet {
            color: #555;
            margin-right: 2.5pt;
        }

        /* ── Footer (sits inside bottom 7mm margin safely) ── */
        .pdf-footer {
            position: fixed;
            bottom: -4.5mm;
            left: 0;
            right: 0;
            font-size: 5.5pt;
            color: #999;
            text-align: right;
            padding-top: 1pt;
            border-top: 0.35pt solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="pdf-footer">
        Generated {{ now()->format('d M Y H:i') }} &nbsp;|&nbsp; {{ $sheet->hotel->name ?? 'Komaneka' }}
    </div>

    <!-- Header -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <div class="hotel-name">{{ $sheet->hotel->name ?? 'Komaneka at Bisma' }}</div>
                    <div class="doc-title">Guest Follow Up — {{ \Carbon\Carbon::parse($sheet->follow_up_date)->format('l, d F Y') }}</div>
                </td>
                <td class="header-right">
                    Printed: {{ now()->format('d M Y H:i') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Stats -->
    @php
        $filled  = $entries->filter(fn($e) => trim((string)$e->note) !== '')->count();
        $warns   = $entries->filter(fn($e) => $e->flag_warning)->count();
        $dangers = $entries->filter(fn($e) => $e->flag_danger)->count();
    @endphp
    <div class="stats-row">
        <span class="stat-pill">{{ $entries->count() }} Rooms</span>
        <span class="stat-pill">{{ $filled }} Notes</span>
        @if($warns > 0)
            <span class="stat-pill stat-warn"><strong>!</strong> {{ $warns }} Warning</span>
        @endif
        @if($dangers > 0)
            <span class="stat-pill stat-dang"><strong>!!</strong> {{ $dangers }} Danger</span>
        @endif
    </div>

    <!-- Room Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="room-no">No.</th>
                <th>Note / Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($entries as $entry)
                @php
                    $roomClass = $entry->flag_danger ? 'room-dang' : ($entry->flag_warning ? 'room-warn' : '');
                @endphp
                <tr>
                    <td class="room-no">
                        <span class="{{ $roomClass }}">{{ $entry->room_number }}</span>@if($entry->flag_warning)<span class="flag-warn-icon">!</span>@endif@if($entry->flag_danger)<span class="flag-dang-icon">!!</span>@endif
                    </td>
                    <td>
                        @if(trim((string)$entry->note) !== '')
                            {{ $entry->note }}
                        @else
                            <span class="empty-note">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Special Notes -->
    @php $filledNotes = $specialNotes->filter(fn($sn) => trim((string)$sn->content) !== ''); @endphp
    @if($filledNotes->isNotEmpty())
        <div class="special-notes-wrap">
            <div class="section-title">Special Noted</div>
            @foreach($filledNotes as $sn)
                <div class="sn-item">
                    <span class="bullet">&bull;</span><span>{{ $sn->content }}</span>
                </div>
            @endforeach
        </div>
    @endif
</body>
</html>
