<x-app-layout>
    <div class="max-w-4xl mx-auto p-4">

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="flex flex-col gap-4" action="{{ route('translate') }}" method="POST">
            @csrf

            <div class="flex gap-4">
                <div class="flex-1">
                    <label for="source_language" class="block text-sm font-medium text-gray-700 mb-1">
                        Source Language
                    </label>
                    <select
                        id="source_language"
                        name="source_language"
                        class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required
                    >
                        <option value="">Select source language</option>
                        <option value="en" {{ old('source_language') == 'en' ? 'selected' : '' }}>English</option>
                    </select>
                    @error('source_language')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex-1">
                    <label for="target_language" class="block text-sm font-medium text-gray-700 mb-1">
                        Target Language
                    </label>
                    <select
                        id="target_language"
                        name="target_language"
                        class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        required
                    >
                        <option value="">Select target language</option>
                        <option value="hy" {{ old('target_language') == 'hy' ? 'selected' : '' }}>Armenian</option>
                    </select>
                    @error('target_language')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Source Text --}}
            <div class="flex-1">
                <label for="source_text" class="block text-sm font-medium text-gray-700 mb-1">
                    Source Text
                </label>
                <textarea
                    id="source_text"
                    name="source_text"
                    rows="6"
                    class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
                    placeholder="Enter text to translate..."
                    aria-label="Source text for translation"
                    required
                >{{ old('source_text', $translation->source_text ?? '') }}</textarea>
                @error('source_text')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex-1">
                <label for="translated_text" class="block text-sm font-medium text-gray-700 mb-1">
                    Translated Text
                </label>
                <textarea
                    id="translated_text"
                    name="translated_text"
                    rows="6"
                    class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"
                    placeholder="Translation will appear here..."
                    aria-label="{{ isset($translated_text) ? $translated_text : '' }}"
                >{{ $translation->translated_text ?? '' }}</textarea>
            </div>

            <button
                type="submit"
                class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-150 ease-in-out"
            >
                Translate
            </button>
        </form>
    </div>
</x-app-layout>
