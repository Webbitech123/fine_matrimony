<div class="modal-header">
    <h5 class="modal-title" id="countryModalLabel">Edit Member Languages</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="countryForm" action="{{ route('memberLanguages.update', $member_language->id) }}" method="POST">
    <div class="modal-body">
        <input name="_method" type="hidden" value="PATCH">
        @csrf
        <div class="mb-3">
            <label for="member_language" class="form-label">Language</label>
            <input type="text" class="form-control" id="member_language" name="member_language" value="{{ $member_language->name }}" placeholder="Enter country name">
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="" disabled selected>Select status</option>
                <option value="1" {{ $member_language->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $member_language->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form> 