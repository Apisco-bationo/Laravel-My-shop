<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-6">My Ads</h3>

                    <div class="mb-6">
                        <a href="{{ route('ads.create') }}" class="inline-block font-bold text-2xl text-black px-4 py-2 rounded ">
                            + Create an Ad
                        </a>
                    </div>

                    <div class="mb-6">
    <a href="{{ url('/') }}" class="font-bold text-2xl text-black  px-4 py-2 ">
        See All Ads
    </a>
</div>

                    @if($ads->isEmpty())
                        <p class="text-gray-600">You have not posted any ads yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto border border-gray-300 rounded">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="border px-4 py-2">Photo</th>
                                        <th class="border px-4 py-2">Title</th>
                                        <th class="border px-4 py-2">Category</th>
                                        <th class="border px-4 py-2">Description</th>
                                        <th class="border px-4 py-2">Price</th>
                                        <th class="border px-4 py-2">Location</th>
                                        <th class="border px-4 py-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ads as $ad)
                                        <tr class="hover:bg-gray-50">
                                            <td class="border px-6 py-2">
                                                @if($ad->photos->first())
                                                    <img src="{{ asset('storage/' . $ad->photos->first()->path) }}" alt="Ad photo" class="w-16 h-16 object-cover rounded">
                                                @else
                                                    <span class="text-gray-400">No photo</span>
                                                @endif

                                            </td>
                                            <td class="border px-4 py-2 font-semibold">{{ $ad->title }}</td>
                                            <td class="border px-4 py-2">{{ $ad->category }}</td>
                                            <td class="border px-4 py-2 text-sm text-gray-700">{{ Str::limit($ad->description, 60) }}</td>
                                            <td class="border px-4 py-2">{{ $ad->price }}</td>
                                            <td class="border px-4 py-2">{{ $ad->location }}</td>
                                            <td class="border px-4 py-2">
                                                 <div class="flex flex-wrap gap-2">
                                                    <a href="{{ route('ads.show', $ad) }}" class="inline-flex items-center px-3 py-1  text-black font-bold rounded text-2xl">
                                                        Read
                                                    </a>
                                                    <a href="{{ route('ads.edit', $ad) }}" class="inline-flex items-center px-3 py-1  text-black font-bold  rounded text-2xl">
                                                        Update
                                                    </a>
                                                    <form action="{{ route('ads.destroy', $ad) }}" method="POST" onsubmit="return confirm('Delete this ad?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

<footer class="bg-white border-t border-gray-200 py-4 mt-auto">
    <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
        <div>
            &copy; {{ date('Y') }} Freeads. Tous droits réservés.
        </div>
        <div class="flex space-x-4 mt-2 md:mt-0">
            <a href="#" class="hover:text-gray-900">Documentation</a>
            <a href="#" class="hover:text-gray-900">Support</a>
            <a href="#" class="hover:text-gray-900">GitHub</a>
        </div>
    </div>
</footer>

    
</x-app-layout>
