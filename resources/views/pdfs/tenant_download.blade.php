<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Information - {{ $tenant->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #3a4166;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #3a4166;
            margin-bottom: 5px;
            font-size: 24px;
        }
        .header .subtitle {
            color: #566a7f;
            font-size: 14px;
        }
        .logo {
            height: 60px;
            margin-bottom: 10px;
        }
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #f8f9fa;
            color: #3a4166;
            padding: 5px 10px;
            font-weight: bold;
            border-left: 4px solid #696cff;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .info-table td {
            padding: 8px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        .info-table .label {
            font-weight: bold;
            width: 30%;
            color: #566a7f;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #82868b;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .signature-area {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #ddd;
        }
        .signature-line {
            width: 200px;
            border-top: 1px solid #333;
            margin: 40px 0 5px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        @if(file_exists(public_path('storage/logo.png')))
            <img src="{{ public_path('storage/logo.png') }}" class="logo" alt="Company Logo">
        @endif
        <h1>Tenant Information</h1>
        <div class="subtitle">{{ config('app.name') }} • {{ date('F j, Y') }}</div>
    </div>

    <!-- Tenant Details -->
    <div class="section">
        <div class="section-title">Tenant Profile</div>
        <table class="info-table">
            <tr>
                <td class="label">Tenant ID</td>
                <td>{{ $tenant->id }}</td>
            </tr>
            <tr>
                <td class="label">Full Name</td>
                <td>{{ $tenant->name }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>
                    <span class="status-badge" style="background-color: {{ $tenant->status === 'active' ? '#28c76f1a' : ($tenant->status === 'inactive' ? '#82868b1a' : '#ff9f431a') }}; color: {{ $tenant->status === 'active' ? '#28c76f' : ($tenant->status === 'inactive' ? '#82868b' : '#ff9f43') }};">
                        {{ ucfirst($tenant->status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="label">Nickname</td>
                <td>{{ $tenant->nickname ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Gender</td>
                <td>{{ ucfirst($tenant->gender) }}</td>
            </tr>
            <tr>
                <td class="label">Assigned Room</td>
                <td>
                    {{ $tenant->room->name }}
                    <span class="status-badge" style="background-color: {{ $tenant->room->status === 'occupied' ? '#28c76f1a' : '#ff9f431a' }}; color: {{ $tenant->room->status === 'occupied' ? '#28c76f' : '#ff9f43' }};">
                        {{ ucfirst($tenant->room->status) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Contact Information -->
    <div class="section">
        <div class="section-title">Contact Information</div>
        <table class="info-table">
            <tr>
                <td class="label">Phone Number</td>
                <td>{{ $tenant->phone }}</td>
            </tr>
            <tr>
                <td class="label">Alternative Phone</td>
                <td>{{ $tenant->alt_phone ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Email Address</td>
                <td>{{ $tenant->email ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <!-- Address Information -->
    <div class="section">
        <div class="section-title">Address Information</div>
        <table class="info-table">
            <tr>
                <td class="label">Country</td>
                <td>{{ $tenant->country }}</td>
            </tr>
            <tr>
                <td class="label">Region</td>
                <td>{{ $tenant->region }}</td>
            </tr>
            <tr>
                <td class="label">City/Town</td>
                <td>{{ $tenant->city }}</td>
            </tr>
            <tr>
                <td class="label">GPS Address</td>
                <td>{{ $tenant->gps_address ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <!-- Guardian Information -->
    <div class="section">
        <div class="section-title">Guardian/Relative Information</div>
        <table class="info-table">
            <tr>
                <td class="label">Full Name</td>
                <td>{{ $tenant->guardian_name }}</td>
            </tr>
            <tr>
                <td class="label">Relationship</td>
                <td>{{ $tenant->guardian_relation }}</td>
            </tr>
            <tr>
                <td class="label">Gender</td>
                <td>{{ ucfirst($tenant->guardian_gender) }}</td>
            </tr>
            <tr>
                <td class="label">Phone Number</td>
                <td>{{ $tenant->guardian_phone }}</td>
            </tr>
            <tr>
                <td class="label">Alternative Phone</td>
                <td>{{ $tenant->guardian_alt_phone ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <!-- Additional Information -->
    <div class="section">
        <div class="section-title">System Information</div>
        <table class="info-table">
            <tr>
                <td class="label">Date Created</td>
                <td>{{ $tenant->created_at->format('F j, Y h:i A') }}</td>
            </tr>
            <tr>
                <td class="label">Last Updated</td>
                <td>{{ $tenant->updated_at->format('F j, Y h:i A') }}</td>
            </tr>
        </table>
    </div>

    <!-- Signature Area -->
    <!-- <div class="signature-area">
        <div style="float: left; width: 45%;">
            <div class="signature-line"></div>
            <div>Tenant Signature</div>
        </div>
        <div style="float: right; width: 45%;">
            <div class="signature-line"></div>
            <div>Property Manager Signature</div>
        </div>
        <div style="clear: both;"></div>
    </div> -->

    <!-- Footer -->
    <div class="footer">
        <p>This document was generated automatically on {{ date('F j, Y \a\t h:i A') }} by {{ config('app.name') }}</p>
        <p>Confidential - For authorized use only</p>
    </div>
</body>
</html>