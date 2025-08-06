<div class="verify-basic">
    <form action="{{ route('member.education_update', $member->id) }}" method="POST" id="educationInfoForm">
        @csrf
        <div class="verify-basic-set">
            <div>
                <h3>Education Details</h3>
                </br>
            </div>
            <div class="btn-box">
                <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
            </div>
        </div>
        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="degree"><i class="fa fa-graduation-cap"></i> Degree</label>
                    <select id="degree" name="degree" class="form-control">
                        <option value="" disabled @if(is_null($member->education) || !$member->education->degree) selected @endif>Select</option>
                        @foreach ($degree as $degree)
                            <option value="{{$degree->degree_id}}" @if(!is_null($member->education) && $member->education->degree == $degree->degree_id) selected @endif>
                                {{$degree->degree_name}}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
            <!-- Institution and Education Details Columns -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="institution"><i class="fa fa-university"></i> Institution</label>
                    <input type="text" id="institution" name="institution" class="form-control" value="{{ $member->education->institution ?? "" }}">
                    <small class="error-text text-danger"></small>
                </div>
            </div>
            <!-- Full-width Education Details -->
            <div class="col-lg-12">
                <div class="form-group">
                    <label for="education_details"><i class="fa fa-book"></i> Education Details</label>
                    <textarea id="education_details" name="education_details" class="form-control" rows="4">{{ $member->education->education_details ?? "" }}</textarea>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
        </div>
    </form>
</div>



<script>
    document.getElementById('educationInfoForm').addEventListener('submit', function (event) {
        event.preventDefault(); 
        let isValid = true;
    
        // Clear all previous error messages
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');
    
        // Define fields for validation
        const fields = [
            { id: 'degree', message: 'Degree is required' },
            { id: 'institution', message: 'Institution is required' },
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
    ['degree', 'institution'].forEach(fieldId => {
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

