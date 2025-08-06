<div class="modal-header">
    <h5 class="modal-title" id="countryModalLabel">Edit State</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="countryForm" action="{{ route('states.update', $state->id) }}" method="POST">
    <div class="modal-body">
        <input name="_method" type="hidden" value="PATCH">
        @csrf
        <div class="mb-3">
            <label for="country" class="form-label">Country</label>
            <select class="form-select" id="country" name="country" required>
                <option value="" disabled>Select country</option>
                @php 
                    $countries = App\Models\Country::where('status', 1)->latest()->get();
                @endphp
                @foreach($countries as $value)
                    <option value="{{ $value->id }}" 
                        @if(isset($state) && $state->country_id == $value->id) selected @endif>
                        {{ $value->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="state" class="form-label">State</label>
            <input type="text" class="form-control" id="state" name="state" value="{{ $state->name }}" placeholder="Enter state name">
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="" disabled selected>Select status</option>
                <option value="1" {{ $state->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $state->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form> 