<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuenta de Cobro {{ $document->doc_number }}</title>
    @php
        $interRegular = str_replace('\\', '/', resource_path('fonts/Inter-Regular.ttf'));
        $interMedium = str_replace('\\', '/', resource_path('fonts/Inter-Medium.ttf'));
        $interSemiBold = str_replace('\\', '/', resource_path('fonts/Inter-SemiBold.ttf'));
        $interBold = str_replace('\\', '/', resource_path('fonts/Inter-Bold.ttf'));
    @endphp
    <style>
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 400;
            src: url('{{ $interRegular }}') format('truetype');
        }
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 500;
            src: url('{{ $interMedium }}') format('truetype');
        }
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 600;
            src: url('{{ $interSemiBold }}') format('truetype');
        }
        @font-face {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 700;
            src: url('{{ $interBold }}') format('truetype');
        }
        @page {
            margin: 0;
        }
        body {
            font-family: 'Inter', 'Helvetica', sans-serif;
            margin: 0;
            padding: 30px 40px 350px 40px;
            color: #18181b;
            background: #ffffff;
        }
        .clear { clear: both; }
        .center-block {
            text-align: center;
        }
        .client-block {
            margin: 32px 0 28px 0;
        }
        .client-name {
            font-size: 18px;
            font-weight: 700;
            color: #111317;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin-bottom: 5px;
        }
        .client-meta {
            font-size: 12px;
            font-weight: 400;
            color: #52525b;
        }
        .payee-block {
            margin: 0 0 28px 0;
        }
        .debe-a-banner {
            text-align: center;
            margin: 0 0 8px 0;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #111317;
            text-transform: uppercase;
        }
        .payee-name {
            font-size: 16px;
            font-weight: 700;
            color: #111317;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin-bottom: 5px;
        }
        .payee-meta {
            font-size: 12px;
            font-weight: 400;
            color: #52525b;
        }
        .amount-block {
            margin: 0 0 38px 0;
        }
        .amount-value {
            font-size: 15px;
            font-weight: 700;
            color: #111317;
            margin-bottom: 5px;
        }
        .amount-words {
            font-size: 12px;
            font-weight: 400;
            color: #52525b;
        }
        .concepto-title {
            font-size: 12px;
            font-weight: 700;
            color: #27272a;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin: 0 0 11px 0;
        }
        .table-shell {
            overflow: hidden;
            border: 1px solid #e4e4e7;
            border-radius: 10px;
            margin-bottom: 12px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
            table-layout: fixed;
        }
        .table.table-modern th {
            text-align: left;
            padding: 12px 12px;
            background: #111317;
            color: #f4f4f5;
            font-size: 8.5px;
            font-weight: 600;
            text-transform: uppercase;
            border-bottom: 0;
            letter-spacing: 0.08em;
        }
        .table.table-modern td {
            padding: 14px 12px;
            border-bottom: 1px solid #f0f1f3;
            font-size: 11.5px;
            color: #18181b;
            word-wrap: break-word;
            vertical-align: middle;
            line-height: 1.4;
        }
        .table.table-modern td.desc-cell {
            vertical-align: top;
        }
        .table.table-modern tbody tr:nth-child(even) {
            background: #fafafa;
        }
        .table.table-modern tbody tr:last-child td {
            border-bottom: 0;
        }
        .table.table-modern tbody tr {
            page-break-inside: avoid;
        }
        .item-index {
            display: inline-block;
            min-width: 22px;
            padding: 3px 6px;
            border-radius: 999px;
            background: #fef2f2;
            color: #dc2626;
            font-size: 9px;
            font-weight: 700;
            text-align: center;
        }
        .item-quantity {
            display: inline-block;
            min-width: 22px;
            padding: 3px 8px;
            border-radius: 6px;
            background: #f4f4f5;
            color: #3f3f46;
            font-size: 10px;
            font-weight: 600;
            text-align: center;
        }
        .footer {
            position: absolute;
            bottom: 16px;
            left: 40px;
            right: 40px;
            text-align: center;
            font-size: 9px;
            color: #a1a1aa;
            border-top: 1px solid #f0f1f3;
            padding-top: 8px;
        }
        .document-summary {
            position: absolute;
            right: 40px;
            bottom: 58px;
            left: 40px;
        }
    </style>
