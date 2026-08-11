@extends('layouts.structure')
@push('title')
    <title>Discharge Report</title>
@endpush
@push('css')
    <style>
        @import url(https://fonts.googleapis.com/css?family=Roboto);

        body {
            font-family: Roboto, sans-serif;
        }

        #chart1 {
            max-width: 100%;
            margin: 5px auto;
        }

        #chart2 {
            max-width: 100%;
            margin: 5px auto;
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

        .filter-card label {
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
        .chart-row {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 3px 14px rgba(0, 0, 0, 0.08);
            padding: 16px;
            margin-bottom: 18px;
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
                    <h4 class="card-title card_hearder_mimi_text"><i class="fas fa-right-from-bracket mr-2"></i>Discharge Report</h4>
                </div>
                <div class="card-body p-0">
                    <div class="col-md-12 border-right">
                        <form method="POST" id="filterForm">
                            @csrf
                            <div class="filter-card">
                            <div class="row align-items-end">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="discharge_status">Discharge Status</label>
                                        <select class="form-control mt-1" name="discharge_status" id="discharge_status">
                                            <option value="">Select Discharge Status</option>
                                            <option value="Death"> Death</option>
                                            <option value="Refferal"> Referral</option>
                                            <option value="Normal"> Normal</option>
                                            <option value="LAMA"> LAMA</option>
                                            <option value="DORB"> DORB</option>
                                            <option value="DMA"> DMA</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="fromDate">From Date</label>
                                        <input type="text" value="" class="form-control datePickr" id="fromDate"
                                            name="from_date" placeholder="Choose From Date">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="toDate">To Date</label>
                                        <input type="text" value="" class="form-control datePickr" id="toDate"
                                            name="to_date" placeholder="Choose To Date">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="d-block" style="visibility:hidden;">Actions</label>
                                        <div class="filter-actions">
                                            <button type="submit" class="btn btn-primary px-3"><i
                                                class="fas fa-filter"></i> Filter</button>
                                            <button type="button" class="btn btn-success px-3"
                                                id="todayBtn"><i
                                                class="fas fa-calendar-week"></i> Today</button>
                                            <button type="button" class="btn btn-warning px-3" id="resetBtn"><i
                                                class="fas fa-history"></i> Reset</button>
                                            <a href="{{ route('reports.discharge.export', ['format' => 'pdf']) }}"
                                                class="btn btn-danger px-3" id="dischargePdfExport"
                                                data-base-url="{{ route('reports.discharge.export', ['format' => 'pdf']) }}"><i
                                                    class="fas fa-file-pdf"></i> PDF</a>
                                            <a href="{{ route('reports.discharge.export', ['format' => 'excel']) }}"
                                                class="btn btn-success px-3" id="dischargeExcelExport"
                                                data-base-url="{{ route('reports.discharge.export', ['format' => 'excel']) }}"><i
                                                    class="fas fa-file-excel"></i> Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- END GRAPHS SECTION -->
                <div class="report-wrapper">
                    <div class="row reportmargin chart-row">
                        <div class="col-md-3">
                            <div id="chart1" style="height: 389px;"></div>
                        </div>
                        <div class="col-md-9">
                            <div id="chart2" style="height: 389px;"></div>
                        </div>
                    </div>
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
        let chart1, chart2;
        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            window.chartsInitialized = false;
            table.draw();
            updateDischargeExportLinks();
        });
        $('#discharge_status, #fromDate, #toDate').on('change', updateDischargeExportLinks);
        $('#todayBtn').on('click', function() {
            const today = moment().format('DD-MM-YYYY');
            $('#fromDate').val(today);
            $('#toDate').val(today);
            window.chartsInitialized = false;
            table.draw();
            updateDischargeExportLinks();
        });
        $('#resetBtn').on('click', function() {
            // Clear all filters
            $('#discharge_status').val('');
            $('#fromDate').val('');
            $('#toDate').val('');

            // Redraw the DataTable (will trigger serverSide AJAX reload)
            window.chartsInitialized = false;
            table.draw();
            updateDischargeExportLinks();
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
                    url: "{{ route('reports.discharge') }}",
                    data: function(d) {
                        d.discharge_status = $('#discharge_status').val();
                        d.from_date = $('#fromDate').val();
                        d.to_date = $('#toDate').val();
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
                        name: 'ir.admission_date',
                        title: 'Admission Date',
                    },
                    {
                        data: 'dis_date',
                        name: 'discharge_reports.discharge_date',
                        title: 'Discharge Date',
                    },
                    {
                        data: 'discharge_type',
                        name: 'discharge_reports.discharge_type',
                        title: 'Discharge Status',
                    },
                ],
                rowCallback: function(row, data) {
                    $(row).css('background-color', '#d3fdf7');
                }
            });
            updateDischargeExportLinks();
        });
        $('.data-table').on('xhr.dt', function(e, settings, json) {
            if (json.recordsTotal > 0) {
                if (window.chartsInitialized) {
                    return;
                }
                const totals = json.totals;
                const gender = totals.gender;
                const discharge_type = json.totalsByType.map(item => item.discharge_type);
                const totalCount = json.totalsByType.map(item => Number(item.total_count));

                // Rebuild charts with updated data
                if (chart1) chart1.destroy();
                chart1 = new ApexCharts(document.querySelector("#chart1"), {
                    series: gender,
                    chart: {
                        width: '100%',
                        type: 'pie',
                    },
                    labels: ['MALE', 'FEMALE'],
                    legend: {
                        position: 'top'
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            chart: {
                                width: 200
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }]
                });
                chart1.render();

                if (chart2) chart2.destroy();
                chart2 = new ApexCharts(document.querySelector("#chart2"), {
                    series: [{
                        name: 'Total',
                        data: totalCount
                    }],
                    chart: {
                        height: 350,
                        type: 'area',
                        animations: {
                            enabled: false
                        }
                    },
                    title: {
                        text: 'Total Discharge Status',
                        align: 'center',
                        style: {
                            fontSize: '18px',
                            fontWeight: 'bold'
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    xaxis: {
                        type: 'category',
                        categories: discharge_type
                    },
                });
                chart2.render();

                window.chartsInitialized = true;
            } else {
                if (chart1) chart1.destroy();
                if (chart2) chart2.destroy();
            }
        });

        function updateDischargeExportLinks() {
            const params = new URLSearchParams();
            const fields = {
                discharge_status: $('#discharge_status').val(),
                from_date: $('#fromDate').val(),
                to_date: $('#toDate').val(),
            };

            Object.keys(fields).forEach(function(key) {
                const value = fields[key];
                if (value) {
                    params.set(key, value);
                }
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
