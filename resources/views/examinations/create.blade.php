<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Add Forensic Examination
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Evidence:
                {{ $evidence->evidence_number ?? 'Evidence #' . $evidence->id }}
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-md bg-red-100 border border-red-300 p-4 text-red-800">
                    <strong>Please correct the following errors:</strong>

                    <ul class="list-disc pl-5 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Examination Form --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Examination Information
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Enter the forensic examination details and findings below.
                    </p>
                </div>

                <form action="{{ route('evidence.examinations.store', $evidence) }}"
                      method="POST">

                    @csrf

                    {{-- Examination Type --}}
                    <div class="mb-6">
                        <label for="examination_type"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Examination Type
                        </label>

                        <input type="text"
                               id="examination_type"
                               name="examination_type"
                               value="{{ old('examination_type') }}"
                               placeholder="e.g. Disk Analysis"
                               maxlength="150"
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">

                        @error('examination_type')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Examination Date --}}
                    <div class="mb-6">
                        <label for="examined_at"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Examination Date and Time
                        </label>

                        <input type="datetime-local"
                               id="examined_at"
                               name="examined_at"
                               value="{{ old('examined_at') }}"
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">

                        @error('examined_at')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Examination Notes --}}
                    <div class="mb-6">
                        <label for="examination_notes"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Examination Notes
                        </label>

                        <textarea id="examination_notes"
                                  name="examination_notes"
                                  rows="5"
                                  required
                                  placeholder="Describe the examination procedure..."
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">{{ old('examination_notes') }}</textarea>

                        @error('examination_notes')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Findings --}}
                    <div class="mb-6">
                        <label for="findings"
                               class="block text-sm font-semibold text-gray-700 mb-2">
                            Forensic Findings
                        </label>

                        <textarea id="findings"
                                  name="findings"
                                  rows="5"
                                  required
                                  placeholder="Describe the forensic findings..."
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">{{ old('findings') }}</textarea>

                        @error('findings')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-gray-200">

                        <button type="submit"
                                style="background-color: #6b21a8 !important; color: #ffffff !important; border: 1px solid #581c87; padding: 12px 22px; border-radius: 6px; font-weight: bold; cursor: pointer; display: inline-block; min-width: 170px;">
                            Save Examination
                        </button>

                        <a href="{{ route('evidence.examinations.index', $evidence) }}"
                           style="background-color: #6b21a8; color: #ffffff; border: 1px solid #581c87; padding: 10px 18px; border-radius: 6px; display: inline-block; font-weight: bold; text-decoration: none;">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
