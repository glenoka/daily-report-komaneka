<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guest Follow Up – {{ \Carbon\Carbon::parse($sheet->follow_up_date)->format('d M Y') }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        @page {
            size: A4 landscape;
            margin: 2.5cm 2cm 2cm 2cm;
        }

        html, body {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 6.5pt;
            color: #1a1a1a;
            line-height: 1.15;
        }

        /* ── Header ── */
        .header {
            border-bottom: 1pt solid #1a1a1a;
            padding-bottom: 2pt;
            margin-bottom: 3pt;
            width: 100%;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        .header-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
            background: transparent !important;
        }
        .hotel-name { font-size: 9pt; font-weight: bold; letter-spacing: 0.2pt; }
        .doc-title  { font-size: 6.5pt; font-weight: bold; margin-top: 0.5pt; }
        .doc-date   { font-size: 6.5pt; color: #555; margin-top: 0.5pt; }
        .header-right { text-align: right; font-size: 6pt; color: #666; white-space: nowrap; }

        /* ── Stats ── */
        .stats-row {
            margin-bottom: 3pt;
            font-size: 6pt;
        }
        .stat-pill {
            display: inline-block;
            background: #f0f0f0;
            border: 0.5pt solid #ccc;
            border-radius: 10pt;
            padding: 0.5pt 4pt;
            margin-right: 3pt;
        }
        .stat-warn { background: #fef3c7; border-color: #f59e0b; color: #d97706; }
        .stat-dang { background: #fee2e2; border-color: #ef4444; color: #dc2626; }

        /* ── Room table ── */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4pt;
        }
        table.data-table thead tr {
            background: #1a1a1a;
            color: #fff;
        }
        table.data-table thead th {
            padding: 1.5pt 3pt;
            font-size: 6pt;
            font-weight: bold;
            text-align: left;
            letter-spacing: 0.2pt;
        }
        table.data-table tbody tr {
            border-bottom: 0.4pt solid #d8d8d8;
            page-break-inside: avoid;
        }
        table.data-table tbody tr:nth-child(even) { background: #f8f8f8; }
        table.data-table tbody td {
            padding: 0.8pt 3pt;
            vertical-align: middle;
            font-size: 6.2pt;
            line-height: 1.1;
            word-break: break-word;
        }

        /* Room number column – shrink-wrap tightly to room number + small icon */
        th.room-no,
        td.room-no {
            width: 1%;
            white-space: nowrap;
            padding-right: 6pt !important;
        }
        td.room-no {
            font-weight: bold;
            font-size: 6.8pt;
        }
        .room-label { display: inline-block; }
        .room-warn  { color: #d97706; }
        .room-dang  { color: #dc2626; }

        /* Flag icons inline – text-based for DomPDF compatibility */
        .flag-warn-icon {
            display: inline-block;
            font-size: 7.5pt;
            font-weight: bold;
            color: #d97706;
            margin-left: 2pt;
        }
        .flag-dang-icon {
            display: inline-block;
            font-size: 7.5pt;
            font-weight: bold;
            color: #dc2626;
            margin-left: 2pt;
        }

        /* Note column – takes all remaining width */
        td.note-col {
            width: 99%;
        }
        .empty-note { color: #bbb; font-style: italic; }

        /* ── Special Notes ── */
        .section-title {
            font-size: 6.5pt;
            font-weight: bold;
            border-bottom: 0.7pt solid #1a1a1a;
            padding-bottom: 1pt;
            margin-bottom: 2pt;
            letter-spacing: 0.2pt;
            text-transform: uppercase;
        }
        .sn-item {
            padding: 1pt 0;
            border-bottom: 0.4pt solid #e8e8e8;
            font-size: 6.4pt;
            line-height: 1.12;
        }
        .sn-item:last-child { border-bottom: none; }
        .bullet { color: #555; margin-right: 3pt; }

        /* ── Footer ── */
        .pdf-footer {
            position: fixed;
            bottom: -1.2cm;
            left: 0;
            right: 0;
            font-size: 6pt;
            color: #aaa;
            text-align: right;
            padding-top: 2pt;
            border-top: 0.4pt solid #e0e0e0;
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
            <span class="stat-pill stat-warn"><strong>!</strong> {{ $warns }} Attention</span>
        @endif
        @if($dangers > 0)
            <span class="stat-pill stat-dang"><strong>!!</strong> {{ $dangers }} Urgent</span>
        @endif
    </div>

    <!-- Room table – compact No. Kamar, full-width Note, inline flag icons -->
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
                        <span class="room-label {{ $roomClass }}">{{ $entry->room_number }}</span>
                        @if($entry->flag_warning)
                            <span class="flag-warn-icon">!</span>
                        @endif
                        @if($entry->flag_danger)
                            <span class="flag-dang-icon">!!</span>
                        @endif
                    </td>
                    <td class="note-col">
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
        <div class="section-title">Special Noted</div>
        @foreach($filledNotes as $sn)
            <div class="sn-item">
                <span class="bullet">&bull;</span><span>{{ $sn->content }}</span>
            </div>
        @endforeach
    @endif
</body>
</html>
