<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOMINAL ROLL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #000;
            font-size: 12px;
            line-height: 1.2;
        }

        .form-container {
            max-width: 100%;
            margin: 0 auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-direction: row;
            flex-wrap: wrap;
        }

        .header-section > div {
            margin: 10px;
            font-weight: bold;
            font-size: 14px;
        }

        .left-details, .right-details {
            width: 48%;
        }

        .detail-row {
            display: flex;
            margin-bottom: 8px;
            align-items: center;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .detail-label {
            font-weight: bold;
            min-width: 120px;
            margin-right: 10px;
        }

        .detail-value {
            border-bottom: none;
            min-width: 150px;
            padding: 2px 5px;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: left;
            font-size: 10px;
        }

        .main-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .sr-no {
            width: 5%;
            text-align: center;
        }

        .name-col {
            width: 20%;
        }

        .father-husband-col {
            width: 18%;
        }

        .gender-col {
            width: 8%;
            text-align: center;
        }

        .age-col {
            width: 5%;
            text-align: center;
        }

        .address-col {
            width: 25%;
        }

        .mobile-col {
            width: 19%;
        }

        .footer-section {
            margin-top: 20px;
        }

        .note-section {
            margin-bottom: 15px;
            font-size: 11px;
        }

        .summary-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .summary-item {
            display: flex;
            align-items: center;
        }

        .summary-label {
            font-weight: bold;
            margin-right: 10px;
        }

        .summary-value {
            border-bottom: 1px solid #000;
            min-width: 50px;
            padding: 2px 5px;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .signature-block {
            width: 45%;
        }

        .signature-title {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            height: 30px;
            margin-bottom: 10px;
        }

        .signature-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .signature-detail {
            display: flex;
            align-items: center;
        }

        .signature-detail-label {
            font-weight: bold;
            margin-right: 5px;
        }

        .signature-detail-value {
            border-bottom: 1px solid #000;
            min-width: 80px;
            padding: 2px 5px;
        }

        .functionary-info {
            font-size: 10px;
            margin-bottom: 10px;
        }

        @media print {
            body {
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
<div class="form-container">
    <!-- Header Section -->
    <div class="header-section">
        <div>RSSB</div>
        <div>SATSANG CENTRES IN INDIA</div>
        <div>NOMINAL ROLL SEWA JATHA</div>
        <div>SCI/2020/84</div>
    </div>

    <!-- Details Section -->
    <div class="details-section">
        <div class="left-details">
            <div class="detail-row">
                <div class="detail-label" style="margin-right: 6px;">NAME OF SATSANG:</div>
                <div class="detail-value">{{ $nominalRoll->name_of_satsang_place ?? 'JALANDHAR-1' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">NAME OF JATHEDAR:</div>
                <div class="detail-value">{{ $nominalRoll->jathedar_name ?? '' }}</div>
                <div class="detail-label">AREA:</div>
                <div class="detail-value">{{ $nominalRoll->area ?? 'JALANDHAR' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">TYPE OF VEHICLE:</div>
                <div class="detail-value">{{ $nominalRoll->type_of_vehicle ?? '' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">PLACE OF SEWA:</div>
                <div class="detail-value">{{ $nominalRoll->place_of_sewa ?? '' }}</div>
            </div>
        </div>

        <div class="right-details">

            <div class="detail-row">
                <div class="detail-label">ZONE:</div>
                <div class="detail-value">{{ $nominalRoll->zone ?? '1' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">NAME OF DRIVER:</div>
                <div class="detail-value">{{ $nominalRoll->driver_name ?? '' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">VEHICLE No.:</div>
                <div class="detail-value">{{ $nominalRoll->vehicle_number ?? '' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">DURATION OF SEWA:</div>
                <div class="detail-value">{{ $nominalRoll->sewa_start_date ?? '03/10/2025' }}
                    To {{ $nominalRoll->sewa_end_date ?? '03/10/2025' }}</div>
            </div>
        </div>
    </div>

    <!-- Main Table -->
    <table class="main-table">
        <thead>
        <tr>
            <th class="sr-no">SR. No</th>
            <th class="name-col">NAME OF SEWADAR/SEWADARNI</th>
            <th class="father-husband-col">FATHER'S/HUSBAND'S NAME</th>
            <th class="gender-col">MALE/FEMALE</th>
            <th class="age-col">AGE</th>
            <th class="address-col">R/O VILLAGE / TOWN LOCALITY / DISTRICT</th>
            <th class="mobile-col">MOBILE NO.</th>
        </tr>
        </thead>
        <tbody>
        @for($i = 1; $i <= 23; $i++)
            <tr>
                <td class="sr-no">{{ $i }}</td>
                <td class="name-col"></td>
                <td class="father-husband-col"></td>
                <td class="gender-col"></td>
                <td class="age-col"></td>
                <td class="address-col"></td>
                <td class="mobile-col"></td>
            </tr>
        @endfor
        </tbody>
    </table>

    <!-- Footer Section -->
    <div class="footer-section">
        <div class="note-section">
            <strong>Note:</strong> THE IDENTITY, AGE AND PHYSICAL FITNESS OF EACH SEWADAR IS HEREBY CONFIRMED.
        </div>

        <div class="summary-section">
            <div class="summary-item">
                <div class="summary-label">Male:</div>
                <div class="summary-value"></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Female:</div>
                <div class="summary-value"></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total:</div>
                <div class="summary-value"></div>
            </div>
        </div>

        <div class="signature-section">
            <div class="signature-block">
                <div class="signature-title">(SIGNATURE OF JATHEDAR)</div>
                <div class="signature-line"></div>
                <div class="signature-details">
                    <div class="signature-detail">
                        <div class="signature-detail-label">DATE:</div>
                        <div class="signature-detail-value"></div>
                    </div>
                    <div class="signature-detail">
                        <div class="signature-detail-label">CONTACT NO:</div>
                        <div class="signature-detail-value"></div>
                    </div>
                </div>
            </div>

            <div class="signature-block">
                <div class="functionary-info">
                    <div>Rajan Arora</div>
                    <div>Secretary, Jalandhar-1,</div>
                    <div>Area-Jalandhar-A</div>
                </div>
                <div class="signature-title">(SIGNATURE OF FUNCTIONARY)</div>
                <div class="signature-line"></div>
                <div class="signature-details">
                    <div class="signature-detail">
                        <div class="signature-detail-label">DATE:</div>
                        <div class="signature-detail-value">01/10/2025</div>
                    </div>
                    <div class="signature-detail">
                        <div class="signature-detail-label">CONTACT NO:</div>
                        <div class="signature-detail-value">98150-03451, 98158-34582</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
