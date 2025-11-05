<!-- Modal Delete -->
<div class="modal fade" id="modalTugasDestroy{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="modalTugasDestroyLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalTugasDestroyLabel{{ $item->id }}">
                    <i class="fas fa-trash"></i> Hapus Data Tugas
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data tugas berikut?</p>
                <ul>
                    <li><strong>Nama User:</strong> {{ $item->user->nama ?? 'N/A' }}</li>
                    <li><strong>Tugas:</strong> {{ $item->tugas }}</li>
                    <li><strong>tanggal_mulai:</strong> {{ $item->tanggal_mulai }}</li>
                    <li><strong>tanggal_selesai:</strong> {{ $item->tanggal_selesai }}</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <form action="{{ route('tugas.destroy', $item->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
