<x-slot name="title">
    Portal
</x-slot>

<x-slot name="breadcrumb">
    Portal
</x-slot>
<div>
    <!-- Tombol -->
    <button class="btn btn-primary" wire:click="showModal">
        Buka Modal
    </button>

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="testModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Modal Test</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>{{ $text }}</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" wire:click="hideModal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        Livewire.on('show-test-modal', () => {
            console.log('Event show-test-modal diterima');
            $('#testModal').modal('show');
        });

        Livewire.on('hide-test-modal', () => {
            console.log('Event hide-test-modal diterima');
            $('#testModal').modal('hide');
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        });
    });
</script>