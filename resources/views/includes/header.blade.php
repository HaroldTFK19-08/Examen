<header class="flex justify-between items-center bg-blue-950 px-5 py-4">
    <div>
        <h1 class="font-bold"><a href="{{route('welcome')}}" class="text-white no-underline text-4xl">ServiEntrega</a></h1>
    </div>
    <div>
        <nav>
            <ul class="flex items-center gap-6 list-none">
                <li class="text-white font-bold"><a href="{{route('users.index')}}">Usuarios</a></li>
                <li class="text-white font-bold"><a href="{{route('provinces.index')}}">Provincias</a></li>
                <li class="text-white font-bold"><a href="{{route('trucks.index')}}">Camiones</a></li>
                <li class="text-white font-bold"><a href="{{route('truckers.index')}}">Camioneros</a></li>
                <li class="text-white font-bold"><a href="{{route('paquetes.index')}}">Paquetes</a></li>
            </ul>
        </nav>
    </div>
</header>