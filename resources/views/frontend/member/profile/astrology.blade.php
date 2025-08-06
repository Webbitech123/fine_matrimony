<div class="verify-basic">
    <form action="{{ route('member.astrology_update', $member->id) }}" method="POST" id="astrologyInfoForm">
        @csrf
        <div class="verify-basic-set">
            <div>
                <h3>Astrology Information</h3>
                <!--<p>Brief outline of personal information</p>--></br>
            </div>
            <div class="btn-box">
                <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
            </div>
        </div>


        @php
            $astrology = \App\Models\Astrology::where('user_id', $member->id)->first();
            $sun_sign_id = $astrology->sun_sign ?? '';
            $moon_sign_id = $astrology->moon_sign ?? '';
        @endphp


        <div class="row">
            <!-- Sun Sign -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="sun_sign"><i class="fa fa-sun"></i> Sun Sign</label>
                    <select id="sun_sign" name="sun_sign" class="form-control">
                        <option value="" disabled @if (is_null($member->astrology) || !$member->astrology->sun_sign) selected @endif>Select
                        </option>
                        @foreach ($raasi as $raasi)
                            <option value="{{ $raasi->raasi_id }}" @if (!is_null($member->astrology) && $member->astrology->sun_sign == $raasi->raasi_id) selected @endif>
                                {{ $raasi->raasi }}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Moon Sign -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="moon_sign"><i class="fa fa-moon"></i> Moon Sign</label>
                    <select id="moon_sign" name="moon_sign" class="form-control">
                        <option value="" disabled @if (is_null($member->astrology) || !$member->astrology->moon_sign) selected @endif>
                            Select
                        </option>
                        @foreach ($star as $stars)
                            <option value="{{ $stars->star_id }}"
                                @if (!is_null($member->astrology) && $member->astrology->moon_sign == $stars->star_id) selected @endif>
                                {{ $stars->star }}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>


            <!-- Lagnam -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="lagnam"><i class="fa fa-star"></i> Lagnam</label>
                    <select id="lagnam" name="lagnam" class="form-control">
                        <option value="" disabled @if (is_null($member->astrology) || !$member->astrology->lagnam) selected @endif>Select
                        </option>
                        @foreach ($lagnam as $lagnam)
                            <option value="{{ $lagnam->lagnam_id }}" @if (!is_null($member->astrology) && $member->astrology->lagnam == $lagnam->lagnam_id) selected @endif>
                                {{ $lagnam->lagnam }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <!-- Nakshatra -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="nakshatra"><i class="fa fa-star-half-alt"></i> Nakshatra</label>
                    <select id="nakshatra" name="nakshatra" class="form-control">
                        <option value="" disabled @if (is_null($member->astrology) || !$member->astrology->nakshatra) selected @endif>
                            Select
                        </option>
                        @foreach ($nakshatras as $nakshatra)
                            <option value="{{ $nakshatra->id }}" @if (!is_null($member->astrology) && $member->astrology->nakshatra == $nakshatra->id) selected @endif>
                                {{ $nakshatra->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
            <!-- Time of Birth -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="time_of_birth"><i class="fa fa-clock"></i> Time of Birth</label>
                    <input type="time" id="time_of_birth" name="time_of_birth" class="form-control"
                        value="{{ $member->astrology->time_of_birth ?? '' }}">
                </div>
            </div>

            <!-- Have Dosham -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="have_dosham"><i class="fa fa-exclamation-circle"></i> Have Dosham</label>
                    <select id="have_dosham" name="have_dosham" class="form-control">
                        <option value="" disabled {{ empty($member->astrology->have_dosham) ? 'selected' : '' }}>
                            Select</option>
                        <option value="0"
                            {{ isset($member->astrology->have_dosham) && $member->astrology->have_dosham == '1' ? 'selected' : '' }}>
                            No</option>
                        <option value="1"
                            {{ isset($member->astrology->have_dosham) && $member->astrology->have_dosham == '0' ? 'selected' : '' }}>
                            Yes</option>
                        <option value="2"
                            {{ isset($member->astrology->have_dosham) && $member->astrology->have_dosham == '0' ? 'selected' : '' }}>
                            Don't Know</option>
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- City of Birth -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="city_of_birth"><i class="fa fa-map-marker-alt"></i> City of Birth</label>
                    <input type="text" id="city_of_birth" name="city_of_birth" class="form-control"
                        value="{{ $member->astrology->city_of_birth ?? '' }}">
                </div>
            </div>
        </div>
    </form>
</div>



<script>
    document.getElementById('astrologyInfoForm').addEventListener('submit', function(event) {
        event.preventDefault();
        let isValid = true;

        // Clear all previous error messages
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');

        // Define fields for validation
        const fields = [{
                id: 'sun_sign',
                message: 'Sun Sign is required'
            },
            {
                id: 'moon_sign',
                message: 'Moon Sign is required'
            },
            {
                id: 'have_dosham',
                message: 'Have dosham is required'
            },
        ];

        fields.forEach(field => {
            const input = document.getElementById(field.id);
            const errorMessageElement = input
                .nextElementSibling; // Ensure this is the correct place for the error message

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
    ['sun_sign', 'moon_sign', 'have_dosham'].forEach(fieldId => {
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
