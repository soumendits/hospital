@extends('layouts.structure')
@push('title')
    <title>{{ $title }}</title>
@endpush
@push('css')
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
            height: 38px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* ---------- Table card ---------- */
        .table-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 3px 14px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .payout-table thead th {
            background-color: #33556f !important;
            color: #fff;
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-color: #d9d9d9;
        }

        .payout-table tbody td, .payout-table tbody th {
            font-size: 13.5px;
            vertical-align: middle;
        }

        .payout-table tbody tr:hover {
            background: #f9fbfd;
        }

        .doctor-group-row td, .doctor-group-row th {
            background: #eef2f7 !important;
            padding: 12px 14px !important;
            border-top: 2px solid #d7dee6 !important;
        }

        .doctor-group-header {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px 14px;
            text-align: left;
        }

        .doctor-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .doctor-name {
            font-size: 15px;
            font-weight: 800;
            color: #1e3a8a;
        }

        .doctor-meta-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-left: 44px;
        }

        .meta-pill {
            background: #fff;
            border: 1px solid #dde3ea;
            color: #374151;
            font-size: 11.5px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .meta-pill strong {
            color: #111827;
        }

        .row-index {
            color: #9ca3af;
            font-weight: 600;
        }

        .amount-cell {
            font-weight: 700;
            color: #16a34a;
        }

        .total-row td, .total-row th {
            background: #f0fdf4 !important;
            border-top: 2px solid #bbf7d0 !important;
            font-weight: 800;
        }

        .total-row td {
            color: #16a34a;
            font-size: 14.5px;
        }

        .no-data-row td, .no-data-row th {
            padding: 26px !important;
            color: #9ca3af;
            font-weight: 600;
        }

        .no-data-row i {
            display: block;
            font-size: 22px;
            margin-bottom: 6px;
            color: #d1d5db;
        }

        @media print {
            .filter-card, .filter-actions, .card-header {
                display: none !important;
            }
        }

        @media (max-width: 767px) {
            .report-wrapper {
                padding: 10px;
            }

            .doctor-meta-pills {
                margin-left: 0;
            }
        }
    </style>
@endpush
@section('main-content')
    <div class="row">
        <div class="card">
            <div class="card-header card_hearder_mimi">
                <div class="card-title card_hearder_mimi_text"><i class="fas fa-hand-holding-usd mr-2"></i>{{ $title }} Report</div>
            </div>
            <div class="card-body p-0">
                <div class="col-md-12 border-right">
                    <form method="POST" action="{{ $action }}">
                        @csrf
                        <div class="filter-card">
                            <div class="row align-items-end">
                                <div class="col-sm-2">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><i class="fas fa-layer-group mr-1"></i>Section</label>
                                        <select name="section" id="section" class="form-control">
                                            @foreach (['OPD'] as $sec)
                                                <option value="{{ $sec }}"
                                                    {{ @$request_data['section'] == $sec ? 'selected' : '' }}>
                                                    {{ $sec }}</option>
                                            @endforeach
                                        </select>
                                        @error('section')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><i class="fas fa-user-md mr-1"></i>Doctor</label>
                                        <select name="doctor[]" id="doctor" class="form-control select2-show-search"
                                            multiple>
                                            <option value="">Select Doctor</option>
                                            @foreach ($doctors as $doc)
                                                <option value="{{ $doc->charge_id }}"
                                                    @if (count($request_data['doctor']) < 5) {{ in_array($doc->charge_id, $request_data['doctor']) ? 'selected' : '' }} @endif>
                                                    Dr. {{ $doc->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('doctor')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><i class="fas fa-calendar-alt mr-1"></i>From Date</label>
                                        <input type="text" class="form-control datePickr"
                                            value="{{ dateFor(@$request_data['from_date']) }}" id="fromDate"
                                            name="from_date" placeholder="Choose From Date">
                                        @error('from_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><i class="fas fa-calendar-alt mr-1"></i>To Date</label>
                                        <input type="text" class="form-control datePickr"
                                            value="{{ dateFor(@$request_data['to_date']) }}" id="toDate" name="to_date"
                                            placeholder="Choose To Date">
                                        @error('to_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="filter-actions">
                                        <button type="submit" class="btn btn-primary px-3"><i
                                                class="fas fa-search"></i> Search</button>
                                        <a href="{{ $action }}" class="btn btn-warning px-3"><i
                                                class="fas fa-history"></i> Reset</a>
                                        <button type="button" onclick="window.print()" class="btn btn-info px-3"><i
                                                class="fas fa-print"></i> Print</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- END GRAPHS SECTION -->
            <div class="report-wrapper">
                <div class="table-card">
                    <div class="table-responsive" id="table-responsive">
                        <table class="table table-bordered text-nowrap payout-table mb-0"
                            style="width:100%; border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr>
                                    <th style="position: sticky; top: 0; z-index: 2;">#</th>
                                    <th style="position: sticky; top: 0; z-index: 2;">Billing ID</th>
                                    <th style="position: sticky; top: 0; z-index: 2;">Date</th>
                                    <th style="position: sticky; top: 0; z-index: 2;">Section</th>
                                    <th style="position: sticky; top: 0; z-index: 2;">Patient</th>
                                    <th style="position: sticky; top: 0; z-index: 2;">Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($request_data['doctor'] as $charge_id)
                                    @php
                                        $doctor = $doctors->firstWhere('charge_id', $charge_id);
                                        $doctorItems = $response->where('charge_id', $charge_id);
                                        $patientCount = $doctorItems->count();
                                        $total = $doctorItems->sum('commission_amount');
                                    @endphp

                                    @if ($doctor)
                                        <tr class="doctor-group-row">
                                            <th colspan="6" class="text-left">
                                                <div class="doctor-group-header">
                                                    <span class="doctor-avatar"><i class="fas fa-user-md"></i></span>
                                                    <span class="doctor-name">Dr. {{ $doctor->name }}</span>
                                                </div>
                                                <div class="doctor-meta-pills">
                                                    <span class="meta-pill">Doctor Rate: <strong>₹{{ $doctor->doctor_fees }}</strong></span>
                                                    <span class="meta-pill">Total Patients: <strong>{{ $patientCount }}</strong></span>
                                                    <span class="meta-pill">Section: <strong>{{ @$request_data['section'] }}</strong></span>
                                                    <span class="meta-pill">Date: <strong>{{ dateFor(@$request_data['from_date']) }} to
                                                        {{ dateFor(@$request_data['to_date']) }}</strong></span>
                                                </div>
                                            </th>
                                        </tr>

                                        @if ($patientCount > 0)
                                            @foreach ($doctorItems as $loopIndex => $item)
                                                <tr>
                                                    <td class="row-index">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('bill.billing-details', [strtolower($item->section), ed($item->billing_id, true)]) }}" class="patient-link" style="color:#2563eb;font-weight:700;text-decoration:none;">{{ $item->uid }}</a></td>
                                                    <td>{{ dateFor($item->bill_date, true) }}</td>
                                                    <td>{{ $item->section }}</td>
                                                    <td>{{ strtoupper($item->name) }} ({{ $item->patient_uhid ?? $item->patient_id }})</td>
                                                    <td class="amount-cell">₹{{ $item->commission_amount }}</td>
                                                </tr>
                                            @endforeach

                                            <tr class="total-row">
                                                <th colspan="5" class="text-right text-center">Total Amount</th>
                                                <td>₹ {{ number_format($total, 2) }}</td>
                                            </tr>
                                        @else
                                            <tr class="no-data-row">
                                                <th colspan="6" class="text-center"><i class="fas fa-inbox"></i>No Data Found</th>
                                            </tr>
                                        @endif
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $('.data-table').DataTable({
            "pageLength": 50, // Default number of rows per page
            "lengthMenu": [10, 25, 50, 100, 200], // Dropdown options for rows per page
            "language": {
                "emptyTable": "No data available in table" // Custom message when table is empty
            }
        });
    </script>
@endpush
