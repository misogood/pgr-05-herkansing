<x-layout>
    <!-- Loop through each anime movie -->


    @foreach($animeMovies as $index => $animeMovie)
        <div class="flex justify-between content-center max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6 mb-6">
            <!-- Anime Movie Name -->
            <h3 class="text-2xl font-semibold text-gray-800 mb-2">{{ $animeMovie->name }}</h3>


            <!-- Link to Details -->
            <a href="{{ route('anime_movies.show', $animeMovie) }}"
               class="text-blue-500 hover:text-blue-700 transition-colors duration-200">View Details</a>
            <br>

            <!-- Form to toggle active status -->
            <form action="{{ route('anime_movies.toggleActive', $animeMovie) }}" method="POST" class="mt-4">
                @csrf
                <!-- Hidden input to determine the action (toggle active status) -->
                <input type="hidden" name="active" value="{{ $animeMovie->active ? 0 : 1 }}">

                <!-- Active Checkbox -->
                <label for="active" class="flex items-center space-x-2 text-gray-700">
                    <input type="checkbox" id="active" name="active" value="1"
                           class="form-checkbox" {{ $animeMovie->active ? 'checked' : '' }}
                           onchange="this.form.submit()"> <!-- Auto-submit when toggled -->
                    <span class="text-lg">Make this anime movie active</span>
                </label>
            </form>
        </div>
    @endforeach
</x-layout>
