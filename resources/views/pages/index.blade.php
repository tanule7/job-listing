<x-layout>
    <h2 class="text-center text-3xl mb4 font-bold border-gray-300 p-3">welcome to workopia index</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            @forelse($jobs as $job)  
                {{-- <li>
                <a href="{{route('jobs.show', $job->id)}}">   {{$job->title}};</a>
                </li> --}}
                <x-job-card :job="$job"/>
            @empty
                <li>no jobs available</li>
            @endforelse
            {{-- </ul> --}}
            <a href="{{route('jobs.index')}}" class="block text-xl text-center"><i class="fa fa-arrow-alt-circle-right"></i>Show all Jobs</a>
        </div>
    <x-bottom-banner/>
</x-layout>

