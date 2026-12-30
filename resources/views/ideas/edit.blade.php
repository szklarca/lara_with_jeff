
<x-layout title="Home">

    <form method="POST" action="/ideas/{{ $idea->id }}">
        @csrf
        @method('PATCH') <!-- method spoofing -->
   

      <div class="col-span-full">
        <label for="description" class="block text-sm/6 font-medium text-white">Edit Your Idea</label>

        <div class="mt-2">

            <textarea id="description" name="description" rows="3"
                class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white 
                        outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2
                        focus:outline-indigo-500 sm:text-sm/6">
                {{ $idea->description }}
            </textarea>

            <x-forms.error name="description" />
        </div>


      <div class="mt-6 flex items-center gap-x-6">

        <button type="submit"
            class="border-2 bg-yellow-200 px-3 py-1.5 text-sm font-semibold text-black shadow-[2px_2px_0_0] shadow-black hover:bg-yellow-400 focus:bg-yellow-200 focus:ring-2 focus:ring-yellow-300 focus:outline-hidden">
            Update
        </button>

        <button type="submit"
            form="delete-idea-form"
            class="border-2 bg-red-200 px-3 py-1.5 text-sm font-semibold text-black shadow-[2px_2px_0_0] shadow-black hover:bg-yellow-400 focus:bg-yellow-200 focus:ring-2 focus:ring-yellow-300 focus:outline-hidden">
            Delete
        </button>
      </div>
    </form>

    <form id="delete-idea-form" method="POST" action="/ideas/{{ $idea->id }}">
        @csrf
        @method('DELETE')
    </form>

</x-layout>
