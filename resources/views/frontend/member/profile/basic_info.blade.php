<div class="verify-basic">
    <form action="{{ route('member.basic_info_update', $member->id) }}" method="POST" id="basicInfoForm">
        @csrf
        <div class="verify-basic-set">
            <div>
                <h3>Basic Details</h3>
                </br>
            </div>
            <div class="btn-box">
                <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
            </div>
        </div>
        <div class="row">
            <!-- Left Column -->
            <!-- About  -->
            <div class="col-lg-12">
                <div class="form-group">
                    <label for="about"><i class="fa fa-info-circle"></i> About</label>
                    <textarea id="about" name="about" class="form-control" rows="4">{{ $member->about ?? '' }}</textarea>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="name"><i class="fa fa-user"></i> Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ $member->name }}">
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="phone"><i class="fa fa-phone"></i> Phone</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="{{ $member->phone }}">
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="email"><i class="fa fa-envelope"></i> Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ $member->email }}">
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="alt_phone"><i class="fa fa-phone"></i> Alternative Phone</label>
                    <input type="tel" id="alt_phone" name="alt_phone" class="form-control" value="{{ $member->alt_phone }}">
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="gender"><i class="fa fa-venus-mars"></i> Gender</label>
                    <select id="gender" name="gender" class="form-control">
                        <option value="1" @if($member->member->gender ==  1) selected @endif >Male </option>
                        <option value="2" @if($member->member->gender ==  2) selected @endif >Female </option>
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="profile_for"><i class="fa fa-id-card"></i> Profile For</label>
                    <select id="profile_for" name="profile_for" class="form-control">
                        <option value="" disabled @if(!$member->member->on_behalves_id) selected @endif>Select</option>
                        @foreach ($profile_for as $profile_for)
                            <option value="{{$profile_for->id}}" @if($member->member->on_behalves_id == $profile_for->id) selected @endif>
                                {{$profile_for->name}}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="dob"><i class="fa fa-calendar"></i> Date of Birth</label>
                    <input type="date" id="dob" name="dob" class="form-control" value="{{ $member->member->birthday }}">
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="marital_status"><i class="fa fa-users"></i> Marital Status</label>
                    <select id="marital_status" name="marital_status" class="form-control">
                        <option value="" disabled @if(!$member->member->marital_status_id) selected @endif>Select</option>
                        @foreach ($marital_statuses as $marital_status)
                            <option value="{{$marital_status->id}}" @if($member->member->marital_status_id == $marital_status->id) selected @endif>
                                {{$marital_status->name}}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
    document.getElementById('basicInfoForm').addEventListener('submit', function (event) {
        event.preventDefault(); // Prevent form submission
        let isValid = true;

        // Clear previous error messages
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');

        // Validate each field
        const fields = [
            { id: 'name', message: 'Name is required' },
            { id: 'phone', message: 'Phone is required' },
            { id: 'email', message: 'Email is required' },
            { id: 'gender', message: 'Gender is required' },
            { id: 'profile_for', message: 'Profile For is required' },
            { id: 'dob', message: 'Date of Birth is required' },
            { id: 'marital_status', message: 'Marital Status is required' },
        ];

        fields.forEach(field => {
            const input = document.getElementById(field.id);
            if (!input.value.trim()) {
                isValid = false;
                input.nextElementSibling.textContent = field.message;
            }
        });

        // If form is valid, submit it
        if (isValid) {
            this.submit();
        }
    });

    // Add input/change event listeners to clear error messages dynamically
    const fields = [
        'name', 'phone', 'email', 'gender', 'profile_for', 'dob', 'marital_status',
    ];

    fields.forEach(fieldId => {
        const field = document.getElementById(fieldId);

        field.addEventListener('input', () => {
            if (field.value.trim()) {
                field.nextElementSibling.textContent = '';
            }
        });

        field.addEventListener('change', () => {
            if (field.value.trim()) {
                field.nextElementSibling.textContent = '';
            }
        });
    });
</script>


