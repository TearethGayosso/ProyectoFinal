<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca De</title>

    <!-- Fuentes Google Fonts: Outfit / Plus Jakarta Sans (Limpia, humanista y futurista) + Space Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS vía CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Configuración de Paleta Frutiger Aero: Beige Nacarado, Verde Esmeralda Brillante y Aqua -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Outfit', 'sans-serif'],
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['Space Mono', 'monospace'],
                    },
                    colors: {
                        pearl: {
                            50: '#FDFCF9',
                            100: '#F9F6EE', // Beige crema nacarado base
                            200: '#F2EDE1', // Beige cálido luminoso
                            300: '#E6DEC8', // Acento arena suave
                        },
                        emerald: {
                            100: '#D5F5E3',
                            300: '#76D7C4', // Verde agua cristalino
                            400: '#2EB872', // Verde hoja Frutiger brillante
                            600: '#1E8449', // Verde esmeralda intenso
                            800: '#1F422B', // Verde bosque profundo (texto legible)
                            950: '#0E2416',
                        },
                        aqua: {
                            200: '#D6EAF8',
                            400: '#5DADE2', // Azul cielo limpio Aero
                            500: '#3498DB',
                        }
                    },
                    boxShadow: {
                        'aero': '0 12px 32px -4px rgba(31, 66, 43, 0.14), inset 0 1.5px 1px rgba(255, 255, 255, 0.9)',
                        'aero-glow': '0 10px 28px -2px rgba(46, 184, 114, 0.32), inset 0 2px 2px rgba(255, 255, 255, 0.95)',
                        'aqua-btn': '0 6px 18px rgba(46, 184, 114, 0.4), inset 0 2px 3px rgba(255, 255, 255, 0.85), inset 0 -3px 6px rgba(14, 36, 22, 0.25)',
                    }
                }
            }
        }
    </script>

    <style>
        /* Fondo Frutiger Aero Nítido: Cielo luminoso, pradera esmeralda suave y beige nacarado (SIN filtros de ruido) */
        body {
            background-color: #F9F6EE;
            background-image: 
                radial-gradient(circle at 12% 8%, rgba(93, 173, 226, 0.22) 0%, transparent 42%),
                                linear-gradient(180deg, #F4F9F9 0%, #F9F6EE 38%, #F2EDE1 100%);
            background-attachment: fixed;
        }

        /* Vidrio Frutiger Aero (Glassmorphism Cristalino) */
        .aero-glass {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.84) 0%, rgba(249, 246, 238, 0.68) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid rgba(255, 255, 255, 0.92);
        }

        .aero-glass-green {
            background: linear-gradient(145deg, rgba(226, 247, 236, 0.85) 0%, rgba(242, 237, 225, 0.75) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid rgba(255, 255, 255, 0.92);
        }

        /* Botón estilo Gel / Aqua de mediados de los 2000s con reflejo especular superior */
        .aqua-gel-btn {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #52D68A 0%, #2EB872 50%, #1E8449 51%, #27AE60 100%);
            border: 1.5px solid #1E8449;
            box-shadow: 0 6px 18px rgba(46, 184, 114, 0.35), inset 0 1.5px 1px rgba(255, 255, 255, 0.85);
            transition: all 0.22s ease;
        }
        .aqua-gel-btn::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 4%;
            width: 92%;
            height: 46%;
            border-radius: 9999px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.78) 0%, rgba(255, 255, 255, 0.12) 100%);
            pointer-events: none;
        }
        .aqua-gel-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 10px 24px rgba(46, 184, 114, 0.48), inset 0 2px 2px rgba(255, 255, 255, 0.95);
        }

        .aqua-gel-blue {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #85C1E9 0%, #5DADE2 50%, #2E86C1 51%, #3498DB 100%);
            border: 1.5px solid #2874A6;
            box-shadow: 0 6px 18px rgba(93, 173, 226, 0.35), inset 0 1.5px 1px rgba(255, 255, 255, 0.85);
            transition: all 0.22s ease;
        }
        .aqua-gel-blue::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 4%;
            width: 92%;
            height: 46%;
            border-radius: 9999px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.78) 0%, rgba(255, 255, 255, 0.12) 100%);
            pointer-events: none;
        }
        .aqua-gel-blue:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
        }

        /* Barra de encabezado estilo ventana Aero */
        .aero-titlebar {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(214, 234, 248, 0.55) 49%, rgba(163, 228, 215, 0.45) 50%, rgba(255, 255, 255, 0.75) 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.9);
        }

        /* Barra de progreso líquida brillante */
        .liquid-progress {
            background: linear-gradient(180deg, #7DCEA0 0%, #2EB872 50%, #1E8449 51%, #2ECC71 100%);
            box-shadow: inset 0 1px 1px rgba(255,255,255,0.8);
        }

        /* Orbes y Burbujas Flotantes Translúcidas */
        .aero-orb {
            border-radius: 9999px;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.92) 0%, rgba(163, 228, 215, 0.42) 38%, rgba(93, 173, 226, 0.25) 70%, rgba(255, 255, 255, 0.65) 100%);
            box-shadow: inset -6px -6px 16px rgba(46, 184, 114, 0.22), inset 6px 6px 16px rgba(255, 255, 255, 0.95), 0 8px 24px rgba(93, 173, 226, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.85);
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-10px) scale(1.03); }
        }
        .animate-float {
            animation: floatSlow 6s ease-in-out infinite;
        }
        .animate-float-delayed {
            animation: floatSlow 7.5s ease-in-out 2s infinite;
        }

        /* Cinta continua suave */
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 34s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
    </style>
