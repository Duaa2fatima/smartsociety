<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Login | SmartSociety Residential Management Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="SmartSociety - Next-Gen Gated Community & Smart Residence Management" name="description" />

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}">

    <!-- App CSS & Icons -->
    <link href="{{ asset('css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .heading-font {
            font-family: 'Space Grotesk', sans-serif;
        }
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }
        .demo-btn {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .demo-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -4px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xxl-9 col-lg-10">
                <div class="login-card">
                    <div class="row g-0">

                        <!-- Left Visual Column -->
                        <div class="col-lg-6 bg-primary p-4 p-md-5 text-white d-flex flex-column justify-content-between position-relative" style="background: linear-gradient(145deg, #1e3a8a, #3b82f6) !important;">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-4">
                                    <div class="bg-white text-primary p-2 rounded-3">
                                        <i class="ri-shield-keyhole-fill fs-24"></i>
                                    </div>
                                    <h3 class="fw-bold mb-0 text-white heading-font">SmartSociety</h3>
                                </div>
                                <span class="badge bg-white bg-opacity-20 text-white px-3 py-1.5 rounded-pill mb-3">Enterprise Residential OS</span>
                                <h2 class="fw-bold text-white mb-3 heading-font">Smart Community Management & Gate Clearance</h2>
                                <p class="text-white text-opacity-80 fs-14">
                                    Seamlessly connecting residents, society administrators, and gate security personnel with real-time pass validation, automated billing, and helpdesk SLA routing.
                                </p>
                            </div>

                            <!-- Feature Points -->
                            <div class="my-4">
                                <div class="d-flex align-items-center gap-2 mb-2 text-white text-opacity-90 fs-13">
                                    <i class="ri-checkbox-circle-fill text-success fs-16"></i>
                                    <span>Instant Digital QR Gate Passes (< 2s scan verification)</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-white text-opacity-90 fs-13">
                                    <i class="ri-checkbox-circle-fill text-success fs-16"></i>
                                    <span>Interactive Flat Occupancy Matrix & Billing Engine</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-white text-opacity-90 fs-13">
                                    <i class="ri-checkbox-circle-fill text-success fs-16"></i>
                                    <span>Overstay Detection & Society Emergency SOS Siren</span>
                                </div>
                            </div>

                            <div class="pt-3 border-top border-white border-opacity-20 text-white text-opacity-75 fs-12">
                                &copy; {{ date('Y') }} SmartSociety. Complies with Role-Based Privacy & High Availability Standards.
                            </div>
                        </div>

                        <!-- Right Login & Quick Demo Form -->
                        <div class="col-lg-6 p-4 p-md-5 bg-white">
                            <div class="mb-4">
                                <h3 class="fw-bold text-dark heading-font">Sign In to Your Account</h3>
                                <p class="text-muted fs-13">Choose your role for 1-click demo access or enter your credentials below.</p>
                            </div>

                            @if(session('error'))
                                <div class="alert alert-danger py-2 fs-13 mb-3">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if(session('info'))
                                <div class="alert alert-info py-2 fs-13 mb-3">
                                    {{ session('info') }}
                                </div>
                            @endif

                            <!-- 1-Click Demo Account Quick Switcher -->
                            <div class="mb-4 p-3 bg-light rounded-3 border">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fs-12 fw-bold text-uppercase text-secondary">
                                        <i class="ri-flashlight-fill text-warning me-1"></i> Quick 1-Click Demo Login
                                    </span>
                                </div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="{{ route('quick.login', 'admin') }}" class="btn btn-outline-danger btn-sm w-100 demo-btn text-start p-2 rounded-2">
                                            <div class="fw-bold fs-12"><i class="ri-shield-star-fill text-danger me-1"></i> Society Admin</div>
                                            <small class="text-muted d-block" style="font-size: 11px;">President / Full Access</small>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ route('quick.login', 'resident') }}" class="btn btn-outline-primary btn-sm w-100 demo-btn text-start p-2 rounded-2">
                                            <div class="fw-bold fs-12"><i class="ri-home-4-fill text-primary me-1"></i> Resident Portal</div>
                                            <small class="text-muted d-block" style="font-size: 11px;">Flat A-402 (Owner)</small>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ route('quick.login', 'security') }}" class="btn btn-outline-warning btn-sm w-100 demo-btn text-start p-2 rounded-2">
                                            <div class="fw-bold fs-12 text-dark"><i class="ri-shield-user-fill text-warning me-1"></i> Security Guard</div>
                                            <small class="text-muted d-block" style="font-size: 11px;">Gate Terminal & Scanner</small>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ route('quick.login', 'staff') }}" class="btn btn-outline-info btn-sm w-100 demo-btn text-start p-2 rounded-2">
                                            <div class="fw-bold fs-12"><i class="ri-tools-fill text-info me-1"></i> Maintenance Staff</div>
                                            <small class="text-muted d-block" style="font-size: 11px;">Technician / Helpdesk</small>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="position-relative text-center my-3">
                                <hr class="border-secondary-subtle">
                                <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted fs-12 text-uppercase fw-semibold">Or Log In With Password</span>
                            </div>

                            <!-- Standard Login Form -->
                            <form action="{{ route('login.submit') }}" method="POST"> 
    @csrf 
    <div class="mb-3"> 
        <label class="form-label fs-13 fw-semibold">Email Address</label> 
        <div class="input-group"> 
            <span class="input-group-text bg-light border-end-0"><i class="ri-mail-line text-muted"></i></span> 
            <input type="email" name="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" placeholder="name@smartsociety.com" value="{{ old('email', 'admin@gmail.com') }}" required autofocus> 
        </div> 
        @error('email') 
            <div class="text-danger fs-12 mt-1">{{ $message }}</div> 
        @enderror 
    </div> 

    <div class="mb-3"> 
        <label class="form-label fs-13 fw-semibold">Password</label> 
        <div class="input-group"> 
            <span class="input-group-text bg-light border-end-0"><i class="ri-lock-line text-muted"></i></span> 
            <input type="password" name="password" class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" placeholder="••••••••" value="12345pass" required> 
        </div> 
        @error('password') 
            <div class="text-danger fs-12 mt-1">{{ $message }}</div> 
        @enderror 
    </div> 

    <div class="d-flex align-items-center justify-content-between mb-4"> 
        <div class="form-check"> 
            <input class="form-check-input" type="checkbox" name="remember" id="remember" checked> 
            <label class="form-check-label fs-13 text-muted" for="remember">Remember me</label> 
        </div> 
    </div> 

    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold fs-14 rounded-3 shadow-sm"> 
        <i class="ri-login-box-line me-1"></i> Sign In to Portal 
    </button> 
</form>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
