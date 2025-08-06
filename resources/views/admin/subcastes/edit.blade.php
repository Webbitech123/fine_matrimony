<div class="modal-header">
    <h5 class="modal-title" id="religionModalLabel">Edit SubCaste</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="religionForm" action="{{ route('subcastes.update', $subcaste->id) }}" method="POST">
    <div class="modal-body">
        <input name="_method" type="hidden" value="PATCH">
        @csrf
        <div class="mb-3">
            <label for="religion" class="form-label">Religion</label>
            <select class="form-select" id="religion_id" name="religion" required>
                <option value="" disabled>Select religion</option>
                @php 
                    $countries = App\Models\Religion::where('status', 1)->latest()->get();
                @endphp
                @foreach($countries as $value)
                    <option value="{{ $value->id }}" 
                        @if(isset($subcaste) && $subcaste->religion_id == $value->id) selected @endif>
                        {{ $value->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <!-- caste Dropdown -->
        <div class="mb-3">
            <label for="caste" class="form-label">Caste</label>
            <select class="form-select" id="caste_id" name="caste" required>
                <option value="" disabled selected>Select caste</option>
                @php 
                    $castes = App\Models\Caste::where('status', 1)->latest()->get();
                @endphp
                @if(isset($castes))
                    @foreach($castes as $caste)
                        <option value="{{ $caste->id }}" 
                            @if($subcaste->caste_id == $caste->id) selected @endif>
                            {{ $caste->name }}
                        </option>
                    @endforeach
                @endif
            </select>
        </div>
        
        <div class="mb-3">
            <label for="subcaste" class="form-label">SubCaste</label>
            <input type="text" class="form-control" id="subcaste" name="subcaste" value="{{ $subcaste->name }}" placeholder="Enter subcaste name">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="" disabled selected>Select status</option>
                <option value="1" {{ $subcaste->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $subcaste->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>



<script>
    $(document).ready(function() {
        $('#religion_id').on('change', function() {
            var religionId = $(this).val();
            if (religionId) {
                // Manually construct the URL for the AJAX request
                $.ajax({
                    url: "{{ url('/get-castes') }}/" + religionId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#caste_id').empty(); // Clear previous options
                        $('#caste_id').append('<option value="" disabled selected>Select caste</option>');
                        $.each(data, function(key, value) {
                            $('#caste_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#caste_id').empty();
                $('#caste_id').append('<option value="" disabled selected>Select caste</option>');
            }
        });
    });
</script>