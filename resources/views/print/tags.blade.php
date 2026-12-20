<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Étiquette Cintre {{ $order->ticket_number }}</title>
    @php
        $format = request('format', 'standard');
        $isCompact = $format === 'compact' || $format === '45x20' || $format === '40x20';
        $defaultOffset = $isCompact ? 3 : 2;
        $topOffset = intval(request('offset', $defaultOffset));
        $tagWidth = $isCompact ? '40mm' : '45mm';
        $tagHeight = $isCompact ? '20mm' : '34mm';
        $isPreview = request('preview');
    @endphp
    <style>
        @page {
            size: {{ $tagWidth }} {{ $tagHeight }};
            margin: 0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            font-weight: 900 !important;
        }
        html, body {
            width: {{ $tagWidth }};
            max-width: {{ $tagWidth }};
            @if(!$isPreview)
            height: {{ $tagHeight }};
            max-height: {{ $tagHeight }};
            overflow: hidden;
            @endif
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            color: #000 !important;
            font-family: Arial, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, sans-serif;
        }
        .tag-wrapper {
            width: {{ $isCompact ? '39mm' : '43mm' }};
            margin: 0 auto;
            padding-top: {{ $isPreview ? ($isCompact ? '1' : '4') : $topOffset }}mm;
            padding-left: 0.5mm;
            padding-right: 0.5mm;
            text-align: center;
        }
        .tag-card {
            border: {{ $isCompact ? 'none' : '2px solid #000' }};
            padding: {{ $isCompact ? '0' : '2mm 3mm' }};
            border-radius: {{ $isCompact ? '0' : '4px' }};
            background: #fff;
            color: #000;
            height: calc({{ $tagHeight }} - {{ $isPreview ? ($isCompact ? '1' : '4') : $topOffset }}mm);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: stretch;
            box-sizing: border-box;
        }
        .ticket-number-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
        }
        .ticket-number {
            background: #fff;
            color: #000;
            font-size: {{ $isCompact ? '36px' : '26px' }};
            font-weight: 900;
            letter-spacing: {{ $isCompact ? '0.5px' : '2px' }};
            line-height: 0.95;
            text-align: center;
            width: 100%;
            font-family: Arial, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, sans-serif;
        }
        .footer-line {
            font-size: {{ $isCompact ? '8.5px' : '8px' }};
            font-weight: 900;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #000;
            border-top: 1px dashed #000;
            padding-top: {{ $isCompact ? '0.8mm' : '1.5mm' }};
            margin-top: {{ $isCompact ? '1mm' : '0' }};
            width: 100%;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            @page {
                margin: 0mm !important;
                size: {{ $isCompact ? '30mm 20mm' : '30mm 20mm' }};
            }
            html, body {
                width: 30mm !important;
                max-width: 30mm !important;
                height: 20mm !important;
                max-height: 20mm !important;
                overflow: hidden !important;
                background: #fff !important;
                color: #000 !important;
            }
            .tag-wrapper {
                width: 30mm !important;
                max-width: 30mm !important;
                height: 20mm !important;
                max-height: 20mm !important;
                margin: 0 auto !important;
                padding: 0.5mm !important;
                page-break-after: always !important;
                break-after: page !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                box-sizing: border-box !important;
            }
            .tag-wrapper:last-child {
                page-break-after: avoid !important;
                break-after: avoid !important;
            }
            .tag-card {
                width: 100% !important;
                height: 19mm !important;
                border: 2px solid #000 !important;
                padding: 0.5mm 1mm !important;
                box-sizing: border-box !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                align-items: center !important;
            }
            .ticket-number {
                font-size: 24px !important;
                margin-top: 1mm !important;
            }
            .footer-line {
                font-size: 8px !important;
                border-top: 1px dashed #000 !important;
                padding-top: 0.5mm !important;
            }
        }
        .print-btn-container {
            position: fixed;
            bottom: 6px;
            right: 6px;
            z-index: 100;
        }
        .print-btn {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 11px;
            cursor: pointer;
            box-shadow: 0 3px 5px rgba(0,0,0,0.25);
        }
    </style>
</head>
<body>
    @if(!$isPreview)
    <div class="print-btn-container no-print">
        <button onclick="window.print()" class="print-btn">Imprimer</button>
    </div>
    @endif

    @php
        $tagList = (!empty($tags) && count($tags) > 0) ? $tags : [1];
        $totalTagsCount = count($tagList);
    @endphp

    @foreach($tagList as $index => $tagItem)
        <div class="tag-wrapper">
            <div class="tag-card">
                <div class="ticket-number-container">
                    <div class="ticket-number">{{ $order->ticket_number }}</div>
                </div>

                <div class="footer-line">
                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 45mm;">
                        Client: <b>{{ $order->client ? $order->client->name : 'Passage' }}</b>
                    </span>
                    @if($totalTagsCount > 1)
                        <span style="font-size: 10px; font-weight: 900; background: #000; color: #fff; padding: 1px 4px; border-radius: 2px; margin: 0 2px;">
                            {{ $index + 1 }}/{{ $totalTagsCount }}
                        </span>
                    @endif
                    <span>{{ $order->order_date ? $order->order_date->format('d/m/Y') : '' }}</span>
                </div>
            </div>
            @if($index < $totalTagsCount - 1)
            <!-- Avance papier optimale pour la découpe entre chaque étiquette cintre -->
            <div style="height: 12mm; width: 100%; clear: both;"></div>
            @endif
        </div>
    @endforeach

    <!-- Auto Print Script -->
    <script>
        const isElectron = navigator.userAgent.toLowerCase().includes('electron') || !!window.posDesktop;
        if (window.self === window.top && !isElectron) {
            window.addEventListener('afterprint', () => {
                setTimeout(() => {
                    if (window.history.length === 1) {
                        window.close();
                    }
                }, 500);
            });
        }
        @if(request('autoprint'))
            if (window.self === window.top && !isElectron) {
                window.addEventListener('DOMContentLoaded', () => {
                    setTimeout(() => {
                        window.focus();
                        window.print();
                    }, 300);
                });
            }
        @endif
    </script>
</body>
</html>
