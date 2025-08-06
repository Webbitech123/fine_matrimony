<div class="modal-header">
    <h5 class="modal-title" id="family_typesModalLabel">Edit Family Type</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="family_typesForm" action="{{ route('familyTypes.update', $family_types->id) }}" method="POST">
    <div class="modal-body">
        <input name="_method" type="hidden" value="PATCH">
        @csrf
        <div class="mb-3">
            <label for="family_types" class="form-label">Family Type</label>
            <input type="text" class="form-control" id="family_types" name="family_types" value="{{ $family_types->name }}" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
                <option value="" disabled selected>Select status</option>
                <option value="1" {{ $family_types->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $family_types->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form> 