@extends('layouts.structure')
@push('title')
    <title>Admittion Report</title>
@endpush

@push('css')
    <style>
        @import url(https://fonts.googleapis.com/css?family=Roboto);

        body {
            font-family: Roboto, sans-serif;
        }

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
            padding: 4px 16px 16px;
        }

        table.dataTable thead th {
            background-color: #33556f !important;
            color: #fff !important;
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-color: #d9d9d9 !important;
            vertical-align: middle;
        }

        table.dataTable tbody td {
            font-size: 13.5px;
            color: #374151;
            vertical-align: middle;
        }

        table.dataTable tbody tr:hover td {
            background: #f4f9ff !important;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #dfe3e8;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #2563eb;
            outline: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
            border-radius: 6px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 6px;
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
        }
    </style>
@endpush

@section('main-content')
    <div class="row">
        <div class="col-lg-12 col-xl-12 col-md-12 col-sm-12">
            <div class="card">
                <div class="card-header card_hearder_mimi justify-content-between">
                    <h4 class="card-title card_hearder_mimi_text"><i class="fas fa-notes-medical mr-2"></i>Admission Report</h4>
                </div>

                <div class="card-body p-0">
                    <div class="col-md-12 border-right">
                        <form method="POST" id="filterForm">
                            @csrf
                            <div class="filter-card">
                                <div class="row align-items-end">

                                    <div class="col-sm-2">
                                        <div class="form-group mb-0">
                                            <label class="form-label"><i class="fas fa-list mr-1"></i>Status</label>
                                            <select class="form-control" name="patient_status" id="patient_status">
                                                <option value="1" selected>Admission</option>
                                                <option value="2">Admitted</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- FROM DATE (ONLY for Admission now) --}}
                                    <div class="col-sm-2" id="fromWrap">
                                        <div class="form-group mb-0">
                                            <label class="form-label"><i class="fas fa-calendar-alt mr-1"></i>From Date</label>
                                            <input type="text" value="" class="form-control datePickr" id="fromDate"
                                                name="from_date" placeholder="Choose From Date">
                                        </div>
                                    </div>

                                    {{-- TO DATE (always visible, single-date for Admitted) --}}
                                    <div class="col-sm-2" id="toWrap">
                                        <div class="form-group mb-0">
                                            <label class="form-label"><i class="fas fa-calendar-alt mr-1"></i>To Date</label>
                                            <input type="text" value="" class="form-control datePickr" id="toDate"
                                                name="to_date" placeholder="Choose Date">
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="filter-actions">
                                            <button type="submit" class="btn btn-primary px-3">
                                                <i class="fas fa-filter"></i> Filter
                                            </button>

                                            <button type="button" class="btn btn-success px-3" id="todayBtn">
                                                <i class="fas fa-calendar-week"></i> Today
                                            </button>

                                            <button type="button" class="btn btn-warning px-3" id="resetBtn">
                                                <i class="fas fa-history"></i> Reset
                                            </button>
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
                            <table class="table table-bordered data-table">
                                <thead></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script type="text/javascript">
    var table;

    function todayStr() {
        return moment().format('DD-MM-YYYY');
    }

    function last30DaysStr() {
        return moment().subtract(30, 'days').format('DD-MM-YYYY');
    }

    // ✅ Admission => show From+To (30 days range)
    // ✅ Admitted  => show only single date (To date)
    function applyPatientStatusUI() {
        const status = $('#patient_status').val();

        if (status === '1') {
            // Admission => range
            $('#fromWrap').show();
            $('#fromDate').val(last30DaysStr());
            $('#toDate').val(todayStr());

        } else if (status === '2') {
            // Admitted => single date
            $('#fromWrap').hide();
            $('#fromDate').val('');
            $('#toDate').val(todayStr());

        } else {
            // fallback
            $('#fromWrap').show();
            $('#fromDate').val('');
            $('#toDate').val('');
        }
    }

    // ✅ Prepare request dates
    // Admission (1): keep range
    // Admitted (2): from_date = to_date (single date)
    function getFinalDatesForRequest() {
        const status = $('#patient_status').val();
        let from = $('#fromDate').val();
        let to = $('#toDate').val();

        if (status === '1') {
            // Admission range
            if (!from) from = last30DaysStr();
            if (!to) to = todayStr();
        }

        if (status === '2') {
            // Admitted single day
            if (!to) to = todayStr();
            from = to;
        }

        return { from_date: from, to_date: to };
    }

    // ✅ Filter button only
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        table.draw();
        updateAdmissionExportLinks();
    });

    // ✅ only UI change (NO auto filter)
    $('#patient_status').on('change', function() {
        applyPatientStatusUI();
        updateAdmissionExportLinks();
    });

    // ✅ Today button reloads table
    $('#todayBtn').on('click', function() {
        const status = $('#patient_status').val();

        if (status === '1') {
            $('#fromDate').val(last30DaysStr());
            $('#toDate').val(todayStr());
        } else if (status === '2') {
            $('#fromDate').val('');
            $('#toDate').val(todayStr());
        }

        table.draw();
        updateAdmissionExportLinks();
    });

    // ✅ Reset button reloads table (default Admission)
    $('#resetBtn').on('click', function() {
        $('#patient_status').val('1');
        applyPatientStatusUI();

        table.draw();
        updateAdmissionExportLinks();
    });

    $(function() {
        // ✅ default Admission on load
        $('#patient_status').val('1');
        applyPatientStatusUI();

        table = $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 50,
            lengthMenu: [
                [50, 100, 200, 300, 400],
                [50, 100, 200, 300, 400]
            ],
            ajax: {
                url: "{{ route('reports.admission') }}",
                data: function(d) {
                    const dates = getFinalDatesForRequest();
                    d.patient_status = $('#patient_status').val();
                    d.from_date = dates.from_date;
                    d.to_date = dates.to_date;
                }
            },
            columns: [{
                    data: null,
                    name: 'sl_no',
                    title: 'SN',
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    },
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'billBtn',
                    name: 'bill.uid',
                    title: 'Bill No',
                },
                {
                    data: 'patient_name',
                    name: 'p.name',
                    title: 'Patient Name',
                    render: function(data, type, row, meta) {
                        return `${row.patient_name} (${row.patient_uhid || row.patient_id})`;
                    },
                },
                {
                    data: 'adm_date',
                    name: 'ipd_registers.admission_date',
                    title: 'Admission Date',
                },
                {
                    data: 'dis_date',
                    name: 'ipd_registers.discharge_at',
                    title: 'Discharge Date',
                },
                {
                    data: 'stay_days',
                    name: 'stay_days',
                    title: 'Stay (Days)',
                },
                {
                    data: 'doctor_name',
                    name: 'u.name',
                    title: 'Doctor Name',
                },
                {
                    data: 'type',
                    name: 'ipd_registers.type',
                    title: 'Patient Type',
                },
            ],
            rowCallback: function(row, data) {
                $(row).css('background-color', '#d3fdf7');
            }
        });

        updateAdmissionExportLinks();
    });

    function updateAdmissionExportLinks() {
        const params = new URLSearchParams();
        const dates = getFinalDatesForRequest();

        const fields = {
            patient_status: $('#patient_status').val(),
            from_date: dates.from_date,
            to_date: dates.to_date,
        };

        Object.keys(fields).forEach(function(key) {
            const value = fields[key];
            if (value) params.set(key, value);
        });

        const query = params.toString();
        ['#dischargePdfExport', '#dischargeExcelExport'].forEach(function(selector) {
            const link = $(selector);
            if (!link.length) return;
            const baseUrl = link.data('base-url') || link.attr('href');
            link.attr('href', query ? `${baseUrl}?${query}` : baseUrl);
        });
    }
</script>
@endpush
