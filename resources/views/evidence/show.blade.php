<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $evidence->device_type }}
                </h2>
                <p class="font-mono text-xs text-gray-500 mt-1">
                    {{ $evidence->evidence_number }}
                    <x-immutable-badge :hashed="! empty($evidence->sha256_hash)" />
                    &middot;
                    <a href="{{ route('cases.show', $evidence->investigationCase) }}" class="underline">
                        {{ $evidence->investigationCase->case_number }}
                    </a>
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @can('evidence.edit')
                    <a href="{{ route('timeline.show', $evidence) }}"
                       style="background-color:#4f46e5;color:white;border:1px solid #4338ca;padding:10px 18px;border-radius:6px;font-weight:bold;text-decoration:none;">
                        Investigation Timeline
                    </a>

                    <a href="{{ route('evidence.edit', $evidence) }}"
                       class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Edit
                    </a>
                @endcan

                @can('evidence.view')
                    <a href="{{ route('evidence.examinations.index', $evidence) }}"
                       style="background-color:#6b21a8;color:white;border:1px solid #581c87;padding:10px 18px;border-radius:6px;font-weight:bold;text-decoration:none;">
                        Forensic Examinations
                    </a>
                @endcan

                <a href="{{ route('cases.show', $evidence->investigationCase) }}"
                   class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Back to Case
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Evidence Integrity --}}
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">
                    Integrity
                </h3>

                @if ($evidence->sha256_hash)
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs text-gray-500">
                                {{ strtoupper($evidence->hash_algorithm ?? 'sha256') }} baseline
                            </dt>
                            <dd class="mt-1">
                                <x-hash :value="$evidence->sha256_hash" />
                            </dd>
                        </div>

                        <div class="flex flex-wrap gap-10">
                            <div>
                                <dt class="text-xs text-gray-500">Hashed at</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $evidence->hashed_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-xs text-gray-500">File size</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $evidence->file_size ? number_format($evidence->file_size / 1024, 1) . ' KB' : 'Not recorded' }}
                                </dd>
                            </div>
                        </div>
                    </dl>

                    <p class="mt-4 text-xs text-gray-500">
                        To confirm this value on Windows, run
                        <code class="rounded bg-gray-100 px-1">certutil -hashfile yourfile SHA256</code>
                        against the same file. A match shows the bytes are unchanged.
                    </p>
                @elseif ($evidence->isDigital())
                    <div class="rounded-md bg-amber-50 p-4 text-sm text-amber-800">
                        No hash has been recorded for this item.
                    </div>
                @else
                    <p class="text-sm text-gray-500">
                        Physical exhibit. Integrity is maintained through the seal and custody record.
                    </p>
                @endif

                @if ($evidence->file_path)
                    <div class="mt-4">
                        <a href="{{ route('evidence.download', $evidence) }}"
                           class="text-sm text-indigo-600 hover:underline">
                            Download {{ $evidence->original_filename }}
                        </a>
                    </div>
                @endif
            </div>

            {{-- Item and Seizure --}}
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">
                    Item and Seizure
                </h3>

                <dl class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <dt class="text-xs text-gray-500">Type</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($evidence->kind) }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs text-gray-500">Make and Model</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $evidence->make_model ?: 'Not recorded' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs text-gray-500">Serial Number</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $evidence->serial_number ?: 'Not recorded' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs text-gray-500">Seized At</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $evidence->seized_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs text-gray-500">Seizure Location</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $evidence->seizure_location ?: 'Not recorded' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs text-gray-500">Seizing Officer</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $evidence->seizingOfficer?->name ?? 'Unknown' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs text-gray-500">Source</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $evidence->source ?: 'Not recorded' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs text-gray-500">Witness</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $evidence->witness_name ?: 'None recorded' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs text-gray-500">Preservation Expires (s.36)</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $evidence->preservation_expires_at?->format('d M Y') ?? 'Not set' }}
                        </dd>
                    </div>

                    @if ($evidence->storage_locker)
                        <div>
                            <dt class="text-xs text-gray-500">Storage Locker</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $evidence->storage_locker }}</dd>
                        </div>
                    @endif

                    <div class="sm:col-span-3">
                        <dt class="text-xs text-gray-500">Description</dt>
                        <dd class="mt-1 whitespace-pre-line text-sm text-gray-900">{{ $evidence->description }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Chain of Custody --}}
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">
                    Chain of Custody
                </h3>
                @include('evidence.partials.custody', ['evidence' => $evidence])
            </div>

            {{-- Acquisition Details --}}
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">
                    Acquisition
                </h3>

                @if (! $evidence->acquisition_tool && ! $evidence->write_blocker && ! $evidence->acquisition_method)
                    <p class="text-sm text-gray-500">No acquisition details recorded for this item.</p>
                @else
                    <dl class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <dt class="text-xs text-gray-500">Source State</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $evidence->source_state ?: 'Not recorded' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Write Blocker</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $evidence->write_blocker ?: 'Not recorded' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Method and Scope</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $evidence->acquisition_method ? ucfirst($evidence->acquisition_method) : 'Not recorded' }},
                                {{ $evidence->acquisition_scope ? ucfirst($evidence->acquisition_scope) : 'not recorded' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Image Format</dt>
                            <dd class="mt-1 text-sm uppercase text-gray-900">{{ $evidence->image_format ?: 'Not recorded' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Tool</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $evidence->acquisition_tool ?: 'Not recorded' }}
                                {{ $evidence->acquisition_tool_version }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Examiner</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $evidence->acquiredBy?->name ?? 'Not recorded' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Started</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $evidence->acquisition_started_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Completed</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $evidence->acquisition_completed_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                                @if ($evidence->acquisitionDuration())
                                    <span class="text-gray-500">({{ $evidence->acquisitionDuration() }})</span>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Time Zone</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $evidence->acquisition_timezone ?: 'Not recorded' }}</dd>
                        </div>

                        @if ($evidence->acquisition_notes)
                            <div class="sm:col-span-3">
                                <dt class="text-xs text-gray-500">Errors and Limitations</dt>
                                <dd class="mt-1 whitespace-pre-line text-sm text-gray-900">
                                    {{ $evidence->acquisition_notes }}
                                </dd>
                            </div>
                        @endif
                    </dl>
                @endif
            </div>

            {{-- Registration Footer --}}
            <p class="text-xs text-gray-500">
                Registered by {{ $evidence->registeredBy?->name ?? 'Unknown' }}
                on {{ $evidence->created_at?->format('d M Y, H:i') }}.
            </p>

        </div>
    </div>
</x-app-layout>
