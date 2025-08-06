<div class="verify-basic">
    <form action="{{ route('member.family_update', $member->id) }}" method="POST" id="familyInfoForm">
    @csrf
    
    <div class="verify-basic-set">
        <div>
            <h3>Family Information</h3>
            </br>
        </div>
        <div class="btn-box">
            <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
        </div>
    </div>


        <div class="row">
            <!-- Family Status -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="family_status"><i class="fa fa-home"></i> Family Status</label>
                    <select id="family_status" name="family_status" class="form-control">
                        <option value="" disabled @if(is_null($member->family) || !$member->family->family_status) selected @endif>Select</option>
                        @foreach ($family_status as $family_status)
                            <option value="{{$family_status->id}}" @if(!is_null($member->family) && $member->family->family_status == $family_status->id) selected @endif>
                                {{$family_status->name}}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
            
            <!-- Family Value -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="family_value"><i class="fa fa-heart"></i> Family Value</label>
                    <select id="family_value" name="family_value" class="form-control">
                        <option value="" disabled @if(is_null($member->family) || !$member->family->family_value) selected @endif>Select</option>
                        @foreach ($family_value as $family_value)
                            <option value="{{$family_value->id}}" @if(!is_null($member->family) && $member->family->family_value == $family_value->id) selected @endif>
                                {{$family_value->name}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Family Type -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="family_type"><i class="fa fa-users"></i> Family Type</label>
                    <select id="family_type" name="family_type" class="form-control">
                        <option value="" disabled @if(is_null($member->family) || !$member->family->family_type) selected @endif>Select</option>
                        @foreach ($family_type as $family_type)
                            <option value="{{$family_type->id}}" @if(!is_null($member->family) && $member->family->family_type == $family_type->id) selected @endif>
                                {{$family_type->name}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Poorvikam -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="poorvikam"><i class="fa fa-map-marker-alt"></i> Poorvikam</label>
                    <input type="text" id="poorvikam" name="poorvikam" class="form-control" value="{{ $member->family->poorvikam ?? '' }}">
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- About Family -->
            <div class="col-lg-12">
                <div class="form-group">
                    <label for="about_family"><i class="fa fa-info-circle"></i> About Family</label>
                    <textarea id="about_family" name="about_family" class="form-control" rows="4">{{ $member->family->about_family ?? '' }}</textarea>
                </div>
            </div>

            <!-- Father -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="father"><i class="fa fa-male"></i> Father Name</label>
                    <input type="text" id="father" name="father" class="form-control" value="{{ $member->family->father ?? '' }}">
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Father Occupation Details -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="father_occ_details"><i class="fa fa-briefcase"></i> Father Occupation Details</label>
                    <input type="text" id="father_occ_details" name="father_occ_details" class="form-control" value="{{ $member->family->father_occ_details ?? '' }}">
                </div>
            </div>

            <!-- Mother -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="mother"><i class="fa fa-female"></i> Mother Name</label>
                    <input type="text" id="mother" name="mother" class="form-control" value="{{ $member->family->mother ?? '' }}">
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Mother Occupation Details -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="mother_occ_details"><i class="fa fa-briefcase"></i> Mother Occupation Details</label>
                    <input type="text" id="mother_occ_details" name="mother_occ_details" class="form-control" value="{{ $member->family->mother_occ_details ?? '' }}">
                </div>
            </div>

            <!-- Number of Sisters -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="no_of_sister"><i class="fa fa-users"></i> No. of Sisters</label>
                    <input type="number" id="no_of_sister" name="no_of_sister" class="form-control" value="{{ $member->family->no_of_sister ?? '' }}">
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Number of Sisters Married -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="no_of_sister_married"><i class="fa fa-user-check"></i> No. of Sisters Married</label>
                    <input type="number" id="no_of_sister_married" name="no_of_sister_married" class="form-control" value="{{ $member->family->no_of_sister_married ?? '' }}">
                </div>
            </div>

            <!-- Number of Brothers -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="no_of_brother"><i class="fa fa-users"></i> No. of Brothers</label>
                    <input type="number" id="no_of_brother" name="no_of_brother" class="form-control" value="{{ $member->family->no_of_brother ?? '' }}">
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Number of Brothers Married -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="no_of_brother_married"><i class="fa fa-user-check"></i> No. of Brothers Married</label>
                    <input type="number" id="no_of_brother_married" name="no_of_brother_married" class="form-control" value="{{ $member->family->no_of_brother_married ?? '' }}">
                </div>
            </div>
        </div>
    </form>
</div>


<script>
    document.getElementById('familyInfoForm').addEventListener('submit', function (event) {
        event.preventDefault(); 
        let isValid = true;
    
        // Clear all previous error messages
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');
    
        // Define fields for validation
        const fields = [
            { id: 'family_status', message: 'Family status is required' },
            { id: 'father', message: 'Father name is required' },
            { id: 'mother', message: 'Mother name is required' },
            { id: 'no_of_sister', message: 'No of sister is required' },
            { id: 'no_of_brother', message: 'No of brother is required' },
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
    ['family_status', 'father','mother','no_of_sister','no_of_brother'].forEach(fieldId => {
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
