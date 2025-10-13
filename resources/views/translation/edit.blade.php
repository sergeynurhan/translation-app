<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Translation</h1>
            <p class="text-gray-600">Make changes to your translation</p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Edit Form -->
        <form action="{{ route('translations.update', $translation) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6">
                    <!-- Language Display -->
                    <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-200">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            {{ strtoupper($translation->source_language) }}
                        </span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            {{ strtoupper($translation->target_language) }}
                        </span>
                        <span class="text-sm text-gray-500 ml-auto">
                            Created {{ $translation->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <!-- Translation Content -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Source Text (Read-only) -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Original Text (Read-only)
                            </label>
                            <div class="text-gray-900 bg-gray-50 rounded-lg p-4 border border-gray-200 mt-2 min-h-[150px]">
                                {{ $translation->source_text }}
                            </div>
                        </div>

                        <!-- Translated Text (Editable) -->
                        <div>
                            <label for="translated_text" class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                                </svg>
                                Translation
                                <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="translated_text"
                                name="translated_text"
                                rows="6"
                                class="w-full text-gray-900 bg-white rounded-lg p-4 border-2 border-blue-500 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none mt-2 transition"
                                placeholder="Enter translation..."
                                required
                            >{{ old('translated_text', $translation->translated_text) }}</textarea>

                            <!-- Character counter -->
                            <div class="text-sm text-gray-500 mt-1 flex justify-between items-center">
                                <span>You can edit the translation above</span>
                                <span id="char-count" class="font-medium">{{ strlen($translation->translated_text) }} characters</span>
                            </div>

                            @error('translated_text')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between mt-6 pt-6 border-t border-gray-200">
                        <a
                            href="{{ route('translation.history') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to List
                        </a>

                        <div class="flex gap-3">
                            <button
                                type="button"
                                onclick="if(confirm('Are you sure? Any unsaved changes will be lost.')) { window.location.href = '{{ route('translation.history') }}' }"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
