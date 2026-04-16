<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferretería Guisella - Inventario Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-900">

    <nav class="bg-white shadow-sm border-b-2 border-orange-500 p-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-black tracking-tighter uppercase italic text-slate-800">
                🔨 Ferretería <span class="text-orange-600">Guisella</span>
            </h1>
            
            <div class="flex items-center space-x-4">
                @auth
                    <div class="hidden md:block text-right">
                        <p class="text-xs text-slate-400 font-bold uppercase">Operador</p>
                        <p class="text-sm font-black text-slate-700">{{ Auth::user()->name }}</p>
                    </div>
                    <a href="{{ url('/dashboard') }}" class="bg-slate-100 hover:bg-slate-200 p-2 rounded-lg transition text-xs font-bold uppercase">Perfil</a>
                    <a href="{{ url('/bitacora') }}" class="text-indigo-600 hover:text-indigo-800 font-bold text-xs uppercase">Bitácora</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-black transition shadow-md">SALIR</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-blue-600">Entrar</a>
                    <a href="{{ route('register') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg">Registro</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6 lg:p-10">
        
        <div class="mb-10">
            <h2 class="text-4xl font-black text-slate-800 tracking-tight uppercase">
                Gestión de <span class="text-orange-600 underline decoration-slate-300 decoration-4">Inventario</span>
            </h2>
            <p class="text-slate-500 font-medium">Control centralizado de productos y stock disponible.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden sticky top-24">
                    <div class="bg-slate-800 p-5 border-b-4 border-orange-600">
                        <h3 class="text-white text-xs font-black uppercase tracking-widest flex items-center">
                            <span class="w-2 h-2 bg-orange-500 rounded-full mr-3 animate-ping"></span>
                            Nuevo Registro
                        </h3>
                    </div>
                    
                    <form action="{{ route('productos.store') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-1">ID Producto</label>
                            <input type="number" name="idproducto" placeholder="0000" class="w-full border-slate-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 transition shadow-sm" required>
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Nombre del Material</label>
                            <input type="text" name="nombre" placeholder="Ej. Martillo" class="w-full border-slate-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 transition shadow-sm" required>
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Descripción</label>
                            <input type="text" name="descripcion" placeholder="Detalles técnicos" class="w-full border-slate-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 transition shadow-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Precio (Bs)</label>
                                <input type="number" step="0.01" name="precio" placeholder="0.00" class="w-full border-slate-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 transition shadow-sm" required>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Stock Inicial</label>
                                <input type="number" name="cantidad" placeholder="Cant." class="w-full border-slate-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 transition shadow-sm" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">ID Marca</label>
                                <input type="number" name="id_marca" placeholder="Marca ID" class="w-full border-slate-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 transition shadow-sm" required>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-1">Categoría</label>
                                <select name="id_categoria" class="w-full border-slate-200 rounded-xl focus:ring-orange-500 focus:border-orange-500 transition shadow-sm bg-white" required>
                                    <option value="">Seleccionar</option>
                                    @foreach($categorias_formulario as $cat)
                                        <option value="{{ $cat->idcategoria }}">
                                            {{ $cat->id_categoria_padre ? '↳ ' : '' }}{{ $cat->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-orange-600 hover:bg-slate-900 text-white font-black py-4 rounded-2xl uppercase tracking-tighter shadow-lg shadow-orange-200 transition-all duration-300">
                            💾 Guardar Producto
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-black text-slate-800 uppercase italic border-l-8 border-orange-500 pl-4">Catálogo Maestro</h2>
                        <span class="bg-slate-100 text-slate-500 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">En Tiempo Real</span>
                    </div>
                    <p class="text-sm text-slate-400 mb-8 italic">Despliegue las categorías para gestionar el stock detallado.</p>
                    
                    <div class="space-y-4">
                        @foreach($categorias as $categoria)
                            <div class="transition-all hover:translate-x-1 duration-200">
                                @include('productos.nodo', ['categoria' => $categoria])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>