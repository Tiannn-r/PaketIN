@props([
    'id' => 'uiConfirmDialog',
])

<x-modal :id="$id" title="Konfirmasi tindakan" max-width="max-w-md">
    <p data-confirm-body class="text-sm text-ink leading-relaxed">
        Apakah Anda yakin ingin melanjutkan tindakan ini?
    </p>

    <x-slot:footer>
        <x-button variant="secondary" data-ui-modal-close="{{ $id }}">Batal</x-button>
        <x-button variant="danger" data-confirm-accept>Lanjutkan</x-button>
    </x-slot:footer>
</x-modal>
