<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-lg font-medium mb-4">Загрузка файла для обработки</h2>

                    <form id="upload-form" action="{{ route('file.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label for="file" class="block text-sm font-medium text-gray-700">Файл (XLSX, CSV или ZIP)</label>
                            <input type="file" name="file" id="file" accept=".xlsx,.csv,.zip" class="mt-1 block w-full" required>
                            @error('file')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="coefficient" class="block text-sm font-medium text-gray-700">Коэффициент</label>
                            <input type="number" name="coefficient" id="coefficient" step="0.1" min="0.1" max="10" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            @error('coefficient')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="target_email" class="block text-sm font-medium text-gray-700">Email получателя</label>
                            <input type="email" name="target_email" id="target_email" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            @error('target_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="upload-progress" class="hidden">
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-600 h-2.5 rounded-full w-0 transition-all duration-300"></div>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent 
                                shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                Обработать файл
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @vite(['resources/js/file-upload.js'])
    @endpush
</x-app-layout> 