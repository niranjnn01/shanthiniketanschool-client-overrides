@extends('layouts.guest')

@section('content')
    <x-container>
        <div class="mx-auto max-w-2xl py-8">
            <form
                id="tc-download-form"
                action="{{ url('/api/transfer-certificate') }}"
                method="POST"
                class="space-y-2"
            >
                @csrf

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <label for="admission_number" class="sr-only">
                        Admission Number 1
                    </label>
                    <input
                        id="admission_number"
                        name="admission_number"
                        type="text"
                        required
                        autocomplete="off"
                        placeholder="Admission number"
                        class="flex-1 rounded-md border border-gray-300 px-3.5 py-2.5 text-gray-900 placeholder-gray-400 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    />

                    <button
                        type="submit"
                        data-submit-btn
                        class="inline-flex items-center justify-center gap-2 rounded-md bg-primary px-5 py-2.5 font-medium text-white transition hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <svg
                            data-spinner
                            class="hidden h-4 w-4 animate-spin"
                            viewBox="0 0 24 24"
                            fill="none"
                            aria-hidden="true"
                        >
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                        </svg>
                        <span data-btn-label>Get Certificate</span>
                    </button>
                </div>

                <p id="tc-help-text" class="text-sm text-gray-600">
                    Please enter your admission number to download the Transfer Certificate.
                </p>
            </form>

            {{-- Always revealed after submit (placeholder link for now) --}}
            <div id="tc-result" class="mt-4 hidden rounded-md border border-green-200 bg-green-50 p-4">
                <p class="text-sm font-medium text-green-900">
                    Transfer Certificate is ready.
                </p>
                <a
                    id="tc-download-link"
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    download
                    class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-green-700 underline hover:text-green-900"
                >
                    <i class="bx bx-download text-base" aria-hidden="true"></i>
                    <span>Download Transfer Certificate</span>
                </a>
            </div>
        </div>
    </x-container>
@endsection


@push('scripts')
<script>
    (() => {
        const form = document.getElementById('tc-download-form');
        const input = document.getElementById('admission_number');
        const submitBtn = form.querySelector('[data-submit-btn]');
        const spinner = form.querySelector('[data-spinner]');
        const btnLabel = form.querySelector('[data-btn-label]');
        const resultBox = document.getElementById('tc-result');
        const downloadLink = document.getElementById('tc-download-link');

        const setSubmitting = (isSubmitting) => {
            input.disabled = isSubmitting;
            submitBtn.disabled = isSubmitting;
            spinner.classList.toggle('hidden', !isSubmitting);
            btnLabel.textContent = isSubmitting ? 'Submitting...' : 'Get Certificate';
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const admissionNumber = input.value.trim();
            if (!admissionNumber) {
                return;
            }

            resultBox.classList.add('hidden');
            setSubmitting(true);

            const csrfToken = form.querySelector('input[name="_token"]')?.value;
            const requestPromise = fetch(form.action, {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                },
                body: JSON.stringify({ admission_number: admissionNumber }),
            }).catch(() => null);

            // Brief floor so the loading state is visibly perceptible even on instant/404 responses
            const minSpinPromise = new Promise((resolve) => setTimeout(resolve, 400));

            await Promise.all([requestPromise, minSpinPromise]);

            // Placeholder link until the real API returns a URL
            downloadLink.href = `${form.action}?admission_number=${encodeURIComponent(admissionNumber)}`;
            resultBox.classList.remove('hidden');
            setSubmitting(false);
        });
    })();
</script>

@endpush