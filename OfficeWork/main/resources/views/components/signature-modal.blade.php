@props([
    'open' => false,
    'status' => '',
    'quoteId',
    'keyValue',
])
<div id="{{ $attributes->get('id', 'signatureModal') }}" class="fixed inset-0 z-30 {{ $open ? '' : 'hidden' }} w-screen overflow-y-auto" aria-modal="true" role="dialog" data-status="{{ $status }}">

    <div id="{{ $attributes->get('backdrop-id', 'modalBackdrop') }}" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

    <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
        <div class="relative min-h-[24rem] w-full max-w-xl transform overflow-hidden rounded-lg bg-white px-4 pb-8 pt-14 text-left shadow-2xl transition-all sm:px-6 sm:pt-8 md:p-6 lg:p-6">
            <button id="{{ $attributes->get('close-btn-id', 'closeModalBtn') }}" type="button" class="absolute right-4 top-4 rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <span class="sr-only">Close</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <p class="font-semibold text-md">Signature</p>

            <div id="{{ $attributes->get('pad-container-id', 'signaturePadContainer') }}" class="flex flex-col mt-3 w-full h-full border border-gray-200 rounded-md" style="height: 246px;">
                <canvas id="{{ $attributes->get('canvas-id', 'signatureCanvas') }}" style="width: 100%; height: 100%; border-radius: 12px; background-color: white;"></canvas>
            </div>

            <p id="{{ $attributes->get('error-msg-id', 'errorMsg') }}" class="mt-2 text-sm text-red-600 hidden">Please provide a signature.</p>
            <div class="mt-4 flex w-full justify-end space-x-3">
                <button id="{{ $attributes->get('clear-btn-id', 'clearSignatureBtn') }}" type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Clear</button>
                <button id="{{ $attributes->get('cancel-btn-id', 'cancelBtn') }}" type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancel</button>
                <button id="{{ $attributes->get('save-btn-id', 'saveSignatureBtn') }}" type="button" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
            </div>
        </div>
    </div>
</div>
<form id="signatureForm" method="POST" action="{{ route('quotes.approve-or-reject', ['key' => $keyValue, 'quote' => $quoteId]) }}">
    @csrf
    <input type="hidden" name="id" value="{{ $quoteId }}">
    <input type="hidden" name="status_name" value="Estimate - Approved">
    <input type="hidden" name="signature[name]" value="signature.png">
    <input type="hidden" name="signature[content]">
    <input type="hidden" name="signature[size]">
    <input type="hidden" name="signature[type]" value="image/png">
</form>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    let signaturePad = null;

    function openSignatureModal(id = 'signatureModal') {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.remove('hidden');

        const canvas = modal.querySelector('canvas');
        const errorMsg = modal.querySelector('#{{ $attributes->get('error-msg-id', 'errorMsg') }}');

        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        const context = canvas.getContext('2d');
        context.scale(ratio, ratio);

        signaturePad = new SignaturePad(canvas, {
            penColor: 'black',
            backgroundColor: 'white',
        });

        // Button handlers
        modal.querySelector('#{{ $attributes->get('close-btn-id', 'closeModalBtn') }}').onclick = () => closeModal(modal, errorMsg);
        modal.querySelector('#{{ $attributes->get('cancel-btn-id', 'cancelBtn') }}').onclick = () => closeModal(modal, errorMsg);
        modal.querySelector('#{{ $attributes->get('backdrop-id', 'modalBackdrop') }}').onclick = () => closeModal(modal, errorMsg);

        modal.querySelector('#{{ $attributes->get('clear-btn-id', 'clearSignatureBtn') }}').onclick = () => {
            signaturePad.clear();
            errorMsg.classList.add('hidden');
        };

        modal.querySelector('#{{ $attributes->get('save-btn-id', 'saveSignatureBtn') }}').onclick = () => {
            if (signaturePad.isEmpty()) {
                errorMsg.classList.remove('hidden');
                return;
            }

            errorMsg.classList.add('hidden');

            const dataUrl = signaturePad.toDataURL('image/png');
            const base64 = dataUrl.split(',')[1];
            const byteCharacters = atob(base64);
            const byteLength = byteCharacters.length;

            const form = document.getElementById('signatureForm');
            form.querySelector('[name="signature[content]"]').value = dataUrl;
            form.querySelector('[name="signature[size]"]').value = byteLength;

            form.submit(); // send to controller
        };

        window.addEventListener('resize', () => {
            if (!signaturePad) return;
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext('2d').scale(ratio, ratio);
            signaturePad.clear();
        });
    }

    function closeModal(modal, errorMsg) {
        modal.classList.add('hidden');
        errorMsg.classList.add('hidden');
        if (signaturePad) signaturePad.clear();
    }
</script>

