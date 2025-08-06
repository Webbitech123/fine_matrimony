<div class="verify-basic">
    <form action="{{ route('member.physical_attributes_update', $member->id) }}" method="POST" id="physicalAttributesInfoForm">
        @csrf
        <div class="verify-basic-set">
            <div>
                <h3>Physical Attributes</h3><br>
            </div>
            <div class="btn-box">
                <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
            </div>
        </div>
        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="height"><i class="fa fa-ruler"></i> Height (in feet)</label>
                    <input type="text" id="height" name="height" class="form-control" value="{{ $member->physicalAttribute->height ?? '' }}">
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="weight"><i class="fa fa-weight"></i> Weight (in kg)</label>
                    <input type="number" id="weight" name="weight" class="form-control" value="{{ $member->physicalAttribute->weight ?? '' }}">
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="complexion"><i class="fa fa-sun"></i> Complexion</label>
                    <select id="complexion" name="complexion" class="form-control">
                        <option value="" disabled {{ empty($member->physicalAttribute->complexion) ? 'selected' : '' }}>Select Complexion</option>
                        <option value="Fair" {{ isset($member->physicalAttribute->complexion) && $member->physicalAttribute->complexion == 'Fair' ? 'selected' : '' }}>Fair</option>
                        <option value="Very Fair" {{ isset($member->physicalAttribute->complexion) && $member->physicalAttribute->complexion == 'Very Fair' ? 'selected' : '' }}>Very Fair</option>
                        <option value="Wheatish" {{ isset($member->physicalAttribute->complexion) && $member->physicalAttribute->complexion == 'Wheatish' ? 'selected' : '' }}>Wheatish</option>
                        <option value="Wheatish Brown" {{ isset($member->physicalAttribute->complexion) && $member->physicalAttribute->complexion == 'Wheatish Brown' ? 'selected' : '' }}>Wheatish Brown</option>
                        <option value="Dark" {{ isset($member->physicalAttribute->complexion) && $member->physicalAttribute->complexion == 'Dark' ? 'selected' : '' }}>Dark</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="disability"><i class="fa fa-heartbeat"></i> Disability</label>
                    <input type="text" id="disability" name="disability" class="form-control" value="{{ $member->physicalAttribute->disability ?? '' }}">
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="blood_group"><i class="fa fa-tint"></i> Blood Group</label>
                    <input type="text" id="blood_group" name="blood_group" class="form-control" value="{{ $member->physicalAttribute->blood_group ?? '' }}">
                </div>
                <div class="form-group">
                    <label for="body_type"><i class="fa fa-balance-scale"></i> Body Type</label>
                    <select id="body_type" name="body_type" class="form-control">
                        <option value="" disabled {{ empty($member->physicalAttribute->body_type) ? 'selected' : '' }}>Select Body Type</option>
                        <option value="Slim" {{ isset($member->physicalAttribute->body_type) && $member->physicalAttribute->body_type == 'Slim' ? 'selected' : '' }}>Slim</option>
                        <option value="Athletic" {{ isset($member->physicalAttribute->body_type) && $member->physicalAttribute->body_type == 'Athletic' ? 'selected' : '' }}>Athletic</option>
                        <option value="Average" {{ isset($member->physicalAttribute->body_type) && $member->physicalAttribute->body_type == 'Average' ? 'selected' : '' }}>Average</option>
                        <option value="Heavy" {{ isset($member->physicalAttribute->body_type) && $member->physicalAttribute->body_type == 'Heavy' ? 'selected' : '' }}>Heavy</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="physical_status"><i class="fa fa-wheelchair"></i> Physical Status</label>
                    <select id="physical_status" name="physical_status" class="form-control">
                        <option value="" disabled {{ empty($member->physicalAttribute->physical_status) ? 'selected' : '' }}>Select Physical Status</option>
                        <option value="1" {{ isset($member->physicalAttribute->physical_status) && $member->physicalAttribute->physical_status == '1' ? 'selected' : '' }}>Normal</option>
                        <option value="0" {{ isset($member->physicalAttribute->physical_status) && $member->physicalAttribute->physical_status == '0' ? 'selected' : '' }}>Physically Challenged</option>
                    </select>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
    document.getElementById('physicalAttributesInfoForm').addEventListener('submit', function (event) {
        event.preventDefault(); 
        let isValid = true;
    
        // Clear all previous error messages
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');
    
        // Define fields for validation
        const fields = [
            { id: 'height', message: 'Height is required' },
            { id: 'weight', message: 'Weight is required' },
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
    ['height', 'weight'].forEach(fieldId => {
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