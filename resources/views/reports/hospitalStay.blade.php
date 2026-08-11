@extends('layouts.structure')

@push('title')
    <title>Hospital Stay Report</title>
@endpush

@section('main-content')
    <style>
        .report-wrapper {
            padding: 20px;
            background: #f4f6f9;
        }

        /* ---------- Filter bar ---------- */
        .filter-card {
            background: #ffffff;
            border-bottom: 1px solid #eef0f3;
            padding: 18px 20px;
        }

        .filter-card .form-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #6b7280;
            margin-bottom: 6px;
            display: block;
        }

        .filter-card .form-control {
            border-radius: 8px;
            border: 1px solid #dfe3e8;
            height: 40px;
        }

        .filter-card .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 100%;
            flex-wrap: wrap;
        }

        .filter-actions .btn {
            border-radius: 8px;
            font-weight: 600;
            font-size: 13.5px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* ---------- Summary cards ---------- */
        .summary-card-link {
            text-decoration: none !important;
            display: block;
            height: 100%;
            color: inherit;
        }

        .section-card {
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 3px 14px rgba(0, 0, 0, 0.08);
            transition: all 0.25s ease;
            overflow: hidden;
            height: 100%;
            min-height: 150px;
            position: relative;
        }

        .section-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 5px;
            background: #cbd5e1;
        }

        .section-card.opd::before { background: #06b6d4; }
        .section-card.emg::before { background: #2563eb; }
        .section-card.ipd::before { background: #16a34a; }
        .section-card.daycare::before { background: #f59e0b; }
        .section-card.dialysis::before { background: #ef4444; }
        .section-card.investigation::before { background: #64748b; }

        .section-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 10px;
            color: #fff;
        }

        .section-card.opd .section-icon { background: linear-gradient(135deg, #06b6d4, #0891b2); }
        .section-card.emg .section-icon { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .section-card.ipd .section-icon { background: linear-gradient(135deg, #22c55e, #16a34a); }
        .section-card.daycare .section-icon { background: linear-gradient(135deg, #fbbf24, #f59e0b); }
        .section-card.dialysis .section-icon { background: linear-gradient(135deg, #f87171, #ef4444); }
        .section-card.investigation .section-icon { background: linear-gradient(135deg, #94a3b8, #64748b); }

        .section-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.13);
        }

        .section-card.active-card {
            border: 2px solid #2563eb;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.18);
            background: #f4f9ff;
        }

        .section-card.active-card::after {
            content: "\f00c";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            top: 10px;
            right: 12px;
            font-size: 11px;
            color: #ffffff;
            background: #2563eb;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .section-card .card-body {
            padding: 22px 15px 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .section-label {
            font-size: 13px;
            font-weight: 800;
            color: #5f6f82;
            text-transform: uppercase;
            margin-bottom: 8px;
            letter-spacing: 0.4px;
        }

        .section-count {
            font-size: 40px;
            font-weight: 800;
            color: #111827;
            line-height: 1;
            margin-bottom: 8px;
        }

        .section-hint {
            font-size: 11.5px;
            font-weight: 600;
            color: #94a3b8;
        }

        .section-card:hover .section-hint {
            color: #2563eb;
        }

        /* ---------- Table card ---------- */
        .table-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 3px 14px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-top: 18px;
        }

        .table-title {
            background: #f7f9fb;
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .section-heading {
            font-size: 16px;
            font-weight: 800;
            color: #1f2937;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-heading i {
            color: #2563eb;
        }

        .record-count-badge {
            background: #eef2ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .table thead th {
            background: #33556f;
            color: #fff;
            border: 1px solid #d9d9d9;
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 12px 10px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 12px 10px;
            font-size: 13.5px;
            color: #374151;
            border-top: 1px solid #ececec;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f9fbfd;
        }

        .table tbody tr:nth-of-type(even) {
            background: #fbfcfd;
        }

        .table tbody tr:nth-of-type(even):hover {
            background: #f9fbfd;
        }

        .row-index {
            color: #9ca3af;
            font-weight: 600;
        }

        .patient-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .patient-link:hover {
            text-decoration: underline;
        }

        .patient-name {
            font-weight: 600;
            color: #1f2937;
        }

        .dept-badge {
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
        }

        .discharge-pill {
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .discharge-pill.done {
            background: #dcfce7;
            color: #16a34a;
        }

        .discharge-pill.pending {
            background: #fef3c7;
            color: #b45309;
        }

        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #9ca3af;
            font-weight: 600;
        }

        .empty-state i {
            font-size: 32px;
            display: block;
            margin-bottom: 10px;
            color: #d1d5db;
        }

        .no-data-alert {
            border-radius: 12px;
            border: 1px dashed #dbe0e6;
            background: #fbfcfd;
            padding: 18px;
            text-align: center;
        }

        @media print {
            .filter-card, .filter-actions, .card-header, .section-hint {
                display: none !important;
            }
        }

        @media (max-width: 767px) {

            .report-wrapper {
                padding: 10px;
            }

            .section-count {
                font-size: 32px;
            }

            .filter-actions {
                justify-content: flex-start;
            }
        }
    </style>

    <div class="row">
        <div class="card">
            <div class="card-header card_hearder_mimi">
                <div class="card-title card_hearder_mimi_text"><i class="fas fa-procedures mr-2"></i>Hospital Stay Report</div>
            </div>

            <div class="card-body p-0">
                <div class="col-md-12 border-right">
                    <form method="GET">
                        <div class="filter-card">
                            <div class="row align-items-end">
                                <div class="col-sm-3 col-lg-2">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><i class="fas fa-calendar-alt mr-1"></i>From Date</label>
                                        <input type="text" class="form-control datePickr"
                                            value="{{ request('from_date') }}" id="fromDate"
                                            name="from_date" placeholder="Choose From Date">
                                        @error('from_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-3 col-lg-2">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><i class="fas fa-calendar-alt mr-1"></i>To Date</label>
                                        <input type="text" class="form-control datePickr"
                                            value="{{ request('to_date') }}" id="toDate" name="to_date"
                                            placeholder="Choose To Date">
                                        @error('to_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="filter-actions">
                                        <button type="submit" class="btn btn-primary px-3"><i
                                                class="fas fa-search"></i> Search</button>
                                        <a href="{{ route('reports.hospital.stay') }}" class="btn btn-warning px-3"><i
                                                class="fas fa-history"></i> Reset</a>
                                        <button type="button" onclick="window.print()" class="btn btn-info px-3"><i
                                                class="fas fa-print"></i> Print</button>
                                        {{-- @if(!empty($activeSection)) --}}
                                            <a href="{{ route('reports.hospital.stay.export', [
                                                'format' => 'excel',
                                                'from_date' => request('from_date'),
                                                'to_date' => request('to_date'),
                                                'section' => request('section'),
                                            ]) }}"
                                                class="btn btn-success px-3">
                                                <i class="fas fa-file-excel"></i> Excel
                                            </a>
                                        {{-- @endif --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="report-wrapper">

                @php
                    $sectionCards = [
                        'opd' => ['label' => 'OPD', 'color' => 'info', 'icon' => 'fa-user-md'],
                        'emg' => ['label' => 'EMG', 'color' => 'primary', 'icon' => 'fa-ambulance'],
                        'ipd' => ['label' => 'IPD', 'color' => 'success', 'icon' => 'fa-bed'],
                        'daycare' => ['label' => 'Daycare', 'color' => 'warning', 'icon' => 'fa-sun'],
                        'dialysis' => ['label' => 'Dialysis', 'color' => 'danger', 'icon' => 'fa-tint'],
                        'investigation' => ['label' => 'Investigation', 'color' => 'secondary', 'icon' => 'fa-flask'],
                    ];
                @endphp

                @if(count($sectionCounts))
                    <div class="row">
                        @foreach($sectionCards as $key => $info)
                            @php
                                $isActive = !empty(request('section')) && request('section') == $key;
                                $link = route('reports.hospital.stay', array_filter([
                                    'from_date' => request('from_date'),
                                    'to_date' => request('to_date'),
                                    'section' => $key
                                ]));
                            @endphp

                            <div class="col-6 col-md-4 col-lg-2 mb-4">
                                <a href="{{ $link }}" class="summary-card-link">
                                    <div class="section-card {{ $key }} {{ $isActive ? 'active-card' : '' }}">
                                        <div class="card-body">
                                            <div class="section-icon"><i class="fas {{ $info['icon'] }}"></i></div>
                                            <div class="section-label">{{ $info['label'] }}</div>
                                            <div class="section-count">{{ $sectionCounts[$key] ?? 0 }}</div>
                                            <div class="section-hint">Click to view list</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @elseif(request()->filled('from_date') || request()->filled('to_date'))
                    <div class="no-data-alert text-muted">
                        <i class="fas fa-folder-open mb-2" style="font-size:24px;display:block;color:#d1d5db;"></i>
                        No data found for the selected date range.
                    </div>
                @endif

                @if(!empty($activeSection))
                    <div class="table-card">
                        <div class="table-title">
                            <h5 class="section-heading"><i class="fas fa-list-ul"></i>{{ strtoupper($activeSection) }} Patient List</h5>
                            @if($patientList && $patientList->total())
                                <span class="record-count-badge">{{ $patientList->total() }} record{{ $patientList->total() > 1 ? 's' : '' }}</span>
                            @endif
                        </div>

                        @if(!$patientList || $patientList->isEmpty())
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                No patients found for this section.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th width="60">#</th>
                                            <th>UHID</th>
                                            <th>Patient</th>
                                            <th>Doctor</th>
                                            <th>Department</th>
                                            <th>Admission Date</th>
                                            <th>Discharge</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($patientList as $index => $patient)
                                            <tr>
                                                <td class="row-index">{{ $patientList->firstItem() + $index }}</td>
                                                <td>
                                                    <a href="{{ route('hr.patient-profile-details', ed($patient->patient_id, true)) }}"
                                                        class="patient-link">
                                                        {{ $patient->patient_uhid ?? $patient->patient_id }}
                                                    </a>
                                                </td>
                                                <td class="patient-name">{{ $patient->patient_name }}</td>
                                                <td>{{ $patient->doctor_name }}</td>
                                                <td><span class="dept-badge">{{ $patient->department_name }}</span></td>
                                                <td>{{ dateFor($patient->record_date, true) }}</td>
                                                <td>
                                                    @if($patient->discharge_at)
                                                        <span class="discharge-pill done">{{ dateFor($patient->discharge_at, true) }}</span>
                                                    @else
                                                        <span class="discharge-pill pending">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($patientList->hasPages())
                                <div class="d-flex justify-content-end px-3 py-3">
                                    {{ $patientList->links() }}
                                </div>
                            @endif
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
