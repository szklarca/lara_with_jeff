
<x-layout title="Home">

    <div class="mt-6 text-white">
           
        @if ($ideas->count())

            <h2 class="font-bold">Your ideas:</h2>
            
            <ul class="mt-6">
                @foreach($ideas as $i)
                    <li><a href="/ideas/{{ $i->id }}" class="text-sm">{{ $i->description }}</a></li>
                @endforeach
            </ul>
        @else
            <p>No ideas yet. 
                <a href="/ideas/create">Secure Idea</a>
            </p>
        @endif

    </div>
</x-layout>
