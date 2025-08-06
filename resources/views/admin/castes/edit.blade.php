<div class="modal-header">
    <h5 class="modal-title" id="countryModalLabel">Edit State</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="countryForm" action="{{ route('castes.update', $caste->id) }}" method="POST">
    <div class="modal-body">
        <input name="_method" type="hidden" value="PATCH">
        @csrf
        <div class="mb-3">
            <label for="religion" class="form-label">Religion</label>
            <select class="form-select" id="religion" name="religion" required>
                <option value="" disabled>Select religion</option>
                @php 
                    $religion = App\Models\Religion::where('status', 1)->latest()->get();
                @endphp
                @foreach($religion as $value)
                    <option value="{{ $value->id }}" 
                        @if(isset($caste) && $caste->religion_id == $value->id) selected @endif>
                        {{ $value->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="state" class="form-label">Caste</label>
            <input type="text" class="form-control" id="caste" name="caste" value="{{ $caste->name }}" placeholder="Enter caste name">
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="" disabled selected>Select status</option>
                <option value="1" {{ $caste->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $caste->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form> 