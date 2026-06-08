<div class="modal fade" id="{{ $id ?? 'confirmModal' }}" tabindex="-1" aria-labelledby="{{ $id ?? 'confirmModal' }}Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id ?? 'confirmModal' }}Label">{{ $title ?? 'Konfirmasi' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="{{ $id ?? 'confirmModal' }}Message">{{ $message ?? 'Apakah Anda yakin?' }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="{{ $id ?? 'confirmModal' }}BtnConfirm">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
