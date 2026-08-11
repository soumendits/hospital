@extends('layouts.structure')
@push('title')
    <title>Receipt List</title>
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

        /* ---------- Chart area ---------- */
        .chart-card {
            padding: 4px 16px 20px;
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
            filter: brightness(0.98);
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
                    <h4 class="card-title card_hearder_mimi_text"><i class="fas fa-receipt mr-2"></i>Receipt List</h4>
                </div>
                <div class="card-body p-0">
                    <div class="col-md-12 border-right">
                        <form method="POST" id="filterForm">
                            @csrf
                            <div class="filter-card">
                                <div class="row align-items-end">
                                    <div class="col-sm-3">
                                        <div class="form-group mb-0">
                                            <label class="form-label"><i class="fas fa-search mr-1"></i>Search Field</label>
                                            <select class="form-control" name="field_name" id="fieldName"
                                                onchange="changeField()">
                                                <option value="">SELECT FIELD</option>
                                                <option value="p.name">PATIENT NAME</option>
                                                <option value="p.uhid">UHID</option>
                                                <option value="p.phone">MOBILE</option>
                                                <option value="payments.section">SECTION</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-2" id="textInput">
                                        <div class="form-group mb-0">
                                            <label class="form-label">Value</label>
                                            <input type="text" value="" class="form-control" id="fieldValue"
                                                name="field_value" placeholder="Field Value">
                                        </div>
                                    </div>
                                    <div class="col-sm-3 d-none" id="selcetInput">
                                        <div class="form-group mb-0">
                                            <label class="form-label">Section</label>
                                            <select class="form-control" name="select_value" id="selectValue">
                                                <option value="OPD">OPD</option>
                                                <option value="EMG">EMG</option>
                                                <option value="IPD">IPD</option>
                                                <option value="DIALYSIS">DIALYSIS</option>
                                                <option value="DAYCARE">DAYCARE</option>
                                                <option value="INVESTIGATION">INVESTIGATION</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group mb-0">
                                            <label class="form-label"><i class="fas fa-calendar-alt mr-1"></i>From Date</label>
                                            <input type="text" value="" class="form-control datePickr"
                                                id="fromDate" name="from_date" placeholder="Choose From Date">
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group mb-0">
                                            <label class="form-label"><i class="fas fa-calendar-alt mr-1"></i>To Date</label>
                                            <input type="text" value="" class="form-control datePickr"
                                                id="toDate" name="to_date" placeholder="Choose To Date">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <div class="filter-actions">
                                            <button type="submit" class="btn btn-primary px-3"><i
                                                    class="fas fa-filter"></i> Filter</button>
                                            <button type="button" class="btn btn-success px-3" id="todayBtn"><i
                                                    class="fas fa-calendar-week"></i> Today</button>
                                            <button type="button" class="btn btn-warning px-3" id="resetBtn"><i
                                                    class="fas fa-history"></i> Reset</button>
                                            <a href="{{ route('reports.receipt.export', ['format' => 'pdf']) }}"
                                                id="receiptPdfExport"
                                                data-base-url="{{ route('reports.receipt.export', ['format' => 'pdf']) }}"
                                                class="btn btn-danger px-3"><i class="fas fa-file-pdf"></i> PDF</a>
                                            <a href="{{ route('reports.receipt.export', ['format' => 'excel']) }}"
                                                id="receiptExcelExport"
                                                data-base-url="{{ route('reports.receipt.export', ['format' => 'excel']) }}"
                                                class="btn btn-success px-3"><i class="fas fa-file-excel"></i> Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- END GRAPHS SECTION -->
                <div class="report-wrapper">
                    {{-- PIE CHART --}}
                    <div class="row" id="receiptModePieContainer" style="display:none;">
                        <div class="col-12 col-lg-8 offset-lg-2">
                            <div class="chart-card">
                                <div id="receiptModePieChart" style="height: 370px;"></div>
                            </div>
                        </div>
                    </div>
                    {{-- END PIE CHART --}}
                    <div class="table-card">
                        <div class="table-responsive" id="table-responsive">
                            <table class="table table-bordered text-nowrap data-table">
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
        var receiptModePieChart = null;

        function renderReceiptModePieChart(labels, series) {
            var options = {
                chart: {
                    type: 'pie',
                    height: 350
                },
                labels: labels,
                series: series,
                legend: {
                    position: 'bottom'
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        return opts.w.config.series[opts.seriesIndex] + " (₹)";
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return "₹" + val.toLocaleString();
                        }
                    }
                }
            };

            if (receiptModePieChart) {
                receiptModePieChart.updateOptions(options, true, true);
            } else {
                receiptModePieChart = new ApexCharts(document.querySelector("#receiptModePieChart"), options);
                receiptModePieChart.render();
            }
        }

        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            updateReceiptExportLinks();
            table.draw();
        });
        $('#todayBtn').on('click', function() {
            const today = moment().format('DD-MM-YYYY');
            $('#fromDate').val(today);
            $('#toDate').val(today);
            table.draw();
            updateReceiptExportLinks();
        });
        $('#resetBtn').on('click', function() {
            // Clear all filters
            $('#fieldName').val('');
            $('#fieldValue').val('');
            $('#selectValue').val('OPD');
            $('#fromDate').val('');
            $('#toDate').val('');

            // Show text input, hide section select (if needed)
            $('#textInput').removeClass('d-none');
            $('#selcetInput').addClass('d-none');

            // Redraw the DataTable (will trigger serverSide AJAX reload)
            table.draw();
            updateReceiptExportLinks();
        });

        function setDefaultDatesIfBlank() {
            let fromDate = $('#fromDate').val();
            let toDate = $('#toDate').val();
            if (!fromDate && !toDate) {
                let today = moment();
                let sixMonthsAgo = moment().subtract(6, 'months');
                $('#fromDate').val(sixMonthsAgo.format('DD-MM-YYYY'));
                $('#toDate').val(today.format('DD-MM-YYYY'));
            }
        }

        $(function() {
            setDefaultDatesIfBlank();
            table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 50,
                lengthMenu: [
                    [50, 100, 200, 300, 400],
                    [50, 100, 200, 300, 400]
                ],
                ajax: {
                    url: "{{ route('reports.receipt') }}",
                    data: function(d) {
                        d.field_name = $('#fieldName').val();
                        d.field_value = $('#fieldValue').val();
                        d.select_value = $('#selectValue').val();
                        d.from_date = $('#fromDate').val();
                        d.to_date = $('#toDate').val();

                        if (d.field_name === 'payments.section') {
                            d.field_value = d.select_value;
                        }
                    },
                    beforeSend: function() {
                        $('#receiptModePieContainer').hide();
                    },
                    dataSrc: function(json) {
                        // Group and sum by payment_mode
                        var modeTotals = {};
                        json.data.forEach(function(row) {
                            var mode = row.payment_mode || 'Unknown';
                            var amt = parseFloat(row.payment_amount) || 0;
                            if (!modeTotals[mode]) modeTotals[mode] = 0;
                            modeTotals[mode] += amt;
                        });
                        var labels = Object.keys(modeTotals);
                        var series = labels.map(function(mode) {
                            return modeTotals[mode];
                        });

                        if (labels.length > 0) {
                            $('#receiptModePieContainer').show();
                            renderReceiptModePieChart(labels, series);
                        } else {
                            $('#receiptModePieContainer').hide();
                        }
                        return json.data;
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
                        data: null,
                        name: 'id',
                        title: 'Receipt ID',
                        render: function(data, type, row) {
                            return `R${row.id} <span class="badge badge-gradient-primary ml-3">${row.section}</span>`;
                        },
                    },
                    {
                        data: 'patient_name',
                        name: 'p.name',
                        title: 'Patient (UHID)',
                        render: function(data, type, row) {
                            return row.patient_name + ' (' + (row.patient_uhid || row.patient_id) + ')';
                        },
                    },
                    {
                        data: 'phone',
                        name: 'p.phone',
                        title: 'Phone',
                    },
                    {
                        data: 'cre_date',
                        name: 'created_at',
                        title: 'Date & Time',
                    },
                    {
                        data: 'payment_amount',
                        name: 'payment_amount',
                        title: 'Amount (₹)',
                    },
                    {
                        data: 'payment_mode',
                        name: 'payment_mode',
                        title: 'Receipt Mode',
                    },
                    {
                        data: 'payment_bank',
                        name: 'payment_bank',
                        title: 'Bank',
                    },
                    {
                        data: 'created_name',
                        name: 'u.name',
                        title: 'Collected By',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        title: 'Action'
                    },
                ],
                rowCallback: function(row, data) {
                    $(row).css('background-color', '#d3fdf7');
                }
            });
            updateReceiptExportLinks();
        });

        changeField();
        $('#fieldName, #fieldValue, #selectValue, #fromDate, #toDate').on('keyup change', updateReceiptExportLinks);

        function changeField() {
            var field = $('#fieldName').val();
            if (field == 'payments.section') {
                $('#selcetInput').removeClass('d-none');
                $('#textInput').addClass('d-none');
            } else {
                $('#textInput').removeClass('d-none');
                $('#selcetInput').addClass('d-none');
            }
        }

        function updateReceiptExportLinks() {
            const params = new URLSearchParams();
            const fieldName = $('#fieldName').val();
            const fieldValue = $('#fieldValue').val();
            const selectValue = $('#selectValue').val();
            const fromDate = $('#fromDate').val();
            const toDate = $('#toDate').val();

            if (fieldName) {
                params.set('field_name', fieldName);
            }
            if (fieldValue) {
                params.set('field_value', fieldValue);
            }
            if (fieldName === 'payments.section' && selectValue) {
                params.set('select_value', selectValue);
            }
            if (fromDate) {
                params.set('from_date', fromDate);
            }
            if (toDate) {
                params.set('to_date', toDate);
            }

            const query = params.toString();
            ['#receiptPdfExport', '#receiptExcelExport'].forEach(function(selector) {
                const link = $(selector);
                if (!link.length) {
                    return;
                }
                const baseUrl = link.data('base-url') || link.attr('href');
                link.attr('href', query ? `${baseUrl}?${query}` : baseUrl);
            });
        }
    </script>
@endpush
