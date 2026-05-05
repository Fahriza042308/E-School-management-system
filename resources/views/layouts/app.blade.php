<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome for Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary: #3b82f6;
                --success: #10b981;
                --warning: #f59e0b;
                --danger: #ef4444;
                --info: #06b6d4;
            }
            
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }

            .stat-card {
                border: none;
                border-radius: 15px;
                transition: all 0.3s ease;
                background: white;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            }

            .stat-value {
                font-size: 2.5rem;
                font-weight: 700;
                margin: 10px 0;
            }

            .stat-label {
                color: #6b7280;
                font-size: 0.9rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .menu-card {
                border: none;
                border-radius: 15px;
                padding: 30px;
                transition: all 0.3s ease;
                background: linear-gradient(135deg, var(--bg-1) 0%, var(--bg-2) 100%);
                color: white;
                cursor: pointer;
                text-decoration: none;
                display: block;
                position: relative;
                overflow: hidden;
            }

            .menu-card::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -50%;
                width: 200px;
                height: 200px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                transition: all 0.3s ease;
            }

            .menu-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            }

            .menu-card:hover::before {
                top: -25%;
                right: -25%;
            }

            .menu-card h3 {
                position: relative;
                z-index: 1;
                font-size: 1.3rem;
                margin-bottom: 10px;
                font-weight: 600;
            }

            .menu-card p {
                position: relative;
                z-index: 1;
                font-size: 0.95rem;
                opacity: 0.95;
            }

            .admin-card {
                --bg-1: #3b82f6;
                --bg-2: #1e40af;
            }

            .guru-card {
                --bg-1: #10b981;
                --bg-2: #047857;
            }

            .murid-card {
                --bg-1: #8b5cf6;
                --bg-2: #6d28d9;
            }

            .warning-card {
                --bg-1: #f59e0b;
                --bg-2: #d97706;
            }

            .danger-card {
                --bg-1: #ef4444;
                --bg-2: #dc2626;
            }

            .data-table {
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .data-table thead {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
            }

            .data-table tbody tr {
                border-bottom: 1px solid #e5e7eb;
                transition: all 0.2s ease;
            }

            .data-table tbody tr:hover {
                background-color: #f9fafb;
            }

            .badge-custom {
                border-radius: 20px;
                padding: 5px 12px;
                font-size: 0.8rem;
                font-weight: 600;
            }

            .fade-in {
                animation: fadeIn 0.5s ease-in;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .welcome-section {
                background: white;
                border-radius: 15px;
                padding: 30px;
                margin-bottom: 30px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                border-left: 5px solid var(--primary);
            }

            .welcome-section h3 {
                color: var(--primary);
                font-weight: 700;
            }

            .chart-container {
                background: white;
                border-radius: 15px;
                padding: 20px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .recent-activity {
                background: white;
                border-radius: 15px;
                padding: 20px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .activity-item {
                padding: 15px 0;
                border-bottom: 1px solid #e5e7eb;
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .activity-item:last-child {
                border-bottom: none;
            }

            .activity-icon {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 0.9rem;
            }

            .activity-content h6 {
                margin: 0;
                font-weight: 600;
                color: #1f2937;
            }

            .activity-content p {
                margin: 5px 0 0 0;
                font-size: 0.85rem;
                color: #6b7280;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow" style="margin-top: 80px;">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="py-4">
                {{ $slot }}
            </main>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <script>
            // Add fade-in animation to elements
            document.addEventListener('DOMContentLoaded', function() {
                const elements = document.querySelectorAll('.stat-card, .menu-card, .data-table');
                elements.forEach((el, index) => {
                    el.style.opacity = '0';
                    el.style.animation = `fadeIn 0.5s ease-in forwards`;
                    el.style.animationDelay = (index * 0.1) + 's';
                });

                // Initialize Bootstrap tooltips
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });
        </script>
    </body>
</html>