<body>
    <body class="text-emerald-800 font-sans antialiased pb-32 relative overflow-x-hidden selection:bg-emerald-400 selection:text-white">

    <!-- ORBES Y BURBUJAS FLOTANTES TRANSLÚCIDAS FRUTIGER AERO (NITIDEZ TOTAL) -->
    <div class="fixed top-24 -left-10 w-44 h-44 aero-orb animate-float pointer-events-none z-0 opacity-75"></div>
    <div class="fixed top-1/3 -right-12 w-56 h-56 aero-orb animate-float-delayed pointer-events-none z-0 opacity-70"></div>
    <div class="fixed bottom-28 left-10 w-24 h-24 aero-orb animate-float pointer-events-none z-0 opacity-80"></div>
    <!-- ENCABEZADO GLOSSY TIPO BARRA AERO -->
    <header class="sticky top-0 z-40 aero-glass shadow-aero border-b border-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <!-- Esfera Orbe Logotipo -->
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-300 via-emerald-400 to-aqua-500 p-0.5 shadow-aero-glow flex items-center justify-center relative">
                    <div class="w-full h-full rounded-[14px] bg-gradient-to-b from-white/50 to-transparent flex items-center justify-center text-white">
                        <svg class="w-7 h-7 drop-shadow" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18" />
                        </svg>
                    </div>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-display font-black text-2xl tracking-tight bg-gradient-to-r from-emerald-800 via-emerald-600 to-aqua-500 bg-clip-text text-transparent">
                            PEC
                        </span>
                        <span class="px-2.5 py-0.5 text-[11px] font-mono font-bold uppercase bg-gradient-to-b from-white to-emerald-100 text-emerald-800 border border-emerald-300 rounded-full shadow-sm">
                            CBTA 35
                        </span>
                    </div>
                    <p class="font-sans text-xs font-semibold text-emerald-800/75">
                        Aplicacion Web + App • Reforestación
                    </p>
                </div>
            </div>

            <!-- Widget de Puntos Verdes del Usuario -->
            <div class="flex items-center gap-3">
                <div class="bg-gradient-to-b from-white/95 to-pearl-200/90 border border-white rounded-full px-4 py-1.5 shadow-aero flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-gradient-to-tr from-emerald-400 to-emerald-300 shadow-[0_0_8px_#2EB872]"></span>
                    <span class="font-mono text-xs font-bold text-emerald-800">ECO-PUNTOS:</span>
                    <span id="user-green-points" class="font-display text-base font-black text-emerald-600">120 PTS</span>
                </div>
                <a href="#app-showcase" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full aqua-gel-blue text-white font-bold text-xs uppercase tracking-wider">
                    <span>Sincronizar App</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3" /></svg>
                </a>
            </div>
        </div>
    </header>

    <main class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-24">

        <!-- ===================================================================== -->
        <!-- SECCIÓN 1: INICIO (ESTÉTICA FRUTIGER AERO MAXIMALISTA + FIRMAS MX)    -->
        <!-- ===================================================================== -->
        <section id="inicio" class="scroll-mt-28 space-y-12">
            <!-- Hero Principal Cristalino -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Panel Izquierdo (7 cols) -->
                <div class="lg:col-span-7 aero-glass rounded-[2rem] shadow-aero overflow-hidden flex flex-col justify-between relative">
                    <!-- Barra superior estilo ventana Aero -->
                    <div class="aero-titlebar px-6 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-emerald-400 border border-white shadow-sm"></span>
                            <span class="w-3 h-3 rounded-full bg-aqua-400 border border-white shadow-sm"></span>
                            <span class="w-3 h-3 rounded-full bg-pearl-300 border border-white shadow-sm"></span>
                            <span class="ml-2 font-mono text-[11px] font-bold text-emerald-800/80">CBTA35_VERDE.EXE</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-white/80 text-emerald-700 font-mono text-[10px] font-bold border border-emerald-300">
                            ESTUDIANTES POR UN FUTURO LIMPIO 
                        </span>
                    </div>

                    <div class="p-6 sm:p-10 space-y-6 relative">
                        <!-- Destello solar suave Frutiger Aero -->
                        <div class="absolute -right-10 -top-10 w-64 h-64 rounded-full bg-gradient-to-br from-aqua-400/20 via-emerald-300/25 to-transparent blur-2xl pointer-events-none"></div>

                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gradient-to-r from-emerald-100 to-aqua-200/70 border border-white shadow-sm">
                            <span class="text-sm"></span>
                            <span class="font-sans text-xs font-bold text-emerald-800">Reforestación Inteligente en el CBTA 35 & Activismo Escolar</span>
                        </div>

                        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-[52px] text-emerald-800 leading-[1.08] tracking-tight">
                            Quienes so<span class="bg-gradient-to-r from-emerald-600 via-emerald-400 to-aqua-500 bg-clip-text text-transparent">mos nosotros</span> ?
                        </h1>

                        <p class="text-base sm:text-lg text-emerald-800/90 font-medium leading-relaxed">
                            Combinamos la reforestación directa en el <strong>CBTA 35</strong> con nuestra aplicación móvil de recordatorios diarios, campañas ciudadanas para recuperar zonas verdes en México y un detector transparente contra marcas que dañan tu salud o experimentan con animales.
                        </p>
                        </a>
   </style>
</body>
   <nav aria-label="Navegación principal inferior" class="fixed bottom-4 inset-x-0 z-50 px-4 pointer-events-none">
        <div class="max-w-lg mx-auto aero-glass rounded-full p-2 shadow-aero-glow pointer-events-auto flex items-center justify-around gap-2 border-2 border-white">
            
            <!-- 1. Inicio -->
             <a href="{{ route ('inicio') }}" data-nav="inicio"
                class="nav-pill flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-full font-display font-bold text-xs sm:text-sm transition-all aqua-gel-btn text-white">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Inicio</span>
            </a>

            <!-- 3. Contenido -->
            <a href="{{ route ('contenido') }}" data-nav="contenido"
                class="nav-pill flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-full font-display font-bold text-xs sm:text-sm transition-all text-emerald-800 hover:bg-white/70">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                </svg>
                <span>Contenido</span>
            </a>
             

        </div>
    </nav>

</body>
</html>