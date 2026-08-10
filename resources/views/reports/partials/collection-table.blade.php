@php
    $totals = array_fill(1, 23, 0);
    $branchTitle = $branchTitle ?? null;
    $branchKey = $branchKey ?? null;
    $tableHeading = $branchTitle ?? $sectionTitle ?? null;
@endphp

<style>
    .collection-table th,
    .collection-table td {
        padding: 10px 8px;
        vertical-align: middle;
    }

    .collection-table tbody tr:hover td {
        filter: brightness(0.96);
    }

    .collection-table thead th:first-child,
    .collection-table tbody td:first-child {
        position: sticky;
        left: 0;
        z-index: 2;
        box-shadow: 2px 0 4px rgba(0, 0, 0, 0.12);
    }

    .collection-table thead th:first-child {
        z-index: 3;
    }

    .collection-table tbody td:nth-child(2),
    .collection-table tbody td:nth-child(5),
    .collection-table tbody td:nth-child(8),
    .collection-table tbody td:nth-child(11),
    .collection-table tbody td:nth-child(14),
    .collection-table tbody td:nth-child(17),
    .collection-table tbody td:nth-child(20) {
        border-left: 2px solid #cfd8dc;
    }

    .collection-table tbody td:nth-child(n+2):nth-child(-n+4) {
        background-color: #eef6ff;
    }

    .collection-table tbody td:nth-child(n+5):nth-child(-n+7) {
        background-color: #fff8e6;
    }

    .collection-table tbody td:nth-child(n+8):nth-child(-n+10) {
        background-color: #eef6ff;
    }

    .collection-table tbody td:nth-child(n+11):nth-child(-n+13) {
        background-color: #fff8e6;
    }

    .collection-table tbody td:nth-child(n+14):nth-child(-n+16) {
        background-color: #eef6ff;
    }

    .collection-table tbody td:nth-child(n+17):nth-child(-n+19) {
        background-color: #fff8e6;
    }

    .collection-table tbody tr.total-row td {
        background-color: #9be986 !important;
        border-top: 2px solid #4caf50;
    }

    .collection-table .val-cell {
        text-align: center;
        font-weight: 600;
    }

    .collection-table .text-loss {
        text-align: center;
        font-weight: 600;
        color: #d32f2f;
    }
</style>

@if (!empty($tableHeading))
    <h5 class="mb-3 text-uppercase text-secondary">{{ $tableHeading }}</h5>
@endif

