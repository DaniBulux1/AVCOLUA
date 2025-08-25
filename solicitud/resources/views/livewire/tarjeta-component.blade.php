<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Tarjeta</title>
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
                            700: '#226d49',
                            800: '#1f573c',
                            900: '#1a4732'
                        },
                        'coop-blue': {
                            50: '#eff8ff',
                            100: '#d7e2ebff',
                            200: '#bfe2fe',
                            300: '#93d1fd',
                            400: '#60b8fa',
                            500: '#3b9af6',
                            600: '#2579eb',
                            700: '#1d64d8',
                            800: '#0e3475ff',
                            900: '#1e478a'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'pulse-green': 'pulseGreen 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'loading': 'loading 1s linear infinite',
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
                        pulseGreen: {
                            '0%, 100%': { transform: 'scale(1)', opacity: '1' },
                            '50%': { transform: 'scale(1.05)', opacity: '0.8' }
                        },
                        loading: {
                            '0%': { transform: 'rotate(0deg)' },
                            '100%': { transform: 'rotate(360deg)' }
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
            border: 1px solid rgba(145, 145, 145, 0.41);
        }
        
        .coop-gradient {
            background: linear-gradient(135deg, #2579eb 0%, #2061b6ff 50%, #1e478a 100%);
        }
        
        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(37, 121, 235, 0.1), 0 0 20px rgba(55, 165, 111, 0.2);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .section-divider {
            background: linear-gradient(90deg, transparent, #1b7db6ff, #2579eb, transparent);
            height: 2px;
        }
        
        .dpi-loading {
            border: 2px solid #f3f3f3;
            border-top: 2px solid #37a56f;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: loading 1s linear infinite;
        }
        
        .success-message {
            background: linear-gradient(45deg, #dcf4e4, #f0f9f4);
            border-left: 4px solid #37a56f;
        }
        
        .error-message {
            background: linear-gradient(45deg, #fef2f2, #fef7f7);
            border-left: 4px solid #ef4444;
        }
    </style>
</head>
<body class="min-h-screen coop-gradient p-4">
    <div class="w-full max-w-6xl mx-auto">
        <!-- Header Cooperativa con Logo -->
        <div class="relative">
            <!-- Logo en la esquina superior izquierda -->
            <div class="absolute top-4 left-4 z-10">
                <img src="{{ asset('https://www.coluarl.com.gt/templates/yootheme/cache/99/colua-movil-web-99c889f4.png') }}" alt="Logo" 
                     class="w-60 h-24 object-contain drop-shadow-lg">
            </div>
            
            <!-- Contenido central del header -->
            <div class="text-center mb-8 pt-16 animate-fade-in">
                <h1 class="text-5xl font-bold text-black mb-3 drop-shadow-lg">Solicitud de Tarjeta</h1>
                <p class="text-black/90 text-xl font-medium">COLUA.rl Cooperativa de Ahorro </p>
                <div class="mt-6 h-1 w-40 mx-auto bg-gradient-to-r from-coop-blue-400 to-coop-blue-800 rounded-full shadow-lg"></div>
            </div>
        </div>

        <!-- Formulario principal -->
        <div class="glass-effect shadow-2xl rounded-3xl p-8 space-y-12 animate-slide-up card-hover">
            
            <!-- DATOS DEL ASOCIADO -->
            <div class="space-y-6">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                        Datos del Asociado
                    </h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Input de Nombre -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model="nombre_asociado" placeholder="Nombre completo" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>

                    <!-- Input de DPI con funcionalidad de búsqueda -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V4a2 2 0 114 0v2m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                            </svg>
                        </div>
                        <input type="text" 
                               wire:model="dpi_asociado" 
                               wire:keyup.debounce.500ms="buscarPorDPI"
                               placeholder="DPI (Se autocompletará)" 
                               class="w-full pl-12 pr-12 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                        
                        <!-- Loading spinner -->
                        <div wire:loading wire:target="buscarPorDPI" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <div class="dpi-loading"></div>
                        </div>
                        
                        <!-- Success icon -->
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none" style="display: none;" id="dpi-success">
                            <svg class="h-5 w-5 text-coop-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Resto de campos del asociado -->
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model="direccion_asociado" placeholder="Dirección" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model="estado_civil_asociado" placeholder="Estado civil" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model="id_asociado" placeholder="ID Asociado" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model="telefono_asociado" placeholder="Teléfono" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model="celular_asociado" placeholder="Celular" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                        </div>
                        <input type="email" wire:model="email_asociado" placeholder="E-mail" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>
                </div>

                <!-- Mensaje de éxito/error para DPI -->
                <div wire:loading.remove wire:target="buscarPorDPI">
                    <div class="success-message p-4 rounded-xl" style="display: none;" id="dpi-success-msg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-coop-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-coop-green-700 font-medium">Datos encontrados y completados automáticamente</span>
                        </div>
                    </div>
                    
                    <div class="error-message p-4 rounded-xl" style="display: none;" id="dpi-error-msg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-red-700 font-medium">DPI no encontrado en la base de datos</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Separador -->
            <div class="section-divider"></div>

            <!-- DATOS DEL CÓNYUGE -->
            <div class="space-y-6">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20a3 3 0 01-3-3v-2a3 3 0 013-3c1.667 0 2.667.333 3 1h2c.333-.667 1.333-1 3-1a3 3 0 013 3v2a3 3 0 01-3 3z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                        Datos del Cónyuge
                    </h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="text" wire:model="nombre_conyugue" placeholder="Nombre completo" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">

                    <input type="text" wire:model="dpi_conyugue" placeholder="DPI" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">

                    <input type="text" wire:model="direccion_conyugue" placeholder="Dirección" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">

                    <input type="text" wire:model="telefono_conyugue" placeholder="Teléfono" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">

                    <input type="text" wire:model="celular_conyugue" placeholder="Celular" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">

                    <input type="email" wire:model="email_conyugue" placeholder="E-mail" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                </div>
            </div>

            <!-- Separador -->
            <div class="section-divider"></div>

            <!-- DATOS LABORALES -->
            <div class="space-y-6">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                        Datos Laborales
                    </h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative">
                        <select wire:model="ocupacion" 
                                class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 appearance-none cursor-pointer shadow-sm">
                            <option value="">Seleccione Ocupación</option>
                            <option value="Empleado Público">Empleado Público</option>
                            <option value="Empleado Privado">Empleado Privado</option>
                            <option value="Empresario">Empresario</option>
                            <option value="Particular">Particular</option>
                            <option value="Otro">Otro</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>

                    <input type="text" wire:model="ocupacion_otro" placeholder="¿Cuál?" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm"
                           @if($ocupacion !== 'Otro') hidden @endif>

                    <input type="text" wire:model="cargo" placeholder="Cargo" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">

                    <input type="text" wire:model="empresa" placeholder="Empresa" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">

                    <input type="text" wire:model="direccion_empresa" placeholder="Dirección Empresa" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">

                    <input type="text" wire:model="telefono_empresa" placeholder="Teléfono Empresa" 
                           class="w-full px-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-teal-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                </div>
            </div>

            <!-- Separador -->
            <div class="section-divider"></div>

            <!-- ESPECIFICACIONES DE LA TARJETA -->
            <div class="space-y-6">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-coop-blue-800 to-coop-blue-800 bg-clip-text text-transparent">
                        Especificaciones de la Tarjeta
                    </h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <input type="number" wire:model="monto" placeholder="Monto solicitado (Q.)" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-green-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model="nombre_tarjeta" placeholder="Nombre en la tarjeta" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-xl focus:border-coop-blue-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>
                </div>

                <!-- Área de nota -->
                <div class="col-12 field-animation">
                                <div class="alert note-card">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Nota importante:</strong> 
                                    Se recomienda que sea el primer nombre y el primer apellido, no se permiten apodos ni diminutivos.
                                     Coloque una letra en cada espacio, dejando un espacio en blanco entre cada nombre y apellido.
                                </div>
                            </div>

                <!-- Sección de consulta en línea -->
                <div class="bg-gradient-to-r from-coop-green-50 to-coop-blue-50 p-8 rounded-2xl border-2 border-white shadow-inner">
                    <div class="flex items-center mb-6">
                        <svg class="w-6 h-6 text-coop-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-xl font-bold text-gray-700">¿Usuario de consulta en línea?</p>
                    </div>
                    
                    <div class="flex flex-wrap gap-6 mb-6">
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <div class="relative">
                                <input type="radio" wire:model="usuario_consulta" value="SI" class="sr-only peer">
                                <div class="w-6 h-6 border-2 border-coop-green-400 rounded-full peer-checked:bg-coop-green-500 peer-checked:border-coop-green-500 transition-all duration-200 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                                </div>
                            </div>
                            <span class="text-gray-700 font-semibold text-lg group-hover:text-coop-green-600 transition-colors">Sí</span>
                        </label>
                        
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <div class="relative">
                                <input type="radio" wire:model="usuario_consulta" value="NO" class="sr-only peer">
                                <div class="w-6 h-6 border-2 border-coop-blue-400 rounded-full peer-checked:bg-coop-blue-500 peer-checked:border-coop-blue-500 transition-all duration-200 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                                </div>
                            </div>
                            <span class="text-gray-700 font-semibold text-lg group-hover:text-coop-blue-600 transition-colors">No</span>
                        </label>
                    </div>

                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-coop-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                        </div>
                        <input type="email" wire:model="email_consulta" placeholder="E-mail" 
                               class="w-full pl-12 pr-4 py-4 bg-white border-2 border-white rounded-xl focus:border-coop-green-500 focus:bg-white transition-all duration-300 input-glow outline-none text-gray-700 placeholder-gray-400 shadow-sm">
                    </div>
                </div>
            </div>

            <!-- BOTÓN DE ENVÍO -->
            <div class="text-center pt-10">
                <button class="group relative inline-flex items-center px-12 py-5 bg-gradient-to-r from-coop-blue-800 via-coop-blue-800 to-coop-blue-800 hover:from-coop-blue-700 hover:via-coop-blue-700 hover:to-coop-blue-700 text-white font-bold text-lg rounded-2xl shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-coop-green-300 animate-pulse-green">
                    <svg class="w-6 h-6 mr-4 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Guardar Solicitud
                    <svg class="w-6 h-6 ml-4 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                    <div class="absolute inset-0 bg-white/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </button>
            </div>
        </div>

        <!-- Footer Cooperativa -->
        <div class="text-center mt-12">
            <div class="inline-flex items-center space-x-2 text-white/90 bg-white/10 px-6 py-3 rounded-full backdrop-blur-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.25-4.5l-.898-.898a3 3 0 01-4.242 0l-.898.898m4.242 4.242a3 3 0 010 4.242m0-4.242l4.242 4.242M5 7l5 5L5 17"></path>
                </svg>
                <span class="font-medium">© 2025 COLUA.rl</span>
            </div>
            <p class="text-white/70 text-sm mt-3">Comprometidos con tu bienestar financiero</p>
        </div>
    </div>

    <script>
        // Simulación de búsqueda por DPI (acá se debe de implementar la llamada real a la API)
        document.addEventListener('DOMContentLoaded', function() {
            // Función para simular autocompletado por DPI
            function simularBusquedaDPI(dpi) {
                // Simulación de datos (reemplazar con la llamada real a la API)
                const datosSimulados = {
                    '2345678901234': {
                        nombre: 'Juan Carlos Pérez López',
                        direccion: 'Zona 10, Ciudad de Guatemala',
                        estado_civil: 'Casado',
                        telefono: '2234-5678',
                        celular: '5678-9012',
                        email: 'juan.perez@email.com'
                    },
                    '1234567890123': {
                        nombre: 'María Elena García Rodríguez',
                        direccion: 'Zona 1, Guatemala',
                        estado_civil: 'Soltera',
                        telefono: '2345-6789',
                        celular: '4567-8901',
                        email: 'maria.garcia@email.com'
                    }
                };

                return new Promise((resolve) => {
                    setTimeout(() => {
                        if (datosSimulados[dpi]) {
                            resolve({
                                success: true,
                                data: datosSimulados[dpi]
                            });
                        } else {
                            resolve({
                                success: false,
                                message: 'DPI no encontrado'
                            });
                        }
                    }, 1000); // Simular delay de red
                });
            }

            // Efecto de parallax suave
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const parallax = document.querySelector('.coop-gradient');
                const speed = scrolled * 0.3;
                parallax.style.transform = `translateY(${speed}px)`;
            });

            // Animaciones de inputs
            const inputs = document.querySelectorAll('input, textarea, select');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.closest('.group, .relative')?.classList.add('transform', 'scale-[1.02]');
                });
                
                input.addEventListener('blur', function() {
                    this.closest('.group, .relative')?.classList.remove('transform', 'scale-[1.02]');
                });
            });

            // Indicador de progreso del formulario
            function actualizarProgreso() {
                const inputs = document.querySelectorAll('input[required], select[required], textarea[required]');
                const completados = Array.from(inputs).filter(input => input.value.trim() !== '').length;
                const porcentaje = (completados / inputs.length) * 100;
                
                // Actualizar barra de progreso (si se le agrega)
                const progressBar = document.getElementById('progress-bar');
                if (progressBar) {
                    progressBar.style.width = porcentaje + '%';
                }
            }

            // Escuchar cambios en todos los inputs
            inputs.forEach(input => {
                input.addEventListener('input', actualizarProgreso);
            });
        });

        // Función que Livewire puede llamar para mostrar resultados
        function mostrarResultadoDPI(success, data = null) {
            const successMsg = document.getElementById('dpi-success-msg');
            const errorMsg = document.getElementById('dpi-error-msg');
            const successIcon = document.getElementById('dpi-success');
            
            if (success && data) {
                // Ocultar mensaje de error
                errorMsg.style.display = 'none';
                
                // Mostrar mensaje de éxito
                successMsg.style.display = 'block';
                successIcon.style.display = 'flex';
                
                // Auto-llenar campos (Livewire manejará esto)
                setTimeout(() => {
                    successMsg.style.display = 'none';
                }, 5000);
            } else {
                // Ocultar mensaje de éxito
                successMsg.style.display = 'none';
                successIcon.style.display = 'none';
                
                // Mostrar mensaje de error
                errorMsg.style.display = 'block';
                
                setTimeout(() => {
                    errorMsg.style.display = 'none';
                }, 5000);
            }
        }
    </script>
</body>
</html> 