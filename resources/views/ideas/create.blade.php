
<x-layout title="Home">
    <form method="POST" action="/ideas">
        @csrf
   

      <div class="col-span-full">
        <label for="description" class="block text-sm/6 font-medium text-white">Create New Idea</label>

        <div class="mt-2">
            <textarea id="description" name="description" rows="3"
                        class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white 
                        outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2
                        focus:outline-indigo-500 sm:text-sm/6">
            </textarea>

            @error('description')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea you want to save for later?</p>
        </div>

      <div class="mt-6 flex items-center gap-x-6">
        <button
            type="submit"
            class="border-2 bg-yellow-200 px-3 py-1.5 text-sm font-semibold text-black shadow-[2px_2px_0_0] shadow-black hover:bg-yellow-400 focus:bg-yellow-200 focus:ring-2 focus:ring-yellow-300 focus:outline-hidden"
            >
            Save
            </button>
      </div>
    </form>

</x-layout>

            