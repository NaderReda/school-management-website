<div>
    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <meta name="csrf-token" content="{{ csrf_token() }}">

            <title>{{ config('app.name', 'School Management') }}</title>

            <!-- Fonts -->
            <link rel="preconnect" href="https://fonts.bunny.net">
            <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

            <!-- Bootstrap CSS -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

            <style>
                .login-bg {
                    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                                url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
                    background-size: cover;
                    background-position: center;
                    background-repeat: no-repeat;
                    min-height: 100vh;
                }
                
                .login-card {
                    background: rgba(255, 255, 255, 0.95);
                    backdrop-filter: blur(10px);
                    border-radius: 15px;
                    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
                }
                
                .login-logo {
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 20px;
                }
                
                .login-logo.login {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                }
                
                .login-logo.register {
                    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                }
                
                .login-logo i {
                    font-size: 36px;
                    color: white;
                }
                
                /* Login specific styles */
                .login .form-control:focus {
                    border-color: #667eea;
                    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
                }
                
                .login .btn-primary {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    border: none;
                }
                
                .login .btn-primary:hover {
                    background: linear-gradient(135deg, #5a6fd6 0%, #65408c 100%);
                }
                
                /* Register specific styles */
                .register .form-control:focus {
                    border-color: #11998e;
                    box-shadow: 0 0 0 0.25rem rgba(17, 153, 142, 0.25);
                }
                
                .register .btn-success {
                    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                    border: none;
                }
                
                .register .btn-success:hover {
                    background: linear-gradient(135deg, #0f8a80 0%, #2dd86d 100%);
                }
            </style>
        </head>
        <body class="font-sans text-gray-900 antialiased">
            <div class="min-h-screen login-bg d-flex align-items-center justify-content-center">
                <div class="{{ isset($width) ? $width : 'col-md-5' }}">
                    <div class="login-card p-5 {{ isset($type) ? $type : 'login' }}">
                        <div class="text-center mb-4">
                            <div class="login-logo {{ isset($type) ? $type : 'login' }}">
                                <i class="bi bi-school"></i>
                            </div>
                            <h3 class="fw-bold text-dark">{{ isset($title) ? $title : 'School Management' }}</h3>
                            <p class="text-muted">{{ isset($subtitle) ? $subtitle : 'Sign in to your account' }}</p>
                        </div>
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </body>
    </html>
</div>
