<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Dashboard') | SmartSociety Residential Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="SmartSociety - Next-Gen Gated Community & Smart Residence Management" name="description" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}">

    <!-- Core App CSS & Icons -->
    <link href="{{ asset('css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <!-- QRCode Generator Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <!-- Theme Config -->
    <script src="{{ asset('js/config.js') }}"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.01em;
        }
        .heading-font {
            font-family: 'Space Grotesk', sans-serif;
        }
        .btn-emergency-siren {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff !important;
            font-weight: 700;
            border: none;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-emergency-siren:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.5);
        }
        .pulse-siren {
            animation: sirenGlow 1.5s infinite;
        }
        @keyframes sirenGlow {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .card-stat {
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
        }
        .badge-soft-primary { background-color: rgba(59, 130, 246, 0.12); color: #2563eb; }
        .badge-soft-success { background-color: rgba(16, 185, 129, 0.12); color: #059669; }
        .badge-soft-warning { background-color: rgba(245, 158, 11, 0.12); color: #d97706; }
        .badge-soft-danger { background-color: rgba(239, 68, 68, 0.12); color: #dc2626; }
        .badge-soft-purple { background-color: rgba(147, 51, 234, 0.12); color: #9333ea; }
        .badge-soft-info { background-color: rgba(6, 182, 212, 0.12); color: #0891b2; }
    </style>
    @stack('styles')
</head>

<body>
    <div class="wrapper">

        <!-- Topbar Start -->
        <div class="navbar-custom">
            <div class="topbar container-fluid">
                <div class="d-flex align-items-center gap-2">
                    <!-- Brand Logo -->
                    <div class="logo-topbar">
                        <a href="{{ route('login') }}" class="logo-light d-flex align-items-center gap-2 text-decoration-none">
                            <img src="{{ asset('images/logo.png') }}" alt="SmartSociety Logo" height="34" class="rounded-2 shadow-xs object-fit-contain">
                            <span class="fs-18 fw-bold text-dark heading-font">Smart<span class="text-primary">Society</span></span>
                        </a>
                    </div>

                    <!-- Sidebar Toggle Button -->
                    <button class="button-toggle-menu">
                        <i class="ri-menu-2-line fs-20"></i>
                    </button>

                    <!-- Role Chip -->
                    @auth
                        @php
                            $role = auth()->user()->role;
                            $roleBadge = match($role) {
                                'admin' => ['class' => 'bg-danger text-white', 'label' => 'Society President / Admin', 'icon' => 'ri-admin-line'],
                                'security' => ['class' => 'bg-warning text-dark', 'label' => 'Gate Security Officer', 'icon' => 'ri-shield-user-line'],
                                'staff' => ['class' => 'bg-info text-white', 'label' => 'Maintenance Staff', 'icon' => 'ri-tools-line'],
                                default => ['class' => 'bg-primary text-white', 'label' => 'Resident (' . (auth()->user()->flat?->flat_number ?? 'Unit') . ')', 'icon' => 'ri-home-4-line']
                            };
                        @endphp
                        <span class="badge {{ $roleBadge['class'] }} d-none d-md-inline-flex align-items-center gap-1 px-2.5 py-1.5 fs-12 fw-semibold rounded-pill">
                            <i class="{{ $roleBadge['icon'] }}"></i> {{ $roleBadge['label'] }}
                        </span>
                    @endauth
                </div>

                <ul class="topbar-menu d-flex align-items-center gap-2">
                    <!-- Emergency Siren Trigger Button -->
                    @auth
                    <li>
                        <button type="button" class="btn btn-sm btn-emergency-siren d-flex align-items-center gap-1 px-3 py-1.5 rounded-pill pulse-siren" data-bs-toggle="modal" data-bs-target="#emergencySirenModal">
                            <i class="ri-alarm-warning-fill fs-16"></i>
                            <span class="d-none d-sm-inline">SOS Alert</span>
                        </button>
                    </li>
                    @endauth

                    <!-- Theme Dark/Light Switch -->
                    <li class="d-none d-sm-inline-block">
                        <div class="nav-link" id="light-dark-mode" style="cursor: pointer;">
                            <i class="ri-moon-line fs-20"></i>
                        </div>
                    </li>

                    <!-- User Profile Dropdown -->
                    @auth
                    <li class="dropdown">
                        <a class="nav-link dropdown-toggle arrow-none nav-user" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <span class="account-user-avatar">
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle border border-2 border-primary-subtle object-fit-cover shadow-xs" width="34" height="34" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=3b82f6&color=ffffff&bold=true&size=128'">
                            </span>
                            <span class="d-lg-block d-none">
                                <h5 class="my-0 fw-semibold fs-13">{{ auth()->user()->name }}</h5>
                                <small class="text-muted text-capitalize">{{ auth()->user()->role }}</small>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown">
                            <div class="dropdown-header noti-title">
                                <h6 class="text-overflow m-0 text-muted">Signed in as <b>{{ auth()->user()->name }}</b></h6>
                            </div>

                            <a href="{{ route('profile') }}" class="dropdown-item">
                                <i class="ri-user-3-line fs-16 align-middle me-1"></i>
                                <span>My Profile & Vehicles</span>
                            </a>

                            <a href="{{ route('society.guidelines') }}" class="dropdown-item">
                                <i class="ri-booklet-line fs-16 align-middle me-1"></i>
                                <span>Society Guidelines</span>
                            </a>

                            <div class="dropdown-divider"></div>

                            <!-- Switch Profile / Role Dropdown -->
                            <div class="dropdown-header noti-title">
                                <small class="text-uppercase fw-bold text-muted"><i class="ri-user-shared-line me-1"></i> Switch Profile</small>
                            </div>
                            <a href="{{ route('profile.switch', 'admin') }}" class="dropdown-item fs-12 text-danger {{ auth()->user()->isAdmin() ? 'fw-bold bg-danger-subtle rounded-2' : '' }}">
                                <i class="ri-shield-star-line me-1"></i> Society Admin
                            </a>
                            <a href="{{ route('profile.switch', 'resident') }}" class="dropdown-item fs-12 text-primary {{ auth()->user()->isResident() ? 'fw-bold bg-primary-subtle rounded-2' : '' }}">
                                <i class="ri-home-4-line me-1"></i> Resident Portal
                            </a>
                            <a href="{{ route('profile.switch', 'security') }}" class="dropdown-item fs-12 text-warning {{ auth()->user()->isSecurity() ? 'fw-bold bg-warning-subtle rounded-2' : '' }}">
                                <i class="ri-shield-user-line me-1"></i> Security Guard
                            </a>
                            <a href="{{ route('profile.switch', 'staff') }}" class="dropdown-item fs-12 text-info {{ auth()->user()->isStaff() ? 'fw-bold bg-info-subtle rounded-2' : '' }}">
                                <i class="ri-tools-line me-1"></i> Maintenance Staff
                            </a>

                            <div class="dropdown-divider"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="ri-logout-box-r-line fs-16 align-middle me-1"></i>
                                    <span>Log Out</span>
                                </button>
                            </form>
                        </div>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Left Sidebar Start -->
        <div class="leftside-menu">
            <!-- Brand Logo -->
            <a href="{{ route('login') }}" class="logo logo-light p-3 d-flex align-items-center gap-2 text-decoration-none border-bottom border-light border-opacity-10">
                <img src="{{ asset('images/logo.png') }}" alt="SmartSociety" height="34" class="rounded-2 shadow-sm object-fit-contain bg-white p-0.5">
                <!-- <div class="d-flex flex-column">
                    <span class="fs-17 fw-bold text-white heading-font lh-sm">Smart<span class="text-info">Society</span></span>
                    <span class="text-white-50 fs-10 text-uppercase tracking-wider">Residential OS</span>
                </div> -->
            </a>

            <div class="h-100" id="leftside-menu-container" data-simplebar>
                <ul class="side-nav">

                    @auth
                        {{-- ADMIN & STAFF SIDEBAR --}}
                        @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                            <li class="side-nav-title">SOCIETY ADMINISTRATION</li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.dashboard') }}" class="side-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    <i class="ri-dashboard-3-line"></i>
                                    <span>Executive Dashboard</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.flats') }}" class="side-nav-link {{ request()->routeIs('admin.flats') ? 'active' : '' }}">
                                    <i class="ri-layout-grid-line"></i>
                                    <span>Occupancy Map & Flats</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.residents') }}" class="side-nav-link {{ request()->routeIs('admin.residents') ? 'active' : '' }}">
                                    <i class="ri-team-line"></i>
                                    <span>Resident Directory</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.billing') }}" class="side-nav-link {{ request()->routeIs('admin.billing') ? 'active' : '' }}">
                                    <i class="ri-bank-card-line"></i>
                                    <span>Billing & Maintenance Engine</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.helpdesk') }}" class="side-nav-link {{ request()->routeIs('admin.helpdesk') ? 'active' : '' }}">
                                    <i class="ri-customer-service-2-line"></i>
                                    <span>Helpdesk & Ticket SLA</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.security.logs') }}" class="side-nav-link {{ request()->routeIs('admin.security.logs') ? 'active' : '' }}">
                                    <i class="ri-shield-check-line"></i>
                                    <span>Security Gate Supervision</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.notices') }}" class="side-nav-link {{ request()->routeIs('admin.notices') ? 'active' : '' }}">
                                    <i class="ri-notification-3-line"></i>
                                    <span>Notice Board Broadcasts</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.polls') }}" class="side-nav-link {{ request()->routeIs('admin.polls') ? 'active' : '' }}">
                                    <i class="ri-pie-chart-2-line"></i>
                                    <span>Community Polling</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('admin.emergency') }}" class="side-nav-link {{ request()->routeIs('admin.emergency') ? 'active' : '' }}">
                                    <i class="ri-alarm-warning-line"></i>
                                    <span>Emergency Control Room</span>
                                </a>
                            </li>
                        @endif

                        {{-- RESIDENT SIDEBAR --}}
                        @if(auth()->user()->isResident())
                            <li class="side-nav-title">RESIDENT PORTAL</li>

                            <li class="side-nav-item">
                                <a href="{{ route('resident.dashboard') }}" class="side-nav-link {{ request()->routeIs('resident.dashboard') ? 'active' : '' }}">
                                    <i class="ri-home-heart-line"></i>
                                    <span>My Flat Dashboard</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('resident.invoices.index') }}" class="side-nav-link {{ request()->routeIs('resident.invoices.*') ? 'active' : '' }}">
                                    <i class="ri-file-list-3-line"></i>
                                    <span>Maintenance Bills & Dues</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('resident.passes.index') }}" class="side-nav-link {{ request()->routeIs('resident.passes.*') ? 'active' : '' }}">
                                    <i class="ri-qr-code-line"></i>
                                    <span>Visitor QR Gate Passes</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('resident.complaints.index') }}" class="side-nav-link {{ request()->routeIs('resident.complaints.*') ? 'active' : '' }}">
                                    <i class="ri-tools-line"></i>
                                    <span>Complaint & Helpdesk</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('resident.amenities.index') }}" class="side-nav-link {{ request()->routeIs('resident.amenities.*') ? 'active' : '' }}">
                                    <i class="ri-building-line"></i>
                                    <span>Amenity & Facility Booking</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('resident.notices') }}" class="side-nav-link {{ request()->routeIs('resident.notices') ? 'active' : '' }}">
                                    <i class="ri-megaphone-line"></i>
                                    <span>Society Notice Board</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('resident.polls') }}" class="side-nav-link {{ request()->routeIs('resident.polls') ? 'active' : '' }}">
                                    <i class="ri-vote-line"></i>
                                    <span>Community Voting / Polls</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('society.guidelines') }}" class="side-nav-link {{ request()->routeIs('society.guidelines') ? 'active' : '' }}">
                                    <i class="ri-booklet-line"></i>
                                    <span>Society Guidelines</span>
                                </a>
                            </li>
                        @endif

                        {{-- SECURITY GUARD SIDEBAR --}}
                        @if(auth()->user()->isSecurity())
                            <li class="side-nav-title">GATE SECURITY TERMINAL</li>

                            <li class="side-nav-item">
                                <a href="{{ route('security.terminal') }}" class="side-nav-link {{ request()->routeIs('security.terminal') ? 'active' : '' }}">
                                    <i class="ri-shield-keyhole-line"></i>
                                    <span>Security Touch Terminal</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('security.verify') }}" class="side-nav-link {{ request()->routeIs('security.verify') ? 'active' : '' }}">
                                    <i class="ri-qr-scan-2-line"></i>
                                    <span>Pass Verification (< 2s)</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('security.walkin') }}" class="side-nav-link {{ request()->routeIs('security.walkin') ? 'active' : '' }}">
                                    <i class="ri-user-add-line"></i>
                                    <span>Walk-in Visitor Check-in</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('security.logs') }}" class="side-nav-link {{ request()->routeIs('security.logs') ? 'active' : '' }}">
                                    <i class="ri-file-history-line"></i>
                                    <span>Real-Time Gate Logs</span>
                                </a>
                            </li>

                            <li class="side-nav-item">
                                <a href="{{ route('security.overstay') }}" class="side-nav-link {{ request()->routeIs('security.overstay') ? 'active' : '' }}">
                                    <i class="ri-alarm-warning-line text-danger"></i>
                                    <span class="text-danger fw-bold">Overstay Vendor Alerts</span>
                                </a>
                            </li>
                        @endif

                    @endauth

                </ul>
                <div class="clearfix"></div>
            </div>
        </div>
        <!-- Left Sidebar End -->

        <!-- Page Content Start -->
        <div class="content-page">
            <div class="content">
                <div class="container-fluid py-3">

                    <!-- Flash Alerts -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
                            <i class="ri-checkbox-circle-fill fs-20"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
                            <i class="ri-error-warning-fill fs-20"></i>
                            <div>{{ session('error') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0" role="alert">
                            <i class="ri-information-fill fs-20"></i>
                            <div>{{ session('info') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('emergency_siren'))
                        <div class="alert alert-danger pulse-siren alert-dismissible fade show d-flex align-items-center gap-2 shadow-lg border-2 border-danger" role="alert">
                            <i class="ri-alarm-warning-fill fs-24 text-danger"></i>
                            <div class="fw-bold fs-16">{{ session('emergency_siren') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <audio autoplay>
                            <source src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" type="audio/mpeg">
                        </audio>
                    @endif

                    @yield('content')

                </div>
            </div>

            <!-- Footer Start -->
            <footer class="footer border-top py-3 bg-white">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center text-md-start text-muted fs-13">
                            &copy; {{ date('Y') }} <b>SmartSociety Management System</b> &bull; Residential Automation & Security
                        </div>
                        <div class="col-md-6 text-center text-md-end text-muted fs-13">
                            <span class="badge bg-success-subtle text-success me-2"><i class="ri-wifi-line"></i> Gate API: Operational (< 2s)</span>
                            <a href="{{ route('society.guidelines') }}" class="text-decoration-none text-muted">Guidelines</a> &bull;
                            <a href="{{ route('profile') }}" class="text-decoration-none text-muted">Profile</a>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- Footer End -->
        </div>
        <!-- Page Content End -->

    </div>

    <!-- Emergency Siren Modal -->
    <div class="modal fade" id="emergencySirenModal" tabindex="-1" aria-labelledby="emergencySirenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-danger border-2 shadow-lg">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="emergencySirenModalLabel">
                        <i class="ri-alarm-warning-fill fs-20"></i> Broadcast Emergency SOS Siren
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('emergency.siren.trigger') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="text-center mb-3">
                            <div class="display-4 text-danger mb-2">
                                <i class="ri-broadcast-fill pulse-siren p-3 rounded-circle bg-danger-subtle"></i>
                            </div>
                            <h5 class="fw-bold">Immediate Society-Wide Alert</h5>
                            <p class="text-muted fs-13">This will trigger an audible siren and send instant push notifications to all resident dashboards and gate security tablets.</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Emergency Hazard Type <span class="text-danger">*</span></label>
                            <select name="alert_type" class="form-select" required>
                                <option value="fire">🔥 Fire Outbreak / Smoke Hazard</option>
                                <option value="medical">🚑 Critical Medical Emergency</option>
                                <option value="security">🚨 Security Threat / Unauthorized Intrusion</option>
                                <option value="gas_leak">⚠️ Natural Gas Leak</option>
                                <option value="general">📢 General Emergency Announcement</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alert Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Fire alarm activated in Block B 3rd Floor" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Location in Society</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Block B, Staircase East">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Instructions / Details</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Please evacuate via fire stairs and assemble at Central Lawn."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger fw-bold px-4">
                            <i class="ri-volume-up-fill me-1"></i> Sound Emergency Siren
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Core Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/config.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>
