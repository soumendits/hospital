<!--=========================================== Start Navbar =================================== -->
<style>
    /* ================= Modern Navbar (scoped under .hms-nav) ================= */
    .hms-nav {
        font-family: 'Poppins', 'Roboto', sans-serif;
        background: linear-gradient(180deg, #2e4f4f 0%, #223d3c 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        box-shadow: 0 4px 18px rgba(10, 28, 27, 0.25);
        z-index: 1030;
    }

    .hms-nav .navbar {
        padding: 6px 16px;
    }

    /* ---------- Brand ---------- */
    .hms-nav .navbar-brand {
        padding: 0;
        margin-right: 14px;
    }

    .hms-nav .navbar-brand img {
        height: 45px;
        width: auto;
        max-width: 180px;
        object-fit: contain;
        background: #ffffff;
        border-radius: 10px;
        padding: 3px 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
    }

    /* ---------- Top level links ---------- */
    .hms-nav .navbar-nav {
        flex-wrap: wrap;
        align-items: center;
    }

    .hms-nav .navbar-nav > .nav-item {
        margin: 2px 3px 2px 0 !important;
    }

    .hms-nav .navbar-nav > .nav-item > .nav-link {
        display: inline-flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.85) !important;
        font-size: 11.5px !important;
        font-weight: 600;
        letter-spacing: 0.045em;
        text-transform: uppercase;
        padding: 7px 11px !important;
        margin: 0 !important;
        border-radius: 8px;
        white-space: nowrap;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .hms-nav .navbar-nav > .nav-item > .nav-link:hover,
    .hms-nav .navbar-nav > .nav-item:hover > .nav-link,
    .hms-nav .navbar-nav > .nav-item.show > .nav-link {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.13);
    }

    .hms-nav .navbar-nav > .nav-item > .nav-link > i {
        margin-right: 7px;
        font-size: 12px;
        color: #8fd6c7;
        transition: color 0.18s ease;
    }

    .hms-nav .navbar-nav > .nav-item > .nav-link:hover > i,
    .hms-nav .navbar-nav > .nav-item:hover > .nav-link > i {
        color: #ffffff;
    }

    /* Caret */
    .hms-nav .dropdown-toggle::after {
        content: "\f107";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        border: 0;
        vertical-align: 0;
        margin-left: 6px;
        font-size: 9px;
        opacity: 0.65;
        transition: transform 0.18s ease;
    }

    .hms-nav .nav-item:hover > .dropdown-toggle::after,
    .hms-nav .nav-item.show > .dropdown-toggle::after {
        transform: rotate(180deg);
    }

    /* ---------- Dropdown panels ---------- */
    .hms-nav .dropdown-menu {
        display: none;
        background: #ffffff;
        border: 1px solid rgba(46, 79, 79, 0.10);
        border-radius: 12px;
        box-shadow: 0 14px 34px rgba(13, 36, 35, 0.18);
        padding: 8px !important;
        min-width: 225px;
        margin: 0;
        animation: hmsMenuFade 0.16s ease-out;
    }

    @keyframes hmsMenuFade {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hms-nav .navbar-nav > .nav-item:hover > ul.dropdown-menu,
    .hms-nav .dropdown-menu.show {
        display: block;
    }

    /* invisible bridge so the menu doesn't close while moving the cursor down */
    .hms-nav .navbar-nav > .nav-item > .dropdown-menu {
        margin-top: 9px;
    }

    .hms-nav .navbar-nav > .nav-item > .dropdown-menu::before {
        content: "";
        position: absolute;
        top: -10px;
        left: 0;
        right: 0;
        height: 10px;
    }

    .hms-nav .dropdown-menu li {
        padding: 0 !important;
        list-style: none;
    }

    .hms-nav .dropdown-menu li > a:not(.hms-btn) {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        padding: 8px 12px !important;
        font-size: 12.5px !important;
        font-weight: 500;
        color: #35505c !important;
        border-radius: 8px;
        white-space: nowrap;
        transition: background 0.15s ease, color 0.15s ease, padding-left 0.15s ease;
    }

    .hms-nav .dropdown-menu li > a:not(.hms-btn):hover {
        background: #e9f5f2;
        color: #1f3d3a !important;
        padding-left: 16px !important;
        text-decoration: none;
    }

    .hms-nav .dropdown-menu li > a:not(.hms-btn) > i {
        font-size: 10px;
        color: #7aa8a0;
    }

    .hms-nav .hms-btn i {
        font-size: 11px;
        color: inherit;
    }

    /* ---------- Fly-out submenus (opened via JS, one at a time) ---------- */
    .hms-nav .dropdown-submenu {
        position: relative;
        padding: 0 !important;
    }

    .hms-nav .dropdown-submenu > .dropdown-menu {
        display: none !important;
        top: -9px;
        left: 100%;
        margin: 0 0 0 6px;
    }

    .hms-nav .dropdown-submenu.hms-open > .dropdown-menu {
        display: block !important;
    }

    .hms-nav .dropdown-submenu > .dropdown-menu::before {
        content: "";
        position: absolute;
        top: 0;
        left: -8px;
        width: 8px;
        height: 100%;
    }

    /* flipped to the left when there is no room on the right */
    .hms-nav .dropdown-submenu.hms-flip > .dropdown-menu {
        left: auto;
        right: 100%;
        margin: 0 6px 0 0;
    }

    .hms-nav .dropdown-submenu.hms-flip > .dropdown-menu::before {
        left: auto;
        right: -8px;
    }

    /* opens upward when there is no room below */
    .hms-nav .dropdown-submenu.hms-up > .dropdown-menu {
        top: auto;
        bottom: -9px;
    }

    @media (min-width: 992px) {
        .hms-nav .dropdown-submenu > .dropdown-menu {
            max-height: calc(100vh - 120px);
            overflow-y: auto;
        }
    }

    .hms-nav .dropdown-submenu > a > .hms-sub-arrow {
        margin-left: auto;
        font-size: 9px;
        opacity: 0.55;
        transition: transform 0.15s ease;
    }

    .hms-nav .dropdown-submenu.hms-open > a > .hms-sub-arrow {
        transform: translateX(3px);
        opacity: 1;
    }

    /* keep the submenu row highlighted while its flyout is open */
    .hms-nav .dropdown-submenu.hms-open > a:not(.hms-btn) {
        background: #e9f5f2;
        color: #1f3d3a !important;
    }

    /* ---------- Profile ---------- */
    .hms-nav .hms-profile-nav {
        flex-direction: row;
        align-items: center;
        flex-shrink: 0;
    }

    .hms-nav .hms-profile-toggle {
        display: flex !important;
        align-items: center;
        gap: 9px;
        padding: 4px 6px !important;
        border-radius: 999px;
        transition: background 0.18s ease;
    }

    .hms-nav .hms-profile-toggle:hover,
    .hms-nav .hms-profile:hover > .hms-profile-toggle,
    .hms-nav .hms-profile.show > .hms-profile-toggle {
        background: rgba(255, 255, 255, 0.13);
    }

    .hms-nav .hms-profile-toggle::after {
        color: #ffffff;
    }

    .hms-nav .hms-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.55);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.22);
    }

    .hms-nav .hms-profile-name {
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .hms-nav .hms-profile-menu {
        left: auto;
        right: 0;
        min-width: 250px;
        padding: 18px 16px 16px !important;
        text-align: center;
        margin-top: 9px;
    }

    .hms-nav .hms-profile-menu::before {
        content: "";
        position: absolute;
        top: -10px;
        left: 0;
        right: 0;
        height: 10px;
    }

    .hms-nav .hms-avatar-lg {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e2f1ee;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14);
    }

    .hms-nav .hms-profile-menu h6 {
        margin: 10px 0 4px;
        font-size: 14px;
        font-weight: 600;
        color: #22403c;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .hms-nav .hms-role {
        display: inline-block;
        background: #e2f4ef;
        color: #23695c;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border-radius: 999px;
        padding: 3px 12px;
    }

    .hms-nav .hms-profile-actions {
        display: flex;
        gap: 8px;
        margin-top: 14px;
    }

    .hms-nav .hms-profile-actions form {
        flex: 1;
        margin: 0;
    }

    .hms-nav .hms-btn {
        flex: 1;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 8px 10px;
        border-radius: 8px;
        border: 0;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .hms-nav .hms-btn-profile {
        background: #2e4f4f;
        color: #ffffff !important;
    }

    .hms-nav .hms-btn-profile:hover {
        background: #3c6663;
        color: #ffffff !important;
        text-decoration: none;
    }

    .hms-nav .hms-btn-logout {
        background: #fdecec;
        color: #c0392b;
    }

    .hms-nav .hms-btn-logout:hover {
        background: #f8d7d5;
        color: #a93226;
    }

    /* ---------- Toggler ---------- */
    .hms-nav .navbar-toggler {
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 8px;
        padding: 6px 10px;
    }

    .hms-nav .navbar-toggler-icon {
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(255,255,255,0.85)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
    }

    /* ---------- Mobile / collapsed ---------- */
    @media (max-width: 991.98px) {
        .hms-nav .navbar-brand {
            order: 1;
        }

        .hms-nav .hms-profile-nav {
            order: 2;
            margin-left: auto;
        }

        .hms-nav .navbar-toggler {
            order: 3;
            margin-left: 10px;
        }

        .hms-nav .navbar-collapse {
            order: 4;
            max-height: calc(100vh - 80px);
            overflow-y: auto;
            margin-top: 10px;
            padding-bottom: 10px;
        }

        .hms-nav .navbar-nav > .nav-item {
            width: 100%;
            margin: 2px 0 !important;
        }

        .hms-nav .navbar-nav > .nav-item > .nav-link {
            display: flex;
            width: 100%;
        }

        .hms-nav .navbar-nav > .nav-item > .nav-link.dropdown-toggle::after {
            margin-left: auto;
        }

        .hms-nav .dropdown-menu {
            position: static !important;
            float: none;
            box-shadow: none;
            border: 0;
            background: rgba(255, 255, 255, 0.07);
            margin: 4px 0 6px !important;
            animation: none;
            min-width: 0;
        }

        .hms-nav .dropdown-menu li > a:not(.hms-btn) {
            color: rgba(255, 255, 255, 0.85) !important;
            white-space: normal;
        }

        .hms-nav .dropdown-menu li > a:not(.hms-btn):hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff !important;
        }

        /* submenus stay expanded and indented on touch devices */
        .hms-nav .dropdown-submenu > .dropdown-menu {
            display: block !important;
            margin-left: 16px !important;
        }

        .hms-nav .dropdown-submenu > a > .hms-sub-arrow {
            transform: rotate(90deg);
        }

        .hms-nav .hms-profile-menu {
            position: absolute !important;
            right: 10px;
            left: auto;
            top: 60px;
            background: #ffffff;
            box-shadow: 0 14px 34px rgba(13, 36, 35, 0.18);
            border-radius: 12px;
        }
    }
