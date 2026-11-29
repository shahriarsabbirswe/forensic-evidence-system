<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Forensic Examination
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Evidence: {{ $evidence->evidence_number ?? 'Evidence #' . $evidence->id }}
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="rounded-md bg-red-100 border border-red-300 p-4 text-red-800 mb-5">
                    <strong>Please correct the following errors:</strong>
                    <ul class="list-disc pl-5 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('evidence.examinations.update', [$evidence, $examination]) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Examination Type
                        </label>
                        <input type="text"
                               name="examination_type"
                               value="{{ old('examination_type', $examination->examination_type) }}"
                               maxlength="150"
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Examination Date and Time
                        </label>
                        <input type="datetime-local"
                               name="examined_at"
                               value="{{ old('examined_at', $examination->examined_at?->format('Y-m-d\TH:i')) }}"
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Examination Notes
                        </label>
                        <textarea name="examination_notes"
                                  rows="5"
                                  required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">{{ old('examination_notes', $examination->examination_notes) }}</textarea>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Findings
                        </label>
                        <textarea name="findings"
                                  rows="5"
                                  required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">{{ old('findings', $examination->findings) }}</textarea>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <button type="submit"
                                style="background-color: #6b21a8 !important; color: #ffffff !important; border: 1px solid #581c87; padding: 12px 22px; border-radius: 6px; font-weight: bold; cursor: pointer;">
                            Update Examination
                        </button>

                        <a href="{{ route('evidence.examinations.index', $evidence) }}"
                           style="background-color: #4b5563 !important; color: #ffffff !important; padding: 12px 22px; border-radius: 6px; font-weight: bold; text-decoration: none; display: inline-block;">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
