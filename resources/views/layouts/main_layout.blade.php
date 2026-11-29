<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/genfavicon-32.png" sizes="32x32">
    <link rel="icon" href="/genfavicon-16.png" sizes="16x16">
    <link rel="apple-touch-icon" href="/apple-touch-icon-57x57.png" sizes="57x57">
    <link rel="apple-touch-icon" href="/apple-touch-icon-114x114.png" sizes="114x114">
    <link rel="apple-touch-icon" href="/apple-touch-icon-120x120.png" sizes="120x120">
    <link rel="apple-touch-icon" href="/apple-touch-icon-180x180.png" sizes="180x180">
    <link rel="manifest" href="/site.webmanifest">
    <title>@yield('titulo', 'SIGEP - Sistema de Gestão da Ética Pública')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        button[type]:not(:disabled):not([aria-disabled="true"]),
        a[href]:not([aria-disabled="true"]) {
            cursor: pointer;
        }

        button:disabled,
        button[aria-disabled="true"],
        a[aria-disabled="true"] {
            cursor: not-allowed;
            opacity: 0.55;
        }

        a[aria-disabled="true"] {
            pointer-events: none;
        }
    </style>
</head>

<body class="bg-slate-100 font-sans">
    @php
        $authUser = auth()->user();
        $role = $authUser instanceof \App\Models\UsuarioAdministrador
            ? 'admin'
            : ($authUser instanceof \App\Models\UsuarioMembro ? 'membro' : 'guest');
    @endphp
    <div class="flex min-h-screen bg-slate-100">

        @include('partials.asidebar', ['usuario' => $role])

        <main class="flex-1 bg-gray-200">

            @include('partials.header', [
                'titulo' => $titulo ?? 'Dashboard',
                'usuario' => $authUser?->nome ?? 'Usuário',
            ])

            <div class="p-8">
                @if (session('error'))
                    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>

        </main>

</div>
    @stack('scripts')
</body>
</html>