</style>

@if (Auth::check())
    <div class="new-page hms-nav">
        <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <img src="{{ asset('public/' . hospital('logo')) }}" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    @isok('HR')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-user-plus"></i> HR
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                @isok('USERS')
                                    <li><a href="{{ route('hr.users') }}">Users</a></li>
                                @endisok
                                @isok('DOCTORS')
                                    <li><a href="{{ route('hr.doctors') }}">Doctors</a></li>
                                @endisok
                                @isok('DEPARTMENTS')
                                    <li><a href="{{ route('hr.departments') }}">Departments</a></li>
                                @endisok
                                @isok('NOTICES')
                                    <li><a href="{{ route('hr.create-notice') }}">Notices</a></li>
                                @endisok
                                @isok('REFFERAL')
                                    <li><a href="{{ route('hr.referral') }}">Referral / Provider / Market By</a></li>
                                @endisok
                                @isok('ROLE,PERMISSION')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Permission
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            @isok('ROLE')
                                                <li><a href="{{ route('hr.role') }}">Role</a></li>
                                            @endisok
                                            @isok('PERMISSION')
                                                <li><a href="{{ route('hr.permission') }}">Permission</a></li>
                                            @endisok
                                        </ul>
                                    </li>
                                @endisok
                                @isok('PAYROL')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Payroll
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('payroll.salary-master') }}">Salary Master</a></li>
                                            <li><a href="{{ route('payroll.salary-type') }}">Salary Type</a></li>
                                            <li><a href="#">Payroll Generation</a></li>
                                        </ul>
                                    </li>
                                @endisok
                            </ul>
                        </li>
                    @endisok
                    @isok('PATIENTS')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('hr.patient-list') }}">
                                <i class="fas fa-procedures"></i> Patients
                            </a>
                        </li>
                    @endisok
                    @isok('NURSERY')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('hr.child-list') }}">
                                <i class="fas fa-child"></i> Nursery
                            </a>
                        </li>
                    @endisok
                    @isok('OPD')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-first-aid"></i> OPD
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                @isok('OPD')
                                    <li><a href="{{ route('opd.opd') }}">OPD</a></li>
                                @endisok
                                @isok('APPOINTMENT')
                                    <li><a href="{{ route('opd.appointments') }}">Appointment</a></li>
                                @endisok
                                @isok('TIME SCHEDULE')
                                    <li><a href="{{ route('opd.view-time-schedule') }}">Time Schedule Setup</a></li>
                                @endisok
                                @isok('DOCTORS SCHEDULE')
                                    <li><a href="{{ route('opd.doctors-schedule') }}">Doctor's Schedule</a></li>
                                @endisok
                            </ul>
                        </li>
                    @endisok
                    @isok('EMG')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('emg.patient-list') }}">
                                <i class="fas fa-ambulance"></i> EMG
                            </a>
                        </li>
                    @endisok
                    @isok('IPD')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ipd.ipd') }}">
                                <i class="fas fa-hospital-user"></i> IPD / Daycare
                            </a>
                        </li>
                    @endisok
                    @isok('DIALYSIS')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ipd.dialysis') }}">
                                <i class="fas fa-vial"></i> Dialysis
                            </a>
                        </li>
                    @endisok
                    @isok('INVESTIGATION')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-file-invoice"></i> Investigation
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                @isok('INVESTIGATION BILL')
                                    <li><a href="{{ route('investigation.investigation') }}">Investigation Bill</a></li>
                                @endisok
                                @isok('PATHOLOGY')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Pathology
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a
                                                    href="{{ route('investigation.investigation-report', ['pathology', 'collection']) }}">Collection</a>
                                            </li>
                                            <li><a
                                                    href="{{ route('investigation.investigation-report', ['pathology', 'lab-recived']) }}">Lab
                                                    Received</a></li>
                                            <li><a href="{{ route('investigation.investigation-report', ['pathology']) }}">Report
                                                    Generation</a></li>
                                        </ul>
                                    </li>
                                @endisok
                                @isok('NON-PATHOLOGY')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Non-Pathology
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('investigation.investigation-report', ['non-pathology']) }}">Report
                                                    Generation</a></li>
                                        </ul>
                                    </li>
                                @endisok
                                @isok('RADIOLOGY')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Radiology
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('investigation.investigation-report', ['radiology']) }}">Report
                                                    Generation</a></li>
                                        </ul>
                                    </li>
                                @endisok
                                @isok('RATE QUERY')
                                    <li><a href="{{ route('investigation.rate-query') }}">Rate Query <i
                                                class="fas fa-question"></i></a></li>
                                @endisok
                                @isok('READY REPORT')
                                    <li><a href="{{ route('investigation.ready-report') }}">Ready Report <i
                                                class="fas fa-file"></i></a></li>
                                @endisok
                            </ul>
                        </li>
                    @endisok
                    @isok('APPROVAL BILL')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('hr.approval-system') }}">
                                <i class="fas fa-file-invoice-dollar"></i> Bill Approval
                            </a>
                        </li>
                    @endisok
                    @isok('OT')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-notes-medical"></i> OT
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('ot.all-ot-listing') }}">OT Listing</a></li>
                                <li><a href="{{ route('ot.add-operation') }}">OT Booking</a></li>
                                <li><a href="{{ route('ot.ot-schedule') }}">Schedule</a></li>
                                <li><a href="{{ route('ot.create-ot-package') }}">OT Package</a></li>
                                <li><a href="{{ route('hr.add-ot-rooms') }}">OT Rooms</a></li>
                                <li class="dropdown-submenu">
                                    <a tabindex="-1" href="#">Procedure
                                        <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ route('hr.create-ot-procedures') }}">OT Procedures</a></li>
                                        <li><a href="{{ route('hr.procedure-details') }}">OT Procedures Details</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    @endisok
                    @isok('BED STATUS')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('bed-status') }}">
                                <i class="fas fa-bed"></i> Bed
                            </a>
                        </li>
                    @endisok
                    @isok('CSSD')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cut"></i> CSSD
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('cssd.category') }}">Category</a></li>
                                <li><a href="{{ route('cssd.medical_instruments') }}">Medical Instruments</a></li>
                                <li><a href="{{ route('cssd.kit-box') }}">Kit Box</a></li>
                                <li><a href="{{ route('cssd.sterilization') }}">Sterilization</a></li>
                            </ul>
                        </li>
                    @endisok
                    @isok('STORE HEADER')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-store-alt"></i> Store
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('store.dashboard') }}">Dashboard</a></li>
                                @isok('STORE REQUISITION')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Requisition
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('store.listing-requisition') }}">Requisition</a></li>
                                            <li><a href="{{ route('store.listing-requisition-verify') }}">Verify</a></li>
                                            <li><a href="{{ route('store.listing-requisition-approved') }}">Approved</a></li>
                                        </ul>
                                    </li>
                                @endisok
                                <li><a href="{{ route('store.expense-list') }}">Expenses</a></li>
                                @isok('STORE PO')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Purchase Order
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('store.listing-purchase-order') }}">Purchase Order</a></li>
                                            <li><a href="{{ route('store.listing-purchase-order-verify') }}">Verify</a></li>
                                            <li><a href="{{ route('store.listing-purchase-order-approved') }}">Approved</a></li>
                                        </ul>
                                    </li>
                                @endisok
                                @isok('STORE PURCHASE')
                                    <li><a href="{{ route('store.listing-purchase') }}">Purchase</a></li>
                                @endisok
                                @isok('STORE ISSUE')
                                    <li><a href="{{ route('store.listing-item-issue') }}">Item Issue</a></li>
                                @endisok
                                <li class="dropdown-submenu">
                                    <a tabindex="-1" href="#">Miscellaneous
                                        <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ route('hr.miscellaneous') }}">Create Bill</a></li>
                                        <li><a href="{{ route('hr.account-miscellaneous') }}">Verify Bill</a></li>
                                        <li><a href="{{ route('expense-ledger-master.index') }}">Expense Ledger Master</a></li>
                                        <li><a href="{{ route('tds-duties-taxes-ledger-master.index') }}">TDS Duties & Taxes
                                                Master</a></li>
                                    </ul>
                                </li>
                                @isok('STORE RETURN')
                                    <li><a href="{{ route('store.return-list') }}">Return Processing</a></li>
                                @endisok
                                @isok('STORE REPAIR')
                                    <li><a href="{{ route('store.repair-list') }}">Repair / Damage Items</a></li>
                                @endisok
                                @isok('STORE MASTER')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Items
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            @isok('STORE ITEMS')
                                                <li><a href="{{ route('store.listing-item') }}">Items</a></li>
                                            @endisok
                                            @isok('STORE CATEGORY')
                                                <li><a href="{{ route('store.item-catagory') }}">Item Category</a></li>
                                            @endisok
                                            @isok('STORE UNIT')
                                                <li><a href="{{ route('store.item-unit') }}">Item Unit</a></li>
                                            @endisok
                                            @isok('STORE TYPE')
                                                <li><a href="{{ route('store.item-type') }}">Item Type</a></li>
                                            @endisok
                                            @isok('STORE COMPANY')
                                                <li><a href="{{ route('store.item-brand') }}">Item Company</a></li>
                                            @endisok
                                            @isok('STORE SUBSTORE')
                                                <li><a href="{{ route('store.item-store') }}">Item Store</a></li>
                                            @endisok
                                            @isok('STORE DEPARTMENT')
                                                <li><a href="{{ route('store.store-department') }}">Store Department</a></li>
                                            @endisok
                                        </ul>
                                    </li>
                                @endisok
                                @isok('STORE VENDOR')
                                    <li><a href="{{ route('store.listing-vendor') }}">Vendor</a></li>
                                @endisok
                                @isok('STORE REPORTS')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Reports
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('store.present-stock-reports') }}">General Stock Reports</a>
                                            </li>
                                            <li><a href="{{ route('store.department-stock-reports') }}">Department Stock
                                                    Reports</a></li>
                                            <li><a href="{{ route('store.requisition-reports') }}">Requisition Report</a></li>
                                            <li><a href="{{ route('store.po-reports') }}">Purchase Order Report</a></li>
                                            <li><a href="{{ route('store.purchase-reports') }}">Purchase Report</a></li>
                                            <li><a href="{{ route('store.issue-reports') }}">Item Issue Reports</a></li>
                                            <li><a href="{{ route('store.stock-reports') }}">Item Stock Report</a></li>
                                        </ul>
                                    </li>
                                @endisok
                            </ul>
                        </li>
                    @endisok
                    @isok('PHARMACY')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-capsules"></i> Pharmacy
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('pharmacy.index') }}">Dashboard</a></li>
                                @isok('PHARMACY BILLING')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Medicine Billing
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('pharmacy.add-medicene-billing') }}">Create Bill</a></li>
                                            <li><a href="{{ route('pharmacy.medicine-billing-lists') }}">Bill List</a></li>
                                        </ul>
                                    </li>
                                @endisok
                                @isok('PHARMACY PURCHASE')
                                    <li><a href="{{ route('pharmacy.purchase-lists') }}">Medicine Purchase List</a></li>
                                @endisok
                                @isok('PHARMACY REQUISITION')
                                    <li><a href="{{ route('pharmacy.requisition-lists') }}">Medicine Requisition List</a></li>
                                @endisok
                                @isok('PHARMACY ISSUE')
                                    <li><a href="{{ route('pharmacy.issue-lists') }}">Medicine Issue List</a></li>
                                @endisok
                                @isok('PHARMACY ISSUE REPORT')
                                    <li><a href="{{ route('pharmacy.issue-report') }}">Medicine Issue Report</a></li>
                                @endisok
                                @isok('PHARMACY MEDICINE LIST')
                                    <li><a href="{{ route('pharmacy.medicine-lists') }}">Medicine List</a></li>
                                @endisok
                                @isok('PHARMACY SETUP')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Pharmacy Setup
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('pharmacy.medicine-vendor') }}">Pharmacy Vendor</a></li>
                                            <li><a href="{{ route('hr.medicine-unit') }}">Medicine Unit</a></li>
                                            <li><a href="{{ route('hr.medicine-catagory') }}">Medicine Category</a></li>
                                        </ul>
                                    </li>
                                @endisok
                            </ul>
                        </li>
                    @endisok
                    @isok('KITCHEN')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-utensils"></i> Kitchen
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="#">Dashboard</a></li>
                                <li><a href="{{ route('kt.requisitions') }}">Requisition</a></li>
                                <li><a href="{{ route('kt.purchase-orders') }}">Purchase Order</a></li>
                                <li><a href="{{ route('kt.purchase') }}">Purchase</a></li>
                                <li><a href="{{ route('kt.daily-expenses') }}">Daily Expenses</a></li>
                                <li><a href="{{ route('kt.present-stock') }}">Present Stock</a></li>
                                <li><a href="{{ route('kt.manage-orders') }}">Manage Orders</a></li>
                                <li><a href="{{ route('kt.food-delivery') }}">Food Delivery</a></li>
                                <li><a href="{{ route('kt.orders-report') }}">Orders Report</a></li>
                                <li class="dropdown-submenu">
                                    <a tabindex="-1" href="#">Kitchen Setup
                                        <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ route('kt.meal-items') }}">Meal Charts</a></li>
                                        <li><a href="{{ route('kt.items') }}">Items</a></li>
                                        <li><a href="{{ route('kt.categories') }}">Categories</a></li>
                                        <li><a href="{{ route('kt.units') }}">Units</a></li>
                                        <li><a href="{{ route('kt.suppliers') }}">Suppliers</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    @endisok
                    @isok('DIET CHARTS')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fab fa-codiepie"></i> Diet Charts
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('kt.diet-patients') }}">Diet Charts Assign</a></li>
                                <li><a href="{{ route('kt.diet-meal') }}">Diet Meal</a></li>
                                <li><a href="{{ route('kt.diet-types') }}">Diet Types</a></li>
                            </ul>
                        </li>
                    @endisok
                    @isok('REPORTS')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-file"></i> Reports
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                @isok('COLLECTION REPORTS,MY COLLECTION REPORTS,USERS WISE COLLECTION REPORTS')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Collection
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            @isok('COLLECTION REPORTS')
                                                <li><a href="{{ route('reports.collection') }}">Collection</a></li>
                                            @endisok
                                            @isok('MY COLLECTION REPORTS')
                                                <li><a href="{{ route('reports.my-collection') }}">My Collection</a></li>
                                            @endisok
                                            @isok('USERS WISE COLLECTION REPORTS')
                                                <li><a href="{{ route('reports.users-collection') }}">Users wise Collection</a></li>
                                            @endisok
                                            @isok('DUE REPORTS')
                                                <li><a href="{{ route('reports.due-reports') }}">Due Reports</a></li>
                                            @endisok
                                            <li><a href="{{ route('reports.revenue-report') }}">Revenue Reports</a></li>
                                        </ul>
                                    </li>
                                @endisok
                                <li><a href="{{ route('reports.hospital.stay') }}">Hospital Stay</a></li>
                                @isok('DOCTOR PAYOUT')
                                    <li><a href="{{ route('reports.doctor-payout') }}">Doctor Payout</a></li>
                                @endisok
                                <li><a href="{{ route('reports.admission') }}">Admission Report</a></li>
                                <li><a href="{{ route('reports.commission-report') }}">Commission Report</a></li>
                                @isok('BILL REPORTS,RECEIPT REPORTS,REFUND REPORTS')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Billing Details
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            @isok('BILL REPORTS')
                                                <li><a href="{{ route('reports.bill') }}">All Bill</a></li>
                                            @endisok
                                            @isok('RECEIPT REPORTS')
                                                <li><a href="{{ route('reports.receipt') }}">All Receipt</a></li>
                                            @endisok
                                            @isok('REFUND REPORTS')
                                                <li><a href="{{ route('reports.refund') }}">All Refund</a></li>
                                            @endisok
                                        </ul>
                                    </li>
                                @endisok
                                @isok('OPD PATIENT REPORT,EMG PATIENT REPORT,IPD/DAYCARE PATIENT REPORT,DIALYSIS PATIENT REPORT')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Patient Report
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            @isok('OPD PATIENT REPORT')
                                                <li><a href="{{ route('reports.opd') }}">OPD</a></li>
                                            @endisok
                                            @isok('EMG PATIENT REPORT')
                                                <li><a href="{{ route('reports.emg') }}">EMG</a></li>
                                            @endisok
                                            @isok('IPD/DAYCARE PATIENT REPORT')
                                                <li><a href="{{ route('reports.ipd') }}">IPD/DAYCARE</a></li>
                                            @endisok
                                            @isok('DIALYSIS PATIENT REPORT')
                                                <li><a href="{{ route('reports.dialysis') }}">DIALYSIS</a></li>
                                            @endisok
                                        </ul>
                                    </li>
                                @endisok
                                @isok('DIALYSIS PATIENT REPORT')
                                    <li><a href="{{ route('reports.dialysis-machine') }}">Dialysis Machine Report</a></li>
                                @endisok
                                @isok('BILLING REPORT')
                                    <li><a href="{{ route('reports.billing') }}">Billing Report</a></li>
                                @endisok
                                @isok('BIRTH REPORT')
                                    <li><a href="{{ route('reports.birth') }}">Birth Report</a></li>
                                @endisok
                                @isok('DEATH REPORT')
                                    <li><a href="{{ route('reports.death') }}">Death Report</a></li>
                                @endisok
                                @isok('DISCHARGE REPORT')
                                    <li><a href="{{ route('reports.discharge') }}">Discharge Report</a></li>
                                @endisok
                                @isok('EDITED BILL REPORT')
                                    <li><a href="{{ route('reports.edit-bill') }}">Edited Bill Report</a></li>
                                @endisok
                            </ul>
                        </li>
                    @endisok
                    @isok('BLOOD BANK')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-university"></i> Blood Bank
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('bl.dashboard1') }}">Dashboard</a></li>
                                <li><a href="{{ route('bl.get-blood-collection') }}">Blood Collect</a></li>
                                <li><a href="{{ route('bl.get-blood-testing') }}">Blood Testing</a></li>
                                <li><a href="{{ route('bl.get-approval-stock') }}">Approval & Stock</a></li>
                                <li><a href="{{ route('bl.get-blood-issue') }}">Blood Issue</a></li>
                                <li><a href="{{ route('bl.doners') }}">Donors</a></li>
                                <li><a href="{{ route('bl.donation-camps') }}">Donation Camps</a></li>
                                <li><a href="{{ route('bl.blood_report') }}">Blood Bank Report</a></li>
                            </ul>
                        </li>
                    @endisok
                    @isok('VACCINATION')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-crutch"></i> Vaccination
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('vc.dashboard1') }}">Dashboard</a></li>
                                <li><a href="{{ route('vc.listing-purchase') }}">Purchase</a></li>
                                <li><a href="{{ route('vc.stock-details') }}">Vaccine Stocks</a></li>
                                <li class="dropdown-submenu">
                                    <a tabindex="-1" href="#">Vaccination
                                        <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ route('vc.vaccination') }}">Vaccination Lists</a></li>
                                        <li><a href="{{ route('vc.vaccination-register') }}">New Registration</a></li>
                                    </ul>
                                </li>
                                <li><a href="{{ route('vc.vaccine') }}">Vaccines</a></li>
                                <li><a href="{{ route('vc.listing-aefi-reports') }}">AEFI Reports</a></li>
                                <li><a href="{{ route('vc.listing-vendor') }}">Vendors</a></li>
                            </ul>
                        </li>
                    @endisok
                    @isok('OPTICAL')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-glasses"></i> Optical
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('optical.dashboard') }}">Dashboard</a></li>
                                <li><a href="{{ route('optical.listing-requisition') }}">Requisition</a></li>
                                <li><a href="{{ route('optical.listing-purchase-order') }}">Purchase Order</a></li>
                                <li><a href="{{ route('optical.listing-purchase') }}">Purchase</a></li>
                                <li><a href="{{ route('optical.optical-billing') }}">Optical Billing</a></li>
                                <li><a href="{{ route('optical.eye-examination') }}">Vision Care</a></li>
                                <li><a href="{{ route('optical.surgery-planning') }}">Eye Surgery</a></li>
                                <li><a href="{{ route('optical.listing-item') }}">Optical Items</a></li>
                                <li class="dropdown-submenu">
                                    <a tabindex="-1" href="#">Optical Masters
                                        <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ route('optical.item-catagory') }}">Category</a></li>
                                        <li><a href="{{ route('optical.item-unit') }}">Unit</a></li>
                                        <li><a href="{{ route('optical.item-type') }}">Type</a></li>
                                        <li><a href="{{ route('optical.item-brand') }}">Company</a></li>
                                        <li><a href="{{ route('optical.listing-vendor') }}">Vendor</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    @endisok
                    {{-- @isok('CALL CENTER')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('callcenter.appointment-list') }}">
                                <i class="fas fa-phone-square-alt"></i> Call Center
                            </a>
                        </li>
                    @endisok --}}
                    @isok('SETTINGS')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-user-cog"></i> Settings
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="{{ route('hr.general-setting-details') }}">General Settings</a></li>
                                <li><a href="{{ route('hr.tds-management') }}">TDS Management</a></li>
                                @isok('CHARGES')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Charges
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a href="{{ route('hr.charges') }}">Charges</a></li>
                                            @isok('CHARGES CATEGORY')
                                                <li><a href="{{ route('hr.charges-catagory') }}">Charges Category</a></li>
                                            @endisok
                                            @isok('CHARGES SECTION')
                                                <li><a href="{{ route('hr.charges-section') }}">Charges Section</a></li>
                                            @endisok
                                            @isok('REQUISITION SECTION')
                                                <li><a href="{{ route('hr.requisition-section') }}">Requisition Section</a></li>
                                            @endisok
                                        </ul>
                                    </li>
                                @endisok
                                @isok('SAMPLE FOR A TEST')
                                    <li><a href="{{ route('hr.sample-test') }}">Sample for a Test</a></li>
                                @endisok
                                @isok('TPA MANAGEMENT')
                                    <li><a href="{{ route('hr.tpa-management') }}">TPA Management</a></li>
                                @endisok
                                @isok('VIAL')
                                    <li><a href="{{ route('hr.vials') }}">Vial</a></li>
                                @endisok
                                @isok('BED,WARD')
                                    <li class="dropdown-submenu">
                                        <a tabindex="-1" href="#">Bed
                                            <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                        <ul class="dropdown-menu">
                                            @isok('WARD')
                                                <li><a href="{{ route('hr.ward-details') }}">Ward</a></li>
                                            @endisok
                                            @isok('BED')
                                                <li><a href="{{ route('hr.bed-details') }}">Bed</a></li>
                                            @endisok
                                        </ul>
                                    </li>
                                @endisok
                                @isok('DIAGONASES')
                                    <li><a href="{{ route('hr.diagonases') }}">Diagnoses</a></li>
                                @endisok
                                @isok('PACKAGE')
                                    <li><a href="{{ route('hr.create-package') }}">Package</a></li>
                                @endisok
                                @isok('LETTER HEAD')
                                    <li><a href="{{ route('hr.all-header-listing') }}">All Header</a></li>
                                @endisok
                                {{-- <li class="dropdown-submenu">
                                    <a tabindex="-1" href="#">NMC
                                        <i class="fas fa-chevron-right hms-sub-arrow"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ route('opd-false-generation') }}">OPD</a></li>
                                        <li><a href="{{ route('ipd-false-generation') }}">IPD</a></li>
                                        <li><a href="{{ route('emg-false-generation') }}">EMG</a></li>
                                        <li><a href="{{ route('ot-false-generation') }}">OT</a></li>
                                    </ul>
                                </li> --}}
                            </ul>
                        </li>
                    @endisok
                </ul>
            </div>

            {{-- <div class="mr-3">
                <button class="btn btn-warning btn-sm" type="button" id="global-sync-btn">
                    <i class="fa fa-refresh"></i> Sync
                </button>
            </div> --}}

            <ul class="navbar-nav hms-profile-nav">
                <li class="nav-item dropdown hms-profile">
                    <a class="nav-link hms-profile-toggle dropdown-toggle" href="#" data-toggle="dropdown"
                        role="button" aria-haspopup="true" aria-expanded="false">
                        <img class="hms-avatar"
                            src="{{ Auth::user()->profile_img ? url('public/assets/images/users/' . Auth::user()->profile_img) : url('public/assets/images/users/doc.png') }}"
                            alt="{{ Auth::user()->name }}">
                        <span class="hms-profile-name d-none d-xl-inline">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right hms-profile-menu">
                        <li>
                            <img class="hms-avatar-lg"
                                src="{{ Auth::user()->profile_img ? url('public/assets/images/users/' . Auth::user()->profile_img) : url('public/assets/images/users/doc.png') }}"
                                alt="{{ Auth::user()->name }}">
                            <h6>{{ Auth::user()->name }}</h6>
                            <span class="hms-role">{{ roleName(Auth::user()->role_id) }}</span>
                        </li>
                        <li class="hms-profile-actions">
                            <a class="hms-btn hms-btn-profile"
                                href="{{ route('hr.users-info', ['id' => ed(Auth::id(), true)]) }}">
                                <i class="fas fa-address-card"></i> Profile
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="hms-btn hms-btn-logout" type="submit">
                                    <i class="fas fa-sign-out-alt"></i> Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
