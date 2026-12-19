<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Planea') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Poppins:wght@500;600&display=swap" rel="stylesheet">

        {{-- Bootstrap + estilos propios con Vite (ver resources/css/app.scss y resources/js/app.js) --}}
        @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    </head>
    <body>
        <div class="container-fluid">
            <div class="row min-vh-100">
                {{-- Panel de marca: solo en pantallas grandes --}}
                <aside class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 pl-auth-aside">
                    <a href="/" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                        <x-application-logo />
                        <span class="h4 mb-0 text-white">Planea</span>
                    </a>
                    <div>
                        <p class="pl-eyebrow mb-3">Planes cerca de ti</p>
                        <h1 class="display-5 mb-3">Encuentra qué hacer <span class="pl-accent">hoy</span></h1>
                        <p class="lead mb-0">Busca planes, eventos y lugares de tu ciudad en un solo sitio.</p>
                    </div>
                    <small class="text-body-secondary">&copy; {{ date('Y') }} Planea</small>
                </aside>

                {{-- Formulario --}}
                <main class="col-12 col-lg-6 d-flex align-items-center justify-content-center py-5 px-3">
                    <div class="pl-auth-card w-100">
                        <a href="/" class="d-lg-none d-flex justify-content-center mb-4">
                            <x-application-logo />
                        </a>
                        <div class="card shadow-lg">
                            <div class="card-body p-4 p-sm-5">
                                {{ $slot }}
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
