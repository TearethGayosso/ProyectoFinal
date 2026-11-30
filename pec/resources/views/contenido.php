<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenido</title>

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
                radial-gradient(circle at 88% 14%, rgba(46, 184, 114, 0.22) 0%, transparent 45%),
                radial-gradient(circle at 50% 55%, rgba(163, 228, 215, 0.18) 0%, transparent 55%),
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
</head>
<body>
   <h1>Contenido</h1>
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
            <a href="{{ route ('acercade') }}" data-nav="Acerca De"
                class="nav-pill flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-full font-display font-bold text-xs sm:text-sm transition-all text-emerald-800 hover:bg-white/70">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                </svg>
                <span>Acerca de</span>
            </a>

        </div>
    </nav>
</body>
</html>

</body>
</html>