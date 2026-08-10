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

        .doctor-meta-pills.no-name {
            margin-left: 0;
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

        .patient-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .patient-link:hover {
            text-decoration: underline;
        }

        .section-tag {
            font-size: 11px;
        }

        .modal-content {
            border-radius: 14px;
            overflow: hidden;
            border: none;
        }

        .modal-header {
            background: #33556f;
            color: #fff;
        }

        .modal-header .close {
            color: #fff;
            opacity: .85;
        }

        .modal-body table thead th {
            background-color: #33556f !important;
            color: #fff !important;
            font-size: 12.5px;
            text-transform: uppercase;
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
    @php
        $commissionAllowedUsers = [1, 2];
    @endphp
    <div class="row">
        <div class="card">
            <div class="card-header card_hearder_mimi">
                <div class="card-title card_hearder_mimi_text"><i class="fas fa-percentage mr-2"></i>{{ $title }}</div>
            </div>
            <div class="card-body p-0">
                <div class="col-md-12 border-right">
                    <form method="POST" action="{{ $action }}">
                        @csrf
                        <div class="filter-card">

                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <div class="row align-items-end">
                                <div class="col-sm-2">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><i class="fas fa-user-md mr-1"></i>Referral By</label>
                                        <select name="referral[]" id="referral" class="form-control select2-show-search" multiple>
                                            <option value="">Select Referral</option>
                                            <option value="all" @if( !empty($request_data['referral']) && $request_data['referral'][0] == 'all' ) selected @endif >All</option>
                                            @foreach ($referral as $referral_by)
                                                @php
                                                    if( $referral_by->id == 4 ){
                                                        continue;
                                                    }
                                                @endphp
                                                <option value="{{ $referral_by->id }}"
                                                    @if( !empty($request_data['referral']) && in_array($referral_by->id, $request_data['referral']))
                                                        selected
                                                    @endif>
                                                    Dr. {{ $referral_by->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('referral')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-3">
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
                                <div class="col-sm-3">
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
                                        {{--<a href="{{ route('reports.commission-report-export', ['format' => 'pdf']) }}"
                                           class="btn btn-danger px-3 mr-2" id="comPdfExport"
                                           data-base-url="{{ route('reports.commission-report-export', ['format' => 'pdf']) }}"><i class="fas fa-file-pdf"></i> PDF</a>
                                        <a href="{{ route('reports.commission-report-export', ['format' => 'excel']) }}"
                                           class="btn btn-success px-3" id="comExcelExport"
                                           data-base-url="{{ route('reports.commission-report-export', ['format' => 'excel']) }}"><i class="fas fa-file-excel"></i> Excel</a>
                                         <button type="button" onclick="window.print()" class="btn btn-info px-3"><i
                                                class="fas fa-print"></i> Print</button> --}}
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
                                    <th style="position: sticky; top: 0; z-index: 2;">Patient</th>
                                    <th style="position: sticky; top: 0; z-index: 2;">Lab Amount</th>
                                    <th style="position: sticky; top: 0; z-index: 2;">Commission Amount</th>
                                    <th style="position: sticky; top: 0; z-index: 2;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($request_data['referral']) && in_array('all', $request_data['referral'], true))
                                    {{-- @foreach ($request_data['referral'] as $charge_id) --}}

                                        @php
                                            // $_referral = $referral->firstWhere('id', $charge_id);
                                            // $totalItems = $response->where('referred_by_id', $charge_id);
                                            $patientCount = $response->count();
                                        @endphp

                                        <tr class="doctor-group-row">
                                            <th colspan="7" class="text-left">
                                                <div class="doctor-meta-pills no-name">
                                                    <span class="meta-pill">Total Patients: <strong>{{ $patientCount }}</strong></span>
                                                    <span class="meta-pill">Date: <strong>{{ dateFor(@$request_data['from_date']) }} to
                                                        {{ dateFor(@$request_data['to_date']) }}</strong></span>
                                                </div>
                                            </th>
                                        </tr>

                                        @if ( $patientCount > 0 )
                                            @php
                                                $s = 1;
                                            @endphp
                                            @foreach ($response as $charge)
                                                <tr>
                                                    <td class="row-index">{{ $s++ }}</td>
                                                    <td>
                                                        <a href="{{ route('bill.billing-details', [strtolower($charge->section), ed($charge->billing_id, true)]) }}" class="patient-link">{{ $charge->uid }}</a>
                                                        <span class="badge badge-gradient-success section-tag mt-2">{{ $charge->section }}</span>
                                                    </td>
                                                    <td>{{ dateFor($charge->bill_date, true) }}</td>
                                                    <td>
                                                        @if( empty($charge->master_id) )
                                                            <a href="javascript:void(0)" class="openModal" onClick="getData('referred_by', '{{ $charge->referred_by_id }}', '{{ $charge->billing_id }}')">
                                                                {{ $charge->patient_name }} ({{ $charge->patient_uhid ?? $charge->patient_id }})
                                                            </a>
                                                        @else
                                                            {{ $charge->patient_name }} ({{ $charge->patient_uhid ?? $charge->patient_id }})
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if( $charge->sub_total > 0 )
                                                        ₹ {{ number_format($charge->sub_total, 2) }}
                                                        @else
                                                        ₹ {{ number_format($charge->total, 2) }}
                                                        @endif
                                                    </td>
                                                    <td class="amount-cell">
                                                        @if( !empty($charge->commission_total_amount) )
                                                            ₹ {{ number_format($charge->commission_total_amount, 2) }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if( !empty($charge->master_id) )
                                                        <a href="{{ route('reports.commission-report-view', $charge->master_id) }}" class="btn btn-sm btn-outline-info mx-1" title="View"><i class="fa fa-eye"></i> View</a>
                                                        @endif

                                                        @if( empty($charge->master_approved_by) && !empty($charge->master_id) && !empty($uid) && in_array((int) $uid, $commissionAllowedUsers, true) )
                                                            <a href="javascript:void(0)" onclick="getData('referred_by', '{{ $charge->referred_by_id }}', '{{ $charge->billing_id }}', '{{ $charge->master_id }}')" class="btn btn-sm btn-outline-info mx-1" title="Edit"><i class="fa fa-edit"></i> Edit</a>
                                                        @endif

                                                        @if( empty($charge->master_approved_by) && !empty($charge->master_id) )
                                                            <a onClick="deleteCommission('{{ $charge->master_id }}')" class="btn btn-sm btn-outline-danger mx-1" title="Delete"><i class="fa fa-trash"></i> Delete</a>
                                                        @endif

                                                        @if( !empty($charge->master_approved_by) )
                                                            <span class="badge badge-gradient-success" style="font-size: .8rem; padding: 0.4rem 0.55rem;">Approved <br /><small>{{ dateFor($charge->master_approved_at) }}</small></span>
                                                        @else
                                                            @if( !empty($charge->master_id) && !empty($uid) && in_array((int) $uid, $commissionAllowedUsers, true) )
                                                                <a onClick="approveCommission('{{ $charge->master_id }}')" class="btn btn-sm btn-outline-info mx-1" title="Approve"><i class="fa fa-check"></i> Approve</a>
                                                            @endif
                                                        @endif

                                                        @if( !empty($charge->master_paid_by) )
                                                            <span class="badge badge-gradient-success" style="font-size: .8rem; padding: 0.4rem 0.55rem;">Paid</span>
                                                        @else
                                                            @if( !empty($charge->master_approved_by) && !empty($charge->master_id) && !empty($uid) && in_array((int) $uid, $commissionAllowedUsers, true) )
                                                                <a onClick="payCommission('{{ $charge->master_id }}')" class="btn btn-sm btn-outline-info mx-1" title="Approve"><i class="fa fa-check"></i> Pay</a>
                                                            @endif
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif

                                    {{-- @endforeach --}}
                                @endif

                                @if (!empty($request_data['referral']) && !in_array('all', $request_data['referral'], true))
                                    @foreach ($request_data['referral'] as $charge_id)

                                        @php
                                            $_referral = $referral->firstWhere('id', $charge_id);
                                            $totalItems = $response->where('referred_by_id', $charge_id);
                                            $patientCount = $totalItems->count();
                                        @endphp

                                        <tr class="doctor-group-row">
                                            <th colspan="7" class="text-left">
                                                <div class="doctor-group-header">
                                                    <span class="doctor-avatar"><i class="fas fa-user-md"></i></span>
                                                    <span class="doctor-name">{{ $_referral->name }}</span>
                                                </div>
                                                <div class="doctor-meta-pills">
                                                    <span class="meta-pill">Total Patients: <strong>{{ $patientCount }}</strong></span>
                                                    <span class="meta-pill">Date: <strong>{{ dateFor(@$request_data['from_date']) }} to
                                                        {{ dateFor(@$request_data['to_date']) }}</strong></span>
                                                </div>
                                            </th>
                                        </tr>

                                        @if ( count($totalItems) > 0 )
                                            @php
                                                $s = 1;
                                            @endphp
                                            @foreach ($totalItems as $charge)
                                                <tr>
                                                    <td class="row-index">{{ $s++ }}</td>
                                                    <td>
                                                        <a href="{{ route('bill.billing-details', [strtolower($charge->section), ed($charge->billing_id, true)]) }}" class="patient-link">{{ $charge->uid }}</a>
                                                        <span class="badge badge-gradient-success section-tag mt-2">{{ $charge->section }}</span>
                                                    </td>
                                                    <td>{{ dateFor($charge->bill_date, true) }}</td>
                                                    <td>
                                                        @if( empty($charge->master_id) )
                                                            <a href="javascript:void(0)" class="openModal" onClick="getData('referred_by', '{{ $charge_id }}', '{{ $charge->billing_id }}')">
                                                                {{ $charge->patient_name }} ({{ $charge->patient_uhid ?? $charge->patient_id }})
                                                            </a>
                                                        @else
                                                            {{ $charge->patient_name }} ({{ $charge->patient_uhid ?? $charge->patient_id }})
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if( $charge->sub_total > 0 )
                                                        ₹ {{ number_format($charge->sub_total, 2) }}
                                                        @else
                                                        ₹ {{ number_format($charge->total, 2) }}
                                                        @endif
                                                    </td>
                                                    <td class="amount-cell">
                                                        @if( !empty($charge->commission_total_amount) )
                                                            ₹ {{ number_format($charge->commission_total_amount, 2) }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if( !empty($charge->master_id) )
                                                        <a href="{{ route('reports.commission-report-view', $charge->master_id) }}" class="btn btn-sm btn-outline-info mx-1" title="View"><i class="fa fa-eye"></i> View</a>
                                                        @endif

                                                        @if( empty($charge->master_approved_by) && !empty($charge->master_id) && !empty($uid) && in_array((int) $uid, $commissionAllowedUsers, true) )
                                                            <a href="javascript:void(0)" onclick="getData('referred_by', '{{ $charge->referred_by_id }}', '{{ $charge->billing_id }}', '{{ $charge->master_id }}')" class="btn btn-sm btn-outline-info mx-1" title="Edit"><i class="fa fa-edit"></i> Edit</a>
                                                        @endif

                                                        @if( empty($charge->master_approved_by) && !empty($charge->master_id) )
                                                            <a onClick="deleteCommission('{{ $charge->master_id }}')" class="btn btn-sm btn-outline-danger mx-1" title="Delete"><i class="fa fa-trash"></i> Delete</a>
                                                        @endif

                                                        @if( !empty($charge->master_approved_by) )
                                                            <span class="badge badge-gradient-success" style="font-size: .8rem; padding: 0.4rem 0.55rem;">Approved <br /><small>{{ dateFor($charge->master_approved_at) }}</small></span>
                                                        @else
                                                            @if( !empty($charge->master_id) && !empty($uid) && in_array((int) $uid, $commissionAllowedUsers, true) )
                                                                <a onClick="approveCommission('{{ $charge->master_id }}')" class="btn btn-sm btn-outline-info mx-1" title="Approve"><i class="fa fa-check"></i> Approve</a>
                                                            @endif
                                                        @endif

                                                        @if( !empty($charge->master_paid_by) )
                                                            <span class="badge badge-gradient-success" style="font-size: .8rem; padding: 0.4rem 0.55rem;">Paid</span>
                                                        @else
                                                            @if( !empty($charge->master_approved_by) && !empty($charge->master_id) && !empty($uid) && in_array((int) $uid, $commissionAllowedUsers, true) )
                                                                <a onClick="payCommission('{{ $charge->master_id }}')" class="btn btn-sm btn-outline-info mx-1" title="Approve"><i class="fa fa-check"></i> Pay</a>
                                                            @endif
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif

                                    @endforeach
                                @endif

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

<form id="conssion">
    @csrf
    <input type="hidden" name="master_id" id="commissionMasterId">
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div style="min-width:600px;" class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Patient Test Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered text-nowrap" style="width:100%; border-collapse: separate; border-spacing: 1%;">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Bill ID</th>
                                <th class="text-center">Test Name</th>
                                <th class="text-center">Test Amount</th>
                                <th class="text-center">Commission(%)</th>
                                <th class="text-center">Commission Amount</th>
                            </tr>
                        </thead>
                        <tbody id="userTable">
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-end">Total Commission</th>
                                <th>
                                    <input type="text" name="commission_total_amount" class="form-control commission-total" id="commissionTotal" readonly>
                                    <!-- or: <span id="commissionTotalText"></span> -->
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" id="saveBtn" class="btn btn-success">Save Commission</button>
                    <button type="button" id="close-btn" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                </div>
            </div>
        </div>
    </div>
</form>


<div id="loader" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%);">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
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
        const commissionFormatter = new Intl.NumberFormat('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        function getData(user_type, type_id, bill_id, master_id = null){

            $("#userTable").html('');
            $('#commissionTotal').val('');
            $('#commissionMasterId').val('');

            if( !bill_id ){
                return;
            }

            const payload = {
                _token: '{{ csrf_token() }}',
                bill_id: bill_id,
                user_type: user_type,
                type_id: type_id
            };

            if (master_id) {
                payload.master_id = master_id;
            }

            $.ajax({
                url: "{{ route('reports.commission-patient-charge') }}",
                type: "POST",
                data: payload,
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(response) {
                    if(response.status == 'success') {
                        const rows = Array.isArray(response.data) ? response.data : [];
                        const rowType = response.type || user_type;
                        const rowTypeId = response.type_id ?? type_id ?? '';
                        const currentMasterId = response.master_id || master_id || '';
                        const responsePatientId = response.patient_id || '';
                        const responseBilling = response.bill_id || bill_id;

                        $('#commissionMasterId').val(currentMasterId);

                        if (rows.length === 0) {
                            $("#userTable").append('<tr><td colspan="6" class="text-center">No charge data found.</td></tr>');
                        } else {
                            rows.forEach(function(user, index) {
                                const s_no = index + 1;
                                const amountValue = Number(user.amount ?? user.charge_amount ?? 0) || 0;
                                const formattedAmount = commissionFormatter.format(amountValue);
                                const patientId = user.patient_id ?? responsePatientId;
                                const billingId = user.billing_id ?? responseBilling;
                                const discountPercent = typeof user.discount !== 'undefined' && user.discount !== null ? user.discount : '';
                                const discountAmount = typeof user.discount_amount !== 'undefined' && user.discount_amount !== null ? user.discount_amount : '';

                                $("#userTable").append(`
                                    <tr>
                                        <td class="text-center">${s_no}</td>
                                        <td class="text-center">${billingId}</td>
                                        <td class="text-center">${user.charge_name ?? ''}</td>
                                        <td class="text-center amount-text">₹ ${formattedAmount}</td>
                                        <td class="text-center">
                                            <input type="number" min="0" class="discount" name="discount[]" value="${discountPercent}">
                                            <input type="hidden" class="total-amount" name="total_amount[]" value="${amountValue}">
                                            <input type="hidden" name="bill_id" value="${billingId}">
                                            <input type="hidden" name="patient_id" value="${patientId}">
                                            <input type="hidden" name="charge_id[]" value="${user.charge_id ?? ''}">
                                            <input type="hidden" name="type" value="${rowType}">
                                            <input type="hidden" name="type_id" value="${rowTypeId}">
                                        </td>
                                        <td>
                                            <input type="text" class="discount-amount" name="discount_amount[]" readonly value="${discountAmount}">
                                        </td>
                                    </tr>
                                `);
                            });
                        }

                        recalcTotal();
                        var myModal = new bootstrap.Modal(document.getElementById('exampleModal'));
                        myModal.show();
                    } else {
                        alert(response.message || 'No charge data found.');
                    }
                },
                error: function(error) {
                    console.log(error);
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        }

        $('#saveBtn').on('click', function (e) {
            e.preventDefault();

            let invalid = false, firstBad = null;

            $('.discount').each(function () {
                const v = $(this).val().trim();

                if (v === '') {                 // empty → set to 0
                $(this).val(0);
                return;
                }

                const n = Number(v);
                if (!Number.isFinite(n) || n < 0) {
                invalid = true;
                firstBad = firstBad || this;
                return false; // break .each
                }
            });

            if (invalid) {
                alert('Discount must be a number that is 0 or greater.');
                if (firstBad) firstBad.focus();
                return; // don’t submit
            }

            const fd = new FormData(document.getElementById('conssion'));

            $.ajax({
                url: "{{ route('reports.commission-discount') }}",
                type: "POST",
                dataType: "json",
                data: fd,
                processData: false,     // required for FormData
                contentType: false,     // required for FormData
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                beforeSend() { $("#loader").show(); },
                success(res) {
                if (String(res.status) === '1') {
                    location.reload();
                } else {
                    alert(res.message || 'Save failed.');
                }
                },
                error(xhr) {
                console.log('AJAX error:', xhr.status, xhr.responseText);
                alert('Request failed.');
                },
                complete() { $("#loader").hide(); }
            });
        });

        /* amount calculate start */

        function toNum(v){ return parseFloat(String(v).replace(/,/g,'')) || 0; }
        function fmt2(n){ return Number(n).toFixed(2); }


        function recalcRow($tr){
        let amount = toNum($tr.find('.total-amount').val());
        if (!amount) amount = toNum($tr.find('.amount-text').text());

        let pct = toNum($tr.find('.discount').val());
        if (pct < 0) pct = 0;
        if (pct > 100) pct = 100;

        const commAmt = amount * (pct / 100);
        $tr.find('.discount-amount').val(fmt2(commAmt));
        }

        function recalcTotal(){
        let sum = 0;
        $('.discount-amount').each(function(){
            sum += toNum($(this).val());
        });
        $('#commissionTotal').val(fmt2(sum));
        // If you used a <span>, uncomment the next line:
        // $('#commissionTotalText').text(fmt2(sum));
        }

        // When user types/pastes a commission %
$(document).on('input change', '.discount', function () {
  const $tr = $(this).closest('tr');
  recalcRow($tr);
  recalcTotal();
});

// If rows can be added dynamically, re-run totals after adding a row
// Also initialize totals on first load:
$(function(){
  // compute each existing row once
  $('#commissionTable tbody tr').each(function(){ recalcRow($(this)); });
  recalcTotal();
});



        /* amount calculate end */

        function approveCommission(master_id){

            if( master_id ){
                if (!confirm('Approve this commission?')) return;
                $.ajax({
                    url: "{{ route('reports.commission-report-approved') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        master_id: master_id
                    },
                    beforeSend: function() {
                        $("#loader").show();
                    },
                    success: function(response) {
                        if(response.status == '1') {
                            location.reload();
                        } else {
                            alert(response.message || 'Save failed.');
                        }
                    },
                    error: function(error) {
                        console.log(error);
                    },
                    complete: function() {
                        $("#loader").hide();
                    }
                });
            }

        }

        function payCommission(master_id){

            if( master_id ){
                if (!confirm('Pay this commission?')) return;
                $.ajax({
                    url: "{{ route('reports.commission-report-paid') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        master_id: master_id
                    },
                    beforeSend: function() {
                        $("#loader").show();
                    },
                    success: function(response) {
                        if(response.status == '1') {
                            location.reload();
                        } else {
                            alert(response.message || 'Save failed.');
                        }
                    },
                    error: function(error) {
                        console.log(error);
                    },
                    complete: function() {
                        $("#loader").hide();
                    }
                });
            }

        }

        function deleteCommission(master_id){

            if( master_id ){
                if (!confirm('Delete this commission?')) return;
                $.ajax({
                    url: "{{ route('reports.commission-report-delete') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        master_id: master_id
                    },
                    beforeSend: function() {
                        $("#loader").show();
                    },
                    success: function(response) {
                        if(response.status == '1') {
                            location.reload();
                        } else {
                            alert(response.message || 'Delete failed.');
                        }
                    },
                    error: function(error) {
                        console.log(error);
                    },
                    complete: function() {
                        $("#loader").hide();
                    }
                });
            }

        }
    </script>
@endpush

@push('js')
    <script>
        function updateCommissionExportLinks() {
            const params = new URLSearchParams();
            const marketBy = $('#market_by').val() || [];
            const provider = $('#provider').val() || [];
            const referral = $('#referral').val() || [];
            const from = $('#fromDate').val();
            const to = $('#toDate').val();

            marketBy.forEach(v => params.append('market_by[]', v));
            provider.forEach(v => params.append('provider[]', v));
            referral.forEach(v => params.append('referral[]', v));
            if (from) params.set('from_date', from);
            if (to) params.set('to_date', to);

            const query = params.toString();
            ['#comPdfExport', '#comExcelExport'].forEach(function(sel){
                const link = $(sel);
                if (!link.length) return;
                const baseUrl = link.data('base-url') || link.attr('href');
                link.attr('href', query ? `${baseUrl}?${query}` : baseUrl);
            });
        }
        $(document).on('change', '#market_by, #provider, #referral, #fromDate, #toDate', updateCommissionExportLinks);
        $(document).ready(updateCommissionExportLinks);
    </script>
@endpush