@else
    <div class="new-page hms-nav">
        <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand" href="{{ route('vendor-dashboard') }}">
                <img src="{{ asset('public/' . hospital('logo')) }}" alt="Logo">
            </a>

            <ul class="navbar-nav hms-profile-nav ml-auto">
                <li class="nav-item dropdown hms-profile">
                    <a class="nav-link hms-profile-toggle dropdown-toggle" href="#" data-toggle="dropdown"
                        role="button" aria-haspopup="true" aria-expanded="false">
                        <img class="hms-avatar" src="{{ url('public/assets/images/users/doc.png') }}"
                            alt="{{ session('vendor_name') }}">
                        <span class="hms-profile-name d-none d-xl-inline">{{ session('vendor_name') }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right hms-profile-menu">
                        <li>
                            <img class="hms-avatar-lg" src="{{ url('public/assets/images/users/doc.png') }}"
                                alt="{{ session('vendor_name') }}">
                            <h6>{{ session('vendor_name') }}</h6>
                            <span class="hms-role">Vendor</span>
                        </li>
                        <li class="hms-profile-actions">
                            <form action="{{ route('vendor.logout') }}" method="POST">
                                @csrf
                                <button class="hms-btn hms-btn-logout" type="submit">
                                    <i class="fas fa-sign-out-alt"></i> Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
@endif

<script>
    (function () {
        var CLOSE_DELAY = 180;

        function childMenu(li) {
            for (var i = 0; i < li.children.length; i++) {
                if (li.children[i].classList.contains('dropdown-menu')) {
                    return li.children[i];
                }
            }
            return null;
        }

        function closeSubmenu(li) {
            li.classList.remove('hms-open', 'hms-flip', 'hms-up');
        }

        function closeAllSubmenus(except) {
            document.querySelectorAll('.hms-nav .dropdown-submenu.hms-open').forEach(function (li) {
                if (!except || (li !== except && !li.contains(except))) {
                    closeSubmenu(li);
                }
            });
        }

        function openSubmenu(li) {
            if (li.__hmsTimer) {
                clearTimeout(li.__hmsTimer);
                li.__hmsTimer = null;
            }
            if (li.classList.contains('hms-open')) {
                return;
            }
            closeAllSubmenus(li);
            li.classList.add('hms-open');
            li.__hmsOpenedAt = Date.now();
            var menu = childMenu(li);
            if (!menu) {
                return;
            }
            // flip left / open upward when the flyout would leave the viewport
            var rect = menu.getBoundingClientRect();
            if (rect.right > window.innerWidth - 8) {
                li.classList.add('hms-flip');
            }
            rect = menu.getBoundingClientRect();
            if (rect.bottom > window.innerHeight - 8 && rect.height < rect.top) {
                li.classList.add('hms-up');
            }
        }

        function scheduleClose(li) {
            if (li.__hmsTimer) {
                clearTimeout(li.__hmsTimer);
            }
            li.__hmsTimer = setTimeout(function () {
                li.__hmsTimer = null;
                closeSubmenu(li);
            }, CLOSE_DELAY);
        }

        document.addEventListener('mouseover', function (e) {
            if (!e.target.closest) {
                return;
            }
            // hovering another top-level menu clears any stale click-opened panel
            var top = e.target.closest('.hms-nav .navbar-nav > .nav-item.dropdown');
            if (top && top.parentElement) {
                var siblings = top.parentElement.children;
                for (var i = 0; i < siblings.length; i++) {
                    var sib = siblings[i];
                    if (sib !== top && sib.classList.contains('show')) {
                        sib.classList.remove('show');
                        var sibMenu = childMenu(sib);
                        if (sibMenu) {
                            sibMenu.classList.remove('show');
                        }
                    }
                }
            }
            var li = e.target.closest('.hms-nav .dropdown-submenu');
            if (li) {
                openSubmenu(li);
            }
        });

        document.addEventListener('mouseout', function (e) {
            if (!e.target.closest) {
                return;
            }
            var li = e.target.closest('.hms-nav .dropdown-submenu');
            if (li && (!e.relatedTarget || !li.contains(e.relatedTarget))) {
                scheduleClose(li);
            }
            // leaving a top-level menu entirely closes its flyouts
            var top = e.target.closest('.hms-nav .navbar-nav > .nav-item.dropdown');
            if (top && (!e.relatedTarget || !top.contains(e.relatedTarget))) {
                closeAllSubmenus();
            }
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest) {
                return;
            }
            if (!e.target.closest('.hms-nav')) {
                closeAllSubmenus();
                return;
            }
            // keep "#" menu parents from jumping the page to the top
            var link = e.target.closest('.hms-nav a[href="#"]');
            if (link) {
                e.preventDefault();
            }
            // tap/click support for submenu parents (touch screens)
            var subLink = e.target.closest('.hms-nav .dropdown-submenu > a');
            if (subLink) {
                var li = subLink.parentElement;
                if (li.classList.contains('hms-open')) {
                    // ignore the click that immediately follows the hover-open
                    if (Date.now() - (li.__hmsOpenedAt || 0) > 300) {
                        closeSubmenu(li);
                    }
                } else {
                    openSubmenu(li);
                }
            }
        });
    })();
</script>
<!--=========================================== End Navbar =================================== -->