</head>
<body>
    <table style="width: 100%; margin-bottom: 6px; border-bottom: 1px solid #eceef0; padding-bottom: 14px;">
        <tr>
            <td style="width: 50%; vertical-align: middle;">
                @if(file_exists(public_path('img/WEB-Kosta-Black.svg')))
                    <img src="data:image/svg+xml;base64,{{ base64_encode(file_get_contents(public_path('img/WEB-Kosta-Black.svg'))) }}" style="height:40px; width:auto;" alt="Kosta">
                @else
                    <div style="font-size:18px;font-weight:700;color:#111317;letter-spacing:-0.02em;line-height:1;">KOSTA</div>
                    <div style="font-size:8px;color:#71717a;text-transform:uppercase;letter-spacing:0.18em;font-weight:600;">Studio Films</div>
                @endif
            </td>
            <td style="width: 50%; text-align: right; vertical-align: middle;">
                <div style="font-size: 9.5px; font-weight: 600; color: #71717a; text-transform: uppercase; letter-spacing: 0.14em; margin-bottom: 3px;">CUENTA DE COBRO</div>
                <div style="font-size: 23px; font-weight: 700; color: #111317; line-height: 1.1; letter-spacing: -0.02em;">N° {{ $document->doc_number }}</div>
                <div style="font-size: 10.5px; margin-top: 5px; color: #52525b;">
                    <span style="color: #71717a;">Fecha:</span>
                    <span style="font-weight: 600; color: #18181b; margin-left: 4px;">{{ \Carbon\Carbon::parse($document->date)->format('d/m/Y') }}</span>
                    @if($document->due_date)
                        <span style="color: #71717a; margin-left: 10px;">Vence:</span>
                        <span style="font-weight: 600; color: #18181b; margin-left: 4px;">{{ \Carbon\Carbon::parse($document->due_date)->format('d/m/Y') }}</span>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    @php
        $clientTaxId = trim((string) ($document->client->tax_id ?? ''));
        $formattedTaxId = $clientTaxId !== ''
            ? (preg_match('/^nit\b/i', $clientTaxId) ? $clientTaxId : 'NIT: ' . $clientTaxId)
            : null;
    @endphp

    {{-- Quién debe (Cliente) --}}
    <div class="center-block client-block">
        <div class="client-name">{{ $document->client->name }}</div>
        @if($formattedTaxId)
            <div class="client-meta">{{ $formattedTaxId }}</div>
        @endif
    </div>

    {{-- A quién se le debe (Emisor) --}}
    <div class="center-block payee-block">
        <div class="debe-a-banner">DEBE A:</div>
        <div class="payee-name">Yohan Camilo Blanco Rojas</div>
        <div class="payee-meta">CC: 1002196396</div>
    </div>

    {{-- Suma adeudada --}}
    <div class="center-block amount-block">
        <div class="amount-value">La suma de: ${{ number_format($document->total, 0, ',', '.') }} COP</div>
        <div class="amount-words">({{ \App\Support\SpanishAmountInWords::format($document->total) }})</div>
    </div>

    <div class="clear"></div>

    <div class="concepto-title">Por concepto de:</div>

    <div class="table-shell">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">#</th>
                    <th style="width: 46%;">Servicio / Descripción</th>
                    <th style="width: 12%; text-align: center;">Cant.</th>
                    <th style="width: 17%; text-align: right;">P. Unitario</th>
                    <th style="width: 17%; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($document->items as $index => $item)
                    @php
                        $itemSubtotal = (float) $item->subtotal > 0
                            ? (float) $item->subtotal
                            : ((float) $item->quantity * (float) $item->unit_price);
                        $formattedQty = rtrim(rtrim(number_format((float) $item->quantity, 2, '.', ''), '0'), '.');
                    @endphp
                    <tr>
                        <td style="text-align: center;">
                            <span class="item-index">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="desc-cell">
                            <div style="font-weight: 600; color: #111317; font-size: 11.5px;">{{ $item->service_name }}</div>
                            @if($item->description)
                                <div style="font-size: 10px; color: #71717a; margin-top: 3px; line-height: 1.4;">{{ $item->description }}</div>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span class="item-quantity">{{ $formattedQty }}</span>
                        </td>
                        <td style="text-align: right; color: #52525b; font-weight: 500;">${{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td style="text-align: right; font-weight: 700; color: #111317;">${{ number_format($itemSubtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="document-summary">
        @php
            $bancolombiaLogo = file_exists(public_path('img/logos/bancolombia.svg'))
                ? 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('img/logos/bancolombia.svg')))
                : null;
            $nequiLogo = file_exists(public_path('img/logos/nequi.svg'))
                ? 'data:image/svg+xml;base64,' . base64_encode(file_get_contents(public_path('img/logos/nequi.svg')))
                : null;
            $paymentMethodsText = trim((string) (($document->payment_methods ?? null) ?: \App\Models\Document::DEFAULT_PAYMENT_METHODS));
            $paymentLines = preg_split('/\r\n|\r|\n/', $paymentMethodsText) ?: [];
            $extraNoteLines = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', trim((string) ($document->notes ?? ''))) ?: []),
                fn (string $line) => $line !== ''
                    && stripos($line, 'bancolombia') === false
                    && stripos($line, 'nequi') === false
                    && stripos($line, 'cuenta de ahorro para pagos') === false
            ));
        @endphp
        <div style="width: 56%; margin-bottom: 24px; background: #fafafa; border: 1px solid #eceef0; border-left: 3px solid #E63946; padding: 11px 14px; border-radius: 0 8px 8px 0;">
            <div style="font-weight: 700; color: #27272a; margin-bottom: 8px; text-transform: uppercase; font-size: 8.5px; letter-spacing: 0.08em; border-bottom: 1px solid #eceef0; padding-bottom: 5px;">Términos y Formas de Pago</div>
            <div style="font-size: 10px; color: #52525b; line-height: 1.45;">
                @foreach($paymentLines as $line)
                    @php
                        $trimmed = trim($line);
                        $isBancolombia = stripos($trimmed, 'bancolombia') !== false;
                        $isNequi = stripos($trimmed, 'nequi') !== false;
                        preg_match('/[\d\-]{6,}/', $trimmed, $matches);
                        $accountNumber = $matches[0] ?? null;
                    @endphp
                    @if($isBancolombia && $bancolombiaLogo)
                        <table style="border-collapse: collapse; margin-top: 6px;">
                            <tr>
                                <td style="vertical-align: middle; padding-right: 10px;">
                                    <img src="{{ $bancolombiaLogo }}" style="height: 18px; width: auto;" alt="Bancolombia">
                                </td>
                                <td style="vertical-align: middle; font-size: 13.5px; font-weight: 700; color: #111317; letter-spacing: 0.02em;">
                                    {{ $accountNumber ?? $trimmed }}
                                </td>
                            </tr>
                        </table>
                    @elseif($isNequi && $nequiLogo)
                        <table style="border-collapse: collapse; margin-top: 6px;">
                            <tr>
                                <td style="vertical-align: middle; padding-right: 10px;">
                                    <img src="{{ $nequiLogo }}" style="height: 17px; width: auto;" alt="Nequi">
                                </td>
                                <td style="vertical-align: middle; font-size: 13.5px; font-weight: 700; color: #111317; letter-spacing: 0.02em;">
                                    {{ $accountNumber ?? $trimmed }}
                                </td>
                            </tr>
                        </table>
                    @elseif($trimmed !== '')
                        <div style="margin-bottom: 2px;">{{ $trimmed }}</div>
                    @endif
                @endforeach
                @if(count($extraNoteLines) > 0)
                    <div style="margin-top: 8px; padding-top: 6px; border-top: 1px solid #eceef0;">
                        @foreach($extraNoteLines as $noteLine)
                            <div style="margin-bottom: 2px;">{{ $noteLine }}</div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @php
            $signatureImage = file_exists(public_path('img/firma-yohan.png'))
                ? 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('img/firma-yohan.png')))
                : null;
        @endphp

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 58%; vertical-align: bottom; padding-right: 22px;">
                    <div style="width: 255px;">
                        @if($signatureImage)
                            <div style="margin-left: 14px; margin-bottom: -16px; position: relative; z-index: 2;">
                                <img src="{{ $signatureImage }}" style="height: 76px; width: auto; display: block;" alt="Firma Yohan Camilo Blanco Rojas">
                            </div>
                        @endif
                        <div style="border-top: 1px solid #a1a1aa; padding-top: 8px; position: relative; z-index: 1;">
                            <div style="font-size: 11.5px; font-weight: 700; color: #111317; text-transform: uppercase; letter-spacing: 0.02em; margin-bottom: 3px;">Yohan Camilo Blanco Rojas</div>
                            <div style="font-size: 10px; color: #52525b; margin-bottom: 2px;">C.C. 1002196396</div>
                            <div style="font-size: 10px; color: #52525b; margin-bottom: 2px;">Teléfono: 3113894136</div>
                            <div style="font-size: 10px; color: #52525b;">Correo: yohanblaro18@gmail.com</div>
                        </div>
                    </div>
                </td>
                <td style="width: 42%; vertical-align: bottom;">
                    <div style="border: 1px solid #e4e4e7; border-radius: 10px; overflow: hidden;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="padding: 9px 12px; font-size: 11.5px; color: #71717a; border-bottom: 1px solid #f0f1f3;">Subtotal</td>
                                <td style="padding: 9px 12px; font-size: 12px; font-weight: 600; color: #18181b; text-align: right; border-bottom: 1px solid #f0f1f3;">${{ number_format($document->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @if($document->tax > 0)
                                <tr>
                                    <td style="padding: 9px 12px; font-size: 11.5px; color: #71717a; border-bottom: 1px solid #f0f1f3;">IVA (19%)</td>
                                    <td style="padding: 9px 12px; font-size: 12px; font-weight: 600; color: #18181b; text-align: right; border-bottom: 1px solid #f0f1f3;">${{ number_format($document->tax, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td style="padding: 12px 12px; font-weight: 600; color: #d4d4d8; font-size: 10px; letter-spacing: 0.08em; text-transform: uppercase; background: #111317;">TOTAL COP</td>
                                <td style="padding: 12px 12px; font-size: 18px; font-weight: 700; color: #ffffff; text-align: right; background: #111317;">${{ number_format($document->total, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Generado automáticamente por Kosta Studio Films - Documento con validez comercial.
    </div>
</body>
</html>
