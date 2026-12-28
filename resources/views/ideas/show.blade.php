
<x-layout>

    <div class="mt-6 text-white">

            <h2 class="font-bold">Your idea:</h2>

            <div>
                {{ $idea->description }}
            </div>

            <div class="mt-6 flex items-center gap-x-6">

                <a href="/ideas/{{ $idea->id }}/edit"
                    class="border-2 bg-yellow-200 px-3 py-1.5 text-sm font-semibold text-black shadow-[2px_2px_0_0] shadow-black hover:bg-yellow-400 focus:bg-yellow-200 focus:ring-2 focus:ring-yellow-300 focus:outline-hidden">
                Edit  
                </a>
      </div>
    </div>
</x-layout>
