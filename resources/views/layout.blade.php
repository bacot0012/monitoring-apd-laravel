<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'APD Monitoring System')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary: #0d1117;
            --secondary: #161b22;
            --accent: #60b4ff;
            --danger: #ef4444;
            --success: #22c55e;
            --warning: #f97316;
        }
        
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body {
            background: linear-gradient(135deg, #0d1117 0%, #161b22 100%);
            color: white;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.3);
        }
        
        /* Bootstrap overrides */
        .btn {
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 12px;
        }
        
        .form-control,
        .form-select {
            background-color: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.2);
            color: white;
        }
        
        .form-control:focus,
        .form-select:focus {
            background-color: rgba(255,255,255,0.08);
            border-color: var(--accent);
            color: white;
            box-shadow: 0 0 0 0.2rem rgba(96, 180, 255, 0.25);
        }
        
        .form-control::placeholder {
            color: rgba(255,255,255,0.5);
        }
        
        .modal-content {
            background-color: #1a1f2e;
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
        }
        
        .modal-header {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .modal-footer {
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        /* Quick camera switch buttons */
        .quick-camera-btn {
            flex: 1;
            background-color: rgba(59, 130, 246, 0.15);
            border-color: rgba(59, 130, 246, 0.3);
            color: #3b82f6;
            transition: all 0.2s ease;
        }

        .quick-camera-btn:hover {
            background-color: rgba(59, 130, 246, 0.25);
            border-color: rgba(59, 130, 246, 0.5);
            color: #60a5fa;
        }

        .quick-camera-btn.active {
            background-color: rgba(34, 197, 94, 0.3);
            border-color: rgba(34, 197, 94, 0.6);
            color: #22c55e;
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.3);
        }

        .input-group-sm .form-control,
        .input-group-sm .btn {
            font-size: 12px;
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <div class="d-flex" style="min-height: 100vh; flex-direction: column;">
        <!-- Navigation Header -->
        <nav class="navbar navbar-dark" style="background: rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.1);">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center" href="/dashboard">
                    <img
                        src="{{ asset('images/logo-airnav.png') }}"
                        alt="AirNav Indonesia"
                        onerror="this.onerror=null;this.src='{{ asset('favicon.ico') }}';"
                        style="height: 32px; width: auto; margin-right: 10px; background: rgba(255,255,255,0.95); border-radius: 6px; padding: 2px;"
                    >
                    <span style="font-weight: 700; font-size: 1.1rem;">APD Monitoring</span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <a href="/dashboard" class="btn btn-sm" style="background: rgba(0,150,255,0.2); color: var(--accent); border: 1px solid rgba(0,150,255,0.3);">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <a href="/report" class="btn btn-sm" style="background: rgba(251,191,36,0.18); color: #fbbf24; border: 1px solid rgba(251,191,36,0.28);">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan
                    </a>
                    <a href="/training" class="btn btn-sm" style="background: rgba(59,130,246,0.2); color: #3b82f6; border: 1px solid rgba(59,130,246,0.3);">
                        <i class="bi bi-cpu me-1"></i>Training
                    </a>
                    <a href="/labeling" class="btn btn-sm" style="background: rgba(34,197,94,0.2); color: var(--success); border: 1px solid rgba(34,197,94,0.3);">
                        <i class="bi bi-pencil-square me-1"></i>Labeling
                    </a>
                    <a href="{{ route('alarm-settings.edit') }}" class="btn btn-sm" style="background: rgba(249,115,22,0.2); color: #f97316; border: 1px solid rgba(249,115,22,0.3);">
                        <i class="bi bi-bell me-1"></i>Alarm
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm" style="background: rgba(239,68,68,0.2); color: var(--danger); border: 1px solid rgba(239,68,68,0.3);">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div style="flex: 1; overflow: auto;">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>
