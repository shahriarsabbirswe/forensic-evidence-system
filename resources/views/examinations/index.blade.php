<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Forensic Examination Records
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Evidence:
                    {{ $evidence->evidence_number ?? 'Evidence #' . $evidence->id }}
                </p>
            </div>

            <a href="{{ route('evidence.examinations.create', $evidence) }}"
               style="background-color: #6b21a8 !important; color: #ffffff !important; border: 1px solid #581c87; padding: 12px 22px; border-radius: 6px; font-weight: bold; text-decoration: none; display: inline-block;">
                + Add Examination
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="rounded-md bg-green-100 border border-green-300 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="rounded-md bg-red-100 border border-red-300 p-4 text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Examination Records --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-900 mb-5">
                    Examination History
                </h3>

                @if($examinations->isEmpty())

                    <div class="rounded-md bg-blue-50 border border-blue-200 p-5 text-blue-800">
                        <p class="font-semibold">
                            No Forensic Examination Records Found
                        </p>

                        <p class="text-sm mt-1">
                            No examination has been recorded for this evidence yet.
                            Click Add Examination to create the first record.
                        </p>
                    </div>

                @else

                    <div class="space-y-5">

                        @foreach($examinations as $examination)

                            <div class="border border-gray-200 rounded-lg p-5 shadow-sm">

                                <div class="flex flex-wrap justify-between items-start gap-3">

                                    <div>
                                        <h4 class="text-lg font-bold text-gray-900">
                                            {{ $examination->examination_type }}
                                        </h4>

                                        <p class="text-sm text-gray-500 mt-1">
                                            Examiner:
                                            {{ $examination->examiner?->name ?? 'Unknown' }}
                                        </p>
                                    </div>

                                    <span class="text-sm text-gray-500">
                                        {{ $examination->examined_at?->format('d M Y, h:i A') ?? 'Date not available' }}
                                    </span>

                                </div>

                                <div class="border-t border-gray-200 my-4"></div>

                                <div class="space-y-4">

                                    <div>
                                        <h5 class="text-sm font-bold text-gray-700">
                                            Examination Notes
                                        </h5>

                                        <p class="mt-1 text-sm text-gray-600 whitespace-pre-line">
                                            {{ $examination->examination_notes }}
                                        </p>
                                    </div>

                                    <div>
                                        <h5 class="text-sm font-bold text-gray-700">
                                            Findings
                                        </h5>

                                        <p class="mt-1 text-sm text-gray-600 whitespace-pre-line">
                                            {{ $examination->findings }}
                                        </p>
                                    </div>

                                </div>

                                <div class="flex flex-wrap gap-2 mt-5">

                                    <a href="{{ route('evidence.examinations.edit', [$evidence, $examination]) }}"
                                       class="inline-flex items-center rounded-md bg-yellow-500 px-4 py-2 text-sm font-semibold text-white hover:bg-yellow-600 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('evidence.examinations.destroy', [$evidence, $examination]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this examination record?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @endif

            </div>

            {{-- Back Button --}}
            <div>
                <a href="{{ route('evidence.show', $evidence) }}"
                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    ← Back to Evidence
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
