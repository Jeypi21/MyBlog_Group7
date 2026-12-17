<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow text-start">
            <div class="modal-body p-4">
                <h5 class="fw-bold mb-2">{{ $title }}</h5>
                <p class="text-muted small mb-4">{{ $message }}</p>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <form method="POST" action="{{ $action }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            {{ $button ?? 'Delete' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>