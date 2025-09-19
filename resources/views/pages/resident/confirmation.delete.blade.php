<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="confirmationDelete-{{ $item->id }}" tabindex="-1" aria-labelledby="confirmationDeleteLabel-{{ $item->id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('residents.destroy', $item->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="confirmationDeleteLabel-{{ $item->id }}">
                    <i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center">
                <p class="fs-6">
                    Apakah Anda yakin ingin menghapus data: <br>
                    <strong class="text-danger">{{ $item->nama }}</strong>?
                </p>
                <small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>
            </div>
            
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="submit" class="btn btn-danger px-4">
                    <i class="fas fa-trash me-1"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </form>   
  </div>
</div>
