<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Referencias del Asociado</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'coop-green': {
                            50: '#f0f9f4',
                            100: '#dcf4e4',
                            200: '#bce9ce',
                            300: '#8dd8af',
                            400: '#5bbf8b',
                            500: '#37a56f',
                            600: '#2a8759',
                            700: '#03d46fff',
                            800: '#1f573c',
                            900: '#1a4732'
                        },
                        'coop-blue': {
                            50: '#eff8ff',
                            100: '#dbeefe',
                            200: '#bfe2fe',
                            300: '#93d1fd',
                            400: '#60b8fa',
                            500: '#3b9af6',
                            600: '#2579eb',
                            700: '#1d64d8',
                            800: '#082a64ff',
                            900: '#1e478a'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'scale-in': 'scaleIn 0.4s ease-out',
                        'pulse-green': 'pulseGreen 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        scaleIn: {
                            '0%': { opacity: '0', transform: 'scale(0.95)' },
                            '100%': { opacity: '1', transform: 'scale(1)' }
                        },
                        pulseGreen: {
                            '0%, 100%': { transform: 'scale(1)', opacity: '1' },
                            '50%': { transform: 'scale(1.05)', opacity: '0.8' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .coop-gradient {
            background: linear-gradient(135deg, #2070e0ff 0%, #1c71d3ff 50%, #3d7adbff 100%);
        }
        
        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(37, 121, 235, 0.1), 0 0 20px rgba(55, 165, 111, 0.2);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .reference-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid transparent;
            background-clip: padding-box;
        }
        
        .reference-card::before {
            content: '';
            position: absolute;
            inset: 0;
            padding: 2px;
            background: linear-gradient(145deg, #3779a5ff, #222fe0ff);
            border-radius: inherit;
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: xor;
            -webkit-mask-composite: xor;
            z-index: -1;
        }
        
        .signature-area {
            background: 
                repeating-linear-gradient(
                    transparent,
                    transparent 24px,
                    #e5e7eb 24px,
                    #e5e7eb 26px
                );
            min-height: 80px;
        }
    </style>
</head>
<body class="min-h-screen coop-gradient p-4">
    <div class="w-full max-w-7xl mx-auto">      
        <!-- Header con Logo -->
        <div class="flex items-center mt-6 px-6">
        <!-- Logo a la izquierda -->
        <div class="flex-shrink-0">
        <img src="https://www.coluarl.com.gt/templates/yootheme/cache/99/colua-movil-web-99c889f4.png" 
             alt="Logo" 
             class="w-60 h-20 object-contain drop-shadow-lg">
            </div>
         <!-- Título centrado -->
         <div class="flex-grow text-center animate-fade-in">
         <h1 class="text-5xl font-bold text-black mb-3 drop-shadow-lg">Referencias del Asociado</h1>
         <p class="text-black/90 text-xl font-medium">COLUA.rl Cooperativa de ahorro</p>
         <div class="mt-4 h-1 w-40 mx-auto bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full shadow-lg"></div>
        </div>
    </div>

        <!-- Formulario Principal -->
        <form wire:submit.prevent="guardar" class="glass-effect shadow-2xl rounded-3xl p-10 space-y-10 animate-slide-up">

            <!-- Barra de Progreso -->
            <div class="mb-8">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-600">Progreso del formulario</span>
                    <span class="text-sm font-medium text-coop-green-700" id="progress-text">0% completado</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-coop-green-700 to-coop-gren-700 rounded-full transition-all duration-500 ease-out" 
                         style="width: 0%" id="progress-bar"></div>
                </div>
            </div>

            <!-- Grid de Referencias -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8"> 
                
                <!-- Referencia 1 Familiar -->
                <div class="reference-card relative rounded-2xl p-8 card-hover animate-scale-in" style="animation-delay: 0.1s">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                            Referencia 1 Familiar
                        </h3>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Nombre Completo</label>
                                <div class="relative group">
                                    <input type="text" 
                                           wire:model="referencias.familiar1.nombre" 
                                           placeholder="Nombre completo" 
                                           class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-red-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">                               
                                        </div>                           
                                    </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Teléfono</label>
                                <div class="relative group">
                                    <input type="text" 
                                           wire:model="referencias.familiar1.telefono" 
                                           placeholder="Número de teléfono" 
                                           class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-red-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">                           
                                        </div>
                                    </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Fue localizado?</label>
                                <select wire:model="referencias.familiar1.fue_localizado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-red-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Conoce al Asociado?</label>
                                <select wire:model="referencias.familiar1.conoce_asociado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-red-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Lo Recomienda?</label>
                                <select wire:model="referencias.familiar1.lo_recomienda" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-red-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Parentesco</label>
                                <input type="text" 
                                       wire:model="referencias.familiar1.parentesco" 
                                       placeholder="Parentesco con el asociado" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-red-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Observaciones</label>
                            <textarea wire:model="referencias.familiar1.observaciones" 
                                      placeholder="Observaciones adicionales..." 
                                      class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-red-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 h-24 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Referencia 2 Familiar -->
                <div class="reference-card relative rounded-2xl p-8 card-hover animate-scale-in" style="animation-delay: 0.2s">
                      <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                            Referencia 2 Familiar
                        </h3>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Nombre Completo</label>
                                <input type="text" 
                                       wire:model="referencias.familiar2.nombre" 
                                       placeholder="Nombre completo" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-rose-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Teléfono</label>
                                <input type="text" 
                                       wire:model="referencias.familiar2.telefono" 
                                       placeholder="Número de teléfono" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-rose-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Fue localizado?</label>
                                <select wire:model="referencias.familiar2.fue_localizado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-rose-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Conoce al Asociado?</label>
                                <select wire:model="referencias.familiar2.conoce_asociado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-rose-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Lo Recomienda?</label>
                                <select wire:model="referencias.familiar2.lo_recomienda" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-rose-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Parentesco</label>
                                <input type="text" 
                                       wire:model="referencias.familiar2.parentesco" 
                                       placeholder="Parentesco con el asociado" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-rose-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Observaciones</label>
                            <textarea wire:model="referencias.familiar2.observaciones" 
                                      placeholder="Observaciones adicionales..." 
                                      class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-rose-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 h-24 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Referencia 1 Personal -->
                <div class="reference-card relative rounded-2xl p-8 card-hover animate-scale-in" style="animation-delay: 0.3s"> 
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                            Referencia 1 Personal
                        </h3>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Nombre Completo</label>
                                <input type="text" 
                                       wire:model="referencias.personal1.nombre" 
                                       placeholder="Nombre completo" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Teléfono</label>
                                <input type="text" 
                                       wire:model="referencias.personal1.telefono" 
                                       placeholder="Número de teléfono" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Fue localizado?</label>
                                <select wire:model="referencias.personal1.fue_localizado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Conoce al Asociado?</label>
                                <select wire:model="referencias.personal1.conoce_asociado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Lo Recomienda?</label>
                                <select wire:model="referencias.personal1.lo_recomienda" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Parentesco</label>
                                <input type="text" 
                                       wire:model="referencias.personal1.parentesco" 
                                       placeholder="Relación con el asociado" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Observaciones</label>
                            <textarea wire:model="referencias.personal1.observaciones" 
                                      placeholder="Observaciones adicionales..." 
                                      class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 h-24 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Referencia 2 Personal -->
                <div class="reference-card relative rounded-2xl p-8 card-hover animate-scale-in" style="animation-delay: 0.4s">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                            Referencia 2 Personal
                        </h3>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Nombre Completo</label>
                                <input type="text" 
                                       wire:model="referencias.personal2.nombre" 
                                       placeholder="Nombre completo" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Teléfono</label>
                                <input type="text" 
                                       wire:model="referencias.personal2.telefono" 
                                       placeholder="Número de teléfono" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Fue localizado?</label>
                                <select wire:model="referencias.personal2.fue_localizado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Conoce al Asociado?</label>
                                <select wire:model="referencias.personal2.conoce_asociado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Lo Recomienda?</label>
                                <select wire:model="referencias.personal2.lo_recomienda" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Parentesco</label>
                                <input type="text" 
                                       wire:model="referencias.personal2.parentesco" 
                                       placeholder="Relación con el asociado" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Observaciones</label>
                            <textarea wire:model="referencias.personal2.observaciones" 
                                      placeholder="Observaciones adicionales..." 
                                      class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 h-24 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Referencia 1 Laboral -->
                <div class="reference-card relative rounded-2xl p-8 card-hover animate-scale-in" style="animation-delay: 0.5s">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                            Referencia 1 Laboral
                        </h3>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Nombre Completo</label>
                                <input type="text" 
                                       wire:model="referencias.laboral1.nombre" 
                                       placeholder="Nombre completo" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Teléfono</label>
                                <input type="text" 
                                       wire:model="referencias.laboral1.telefono" 
                                       placeholder="Número de teléfono" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Fue localizado?</label>
                                <select wire:model="referencias.laboral1.fue_localizado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Conoce al Asociado?</label>
                                <select wire:model="referencias.laboral1.conoce_asociado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Lo Recomienda?</label>
                                <select wire:model="referencias.laboral1.lo_recomienda" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Parentesco</label>
                                <input type="text" 
                                       wire:model="referencias.laboral1.parentesco" 
                                       placeholder="Relación laboral" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Observaciones</label>
                            <textarea wire:model="referencias.laboral1.observaciones" 
                                      placeholder="Observaciones adicionales..." 
                                      class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 h-24 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Referencia 2 Laboral -->
                <div class="reference-card relative rounded-2xl p-8 card-hover animate-scale-in" style="animation-delay: 0.6s">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                            Referencia 2 Laboral
                        </h3>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Nombre Completo</label>
                                <input type="text" 
                                       wire:model="referencias.laboral2.nombre" 
                                       placeholder="Nombre completo" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Teléfono</label>
                                <input type="text" 
                                       wire:model="referencias.laboral2.telefono" 
                                       placeholder="Número de teléfono" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Fue localizado?</label>
                                <select wire:model="referencias.laboral2.fue_localizado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Conoce al Asociado?</label>
                                <select wire:model="referencias.laboral2.conoce_asociado" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">¿Lo Recomienda?</label>
                                <select wire:model="referencias.laboral2.lo_recomienda" 
                                        class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer">
                                    <option value="">Seleccione</option>
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Parentesco</label>
                                <input type="text" 
                                       wire:model="referencias.laboral2.parentesco" 
                                       placeholder="Relación laboral" 
                                       class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Observaciones</label>
                            <textarea wire:model="referencias.laboral2.observaciones" 
                                      placeholder="Observaciones adicionales..." 
                                      class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 h-24 resize-none"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección de Firma Digital -->
            <div class="mt-12 bg-gradient-to-r from-coop-green-50 to-coop-blue-50 p-8 rounded-2xl border-2 border-white shadow-inner animate-fade-in">
                <div class="flex items-center mb-6">
                    <svg class="w-8 h-8 text-coop-green-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-700">Área de Firma</h3>
                </div>
                
                <div class="bg-white rounded-xl p-6 signature-area border-2 border-dashed border-gray-300 relative">
                    <div class="text-center">
                        <div class="h-20 flex items-end justify-center">
                            <div class="w-64 border-b-2 border-gray-400"></div>
                        </div>
                        <p class="text-sm text-gray-400 mt-2">Firma del Responsable de Referencias</p>
                    </div>
                </div>
            

            <!-- Botones de Acción -->
            <div class="flex flex-col sm:flex-row justify-center gap-4 pt-8">
                <button type="button" 
                        onclick="window.print()" 
                        class="group relative inline-flex items-center px-8 py-4 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-bold text-lg rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-gray-300">
                    <svg class="w-5 h-5 mr-3 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Imprimir
                </button>

                <button type="submit" 
                        wire:loading.attr="disabled"
                        class="group relative inline-flex items-center px-12 py-4 bg-gradient-to-r from-coop-blue-800 via-coop-blue-800 to-coop-blue-800 hover:from-coop-blue-800 hover:via-coop-blue-800 hover:to-coop-blue-800 text-white font-bold text-lg rounded-2xl shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-coop-blue-00 disabled:opacity-50 disabled:cursor-not-allowed">
                    
                    <!-- Loading spinner -->
                    <div wire:loading class="absolute inset-0 flex items-center justify-center">
                        <div class="w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    </div>
                    
                    <!-- Contenido normal -->
                    <div wire:loading.remove class="flex items-center">
                        <svg class="w-6 h-6 mr-4 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Guardar Referencias
                        <svg class="w-5 h-5 ml-4 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </div>
                    
                    <div class="absolute inset-0 bg-white/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </button>
            </div>
        </form>

        <!-- Footer -->
        <div class="text-center mt-12">
            <div class="inline-flex items-center space-x-2 text-white/90 bg-white/10 px-6 py-3 rounded-full backdrop-blur-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.25-4.5l-.898-.898a3 3 0 01-4.242 0l-.898.898m4.242 4.242a3 3 0 010 4.242m0-4.242l4.242 4.242M5 7l5 5L5 17"></path>
                </svg>
                <span class="font-medium">© 2025 COLUA.rl</span>
            </div>
            <p class="text-white/70 text-sm mt-3">Sistema de Gestión de Referencias</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Función para calcular el progreso del formulario
            function actualizarProgreso() {
                const inputs = document.querySelectorAll('input[required], select[required], textarea[required]');
                const allInputs = document.querySelectorAll('input, select, textarea');
                const completados = Array.from(allInputs).filter(input => {
                    if (input.type === 'date') {
                        return input.value !== '';
                    }
                    return input.value && input.value.trim() !== '';
                }).length;
                
                const total = allInputs.length;
                const porcentaje = Math.round((completados / total) * 100);
                
                const progressBar = document.getElementById('progress-bar');
                const progressText = document.getElementById('progress-text');
                
                if (progressBar && progressText) {
                    progressBar.style.width = porcentaje + '%';
                    progressText.textContent = porcentaje + '% completado';
                    
                    // Cambiar color según progreso
                    if (porcentaje >= 100) {
                        progressBar.className = 'h-full bg-gradient-to-r from-green-500 to-emerald-500 rounded-full transition-all duration-500 ease-out';
                    } else if (porcentaje >= 75) {
                        progressBar.className = 'h-full bg-gradient-to-r from-coop-blue-500 to-coop-green-500 rounded-full transition-all duration-500 ease-out';
                    } else {
                        progressBar.className = 'h-full bg-gradient-to-r from-coop-green-500 to-coop-blue-500 rounded-full transition-all duration-500 ease-out';
                    }
                }
            }

            // Escuchar cambios en todos los inputs
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('input', actualizarProgreso);
                input.addEventListener('change', actualizarProgreso);
            });

            // Actualizar progreso inicial
            actualizarProgreso();

            // Efectos hover para las tarjetas
            const cards = document.querySelectorAll('.reference-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(-4px) scale(1)';
                });
            });

            // Validación en tiempo real
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '' && this.hasAttribute('required')) {
                        this.classList.add('border-red-500');
                        this.classList.remove('border-gray-200');
                    } else {
                        this.classList.remove('border-red-500');
                        this.classList.add('border-gray-200');
                    }
                });
            });

            // Efecto de parallax suave
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const parallax = document.querySelector('.coop-gradient');
                const speed = scrolled * 0.2;
                parallax.style.transform = `translateY(${speed}px)`;
            });
        });

        // Función para mostrar confirmación de guardado
        window.addEventListener('referencias-guardadas', () => {
            // Crear notificación de éxito
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-4 rounded-xl shadow-xl z-50 transform translate-x-full transition-transform duration-300';
            notification.innerHTML = `
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">Referencias guardadas exitosamente</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Mostrar notificación
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Ocultar después de 3 segundos
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        });
    </script>
</body>
</html>