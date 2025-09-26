<div class="modal fade" id="delete{{ $risk->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Delete User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this Risk?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form action="{{ route('admin.risks.delete', $risk->id) }}" method="POST">
                    @csrf
                    {{ method_field('Delete') }}
                    <input id="id" type="hidden" name="id" class="form-control"
                    value="{{ $risk->id }}">
                    <button type="submit" id="delete" class="btn btn-primary">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>