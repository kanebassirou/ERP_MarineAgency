<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <title>Constatation des Faits - STARLIGHT</title>
    <style>
        @page {
            margin: 150px 25px;
            margin-bottom: 80px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
            background: #fff;
        }

        header.dompdf-header {
            position: fixed;
            top: -120px;
            left: 0;
            right: 0;
            height: 60px;
            text-align: center;
        }

        footer.dompdf-footer {
            position: fixed;
            bottom: -40px;
            left: 0;
            right: 0;
            height: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .pagenum:before {
            content: counter(page);
        }

        .page {
            width: 100%;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #eee;
        }

        .company-info {
            border: 1px solid #0066cc;
            padding: 8px;
            border-radius: 4px;
            background: #e6f3ff;
            width: 65%;
            display: inline-block;
            vertical-align: top;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 3px;
        }

        .company-tagline {
            font-size: 9px;
            font-style: italic;
            margin-bottom: 4px;
            color: #333;
        }

        .company-details {
            font-size: 9px;
            color: #444;
        }

        .report-info {
            text-align: right;
            width: 30%;
            display: inline-block;
            vertical-align: top;
        }

        .report-box {
            border: 1px solid #333;
            padding: 6px;
            background: #f0f0f0;
            margin-bottom: 8px;
            border-radius: 2px;
        }

        .report-title {
            font-size: 12px;
            font-weight: bold;
            color: #333;
        }

        .location-info {
            font-size: 10px;
            margin-top: 8px;
            font-weight: 500;
            color: #555;
        }

        .main-title {
            text-align: center;
            margin: 15px 0 12px 0;
            padding: 8px;
            background: #e8f4ff;
            border-radius: 4px;
            border-left: 4px solid #0066cc;
        }

        .title-large {
            font-size: 18px;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 4px;
        }

        .title-dates {
            font-size: 13px;
            margin-bottom: 4px;
            color: #333;
            font-weight: 500;
        }

        .title-ship {
            font-size: 13px;
            font-weight: bold;
            color: #0066cc;
        }

        .port-info {
            text-align: center;
            font-size: 11px;
            margin: 12px 0;
            font-weight: bold;
            padding: 6px;
            background: #fff3c4;
            border-radius: 2px;
            border: 1px solid #e0c068;
        }

        .ship-info-section {
            margin: 12px 0;
            padding: 8px;
            background: #f0f0f0;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
            border-bottom: 1px solid #0066cc;
            padding-bottom: 3px;
            display: inline-block;
        }

        .ship-details {
            width: 100%;
        }

        .ship-left,
        .ship-right {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }

        .detail-line {
            margin-bottom: 2px;
            font-size: 10px;
            padding: 1px 0;
        }

        .detail-label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
            color: #555;
        }

        .text-bold {
            font-weight: bold;
        }

        .schedule-section {
            margin: 12px 0;
            padding: 8px;
            background: #f0f8f0;
            border-radius: 4px;
        }

        .schedule-title {
            font-size: 13px;
            font-weight: bold;
            color: #2e7d32;
            margin-bottom: 4px;
        }

        .schedule-date {
            font-size: 11px;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 8px;
            padding: 2px 6px;
            background: #fff;
            border-radius: 2px;
            display: inline-block;
        }

        .schedule-entry {
            margin-bottom: 2px;
            font-size: 10px;
            padding: 2px 0;
        }

        .time-bold {
            font-weight: bold;
            background: #e3f2fd;
            padding: 1px 3px;
            border-radius: 2px;
        }

        .daily-status-section {
            margin: 12px 0;
            padding: 8px;
            background: #ffe0b2;
            border-radius: 4px;
        }

        .daily-status-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .manifest-section {
            margin: 8px 0;
            padding: 6px;
            border-radius: 2px;
            border: 1px solid #ff9800;
        }

        .manifest-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 4px;
            text-decoration: underline;
        }

        .quantity-line,
        .total-line,
        .cargo-detail {
            margin-bottom: 2px;
            font-size: 10px;
            padding: 1px 0;
        }

        .section-subtitle {
            font-size: 11px;
            font-weight: bold;
            margin: 10px 0 4px 0;
            border-bottom: 1px solid #ffab91;
            padding-bottom: 2px;
        }

        .observations-section {
            margin: 12px 0;
            padding: 8px;
            background: #bbdefb;
            border-radius: 4px;
            border-left: 2px solid #2196f3;
        }

        .observations-title {
            font-size: 12px;
            font-weight: bold;
            color: #0d47a1;
            text-decoration: underline;
            margin-bottom: 8px;
        }

        .observation-item {
            margin-bottom: 4px;
            font-size: 10px;
            padding: 3px 0;
        }

        .footer-section {
            border-top: 1px solid #e0e0e0;
            padding-top: 8px;
            background: #eeeeee;
            border-radius: 2px;
            padding: 8px;
        }

        .footer-content {
            font-size: 9px;
            text-align: center;
            color: #666;
        }

        .certification-table {
            width: 100%;
            margin-top: 8px;
            border-collapse: collapse;
            background: #fff;
        }

        .certification-table td {
            border: 1px solid #ddd;
            padding: 4px;
            font-size: 8px;
            text-align: center;
            background: #f0f0f0;
        }

        .certification-table td:first-child {
            background: #bbdefb;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- Global Header (with logo) -->
    <header class="dompdf-header">
        @php
            // Path to logo in public/images
            $logoFile = public_path('images/logoMarineAgence.jpg');
            $logoUrl = null;
            $logoData = null;

            if (file_exists($logoFile) && is_readable($logoFile)) {
                // Create a file:// URL with forward slashes (Dompdf prefers forward slashes)
                $logoUrl = 'file:///' . str_replace('\\', '/', $logoFile);

                // Also prepare a base64 fallback in case Dompdf can't load the file:// URL
                try {
                    $contents = file_get_contents($logoFile);
                    if ($contents !== false) {
                        $ext = strtolower(pathinfo($logoFile, PATHINFO_EXTENSION));
                        $mime = in_array($ext, ['jpg','jpeg']) ? 'image/jpeg' : 'image/png';
                        $logoData = 'data:' . $mime . ';base64,' . base64_encode($contents);
                    }
                } catch (\Throwable $e) {
                    // ignore, fallback handled below
                }
            }
        @endphp

        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            <tr>
                <td style="width:90px; vertical-align:top; padding-right:8px;">
                    {{-- Prefer base64 data URI because Dompdf reliably renders embedded data URIs; fallback to file:// URL if needed. --}}
                    @if(!empty($logoData))
                        <!-- DEBUG: using embedded base64 logo -->
                        <img src="{{ $logoData }}" alt="Logo" style="height:64px; display:block;" />
                    @elseif(!empty($logoUrl))
                        <!-- DEBUG: using file URL logo -->
                        <img src="{{ $logoUrl }}" alt="Logo" style="height:64px; display:block;" />
                    @else
                        <!-- DEBUG: no logo available -->
                        <div style="height:64px; display:block;"></div>
                    @endif
                </td>
                <td style="vertical-align:top;">
                    <div class="company-info" style="width:100%; display:inline-block;">
                        <div class="company-name">Marine Intelligence & Trade</div>
                        <div class="company-tagline">
                            Zone portuaire, Port Franc,<br />Face à la DG du P.A.L.,
                            09 BP 9081
                        </div>
                        <div class="company-details">
                            <strong>Tél :</strong> (228) 22277777 / 90878797<br />
                            <strong>Email :</strong> infos@marine-intelligency.com
                            <strong>Site web</strong><br />
                            : www.marine-intelligency.com <em>Insourcé</em> -<br />
                            <em>Satisfaire - Progresser</em>
                        </div>
                    </div>
                </td>
                <td style="width:350px; vertical-align:top; text-align:right;">
                    <div class="report-info">
                        <div class="report-box">
                            <div class="report-title">
                                Rapport° : SOF/011-057/25/MIT
                            </div>
                            <div style="font-size: 9px">Page <span class="pagenum"></span></div>
                        </div>
                        <div class="location-info">Lomé,</div>
                    </div>
                </td>
            </tr>
        </table>
    </header>

    <!-- Global Footer -->
    <footer class="footer-section dompdf-footer">
        <div class="footer-content">
            <div style="font-style: italic; margin-bottom: 10px">
                Marine Intelligence & Trade. L'intelligence maritime au
                service du portuaire
            </div>

            <table class="certification-table">
                <tr>
                    <td>
                        <strong>Référence</strong><br />CAI / MIT /22
                    </td>
                    <td>
                        <strong>Edité par / Date de publication</strong><br />Directeur Général / 02/03/2022
                    </td>
                    <td>
                        <strong>Durée des archives</strong><br />Illimité
                    </td>
                    <td><strong>Date de révision</strong></td>
                </tr>
            </table>
        </div>
    </footer>

    <div class="page">
        <!-- Main Title Section -->
        <div class="main-title">
            <div class="title-large">
                Constatation des Faits
            </div>
            <div class="title-dates">
                @php
                    $firstDate = optional($navire->horaires()->orderBy('date', 'asc')->first())->date;
                    $lastDate = optional($navire->horaires()->orderBy('date', 'desc')->first())->date;
                @endphp
                @if ($firstDate && $lastDate)
                    Du {{ \Carbon\Carbon::parse($firstDate)->format('d/m/Y') }}
                    au {{ \Carbon\Carbon::parse($lastDate)->format('d/m/Y') }}
                @else
                    Dates non disponibles
                @endif
            </div>
            <div class="title-ship">
                Navire : {{ $navire->nom }}
            </div>
        </div>

        <!-- Port Information -->
        <div class="port-info">
            PORT : PORT DE LOMÉ, TOGO<br />
            BERTH No : --- <br />
            VOYAGE N° : ---
        </div>

        <!-- Ship Information Section -->
        <div class="ship-info-section">
            <div class="section-title">Informations sur le navire</div>
            <div class="ship-details">
                <div class="ship-left">
                    <div class="detail-line"><span class="detail-label">Nom :</span> {{ $navire->nom }}</div>
                    <div class="detail-line"><span class="detail-label">Type :</span> {{ $navire->type }}</div>
                    <div class="detail-line"><span class="detail-label">Port d'immatriculation :</span>
                        {{ $navire->port_immatriculation }}</div>
                    <div class="detail-line"><span class="detail-label">Pavillon :</span> {{ $navire->pavillon }}</div>
                    <div class="detail-line"><span class="detail-label">Indicatif d'appel :</span>
                        {{ $navire->indicatif_appel }}</div>
                    <div class="detail-line"><span class="detail-label">Numéro OMI :</span> {{ $navire->numero_omi }}
                    </div>
                    <div class="detail-line"><span class="detail-label">MMSI :</span> {{ $navire->mmsi }}</div>
                    <div class="detail-line"><span class="detail-label">Numéro officiel :</span>
                        {{ $navire->numero_officiel }}</div>
                    <div class="detail-line"><span class="detail-label">Longueur (LOA) :</span> {{ $navire->loa }} m
                    </div>
                </div>
                <div class="ship-right">
                    <div class="detail-line"><span class="detail-label">Capitaine :</span> {{ $navire->nom_capitaine }}
                    </div>
                    <div class="detail-line"><span class="detail-label">Email Capitaine :</span>
                        {{ $navire->email_capitaine }}</div>
                    <div class="detail-line"><span class="detail-label">Téléphone Capitaine :</span>
                        {{ $navire->telephone_capitaine }}</div>
                    <div class="detail-line"><span class="detail-label">Soutes :</span> {{ $navire->soutes }} T</div>
                    <div class="detail-line"><span class="detail-label">FO :</span> {{ $navire->fo }} T</div>
                    <div class="detail-line"><span class="detail-label">DO :</span> {{ $navire->do }} T</div>
                    <div class="detail-line"><span class="detail-label">FW :</span> {{ $navire->fw }} T</div>
                    <div class="detail-line"><span class="detail-label">Tirant d'eau AV :</span>
                        {{ $navire->drafts_av }} m</div>
                    <div class="detail-line"><span class="detail-label">Tirant d'eau AR :</span>
                        {{ $navire->drafts_aft }} m</div>
                </div>
            </div>
            <div class="cargo-info">
                <span class="text-bold">Cargaison totale :</span> {{ $navire->cargaison_totale }} T &nbsp; | &nbsp;
                <span class="text-bold">Cargaison à décharger :</span> {{ $navire->cargaison_decharger }} T
            </div>
        </div>

        {{-- Chronological Section: FICHE HORAIRE, ETAT JOURNALIER, OBSERVATION --}}
        @php
            // Fetch all relevant entries and merge them by date
            $horaires = $navire->horaires()->orderedByDateTime()->get();
            $dailyReports = $navire->dailyStatusReports()->orderBy('report_date', 'asc')->get();
            $observations = $navire->observations()->orderByDateTime()->get();

            // Prepare a flat array of all entries with type and date
            $entries = [];

            foreach ($horaires as $horaire) {
                $entries[] = [
                    'type' => 'horaire',
                    'type_priority' => 1, // Fiche horaire first
                    'date' => $horaire->date,
                    'time' => $horaire->time,
                    'model' => $horaire,
                ];
            }
            foreach ($dailyReports as $report) {
                $entries[] = [
                    'type' => 'daily',
                    'type_priority' => 2, // État journalier second
                    'date' => $report->report_date,
                    'time' => '00:00:00',
                    'model' => $report,
                ];
            }
            foreach ($observations as $observation) {
                $entries[] = [
                    'type' => 'observation',
                    'type_priority' => 3, // Observations third
                    'date' => $observation->entry_date,
                    'time' => $observation->time,
                    'model' => $observation,
                ];
            }

            // Sort all entries by date first, then by type priority, then by time
            usort($entries, function ($a, $b) {
                // First compare dates
                $dateComparison = strcmp($a['date'], $b['date']);
                if ($dateComparison !== 0) {
                    return $dateComparison;
                }

                // If dates are equal, compare by type priority
                $priorityComparison = $a['type_priority'] - $b['type_priority'];
                if ($priorityComparison !== 0) {
                    return $priorityComparison;
                }

                // If both date and priority are equal, compare by time
                return strcmp($a['time'], $b['time']);
            });

            // Group by date for display
            $grouped = [];
            foreach ($entries as $entry) {
                $dateKey = \Carbon\Carbon::parse($entry['date'])->format('d/m/Y');
                $grouped[$dateKey][] = $entry;
            }
        @endphp

        @foreach ($grouped as $dateLabel => $items)
            <div style="margin-top: 24px; margin-bottom: 8px; font-size: 15px; font-weight: bold; color: #0066cc;">
                {{ $dateLabel }}
            </div>
            @php
                // Separate items by type for this date so we can print the section title once
                $horaireItems = array_filter($items, function ($e) { return $e['type'] === 'horaire'; });
                $dailyItems = array_filter($items, function ($e) { return $e['type'] === 'daily'; });
                $obsItems = array_filter($items, function ($e) { return $e['type'] === 'observation'; });
            @endphp

            {{-- FICHE HORAIRE (once per date) --}}
            @if(count($horaireItems) > 0)
                <div class="schedule-section">
                    <div class="schedule-title">FICHE HORAIRE</div>
                    <div class="schedule-date">{{ $dateLabel }}</div>

                    @foreach($horaireItems as $entry)
                        <div class="schedule-entry">
                            <span class="time-bold">{{ $entry['model']->time }}</span>
                            : {{ $entry['model']->getFormattedTypeAttribute() }} - {{ $entry['model']->description }}
                            @if ($entry['model']->location)
                                <br><span style="font-size:9px;color:#555;">Lieu : {{ $entry['model']->location }}</span>
                            @endif
                            @if ($entry['model']->remarks)
                                <br><span style="font-size:9px;color:#555;">Remarques : {{ $entry['model']->remarks }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- ETAT JOURNALIER (once per date) --}}
            @if(count($dailyItems) > 0)
                <div class="daily-status-section">
                    <div class="daily-status-title">ÉTAT JOURNALIER POUR LES DERNIÈRES 24 HEURES - {{ $dateLabel }}</div>

                    @foreach($dailyItems as $entry)
                        <div class="manifest-section">
                            <div class="manifest-title">QUANTITÉ FAISANT L'OBJET D'UN MANIFESTAT</div>
                            <div class="quantity-line">
                                Total : {{ number_format($entry['model']->new_cumulative_sacks, 0, '.', ' ') }} sacs
                                ({{ number_format($entry['model']->new_cumulative_weight, 3, '.', ' ') }} MT)
                            </div>
                            <div class="total-line">
                                • Sacs de 25 kg : {{ number_format($entry['model']->details->where('bag_type', '25')->sum('sacks'), 0, '.', ' ') }} sacs
                                ({{ number_format($entry['model']->details->where('bag_type', '25')->sum('weight'), 3, '.', ' ') }} MT)
                            </div>
                            <div class="total-line">
                                • Sacs de 50 kg : {{ number_format($entry['model']->details->where('bag_type', '50')->sum('sacks'), 0, '.', ' ') }} sacs
                                ({{ number_format($entry['model']->details->where('bag_type', '50')->sum('weight'), 3, '.', ' ') }} MT)
                            </div>
                        </div>
                        <div class="section-subtitle">DÉCHARGEMENT QUOTIDIEN</div>
                        <div class="cargo-detail">
                            • Sacs de 25 kg : {{ number_format($entry['model']->dischargedDetails->where('bag_type', '25')->sum('sacks'), 0, '.', ' ') }} sacs
                            ({{ number_format($entry['model']->dischargedDetails->where('bag_type', '25')->sum('weight'), 3, '.', ' ') }} MT)
                        </div>
                        <div class="cargo-detail">
                            • Sacs de 50 kg : {{ number_format($entry['model']->dischargedDetails->where('bag_type', '50')->sum('sacks'), 0, '.', ' ') }} sacs
                            ({{ number_format($entry['model']->dischargedDetails->where('bag_type', '50')->sum('weight'), 3, '.', ' ') }} MT)
                        </div>
                        <div class="cargo-detail">
                            • <span class="text-bold">Total journalier déchargé (TDD) :</span>
                            {{ number_format($entry['model']->total_discharged_sacks, 0, '.', ' ') }} sacs ({{ number_format($entry['model']->total_discharged_weight, 3, '.', ' ') }} MT)
                        </div>
                        <div class="cargo-detail">
                            • Total décharge précédent : {{ number_format($entry['model']->previous_cumulative_sacks, 0, '.', ' ') }} sacs ({{ number_format($entry['model']->previous_cumulative_weight, 3, '.', ' ') }} MT)
                        </div>
                        <div class="cargo-detail">
                            • <span class="text-bold">Cumul à ce jour :</span> {{ number_format($entry['model']->new_cumulative_sacks, 0, '.', ' ') }} sacs ({{ number_format($entry['model']->new_cumulative_weight, 3, '.', ' ') }} MT)
                        </div>
                        <div class="section-subtitle">RESTANT À BORD (ROB)</div>
                        <div class="cargo-detail">
                            • Total restant : {{ number_format($entry['model']->total_remaining_sacks, 0, '.', ' ') }} sacs ({{ number_format($entry['model']->total_remaining_weight, 3, '.', ' ') }} MT)
                        </div>
                        <div class="cargo-detail">
                            • Sacs de 25 kg : {{ number_format($entry['model']->remainingDetails->where('bag_type', '25')->sum('sacks'), 0, '.', ' ') }} sacs ({{ number_format($entry['model']->remainingDetails->where('bag_type', '25')->sum('weight'), 3, '.', ' ') }} MT)
                        </div>
                        <div class="cargo-detail">
                            • Sacs de 50 kg : {{ number_format($entry['model']->remainingDetails->where('bag_type', '50')->sum('sacks'), 0, '.', ' ') }} sacs ({{ number_format($entry['model']->remainingDetails->where('bag_type', '50')->sum('weight'), 3, '.', ' ') }} MT)
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- OBSERVATIONS (once per date) --}}
            @if(count($obsItems) > 0)
                <div class="observations-section">
                    <div class="observations-title">OBSERVATIONS/REMARQUES OPERATIONNELLES :</div>
                    @foreach($obsItems as $entry)
                        <div class="observation-item">
                            - {{ $entry['model']->getFormattedDateTimeAttribute() }} :
                            <span class="text-bold">{{ $entry['model']->title }}</span>
                            <br>
                            {{ $entry['model']->description }}
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach
    </div>
</body>

</html>
