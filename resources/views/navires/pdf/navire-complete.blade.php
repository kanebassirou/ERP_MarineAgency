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
    <!-- Global Header -->
    <header class="dompdf-header">
        <div class="company-info">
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

        <div class="report-info">
            <div class="report-box">
                <div class="report-title">
                    Rapport° : SOF/011-057/25/MIT
                </div>
                <div style="font-size: 9px">Page <span class="pagenum"></span></div>
            </div>
            <div class="location-info">Lomé,</div>
        </div>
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
        <!-- Main Title -->
        <div class="main-title">
            <div class="title-large">CONSTATATION DES FAITS</div>
            <div class="title-dates">
                Du 01 / 06 / 2025 au 08 / 07 / 2025
            </div>
            <div class="title-ship">Au nom de KANIS COMMODITIES</div>
        </div>

        <!-- Port Information -->
        <div class="port-info">
            PORT : PORT DE LOMÉ, TOGO<br />
            BERTH No : 6 & 5<br />
            VOYAGE N° : 613
        </div>

        <!-- Ship Information Section -->
        <div class="ship-info-section">
            <div class="section-title">
                RENSEIGNEMENTS SUR<br />LE NAVIRE :
            </div>

            <div class="ship-details">
                <div class="ship-left">
                    <div class="detail-line">
                        <span class="detail-label">NOM DU NAVIRE</span>
                        M.V. "STARLIGHT"
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">TYPE</span>
                        Vraquier
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">PORT D'IMMATRICULATION</span>
                        Monrovia
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">PAVILLON</span>
                        Libéria
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">INDICATIF D'APPEL</span>
                        5LMTS
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">NUMÉRO OMI</span>
                        9519339
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">MMSI</span>
                        636023445
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">NUMÉRO OFFICIEL</span>
                        23445
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">L.O. A</span>
                        189.990 m
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">NOM DU CAPITAINE</span>
                        Capitaine TATSYUK Oleg
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">EMAIL</span>
                        starlight@skyfile.com
                    </div>
                    <div class="detail-line">
                        <span class="detail-label">TÉLÉPHONE</span>
                        +30 211 1998368 / +47 24037223
                    </div>
                </div>

                <div class="ship-right">
                    <div class="detail-line">
                        <span class="detail-label">Chiffres d'arrivée</span>
                    </div>
                    <div class="detail-line">
                        Soutes :
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;FO
                        : 605,84 mt
                    </div>
                    <div class="detail-line">
                        Drafts :
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;AV
                        : 10,91 m
                    </div>
                    <div class="detail-line">
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;DO
                        : 134,78 mt
                    </div>
                    <div class="detail-line">
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;AFT
                        : 11,30 m
                    </div>
                    <div class="detail-line">
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;FW
                        : 266 mt
                    </div>
                </div>
            </div>
        </div>

        <!-- FICHE HORAIRE Section -->
        <div class="schedule-section">
            <div class="schedule-title">FICHE HORAIRE</div>
            <div class="schedule-date">Dimanche 01 juin 2025</div>

            <div class="schedule-entry">
                <span class="time-bold">15:00</span> : EOSP
            </div>
            <div class="schedule-entry">
                <span class="time-bold">16:45 HF</span> : NOR présenté à la
                station de pilotage d'arrivée
            </div>
            <div class="schedule-entry">
                <span class="time-bold">16:49</span> : Accepté
            </div>
            <div class="schedule-entry">
                <span class="time-bold">01:00 à 09:10</span> : Pluie
            </div>
            <div class="schedule-entry">
                <span class="time-bold">08:00</span> : Levée de l'ancre
            </div>
            <div class="schedule-entry">
                <span class="time-bold">09:15</span> : Pilote à bord 09:15 :
            </div>
            <div class="schedule-entry">Première ligne à terre 10:30 :</div>
            <div class="schedule-entry">
                <span class="time-bold">10:35</span> : Passerelle gréée
            </div>
            <div class="schedule-entry">
                <span class="time-bold">11:00</span> : Libre pratique
                accordée - drapeau jaune abaissé
            </div>
            <div class="schedule-entry">
                <span class="time-bold">11:00</span> : Agent à bord - NOR
                remis à l'agent // Autorités portuaires à bord - Réunion
                avec le capitaine du MV STARLIGHT pour les formalités
                opérationnelles
            </div>
            <div class="schedule-entry">
                Préparation de l'équipement pour la manutention de la
                cargaison déclarée et achevée 13:25 : Ouverture partielle de
                la cale n°5 pour inspection
            </div>
            <div class="schedule-entry">
                <span class="time-bold">13:30</span> : Ouverture partielle
                de la cale n°4 13:35
            </div>
            <div class="schedule-entry">
                : Début de l'inspection dans la cale n° 5
            </div>

            <div>
                <div class="schedule-date">Jeudi 05 juin 2025</div>
                <div class="schedule-entry">
                    <span class="time-bold">00:50</span> : Déchargement en
                    cours - cales 1, 2, 4 & 5 - grues 1 à 4 03:00 :
                    Déchargement arrêté en raison d'une menace de pluie avec
                    bruine 03:05-03:15 : Fermeture des cales 1, 2, 4 et 5
                </div>
            </div>
        </div>

        <!-- ÉTAT JOURNALIER Section -->
        <div class="daily-status-section">
            <div class="daily-status-title">
                ÉTAT JOURNALIER POUR LES DERNIÈRES 24 HEURES le 05 / 06 /
                2025 (07:00 à 07:00)
            </div>

            <!-- Manifest Section -->
            <div class="manifest-section">
                <div class="manifest-title">
                    QUANTITÉ FAISANT L'OBJET D'UN MANIFESTAT
                </div>
                <div class="quantity-line">
                    Total : 1.346.000 sacs (47.450.000 MT)
                </div>
                <div class="total-line">
                    • Sacs de 25 kg : 794.000 sacs (19.850.000 MT)
                </div>
                <div class="total-line">
                    • Sacs de 50 kg : 552.000 sacs (27.600.000 MT)
                </div>
            </div>

            <!-- Discharged Section -->
            <div class="section-subtitle">DÉCHARGEMENT QUOTIDIEN</div>
            <div class="cargo-detail">
                • Sacs de 25 kg : 46.450 sacs (1.161,250 MT)
            </div>
            <div class="cargo-detail">
                • Sacs de 50 kg : 10.244 sacs (512,200 MT)
            </div>
            <div class="cargo-detail">
                •
                <span class="text-bold">Total journalier déchargé (TDD) : 56.694 sacs
                    (1.673,450 MT)</span>
                Décharge cumulée :
            </div>
            <div class="cargo-detail">
                • Total décharge précédent : 19.173 sacs (532,950 MT)
            </div>
            <div class="cargo-detail">
                •
                <span class="text-bold">Cumul à ce jour : 75.867 sacs (2.206,400 MT)</span>
                Reste à bord (rob)
            </div>

            <!-- Remaining Section -->
            <div class="section-subtitle">RESTANT À BORD (ROB)</div>
            <div class="cargo-detail">
                • Total restant : 1.270.133 sacs (45.243.600 MT)
            </div>
            <div class="cargo-detail">
                • Sacs de 25 kg : 730.522 sacs (18.263.050 MT)
            </div>
            <div class="cargo-detail">
                • Sacs de 50 kg : 539.611 sacs (26.980.550 MT)
            </div>
        </div>

        <!-- Observations Section -->
        <div class="observations-section">
            <div class="observations-title">
                OBSERVATIONS/REMARQUES OPERATIONNELLES :
            </div>
            <div class="observation-item">
                - &nbsp;&nbsp;&nbsp;&nbsp; Retard dû à un événement imprévu
                : <span class="text-bold">Lorem ipsum dolor sit amet</span>
            </div>
            <div class="observation-item">
                - &nbsp;&nbsp;&nbsp;&nbsp; Retard dû à un événement imprévu
                : <span class="text-bold">Lorem ipsum dolor sit amet</span>
            </div>
            <div class="observation-item">
                - &nbsp;&nbsp;&nbsp;&nbsp; Retard dû à un événement imprévu
                : <span class="text-bold">Lorem ipsum dolor sit amet</span>
            </div>
            <div class="observation-item">
                - &nbsp;&nbsp;&nbsp;&nbsp; Retard dû à un événement imprévu
                : <span class="text-bold">Lorem ipsum dolor sit amet</span>
            </div>
            <div class="observation-item">
                - &nbsp;&nbsp;&nbsp;&nbsp; Retard dû à un événement imprévu
                : <span class="text-bold">Lorem ipsum dolor sit amet</span>
            </div>
        </div>
    </div>
</body>

</html>