<div class="table-responsive" id="{{ $tableId ?? 'table-responsive' }}">
                        <table class="table table-bordered text-nowrap data-table collection-table">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th scope="col" class="text-yellow text-center">
                                        {{ $title == 'Collection' ? 'Date' : 'User' }}</th>
                                    <th scope="col" class="text-yellow text-center" colspan="3">OPD</th>
                                    <th scope="col" class="text-yellow text-center" colspan="3">EMG</th>
                                    <th scope="col" class="text-yellow text-center" colspan="3">IPD</th>
                                    <th scope="col" class="text-yellow text-center" colspan="3">DAYCARE</th>
                                    <th scope="col" class="text-yellow text-center" colspan="3">DIALYSIS</th>
                                    <th scope="col" class="text-yellow text-center" colspan="3">INVESTIGATION</th>
                                    <th scope="col" class="text-yellow text-center" colspan="5">Total</th>
                                </tr>
                                <tr class="bg-primary text-orange">
                                    <th scope="col" class="text-orange text-center"></th>
                                    <th scope="col" class="text-orange text-center">Cash</th>
                                    <th scope="col" class="text-orange text-center">Bank</th>
                                    <th scope="col" class="text-orange text-center">Total</th>
                                    <th scope="col" class="text-orange text-center">Cash</th>
                                    <th scope="col" class="text-orange text-center">Bank</th>
                                    <th scope="col" class="text-orange text-center">Total</th>
                                    <th scope="col" class="text-orange text-center">Cash</th>
                                    <th scope="col" class="text-orange text-center">Bank</th>
                                    <th scope="col" class="text-orange text-center">Total</th>
                                    <th scope="col" class="text-orange text-center">Cash</th>
                                    <th scope="col" class="text-orange text-center">Bank</th>
                                    <th scope="col" class="text-orange text-center">Total</th>
                                    <th scope="col" class="text-orange text-center">Cash</th>
                                    <th scope="col" class="text-orange text-center">Bank</th>
                                    <th scope="col" class="text-orange text-center">Total</th>
                                    <th scope="col" class="text-orange text-center">Cash</th>
                                    <th scope="col" class="text-orange text-center">Bank</th>
                                    <th scope="col" class="text-orange text-center">Total</th>
                                    <th scope="col" class="text-orange text-center">Cash</th>
                                    <th scope="col" class="text-orange text-center">Refund</th>
                                    <th scope="col" class="text-orange text-center">Bank</th>
                                    <th scope="col" class="text-orange text-center">TDS</th>
                                    <th scope="col" class="text-orange text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($tableData) > 0)
                                    @php
                                        $totals = array_fill(1, 23, 0);
                                        $branchHiddenFields = [];
                                        if (!empty($branchKey)) {
                                            $branchHiddenFields[] = ['name' => 'branch', 'value' => $branchKey];
                                            $branchHiddenFields[] = ['name' => 'branch_title', 'value' => $branchTitle ?? ''];
                                        }
                                    @endphp

                                    @foreach ($tableData as $key => $item)
                                        @php
                                            $rowHiddenFields = $branchHiddenFields;
                                            if ($title != 'Collection') {
                                                $collectedUserId = $item['user_id'] ?? (isset($item['payments'][0]) ? $item['payments'][0]->payment_recived_by : null);
                                                if (!empty($collectedUserId)) {
                                                    $rowHiddenFields[] = ['name' => 'collected_user', 'value' => $collectedUserId];
                                                }
                                            }
                                            if ($title == 'Collection') {
                                                $rowDate = $key;
                                                if (!empty($rowDate)) {
                                                    $rowHiddenFields[] = ['name' => 'row_date', 'value' => $rowDate];
                                                }
                                            }
                                        @endphp
                                        <tr style="font-size: 16px">

                                            <!-- this is for user -->
                                            <td style="background-color: #ffeaa2; font-weight: 600;">{{ $title == 'Collection' ? dateFor($key) : $key }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'OPD')
                                                    ->where('payment_mode', 'Cash')
                                                    ->sum('payment_amount');
                                                $totals[1] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'OPD')
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('payment_amount');
                                                $totals[2] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'OPD')
                                                    ->sum('payment_amount');
                                                $totals[3] += $val;
                                            @endphp
                                            <td class="val-cell">
                                                @if ($title == 'Collection')
                                                    {{ $val }}
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('reports.total-collection-view') }}">
                                                        @csrf
                                                        @foreach ($rowHiddenFields as $field)
                                                            <input type="hidden" name="{{ $field['name'] }}"
                                                                value="{{ $field['value'] }}">
                                                        @endforeach
                                                        <input type="hidden" name="section" value="OPD">
                                                        <input type="hidden" name="from_date"
                                                            value="{{ @$request_data['from_date'] ? $request_data['from_date'] : \Carbon\Carbon::now()->format('Y-m-d') }}">
                                                        <input type="hidden" name="to_date"
                                                            value="{{ @$request_data['to_date'] ? $request_data['to_date'] : \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                                                        <button type="submit"
                                                            class="btn btn-default btn-sm"><b>{{ $val }}</b></button>
                                                    </form>
                                                @endif
                                            </td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'EMG')
                                                    ->where('payment_mode', 'Cash')
                                                    ->sum('payment_amount');
                                                $totals[4] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'EMG')
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('payment_amount');
                                                $totals[5] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'EMG')
                                                    ->sum('payment_amount');
                                                $totals[6] += $val;
                                            @endphp
                                            <td class="val-cell">
                                                @if ($title == 'Collection')
                                                    {{ $val }}
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('reports.total-collection-view') }}">
                                                        @csrf
                                                        @foreach ($rowHiddenFields as $field)
                                                            <input type="hidden" name="{{ $field['name'] }}"
                                                                value="{{ $field['value'] }}">
                                                        @endforeach
                                                        <input type="hidden" name="section" value="EMG">
                                                        <input type="hidden" name="from_date"
                                                            value="{{ @$request_data['from_date'] ? $request_data['from_date'] : \Carbon\Carbon::now()->format('Y-m-d') }}">
                                                        <input type="hidden" name="to_date"
                                                            value="{{ @$request_data['to_date'] ? $request_data['to_date'] : \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                                                        <button type="submit"
                                                            class="btn btn-default btn-sm"><b>{{ $val }}</b></button>
                                                    </form>
                                                @endif
                                            </td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'IPD')
                                                    ->where('payment_mode', 'Cash')
                                                    ->sum('payment_amount');
                                                $totals[7] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'IPD')
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('payment_amount');
                                                $totals[8] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'IPD')
                                                    ->sum('payment_amount');
                                                $totals[9] += $val;
                                            @endphp
                                            <td class="val-cell">
                                                @if ($title == 'Collection')
                                                    {{ $val }}
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('reports.total-collection-view') }}">
                                                        @csrf
                                                        @foreach ($rowHiddenFields as $field)
                                                            <input type="hidden" name="{{ $field['name'] }}"
                                                                value="{{ $field['value'] }}">
                                                        @endforeach
                                                        <input type="hidden" name="section" value="IPD">
                                                        <input type="hidden" name="from_date"
                                                            value="{{ @$request_data['from_date'] ? $request_data['from_date'] : \Carbon\Carbon::now()->format('Y-m-d') }}">
                                                        <input type="hidden" name="to_date"
                                                            value="{{ @$request_data['to_date'] ? $request_data['to_date'] : \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                                                        <button type="submit"
                                                            class="btn btn-default btn-sm"><b>{{ $val }}</b></button>
                                                    </form>
                                                @endif
                                            </td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'DAYCARE')
                                                    ->where('payment_mode', 'Cash')
                                                    ->sum('payment_amount');
                                                $totals[10] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'DAYCARE')
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('payment_amount');
                                                $totals[11] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'DAYCARE')
                                                    ->sum('payment_amount');
                                                $totals[12] += $val;
                                            @endphp
                                            <td class="val-cell">
                                                @if ($title == 'Collection')
                                                    {{ $val }}
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('reports.total-collection-view') }}">
                                                        @csrf
                                                        @foreach ($rowHiddenFields as $field)
                                                            <input type="hidden" name="{{ $field['name'] }}"
                                                                value="{{ $field['value'] }}">
                                                        @endforeach
                                                        <input type="hidden" name="section" value="DAYCARE">
                                                        <input type="hidden" name="from_date"
                                                            value="{{ @$request_data['from_date'] ? $request_data['from_date'] : \Carbon\Carbon::now()->format('Y-m-d') }}">
                                                        <input type="hidden" name="to_date"
                                                            value="{{ @$request_data['to_date'] ? $request_data['to_date'] : \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                                                        <button type="submit"
                                                            class="btn btn-default btn-sm"><b>{{ $val }}</b></button>
                                                    </form>
                                                @endif
                                            </td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'DIALYSIS')
                                                    ->where('payment_mode', 'Cash')
                                                    ->sum('payment_amount');
                                                $totals[13] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'DIALYSIS')
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('payment_amount');
                                                $totals[14] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'DIALYSIS')
                                                    ->sum('payment_amount');
                                                $totals[15] += $val;
                                            @endphp
                                            <td class="val-cell">
                                                @if ($title == 'Collection')
                                                    {{ $val }}
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('reports.total-collection-view') }}">
                                                        @csrf
                                                        @foreach ($rowHiddenFields as $field)
                                                            <input type="hidden" name="{{ $field['name'] }}"
                                                                value="{{ $field['value'] }}">
                                                        @endforeach
                                                        <input type="hidden" name="section" value="DIALYSIS">
                                                        <input type="hidden" name="from_date"
                                                            value="{{ @$request_data['from_date'] ? $request_data['from_date'] : \Carbon\Carbon::now()->format('Y-m-d') }}">
                                                        <input type="hidden" name="to_date"
                                                            value="{{ @$request_data['to_date'] ? $request_data['to_date'] : \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                                                        <button type="submit"
                                                            class="btn btn-default btn-sm"><b>{{ $val }}</b></button>
                                                    </form>
                                                @endif
                                            </td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'INVESTIGATION')
                                                    ->where('payment_mode', 'Cash')
                                                    ->sum('payment_amount');
                                                $totals[16] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'INVESTIGATION')
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('payment_amount');
                                                $totals[17] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('section', 'INVESTIGATION')
                                                    ->sum('payment_amount');
                                                $totals[18] += $val;
                                            @endphp
                                            <td class="val-cell">
                                                @if ($title == 'Collection')
                                                    {{ $val }}
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('reports.total-collection-view') }}">
                                                        @csrf
                                                        @foreach ($rowHiddenFields as $field)
                                                            <input type="hidden" name="{{ $field['name'] }}"
                                                                value="{{ $field['value'] }}">
                                                        @endforeach
                                                        <input type="hidden" name="section" value="INVESTIGATION">
                                                        <input type="hidden" name="from_date"
                                                            value="{{ @$request_data['from_date'] ? $request_data['from_date'] : \Carbon\Carbon::now()->format('Y-m-d') }}">
                                                        <input type="hidden" name="to_date"
                                                            value="{{ @$request_data['to_date'] ? $request_data['to_date'] : \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                                                        <button type="submit"
                                                            class="btn btn-default btn-sm"><b>{{ $val }}</b></button>
                                                    </form>
                                                @endif
                                            </td>

                                            @php
                                                $val = $item['payments']
                                                    ->where('payment_mode', 'Cash')
                                                    ->sum('payment_amount');
                                                $totals[19] += $val;
                                            @endphp
                                            <td class="val-cell">
                                                @if ($title == 'Collection')
                                                    <form method="POST"
                                                        action="{{ route('reports.cash-bank-collection-view') }}">
                                                        @csrf
                                                        @foreach ($rowHiddenFields as $field)
                                                            <input type="hidden" name="{{ $field['name'] }}"
                                                                value="{{ $field['value'] }}">
                                                        @endforeach
                                                        <input type="hidden" name="collect_amount_type" value="Cash">
                                                        <input type="hidden" name="from_date"
                                                            value="{{ @$request_data['from_date'] ? $request_data['from_date'] : \Carbon\Carbon::now()->format('Y-m-d') }}">
                                                        <input type="hidden" name="to_date"
                                                            value="{{ @$request_data['to_date'] ? $request_data['to_date'] : \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                                                        <button type="submit"
                                                            class="btn btn-default btn-sm"><b>{{ $val }}</b></button>
                                                    </form>
                                                @else
                                                    {{ $val }}
                                                @endif
                                            </td>

                                            @php
                                                $val = $item['payment_refund'];
                                                $totals[20] += $val;
                                            @endphp
                                            <td class="text-loss">{{ $val }}</td>

                                            @php
                                                $val = $item['payments']
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('payment_amount');
                                                $totals[21] += $val;
                                            @endphp
                                            <td class="val-cell">
                                                @if ($title == 'Collection')
                                                    <form method="POST"
                                                        action="{{ route('reports.cash-bank-collection-view') }}">
                                                        @csrf
                                                        @foreach ($rowHiddenFields as $field)
                                                            <input type="hidden" name="{{ $field['name'] }}"
                                                                value="{{ $field['value'] }}">
                                                        @endforeach
                                                        <input type="hidden" name="collect_amount_type" value="other">
                                                        <input type="hidden" name="from_date"
                                                            value="{{ @$request_data['from_date'] ? $request_data['from_date'] : \Carbon\Carbon::now()->format('Y-m-d') }}">
                                                        <input type="hidden" name="to_date"
                                                            value="{{ @$request_data['to_date'] ? $request_data['to_date'] : \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                                                        <button type="submit"
                                                            class="btn btn-default btn-sm"><b>{{ $val }}</b></button>
                                                    </form>
                                                @else
                                                    {{ $val }}
                                                @endif
                                            </td>

                                            @php
                                                $val = $item['payments']
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('tds_amount');

                                                // $total_tds = ($val * $tds_amount) / 100;
                                                $totals[22] += $val;
                                            @endphp
                                            <td class="text-loss">{{ round($val) }}</td>
                                            @php
                                                $val = ($item['payments']->sum('payment_amount') - $item['payment_refund']) + $val = $item['payments']
                                                    ->whereNotIn('payment_mode', ['Cash'])
                                                    ->sum('tds_amount');
                                                $totals[23] += $val;
                                            @endphp
                                            <td class="val-cell">{{ $val }}</td>
                                        </tr>
                                    @endforeach

                                    <tr class="total-row" style="font-size: 16px">
                                        <td class="font-weight-bold">Total</td>
                                        @for ($i = 1; $i <= 23; $i++)
                                            <td class="val-cell">{{ round($totals[$i]) }}</td>
                                        @endfor
                                    </tr>
                                @else
                                    <tr>
                                        <th scope="col" class="text-center text-muted py-4" colspan="24"><i class="fas fa-info-circle mr-1"></i> No collection records found for the selected period</th>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
</div>
