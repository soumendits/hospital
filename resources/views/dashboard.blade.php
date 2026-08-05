@extends('layouts.structure')
@push('title')
    <title>Dashboard</title>
@endpush
@push('css')
<style>
    :root{
        --hd-primary:#705ec8;
        --hd-primary-dark:#4d3f9e;
        --hd-secondary:#2e4f4f;
        --hd-teal:#059f82;
        --hd-red:#cd0008;
        --hd-bg:#f4f3fa;
        --hd-card:#ffffff;
        --hd-border:#e7e5f2;
        --hd-text:#26233c;
        --hd-muted:#8b86a3;
    }
    .hd-wrap{ background:var(--hd-bg); padding:80px 18px 18px 18px; min-height:calc(100vh - 95px); }

    /* ---------- header banner ---------- */
    .hd-header{
        display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;
        background:linear-gradient(115deg,var(--hd-primary) 0%,var(--hd-primary-dark) 100%);
        border-radius:12px; padding:16px 22px; color:#fff; margin-bottom:18px;
        box-shadow:0 8px 20px rgba(77,63,158,0.20);
    }
    .hd-header h1{ font-family:Georgia,'Times New Roman',serif; font-size:21px; font-weight:700; margin:0 0 2px 0; letter-spacing:.3px; color:#fff; }
    .hd-header p{ margin:0; opacity:.82; font-size:12.5px; }
    .hd-live{
        display:flex; align-items:center; gap:8px; background:rgba(255,255,255,.15);
        padding:7px 14px; border-radius:99px; font-size:12px; font-weight:600; white-space:nowrap;
    }
    .hd-live .dot{ width:8px; height:8px; border-radius:50%; background:#5cf0b0; animation:hdpulse 1.8s infinite; }
    @keyframes hdpulse{
        0%{ box-shadow:0 0 0 0 rgba(92,240,176,.55); }
        70%{ box-shadow:0 0 0 7px rgba(92,240,176,0); }
        100%{ box-shadow:0 0 0 0 rgba(92,240,176,0); }
    }

    /* ---------- section titles ---------- */
    .hd-sec{
        font-family:Georgia,'Times New Roman',serif; font-size:15.5px; font-weight:700; color:var(--hd-text);
        margin:4px 0 12px 2px; display:flex; align-items:center; gap:8px;
    }
    .hd-sec:before{ content:""; width:4px; height:16px; background:var(--hd-primary); border-radius:3px; }

    /* ---------- KPI strip ---------- */
    .hd-kpi-row{ display:flex; flex-wrap:wrap; margin:0 -6px 8px -6px; }
    .hd-kpi-col{ flex:1 1 16.66%; min-width:225px; padding:0 6px 12px 6px; }
    .hd-kpi{
        --accent:var(--hd-primary);
        display:block; text-decoration:none; background:var(--hd-card); border:1px solid var(--hd-border);
        border-top:3px solid var(--accent); border-radius:12px; padding:13px 14px 11px 14px; height:100%;
        box-shadow:0 2px 8px rgba(38,35,60,.05); transition:transform .2s ease, box-shadow .2s ease;
    }
    a.hd-kpi:hover{ transform:translateY(-2px); box-shadow:0 10px 22px rgba(38,35,60,.13); text-decoration:none; }
    .hd-kpi-head{ display:flex; align-items:center; gap:8px; margin-bottom:9px; }
    .hd-kpi-ic{
        width:32px; height:32px; border-radius:9px; display:flex; align-items:center; justify-content:center; flex-shrink:0;
    }
    .hd-kpi-ic img{ width:19px; height:19px; object-fit:contain; }
    .hd-kpi-name{ font-size:12px; font-weight:700; letter-spacing:.5px; text-transform:uppercase; color:var(--hd-muted); flex:1; }
    .hd-kpi-trend{ font-size:11px; font-weight:700; padding:2px 8px; border-radius:99px; white-space:nowrap; }
    .hd-kpi-trend.up{ background:#e2f7ec; color:#188a4f; }
    .hd-kpi-trend.down{ background:#fdeaea; color:var(--hd-red); }
    .hd-kpi-trend.flat{ background:#f1f0f7; color:var(--hd-muted); }
    .hd-kpi-num{ display:flex; align-items:baseline; gap:6px; }
    .hd-kpi-num num{ font-size:26px; font-weight:800; color:var(--hd-text); line-height:1; }
    .hd-kpi-num small{ font-size:11px; color:var(--hd-muted); font-weight:600; }
    .hd-kpi-sub{ font-size:11px; color:var(--hd-muted); margin-top:4px; }
    .hd-kpi-sub b{ color:var(--hd-text); font-weight:700; }
    .hd-kpi-foot{
        display:flex; align-items:center; justify-content:space-between; gap:6px; flex-wrap:wrap;
        border-top:1px dashed var(--hd-border); margin-top:9px; padding-top:8px;
    }
    .hd-kpi-money{ font-size:13px; font-weight:700; color:var(--hd-text); }
    .hd-tr{ font-style:normal; font-size:10.5px; font-weight:700; margin-left:3px; }
    .hd-tr.up{ color:#188a4f; }
    .hd-tr.down{ color:var(--hd-red); }
    .hd-tr.flat{ color:var(--hd-muted); }
    .hd-chip{ font-size:10.5px; font-weight:700; padding:2px 8px; border-radius:99px; white-space:nowrap; }
    .hd-chip-n{ background:#eaf3ff; color:#1e63c9; }
    .hd-chip-o{ background:#fff3e0; color:#b3720c; }
    .hd-chip-t{ background:#f1f0f7; color:var(--hd-primary-dark); }

    /* ---------- panels ---------- */
    .hd-panel{
        background:var(--hd-card); border:1px solid var(--hd-border); border-radius:12px;
        padding:16px 16px 8px 16px; box-shadow:0 2px 8px rgba(38,35,60,.05); height:100%;
    }
    .hd-panel-head{ display:flex; align-items:center; justify-content:space-between; margin-bottom:4px; }
    .hd-panel-head h3{ font-family:Georgia,'Times New Roman',serif; font-size:15px; font-weight:700; color:var(--hd-text); margin:0; }
    .hd-panel-head span{ font-size:11px; color:var(--hd-muted); }

    /* ---------- doctor tables ---------- */
    .hd-table{ width:100%; border-collapse:collapse; }
    .hd-table thead th{
        text-align:left; font-size:10.5px; letter-spacing:.5px; text-transform:uppercase;
        color:var(--hd-primary-dark); background:#f1f0f7; padding:8px 10px; font-weight:700;
    }
    .hd-table thead th:first-child{ border-radius:7px 0 0 7px; }
    .hd-table thead th:last-child{ border-radius:0 7px 7px 0; text-align:right; }
    .hd-table tbody td{ padding:8px 10px; font-size:12.5px; border-bottom:1px solid var(--hd-border); color:var(--hd-text); }
    .hd-table tbody td:last-child{ text-align:right; white-space:nowrap; }
    .hd-table tbody tr:last-child td{ border-bottom:none; }
    .hd-table tbody tr:hover{ background:#faf9ff; }
    .hd-table a{ color:var(--hd-primary-dark); font-weight:600; text-decoration:none; }
    .hd-table a:hover{ text-decoration:underline; }
    .hd-empty{ padding:18px 10px; text-align:center; color:var(--hd-muted); font-size:12.5px; }

    /* ---------- quick tiles ---------- */
    .hd-quick{
        background:var(--hd-card); border:1px solid var(--hd-border); border-radius:12px; padding:12px 14px;
        display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(38,35,60,.05); height:100%;
    }
    .hd-quick-ic{ width:40px; height:40px; border-radius:10px; background:#f1f0f7; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .hd-quick-ic img{ width:22px; height:22px; }
    .hd-quick h2{ font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; color:var(--hd-muted); margin:0 0 2px 0; }
    .hd-quick .val{ font-size:19px; font-weight:800; color:var(--hd-red); line-height:1.1; }
    .hd-quick .cmp{ font-size:10.5px; color:var(--hd-muted); }

    /* ---------- doctor schedule ---------- */
    .hd-sched-wrap{ max-height:620px; overflow-y:auto; padding-right:3px; }
    .hd-sched{
        background:var(--hd-card); border:1px solid var(--hd-border); border-left:4px solid #d4d2e2; border-radius:10px;
        padding:10px 12px; margin-bottom:9px; box-shadow:0 1px 5px rgba(38,35,60,.04);
    }
    .hd-sched.in{ border-left-color:#2fa4ff; }
    .hd-sched.out{ border-left-color:#17b8c9; }
    .hd-sched.unavail{ border-left-color:var(--hd-red); }
    .hd-sched-top{ display:flex; align-items:center; gap:9px; }
    .hd-sched-avatar{ width:34px; height:34px; border-radius:50%; overflow:hidden; flex-shrink:0; border:2px solid var(--hd-border); }
    .hd-sched-avatar img{ width:100%; height:100%; object-fit:cover; }
    .hd-sched-name{ font-size:12.5px; font-weight:700; color:var(--hd-text); margin:0; }
    .hd-sched-time{ font-size:10.5px; color:var(--hd-red); margin:0; }
    .hd-sched-detail{ font-size:9.5px; text-transform:uppercase; color:var(--hd-teal); margin:7px 0 3px 0; letter-spacing:.3px; }
    .hd-sched-bottom{ display:flex; align-items:center; justify-content:space-between; margin-top:3px; }
    .hd-sched-inout{ font-size:10.5px; color:var(--hd-muted); }
    .hd-pill{ font-size:9.5px; font-weight:700; padding:2px 9px; border-radius:99px; text-transform:uppercase; letter-spacing:.3px; }
    .hd-pill.in{ background:#e2f1ff; color:#1470c9; }
    .hd-pill.out{ background:#e0fbfc; color:#0d8a97; }
    .hd-pill.unavail{ background:#fdeaea; color:var(--hd-red); }

    @media(max-width:767px){
        .hd-wrap{ padding:14px 10px 30px 10px; }
        .hd-header{ padding:14px 16px; }
        .hd-kpi-col{ min-width:100%; }
    }
</style>
@endpush
@section('main-content')
@php
    $hdCards = [
        ['key'=>'opd','title'=>'OPD','route'=>route('opd.opd'),'img'=>'doctor-consultation1.png','accent'=>'#705ec8','soft'=>'#ece9f9'],
        ['key'=>'emergency','title'=>'Emergency','route'=>route('emg.patient-list'),'img'=>'ambulance.png','accent'=>'#cd0008','soft'=>'#fbe4e4'],
        ['key'=>'ipd','title'=>'IPD','route'=>route('ipd.ipd'),'img'=>'doctor-consultation1.png','accent'=>'#4d3f9e','soft'=>'#e9e6f7'],
        ['key'=>'daycare','title'=>'Daycare','route'=>route('ipd.ipd'),'img'=>'patient.png','accent'=>'#b3720c','soft'=>'#fff3e0'],
        ['key'=>'dialysis','title'=>'Dialysis','route'=>route('ipd.dialysis'),'img'=>'medical-doctor-in-patient-heart-check.png','accent'=>'#059f82','soft'=>'#e0f5f0'],
        ['key'=>'investigation','title'=>'Investigation','route'=>route('investigation.investigation'),'img'=>'patient.png','accent'=>'#1fcac5','soft'=>'#e2f9f8'],
    ];
    $hdTables = [
        ['title'=>'OPD Registration','route'=>'opd.opd','data'=>$opd_details ?? null],
        ['title'=>'Emergency Registration','route'=>'emg.patient-list','data'=>$emg_details ?? null],
        ['title'=>'IPD Registration','route'=>'ipd.ipd','type'=>'IPD','data'=>$ipd_details ?? null],
        ['title'=>'Daycare Registration','route'=>'ipd.ipd','type'=>'DAYCARE','data'=>$daycare_details ?? null],
    ];
@endphp
<div class="hd-wrap">

    <div class="hd-header">
        <div>
            <h1>Hospital Dashboard</h1>
            <p>{{ now()->format('l, d F Y') }} &middot; Today's activity compared with yesterday</p>
        </div>
        <div class="hd-live">
            <span class="dot"></span>
            <span>Live &middot; <span id="hd-last-updated">--:--</span></span>
        </div>
    </div>

    {{-- ============ KPI STRIP ============ --}}
    <div class="hd-kpi-row">
        @foreach ($hdCards as $card)
        <div class="hd-kpi-col">
            <a href="{{ $card['route'] }}" class="hd-kpi" style="--accent:{{ $card['accent'] }}">
                <div class="hd-kpi-head">
                    <span class="hd-kpi-ic" style="background:{{ $card['soft'] }}"><img src="public/assets/images/{{ $card['img'] }}"></span>
                    <span class="hd-kpi-name">{{ $card['title'] }}</span>
                    <span class="hd-kpi-trend flat" id="{{ $card['key'] }}-t-trend">&mdash;</span>
                </div>
                @if($card['key'] == 'ipd')
                    <div class="hd-kpi-num"><num id="ipd-t">0</num><small>admitted now</small></div>
                    <div class="hd-kpi-sub">Admissions today <b id="ipd-adm">0</b> &middot; yesterday <b id="ipd-t-y">0</b></div>
                @else
                    <div class="hd-kpi-num"><num id="{{ $card['key'] }}-t">0</num><small>patients today</small></div>
                    <div class="hd-kpi-sub">Yesterday <b id="{{ $card['key'] }}-t-y">0</b></div>
                @endif
                <div class="hd-kpi-foot">
                    <span class="hd-kpi-money">&#8377;<num id="{{ $card['key'] }}-i">0</num><em class="hd-tr flat" id="{{ $card['key'] }}-i-trend"></em></span>
                    <span>
                        <span class="hd-chip hd-chip-n">N <num id="{{ $card['key'] }}-n">0</num></span>
                        <span class="hd-chip hd-chip-o">O <num id="{{ $card['key'] }}-o">0</num></span>
                    </span>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    {{-- ============ CHARTS ============ --}}
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="hd-panel">
                <div class="hd-panel-head">
                    <h3>Patients &mdash; Today vs Yesterday</h3>
                    <span>by department</span>
                </div>
                <div id="chart-patients-compare"></div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="hd-panel">
                <div class="hd-panel-head">
                    <h3>Collection &mdash; Today vs Yesterday</h3>
                    <span>&#8377; by department</span>
                </div>
                <div id="chart-income-compare"></div>
            </div>
        </div>
    </div>

    {{-- ============ TABLES + SIDE ============ --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="hd-sec">Registration Details &mdash; Today</div>
            <div class="row">
                @foreach ($hdTables as $table)
                <div class="col-lg-6 mb-4">
                    <div class="hd-panel">
                        <div class="hd-panel-head" style="margin-bottom:10px;">
                            <h3>{{ $table['title'] }}</h3>
                        </div>
                        <table class="hd-table">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Patients</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($table['data'] && count($table['data']))
                                    @foreach ($table['data'] as $key => $item)
                                    <tr>
                                        <td>{{ $key+1 }}. <a href="{{ route($table['route']) }}?doctor_id={{ @$item->doctor_id }}{{ isset($table['type']) ? '?type='.$table['type'] : '' }}">{{ @$item->salutation }} {{ @$item->doctor_name }}[{{ @$item->empid }}]</a></td>
                                        <td>
                                            <span class="hd-chip hd-chip-t">T {{ @$item->visit_count }}</span>
                                            <span class="hd-chip hd-chip-n">N {{ @$item->new_count }}</span>
                                            <span class="hd-chip hd-chip-o">O {{ @$item->old_count }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr><td colspan="2" class="hd-empty">No registrations yet today</td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="hd-sec">Quick View</div>
            <div class="row">
                <div class="col-6 mb-4">
                    <div class="hd-quick">
                        <a href="{{ route('opd.add-enquiry') }}" class="hd-quick-ic" data-placement="left" data-toggle="tooltip" title="Click here to new Enquiry">
                            <img src="public/assets/images/faq.png">
                        </a>
                        <a href="{{ route('opd.appointments') }}" style="text-decoration:none;">
                            <h2>Enquiry</h2>
                            <div class="val" id="enquiry">0</div>
                            <div class="cmp">Yesterday: <span id="enquiry-y">0</span></div>
                        </a>
                    </div>
                </div>
                <div class="col-6 mb-4">
                    <div class="hd-quick">
                        <a href="{{ route('hr.child-register') }}" class="hd-quick-ic" data-placement="left" data-toggle="tooltip" title="Click here to new baby registration">
                            <img src="public/assets/images/baby-boy.png">
                        </a>
                        <a href="{{ route('hr.child-list') }}" style="text-decoration:none;">
                            <h2>Nursery</h2>
                            <div class="val" id="nursery">0</div>
                            <div class="cmp">Yesterday: <span id="nursery-y">0</span></div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="hd-sec">Doctor Schedule</div>
            <div class="hd-sched-wrap">
                @if(!empty($active_doctor))
                    @foreach ($active_doctor as $value)
                    @php
                        $statusClass = @$value['in_out_status'] == 'In' ? 'in' : (@$value['in_out_status'] == 'Out' ? 'out' : (@$value['in_out_status'] == 'Unavailable' ? 'unavail' : ''));
                    @endphp
                    <div class="hd-sched {{ $statusClass }}">
                        <div class="hd-sched-top">
                            <div class="hd-sched-avatar"><img src="public/assets/images/doc.png"></div>
                            <div style="flex:1;">
                                <p class="hd-sched-name">{{ @$value['name'] }}</p>
                                <p class="hd-sched-time">{{ @$value['avilable_time'] }}</p>
                            </div>
                            @if(@$value['in_out_status'] == 'In')
                                <a href="#" data-placement="left" data-toggle="tooltip" title="Doctor Out"><i class="fa fa-arrow-alt-circle-left text-info"></i></a>
                            @else
                                <a href="#" data-placement="left" data-toggle="tooltip" title="Doctor Unavailable"><i class="fa fa-ban text-danger"></i></a>
                            @endif
                        </div>
                        <p class="hd-sched-detail">{{ @$value['details'] }}</p>
                        <div class="hd-sched-bottom">
                            <span class="hd-sched-inout">
                                @if(@$value['in_out_details']->in_time != null)
                                    IN {{ date('h:i A', strtotime($value['in_out_details']->in_time)) }} -- OUT {{ @$value['in_out_details']->out_time != null ? date('h:i A', strtotime($value['in_out_details']->out_time)) : '' }}
                                @endif
                            </span>
                            @if(@$value['in_out_status'] == 'In')
                                <span class="hd-pill in">In</span>
                            @elseif(@$value['in_out_status'] == 'Out')
                                <span class="hd-pill out">Out</span>
                            @elseif(@$value['in_out_status'] == 'Unavailable')
                                <span class="hd-pill unavail">Unavailable</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="hd-panel"><div class="hd-empty">No doctor schedule for today</div></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
    var hdPatientChart, hdIncomeChart;
    var hdDeptKeys = ['opd', 'emergency', 'ipd', 'daycare', 'investigation', 'dialysis'];
    var hdDeptLabels = ['OPD', 'Emergency', 'IPD', 'Daycare', 'Investigation', 'Dialysis'];

    function hd_fmt(n) {
        return (Number(n) || 0).toLocaleString('en-IN');
    }

    function hd_trend(selector, curr, prev) {
        var $el = $(selector);
        if (!$el.length) { return; }
        curr = Number(curr) || 0;
        prev = Number(prev) || 0;
        $el.removeClass('up down flat');
        if (prev === 0 && curr === 0) { $el.addClass('flat').html('&mdash;'); }
        else if (prev === 0) { $el.addClass('up').html('&#9650; New'); }
        else {
            var p = Math.round(((curr - prev) / prev) * 100);
            if (p > 0) { $el.addClass('up').html('&#9650; ' + p + '%'); }
            else if (p < 0) { $el.addClass('down').html('&#9660; ' + Math.abs(p) + '%'); }
            else { $el.addClass('flat').html('&mdash; 0%'); }
        }
    }

    function hd_init_charts() {
        var common = {
            chart: { type: 'bar', height: 290, toolbar: { show: false }, fontFamily: 'inherit' },
            xaxis: { categories: hdDeptLabels, labels: { style: { fontSize: '11px' } } },
            plotOptions: { bar: { columnWidth: '50%', borderRadius: 3 } },
            dataLabels: { enabled: false },
            legend: { position: 'top', horizontalAlign: 'right', fontSize: '12px' },
            grid: { borderColor: '#eeecf6' },
        };

        hdPatientChart = new ApexCharts(document.querySelector('#chart-patients-compare'), Object.assign({}, common, {
            series: [
                { name: 'Yesterday', data: [0, 0, 0, 0, 0, 0] },
                { name: 'Today', data: [0, 0, 0, 0, 0, 0] },
            ],
            colors: ['#cfcbe6', '#705ec8'],
        }));
        hdPatientChart.render();

        hdIncomeChart = new ApexCharts(document.querySelector('#chart-income-compare'), Object.assign({}, common, {
            series: [
                { name: 'Yesterday', data: [0, 0, 0, 0, 0, 0] },
                { name: 'Today', data: [0, 0, 0, 0, 0, 0] },
            ],
            colors: ['#bfe3da', '#059f82'],
            yaxis: { labels: { formatter: function (v) { return '₹' + hd_fmt(Math.round(v)); } } },
            tooltip: { y: { formatter: function (v) { return '₹' + hd_fmt(v); } } },
        }));
        hdIncomeChart.render();
    }

    function hd_apply_section(key, section) {
        var y = section.yesterday || { total_patient: 0, income: 0, new_patient: 0, old_patient: 0 };
        $('#' + key + '-t').text(hd_fmt(section.total_patient));
        $('#' + key + '-i').text(hd_fmt(section.income));
        $('#' + key + '-n').text(hd_fmt(section.new_patient));
        $('#' + key + '-o').text(hd_fmt(section.old_patient));
        $('#' + key + '-t-y').text(hd_fmt(y.total_patient));
        hd_trend('#' + key + '-i-trend', section.income, y.income);

        if (key === 'ipd') {
            // IPD headline is live occupancy; its trend compares day-scoped admissions.
            $('#ipd-adm').text(hd_fmt(section.today_admission));
            hd_trend('#ipd-t-trend', section.today_admission, y.total_patient);
        } else {
            hd_trend('#' + key + '-t-trend', section.total_patient, y.total_patient);
        }
    }

    function update_data() {
        $.ajax({
            url: "{{ route('get-count-data') }}",
            method: 'GET',
            success: function (response) {
                hdDeptKeys.forEach(function (k) { hd_apply_section(k, response[k]); });

                $('#nursery').text(hd_fmt(response.nursery));
                $('#enquiry').text(hd_fmt(response.enquiry));
                $('#nursery-y').text(hd_fmt(response.nursery_yesterday));
                $('#enquiry-y').text(hd_fmt(response.enquiry_yesterday));

                if (hdPatientChart && hdIncomeChart) {
                    var pT = [], pY = [], iT = [], iY = [];
                    hdDeptKeys.forEach(function (k) {
                        var s = response[k];
                        var y = s.yesterday || { total_patient: 0, income: 0 };
                        pT.push(k === 'ipd' ? (Number(s.today_admission) || 0) : (Number(s.total_patient) || 0));
                        pY.push(Number(y.total_patient) || 0);
                        iT.push(Number(s.income) || 0);
                        iY.push(Number(y.income) || 0);
                    });
                    hdPatientChart.updateSeries([
                        { name: 'Yesterday', data: pY },
                        { name: 'Today', data: pT },
                    ]);
                    hdIncomeChart.updateSeries([
                        { name: 'Yesterday', data: iY },
                        { name: 'Today', data: iT },
                    ]);
                }

                $('#hd-last-updated').text(new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }));
            },
            error: function (xhr, status, error) {
                console.log('Error fetching data:', error);
            }
        });
    }

    $(document).ready(function () {
        hd_init_charts();
        update_data();
        setInterval(update_data, 30000);
    });
</script>
@endpush
