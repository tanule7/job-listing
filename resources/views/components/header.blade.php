{{-- @php 
 $isActive = request() -> is('jobs');
 echo $isActive ? 'active' : '';

     
 ovo je component atrribute  koji se spaja sa nav link.blade
 <x-nav-link url ="/" :active="request()->is('/')"> Home</x-nav-link>

    <a
                href="{{url('/jobs/create')}}"
                class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded hover:shadow-md transition duration-300"
            >
                <i class="fa fa-edit"></i> Create Job
            </a>
@endphp --}}

<header class="bg-blue-900 text-white p-4">
    <div class="container mx-auto flex justify-between items-center ">
        <h1 class="text-3xl font-semibold">
            <a href="{{url('/')}}">Workopia</a>
        </h1>
        <nav class="hidden md:flex items-center space-x-4">

  

            <a href="{{url('/')}}" class="text-white hover:underline py-2 {{request()->is('/') ? 'text-yellow-500 font-bold' : ''}}"
                >Home</a
            >
            
            <a href="{{url('/jobs')}}" class="text-white hover:underline py-2 {{request()->is('jobs') ? 'text-yellow-500 font-bold' : ''}}"
                >All Jobs</a
            >
            @auth
            <a
                href="{{url('/bookmarks')}}"
                class="text-white hover:underline py-2 {{request() -> is('bookmarks') ? 'text-yellow-500 font-bold' : ''}}"
                >Saved Jobs</a
            >
           
            <x-logout-button />
          
            <x-button-link url="/jobs/create" icon='edit' bgClass="bg-red-500" textClass="text-white">Create Job</x-button-link>

            <div class="flex items-center space-x-3">
                <a href="{{route('dashboard')}}">
                    @if(Auth::user()->avatar)
                        <img src="{{asset('storage/' . Auth::user()->avatar)}}" alt="{{Auth::user()->name}}" class="w-10 h-10 rounded-full">
                    @else

                        <img src="{{asset('storage/avatars/guest.jpg' )}}" alt="{{Auth::user()->name}}" class="w-10 h-10 rounded-full">
                    @endif
                </a>
            </div>

            @else
            <a href="{{url('/login')}}" class="text-white hover:underline py-2 {{request() -> is('login') ? 'text-yellow-500 font-bold' : ''}}"
                >Login</a
            >
            <a
                href="{{url('register')}}"
                class="text-white hover:underline py-2 {{request() -> is('register') ? 'text-yellow-500 font-bold' : ''}}"
                >Register</a
            >
            @endauth
        </nav>
        <button
            id="hamburger"
            class="text-white md:hidden flex items-center"
        >
            <i class="fa fa-bars text-2xl"></i>
        </button>
    </div>
    <!-- Mobile Menu -->
    <nav
        id="mobile-menu"
        class="hidden md:hidden bg-blue-900 text-white mt-5 pb-4 space-y-2"
    >
        <a href="{{url('/jobs')}}" class="block px-4 py-2 hover:bg-blue-700"
            >All Jobs</a
        >
        @auth
        <a
            href="{{url('/bookmarks')}}"
            class="block px-4 py-2 hover:bg-blue-700"
            >Saved Jobs</a
        >
       
        <a
            href="{{url('/jobs/dashboard')}}"
            class="block text-white hover:underline py-2"
        >
            <i class="fa fa-gauge mr-1"></i> Dashboard
        </a>
        <a
            href="{{url('/jobs/create')}}"
            class="block px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-black"
        >
            <i class="fa fa-edit"></i> Create Job
        </a>
        <x-logout-button />
        <div class="pt-2"></div>
        @else
        <a href="{{url('/jobs/login')}}" class="block px-4 py-2 hover:bg-blue-700"
        >Login</a
        >
        <a
            href="{{url('/jobs/register')}}"
            class="block px-4 py-2 hover:bg-blue-700"
            >Register</a
        >
        @endauth
    </nav>
</header>