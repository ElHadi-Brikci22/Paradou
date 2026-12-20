<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression Complète #{{ $order->ticket_number }}</title>
    <style>
        /* CSS reset & typography */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            font-weight: 900 !important;
        }
        body, table, td, th, div, span, p, a, button, h1, h2, h3 {
            font-weight: 900 !important;
        }

        /* Screen Preview Styling */
        @media screen {
            html {
                background: #0f172a;
                overflow-y: scroll !important;
                scrollbar-width: thin;
                scrollbar-color: #64748b #0f172a;
            }
            body {
                background: #0f172a;
                color: #000;
                min-height: 100vh;
                height: auto !important;
                overflow-y: visible !important;
                margin: 0 !important;
                padding: 68px 15px 40px 15px !important;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                font-family: 'Courier New', Courier, monospace;
            }

            /* Custom Visible Scrollbar (Chrome, Edge, Safari, Opera) */
            ::-webkit-scrollbar {
                width: 14px !important;
                height: 14px !important;
                display: block !important;
            }
            ::-webkit-scrollbar-track {
                background: #0f172a !important;
                border-left: 1px solid rgba(255, 255, 255, 0.12) !important;
            }
            ::-webkit-scrollbar-thumb {
                background: #475569 !important;
                border-radius: 7px !important;
                border: 3px solid #0f172a !important;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #64748b !important;
            }
            ::-webkit-scrollbar-thumb:active {
                background: #94a3b8 !important;
            }

            @if(request('preview'))
                .preview-toolbar { display: none !important; }
                html {
                    background: #ffffff !important;
                    overflow-y: scroll !important;
                    scrollbar-width: thin !important;
                    scrollbar-color: #94a3b8 #f1f5f9 !important;
                }
                body { 
                    padding: 8px 10px 30px 10px !important; 
                    background: #ffffff !important; 
                    min-height: 100% !important;
                    height: auto !important;
                    overflow-y: visible !important;
                    width: 100% !important;
                    max-width: 100% !important;
                    display: block !important;
                }
                .page-block {
                    box-shadow: none !important;
                    padding: 2mm 1mm !important;
                    width: 100% !important;
                    max-width: 100% !important;
                }
                ::-webkit-scrollbar {
                    width: 8px !important;
                    display: block !important;
                }
                ::-webkit-scrollbar-track {
                    background: #f1f5f9 !important;
                    border: none !important;
                }
                ::-webkit-scrollbar-thumb {
                    background: #94a3b8 !important;
                    border-radius: 4px !important;
                    border: none !important;
                }
                ::-webkit-scrollbar-thumb:hover {
                    background: #64748b !important;
                }
            @endif
            .preview-toolbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: 52px;
                background: rgba(15, 23, 42, 0.96);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border-bottom: 1px solid rgba(255, 255, 255, 0.12);
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 16px;
                z-index: 99999;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            }
            .toolbar-left, .toolbar-right {
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .toolbar-title {
                color: #f8fafc;
                font-size: 13px;
                font-weight: 700;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .toolbar-btn {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 7px 13px;
                border-radius: 8px;
                font-size: 12px;
                font-weight: 700;
                cursor: pointer;
                text-decoration: none;
                transition: all 0.15s ease;
                border: none;
            }
            .btn-back {
                background: #334155;
                color: #f1f5f9;
            }
            .btn-back:hover {
                background: #475569;
                color: #ffffff;
            }
            .btn-pdf {
                background: #0284c7;
                color: #ffffff;
            }
            .btn-pdf:hover {
                background: #0369a1;
            }
            .btn-print {
                background: #4f46e5;
                color: #ffffff;
                box-shadow: 0 2px 8px rgba(79, 70, 229, 0.35);
            }
            .btn-print:hover {
                background: #4338ca;
            }
            .print-wrapper {
                display: flex;
                flex-direction: column;
                gap: 20px;
                align-items: center;
                width: 100%;
            }
            .page-block {
                background: #ffffff;
                width: 78mm;
                max-width: 100%;
                padding: 6mm 4.5mm 8mm 4.5mm;
                border-radius: 8px;
                box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.1);
            }
        }

        /* Hide elements on print */
        @media print {
            .no-print, .preview-toolbar {
                display: none !important;
            }
            html, body {
                width: 100% !important;
                max-width: 80mm !important;
                margin: 0 !important;
                margin-left: 0 !important;
                padding: 2mm 2mm 2mm 0 !important;
                color: #000 !important;
                background: #fff !important;
                font-family: 'Courier New', Courier, monospace;
            }
            @page {
                margin: 0;
                size: 80mm auto;
            }
            .print-wrapper {
                width: 100% !important;
            }
            .page-block {
                page-break-after: always !important;
                break-after: page !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                border-bottom: none !important;
                padding: 4mm 2mm !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                background: #fff !important;
                width: 100% !important;
                max-width: 80mm !important;
            }
            .ticket-block {
                page-break-after: always !important;
                break-after: page !important;
            }
            .tag-block {
                page-break-after: always !important;
                break-after: page !important;
            }
        }

        /* Ticket & tags styling */
        .page-block {
            padding: 6mm 2mm;
            border-bottom: 2px dashed #000;
        }
        .page-block:last-child {
            border-bottom: none;
        }

        /* Header / text utilities */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 3mm 0;
        }

        /* Ticket specifics */
        .info-section {
            font-size: 11px;
            margin: 3mm 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin: 3mm 0;
        }
        .items-table th, .items-table td {
            text-align: left;
            padding: 1mm 0;
        }
        .item-options {
            font-size: 10px;
            padding-left: 2mm;
            font-style: normal !important;
            font-weight: 900 !important;
            color: #000000 !important;
            line-height: 1.2;
        }
        .totals-section {
            font-size: 11px;
            margin-top: 3mm;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 1mm 0;
        }
        .totals-row.big {
            font-size: 14px;
            font-weight: bold;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 2mm 0;
            margin: 1.5mm 0;
        }
        .footer {
            margin-top: 6mm;
            font-size: 9px;
            line-height: 1.3;
            text-align: center;
        }
        .barcode-text {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 5px;
            margin: 4mm 0 2mm 0;
        }

        .qrcode-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 2mm 0 3mm 0;
        }
        .qrcode-container svg {
            display: block;
            margin: 0 auto;
        }

        /* Tags specifics */
        .tag-block {
            text-align: center;
            padding: 4mm 2mm;
            border-bottom: none !important;
        }
        .ticket-no {
            font-size: 50px;
            font-weight: 800;
            letter-spacing: 5px;
            margin: 2mm 0 4mm 0;
            border: 3px solid #000;
            display: block;
            width: 100%;
            padding: 8mm 1mm;
            text-align: center;
            font-family: Arial, 'Segoe UI', Helvetica, sans-serif;
            box-sizing: border-box;
            line-height: 1;
            white-space: nowrap;
        }
        .garment-title {
            font-size: 16px;
            font-weight: bold;
            margin: 2mm 0;
            text-transform: uppercase;
        }
        .details-box {
            text-align: left;
            font-size: 11px;
            margin-top: 2mm;
            line-height: 1.3;
        }
        .tag-options {
            font-size: 11px;
            font-weight: bold;
            margin-top: 2mm;
            border: none;
            padding: 1mm 0;
            text-align: left;
            background: transparent;
        }

    </style>
