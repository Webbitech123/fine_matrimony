<div class="verify-basic">
    <form action="{{ route('member.spiritual_background_update', $member->id) }}" method="POST" id="spiritualBackgroundInfoForm">
    @csrf
    <div class="verify-basic-set">
        <div>
            <h3>Spiritual Background</h3>
            <!--<p>Brief outline of personal information</p>--></br>
        </div>
        <div class="btn-box">
            <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
        </div>
    </div>
    
        @php
            $spiritual_background = \App\Models\SpiritualBackground::where('user_id', $member->id)->first();
            $religion = $spiritual_background->religion_id ?? "";
            $caste = $spiritual_background->caste_id ?? "";
            $sub_caste = $spiritual_background->sub_caste_id ?? "";
        @endphp
    
        <div class="row">
            <!-- Religion Field -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="religion"><i class="fa fa-praying-hands"></i> Religion</label>
                    <select id="religion_id" name="religion" class="form-control" aria-required="true">
                        <option value="">--Select Religion--</option>
                        @php
                            $religions = App\Models\Religion::where('status', 1)->get();
                        @endphp
                        @foreach ($religions as $value)
                            <option value="{{ $value->id }}"
                                {{ $value->id == $religion ? 'selected' : '' }}>
                                {{ $value->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
            <!-- Caste Field -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="caste"><i class="fa fa-user"></i> Caste</label>
                    <select id="caste_id" name="caste" class="form-control" aria-required="true">
                        <option value="">--Select Caste--</option>
                        <!-- Populated dynamically -->
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
            <!-- Subcaste Field -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="subcaste"><i class="fa fa-users"></i> Subcaste</label>
                    <select id="sub_caste_id" name="subcaste" class="form-control" aria-required="true">
                        <option value="">--Select State--</option>
                        <!-- Populated dynamically -->
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
        </div>
    </form>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        let baseUrl = "{{ url('/') }}";

        function populateCastes(ReligionId, selectedCasteId = null) {
            if (ReligionId) {
                $.ajax({
                    url: `${baseUrl}/get-all-castes/${ReligionId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#caste_id').empty().append('<option value="">--Select Caste--</option>');
                        $.each(data, function (key, value) {
                            $('#caste_id').append(`<option value="${value.id}" ${value.id == selectedCasteId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        function populateSubCastes(CasteId, selectedSubCasteId = null) {
            if (CasteId) {
                $.ajax({
                    url: `${baseUrl}/get-all-subcastes/${CasteId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#sub_caste_id').empty().append('<option value="">--Select SubCaste--</option>');
                        $.each(data, function (key, value) {
                            $('#sub_caste_id').append(`<option value="${value.id}" ${value.id == selectedSubCasteId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        // Populate castes, sub-castes, and locations on page load if pre-selected
        populateCastes('{{ $religion }}', '{{ $caste }}');
        populateSubCastes('{{ $caste }}', '{{ $sub_caste }}');

        // Country change
        $('#religion_id').change(function () {
            populateCastes($(this).val());
        });

        // State change
        $('#caste_id').change(function () {
            populateSubCastes($(this).val());
        });
    });
</script>

<script>
    document.getElementById('spiritualBackgroundInfoForm').addEventListener('submit', function (event) {
        event.preventDefault(); 
        let isValid = true;
    
        // Clear all previous error messages
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');
    
        // Define fields for validation
        const fields = [
            { id: 'religion_id', message: 'Religion is required' },
            { id: 'caste_id', message: 'Caste is required' },
            { id: 'sub_caste_id', message: 'Subcaste is required' },
        ];
    
        fields.forEach(field => {
            const input = document.getElementById(field.id);
            const errorMessageElement = input.nextElementSibling; // Ensure this is the correct place for the error message
    
            // Check if input is empty
            if (!input.value.trim()) {
                isValid = false;
                if (errorMessageElement) {
                    errorMessageElement.textContent = field.message;
                }
            }
        });
    
        // Submit the form if all validations pass
        if (isValid) {
            this.submit();
        }
    });
    
    // Add event listeners to fields to clear errors on user input
    ['religion_id', 'caste_id','sub_caste_id'].forEach(fieldId => {
        const field = document.getElementById(fieldId);
    
        field.addEventListener('input', () => {
            const errorMessageElement = field.nextElementSibling;
            if (field.value.trim() && errorMessageElement) {
                errorMessageElement.textContent = ''; // Clear error if value is entered
            }
        });
    
        field.addEventListener('change', () => {
            const errorMessageElement = field.nextElementSibling;
            if (field.value.trim() && errorMessageElement) {
                errorMessageElement.textContent = ''; // Clear error if value is changed
            }
        });
    });
</script>