</head>
<body>

    <!-- Top Preview Bar (Screen view only) -->
    <header class="preview-toolbar no-print">
        <div class="toolbar-left">
            <button type="button" onclick="historyBackOrOrders()" class="toolbar-btn btn-back">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Retour</span>
            </button>
        </div>
        <div class="toolbar-title">
            <span>Aperçu Impression Complète</span>
            <span style="color: #38bdf8; font-family: monospace;">#{{ $order->ticket_number }}</span>
            <span style="color: #94a3b8; font-weight: normal; font-size: 11px;">({{ $order->client ? $order->client->name : 'Passage' }})</span>
        </div>
        <div class="toolbar-right">
            <a href="{{ route('orders.public-receipt-pdf', $order->ticket_number) }}?download=1" class="toolbar-btn btn-pdf" target="_blank" title="Télécharger le fichier PDF du reçu">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Télécharger PDF</span>
            </a>
            <button type="button" onclick="window.print()" class="toolbar-btn btn-print">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Imprimer Tout</span>
            </button>
        </div>
    </header>

    <div class="print-wrapper">

    <!-- PART 1: Client Receipt Ticket -->
    <div class="page-block">
        <div class="header text-center">
            <h1 style="font-size: 22px; font-weight: 900; letter-spacing: 1px; margin-bottom: 1mm; display: inline-flex; align-items: center; justify-content: center; width: 100%;">
                LE PARAD<svg style="width: 20px; height: 20px; margin: 0 1px; display: inline-block; vertical-align: middle;" fill="none" viewBox="0 0 24 24" stroke="#000" stroke-width="2.5"><rect x="4" y="3" width="16" height="18" rx="2" /><line x1="4" y1="7" x2="20" y2="7" /><circle cx="7" cy="5" r="0.75" fill="#000" /><circle cx="10" cy="5" r="0.75" fill="#000" /><circle cx="13" cy="5" r="0.75" fill="#000" /><circle cx="12" cy="14" r="4" /><circle cx="12" cy="14" r="2.5" stroke-dasharray="3 2" /></svg>U
            </h1>
            <p>Pressing & Blanchisserie & Nettoyage à Sec</p>
            <p>Tél : 0561 99 88 01</p>
            <p style="font-size: 10px;">Facebook : pressing blanchisserie le paradou</p>
        </div>

        @php
            $priorCreditInfo = ($order->client && !$order->client->isPassager())
                ? $order->client->getPriorCreditDetails($order->id)
                : ['total' => 0, 'latest_date' => null, 'orders' => []];
            $clientPriorCredit = $priorCreditInfo['total'];
            $priorCreditDate = $priorCreditInfo['latest_date'];
            $priorCreditOrders = $priorCreditInfo['orders'];
            $hasPriorCredit = $clientPriorCredit > 0;
            $isCurrentOrderCredit = floatval($order->balance_amount) > 0;
        @endphp

        @if($order->is_express)
            <div style="background-color: #000000; color: #ffffff; text-align: center; padding: 6px 0; font-weight: 900; font-size: 14px; letter-spacing: 2px; margin: 6px 0; text-transform: uppercase; border-radius: 4px;">
                *** TICKET EXPRESS ***
            </div>
        @endif

        @if($isCurrentOrderCredit)
            <div class="text-center font-bold" style="font-size: 12px; margin: 2mm 0 1mm 0;">
                *** COMMANDE À CRÉDIT (NON SOLDÉE) ***
            </div>
            <div class="divider"></div>
        @else
            @if(!$order->is_express)
                <div class="divider"></div>
            @endif
        @endif

        <!-- Ticket Meta Info -->
        <div class="info-section">
            <div class="info-row">
                <span>DATE:</span>
                <span>{{ $order->order_date->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span>CAISSIER:</span>
                <span>{{ $order->user->name ?? 'Système' }}</span>
            </div>
            <div class="info-row">
                <span>CLIENT:</span>
                <span class="font-bold">
                    {{ $order->client ? $order->client->name : 'Passage' }}
                    @if($hasPriorCredit)
                        <span> (⚠️ CLIENT EN CRÉDIT)</span>
                    @endif
                </span>
            </div>
            @if($order->client && $order->client->phone)
                <div class="info-row">
                    <span>TÉLÉPHONE:</span>
                    <span>{{ $order->client->phone }}</span>
                </div>
            @endif
            @if($hasPriorCredit)
                <div class="info-row" style="margin-top: 1px;">
                    <span class="font-bold">⚠️ CRÉDIT ANTÉRIEUR DÛ:</span>
                    <span class="font-bold">{{ number_format($clientPriorCredit, 0, '.', '') }} DA</span>
                </div>
                @if($priorCreditDate)
                    <div class="info-row" style="font-size: 10px;">
                        <span>DATE DU CRÉDIT:</span>
                        <span class="font-bold">{{ $priorCreditDate->format('d/m/Y') }}</span>
                    </div>
                @endif
                @if(count($priorCreditOrders) === 1)
                    <div class="info-row" style="font-size: 9.5px;">
                        <span>ORIGINE CRÉDIT:</span>
                        <span>Ticket #{{ $priorCreditOrders[0]['ticket_number'] }} ({{ $priorCreditOrders[0]['credit_date'] ? $priorCreditOrders[0]['credit_date']->format('d/m/Y') : '-' }})</span>
                    </div>
                @elseif(count($priorCreditOrders) > 1)
                    @foreach($priorCreditOrders as $pco)
                        <div class="info-row" style="font-size: 9.5px;">
                            <span>• Ticket #{{ $pco['ticket_number'] }} ({{ $pco['credit_date'] ? $pco['credit_date']->format('d/m/Y') : '-' }})</span>
                            <span>{{ number_format($pco['balance_amount'], 0, '.', '') }} DA</span>
                        </div>
                    @endforeach
                @endif
            @endif
        </div>

        <div class="divider"></div>

        <!-- Items Listing -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>ARTICLE</th>
                    <th class="text-center" style="width: 10mm;">QTÉ</th>
                    <th class="text-right" style="width: 20mm;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    @php
                        $isKilo = $item->service_id === 4 || str_contains(strtolower($item->service->name), 'kilo');
                        $isCarpet = $item->isCarpet();
                        $isItemDelivered = $order->status === 'delivered' || (bool)$item->is_delivered;
                    @endphp
                    <tr>
                        <td>
                            <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 11px; font-weight: 900; margin-right: 4px; vertical-align: middle; font-family: monospace;">
                                {{ $isItemDelivered ? 'X' : '' }}
                            </span>
                            <span class="font-bold">{{ $item->garmentItem->name }}</span> 
                            <span style="font-size: 10px; font-weight: 900 !important; color: #000000 !important; text-transform: uppercase;">({{ $item->service->name }})</span>
                            @if($isItemDelivered)
                                <span style="font-size: 10px; font-weight: 900 !important; color: #000000 !important; text-transform: uppercase; margin-left: 2px;">(LIVRÉ)</span>
                            @endif
                            @if($isKilo && $item->pieces)
                                <span style="font-size: 10px; font-weight: 900 !important; color: #000000 !important;">[{{ $item->pieces }} pcs]</span>
                            @elseif($isCarpet && $item->pieces)
                                <span style="font-size: 10px; font-weight: 900 !important; color: #000000 !important;">[{{ $item->pieces }} pcs]</span>
                            @endif

                            @if($isCarpet)
                                @if($item->is_measured && $item->area)
                                    <div style="font-size: 10px; font-weight: 900 !important; color: #000000 !important; font-style: normal !important;">
                                        📏 {{ $item->length }}m × {{ $item->width }}m = {{ $item->area }} m² ({{ number_format($item->unit_price, 0, '.', '') }} DA/m²)
                                    </div>
                                @else
                                    <div style="font-size: 10px; font-weight: 900 !important; color: #000000 !important; font-style: normal !important;">
                                        📏 {{ number_format($item->unit_price, 0, '.', '') }} DA/m² (Métrage à l'atelier)
                                    </div>
                                @endif
                            @endif
                            
                            <!-- Options formatting -->
                            @php
                                $opts = [];
                                if ($item->colors && count($item->colors) > 0) $opts[] = 'Couleurs: ' . implode('/', $item->colors);
                                if ($item->defects && count($item->defects) > 0) $opts[] = 'Défauts: ' . implode('/', $item->defects);
                                if ($item->stains && count($item->stains) > 0) $opts[] = 'Taches: ' . implode('/', $item->stains);
                                if ($item->notes) $opts[] = 'Note: ' . $item->notes;
                            @endphp
                            
                            @if(count($opts) > 0)
                                <div class="item-options">
                                    * {!! implode("<br>* ", $opts) !!}
                                </div>
                            @endif
                        </td>
                        <td class="text-center font-bold">
                            @if($isKilo)
                                {{ number_format($item->quantity, 2) }} kg
                            @elseif($isCarpet)
                                @if($item->is_measured && $item->area)
                                    {{ number_format($item->area, 2) }} m²
                                @else
                                    {{ $item->pieces ?? 1 }} pc
                                @endif
                            @else
                                {{ floatval($item->quantity) }}
                            @endif
                        </td>
                        <td class="text-right font-bold">
                            @if($isCarpet && !$item->is_measured)
                                <span style="font-size: 10px; font-weight: 900 !important; color: #000000 !important; font-style: normal !important;">À mesurer</span>
                            @else
                                {{ number_format($item->total_price, 0, '.', '') }} DA
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="font-size: 10px; font-weight: 900 !important; margin: 1mm 0 2mm 0; text-align: center; color: #000000 !important; font-style: normal !important;">
            [X] Article livré &nbsp;|&nbsp; [ ] Non livré (au pressing)
        </div>

        <div class="divider"></div>

        @php
            $totalPieces = $order->orderItems->sum(function($i) {
                $isKilo = $i->service_id === 4 || ($i->service && str_contains(strtolower($i->service->name), 'kilo'));
                if ($isKilo) return $i->pieces ?: 1;
                if ($i->isCarpet()) return $i->pieces ?: 1;
                return $i->pieces ?: intval(ceil($i->quantity));
            });
        @endphp
        <div class="info-section" style="margin: 2mm 0;">
            <div class="info-row font-bold" style="font-size: 11px;">
                <span>TOTAL ARTICLES DÉPOSÉS :</span>
                <span>{{ $totalPieces }} {{ $totalPieces > 1 ? 'pièces' : 'pièce' }}</span>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Billing Summary -->
        @php
            $totalBrut = $order->orderItems->sum('total_price');
            $discountAmount = $order->discount_amount;
        @endphp
        <div class="totals-section">
            @if($order->total_weight && $order->total_weight > 0)
                <div class="totals-row">
                    <span class="font-bold">Poids total (Au Kilo):</span>
                    <span class="font-bold">{{ number_format($order->total_weight, 2) }} kg ({{ round($order->total_weight * 1000) }} g)</span>
                </div>
            @endif
            @if($discountAmount > 0)
                <div class="totals-row">
                    @if($order->discount_type === 'percent')
                        <span>Remise ({{ number_format($order->discount_percent, 0) }}%):</span>
                    @else
                        <span>Remise (DA):</span>
                    @endif
                    <span>- {{ number_format($discountAmount, 0, '.', '') }} DA</span>
                </div>
            @endif
            <div class="totals-row">
                <span>Total commande:</span>
                <span>{{ number_format($order->total_amount, 0, '.', '') }} DA</span>
            </div>
            <div class="totals-row">
                <span>Acompte versé:</span>
                <span class="font-bold">{{ number_format($order->paid_amount, 0, '.', '') }} DA</span>
            </div>
            <div class="totals-row big">
                <span>{{ $isCurrentOrderCredit ? 'RESTE À PAYER (CRÉDIT) :' : 'RESTE À PAYER :' }}</span>
                <span>{{ number_format($order->balance_amount, 0, '.', '') }} DA</span>
            </div>

            @if($hasPriorCredit)
                <div class="totals-row" style="margin-top: 1mm;">
                    <span>+ Crédit antérieur{{ $priorCreditDate ? ' (du ' . $priorCreditDate->format('d/m/Y') . ')' : '' }}:</span>
                    <span class="font-bold">{{ number_format($clientPriorCredit, 0, '.', '') }} DA</span>
                </div>
                <div class="totals-row big" style="border-top: 1px dashed #000; margin-top: 1mm;">
                    <span>TOTAL GLOBAL DÛ CLIENT:</span>
                    <span>{{ number_format($clientPriorCredit + $order->balance_amount, 0, '.', '') }} DA</span>
                </div>
            @endif
        </div>

        @if($order->remarks)
            <div style="margin-top: 3mm; font-size: 10px; background: #eee; padding: 1.5mm; font-style: italic;">
                <strong>Note :</strong> {{ $order->remarks }}
            </div>
        @endif

        <div class="info-section text-center" style="margin-top: 5mm;">
            <p class="font-bold">LIVRAISON PRÉVUE LE :</p>
            <p class="font-bold" style="font-size: 15px; margin-top: 1mm;">
                {{ $order->target_delivery_date->format('d/m/Y') }}
            </p>
        </div>

        <!-- Footer terms -->
        <div class="footer">
            <p class="footer-clause font-bold">⚠️ IMPORTANT : Présentation obligatoire de ce ticket lors du retrait des vêtements.</p>
            <p class="footer-clause">1. Les vêtements doivent être retirés au maximum sous 30 jours.</p>
            <p class="footer-clause">2. En cas de perte, le dédommagement se fera selon la réglementation.</p>
            
            <!-- Simulated barcode text -->
            <div class="barcode-text text-center font-mono">{{ $order->ticket_number }}</div>

            <!-- Code QR du reçu digital client (Centré au milieu) -->
            <div class="qrcode-container text-center" style="display: flex; justify-content: center; align-items: center; width: 100%; margin: 2mm auto 1mm auto;">
                @php
                    $receiptUrl = \App\Http\Controllers\TicketPrintController::getPublicReceiptUrl($order->ticket_number, true);
                @endphp
                {!! QrCode::size(110)->margin(1)->generate($receiptUrl) !!}
            </div>

            <p class="font-bold text-center" style="text-align: center; font-weight: bold; margin-top: 1mm; margin-bottom: 1mm;">*** MERCI DE VOTRE VISITE ***</p>

            <!-- Avance papier optimale (18mm) positionnant le code QR et le texte au-dessus de la lame du massicot automatique -->
            <div style="height: 18mm; width: 100%; clear: both;"></div>
        </div>
    </div>

    <!-- Signal de fin de page déclenchant la découpe automatique du massicot de l'imprimante entre le reçu et l'étiquette cintre -->
    <!-- \x1d\x56\x42\x00 -->
    <div class="cut-break" style="page-break-after: always !important; break-after: page !important; height: 0; line-height: 0; clear: both;"></div>

    <!-- PART 2: Single Adapted Hanger Tag -->
    <div class="page-block tag-block">
        <!-- Massive Ticket Number for immediate workshop visibility -->
        <div class="ticket-no"><strong>{{ $order->ticket_number }}</strong></div>
        
        @if($order->is_express)
            <div style="background-color: #000000; color: #ffffff; text-align: center; padding: 2px 0; font-weight: 900; font-size: 11px; margin: 1mm 0; text-transform: uppercase; letter-spacing: 1px;">
                !!! EXPRESS !!!
            </div>
        @endif

        @if(count($itemsSummary) === 1)
            @php $item = $itemsSummary[0]; @endphp
            <!-- Garment Description -->
            <div class="garment-title">{{ $item['name'] }}</div>
            <div style="display: flex; justify-content: space-between; align-items: center; font-weight: bold; font-size: 11px; text-transform: uppercase; margin: 1.5mm 0 2mm 0;">
                <span>SERVICE: {{ $item['service'] }}</span>
                @if($item['pieces'] > 1)
                    <span>Nbr Pieces={{ $item['pieces'] }}</span>
                @endif
            </div>

            <div class="details-box">
                <div class="details-row">
                    <span>Client:</span>
                    <span class="font-bold">{{ $order->client->name }}</span>
                </div>
                <div class="details-row">
                    <span>Dépôt:</span>
                    <span>{{ $order->order_date->format('d/m/Y') }}</span>
                </div>
            </div>

            @php
                $opts = [];
                if (!empty($item['colors'])) $opts[] = 'COULEUR: ' . implode('/', $item['colors']);
                if (!empty($item['defects'])) $opts[] = 'DÉFAUT: ' . implode('/', $item['defects']);
                if (!empty($item['stains'])) $opts[] = 'TACHE: ' . implode('/', $item['stains']);
                if (!empty($item['notes'])) $opts[] = 'NOTE: ' . $item['notes'];
            @endphp

            @if(count($opts) > 0)
                <div class="tag-options">
                    @foreach($opts as $opt)
                        <div>• {{ $opt }}</div>
                    @endforeach
                </div>
            @endif
        @else
            @foreach($itemsSummary as $item)
                <div style="{{ !$loop->first ? 'margin-top: 2.5mm; border-top: 1px dashed #000; padding-top: 2mm;' : '' }}">
                    <div class="garment-title">{{ $item['quantity'] > 1 ? $item['quantity'].'X ' : '' }}{{ $item['name'] }}</div>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-weight: bold; font-size: 11px; text-transform: uppercase; margin: 1.5mm 0 2mm 0;">
                        <span>SERVICE: {{ $item['service'] }}</span>
                        @if($item['pieces'] > 1)
                            <span>NBR PIECES={{ $item['pieces'] }}</span>
                        @endif
                    </div>
                    @php
                        $opts = [];
                        if (!empty($item['colors'])) $opts[] = 'COULEUR: ' . implode('/', $item['colors']);
                        if (!empty($item['defects'])) $opts[] = 'DÉFAUT: ' . implode('/', $item['defects']);
                        if (!empty($item['stains'])) $opts[] = 'TACHE: ' . implode('/', $item['stains']);
                        if (!empty($item['notes'])) $opts[] = 'NOTE: ' . $item['notes'];
                    @endphp
                    @if(count($opts) > 0)
                        <div class="tag-options" style="margin-top: 1mm;">
                            @foreach($opts as $opt)
                                <div>• {{ $opt }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="details-box" style="margin-top: 3mm; border-top: 1px dotted #555; padding-top: 2mm;">
                <div class="details-row">
                    <span>Client:</span>
                    <span class="font-bold">{{ $order->client->name }}</span>
                </div>
                <div class="details-row">
                    <span>Dépôt:</span>
                    <span>{{ $order->order_date->format('d/m/Y') }}</span>
                </div>
            </div>
        @endif
        <!-- Avance papier optimale (18mm) à la fin de l'étiquette cintre -->
        <div style="height: 18mm; width: 100%; clear: both;"></div>
    </div>
    </div> <!-- /print-wrapper -->

    <!-- Signal de fin de page final déclenchant le massicot automatique de l'imprimante -->
    <!-- \x1d\x56\x42\x00 -->
    <div class="cut-break" style="page-break-after: always !important; break-after: page !important; height: 0; line-height: 0; clear: both;"></div>

    <!-- Auto Print & Navigation Scripts -->
    <script>
        function historyBackOrOrders() {
            if (window.opener) {
                window.close();
            } else if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = "{{ route('orders.index') }}";
            }
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.key === 'Esc') {
                historyBackOrOrders();
            }
        });

        const isElectron = navigator.userAgent.toLowerCase().includes('electron') || !!window.posDesktop;
        @if(request('autoprint'))
            if (window.self === window.top && !isElectron) {
                window.addEventListener('afterprint', () => {
                    setTimeout(() => {
                        if (window.opener && window.history.length === 1) {
                            window.close();
                        }
                    }, 500);
                });

                window.addEventListener('DOMContentLoaded', () => {
                    setTimeout(() => {
                        window.focus();
                        window.print();
                    }, 400);
                });
            }
        @endif
    </script>
</body>
</html>
