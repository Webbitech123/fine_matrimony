<div class="verify-basic">
    <form action="{{ route('member.lifestyle_update', $member->id) }}" method="POST" id="lifestyleForm">
        @csrf
        
        <div class="verify-basic-set">
            <div>
                <h3>Lifestyle Information</h3>
                </br>
            </div>
            <div class="btn-box">
                <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
            </div>
        </div>

        <div class="row">
            <!-- Smoke -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="smoke"><i class="fa fa-smoking"></i> Smoke</label>
                    <select id="smoke" name="smoke" class="form-control">
                        <option value="" disabled selected>Select</option>
                        <option value="No" @if(optional($member->lifestyle)->smoke == 'No') selected @endif>No</option>
                        <option value="Yes" @if(optional($member->lifestyle)->smoke == 'Yes') selected @endif>Yes</option>
                        <option value="Occasionally" @if(optional($member->lifestyle)->smoke == 'Occasionally') selected @endif>Occasionally</option>
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Drink -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="drink"><i class="fa fa-wine-glass"></i> Drink</label>
                    <select id="drink" name="drink" class="form-control">
                        <option value="" disabled selected>Select</option>
                        <option value="No" @if(optional($member->lifestyle)->drink == 'No') selected @endif>No</option>
                        <option value="Yes" @if(optional($member->lifestyle)->drink == 'Yes') selected @endif>Yes</option>
                        <option value="Occasionally" @if(optional($member->lifestyle)->drink == 'Occasionally') selected @endif>Occasionally</option>
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Diet -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="diet"><i class="fa fa-leaf"></i> Diet</label>
                    <select id="diet" name="diet" class="form-control">
                        <option value="" disabled selected>Select</option>
                        <option value="No" @if(optional($member->lifestyle)->diet == 'No') selected @endif>No</option>
                        <option value="Yes" @if(optional($member->lifestyle)->diet == 'Yes') selected @endif>Yes</option>
                        <option value="Occasionally" @if(optional($member->lifestyle)->diet == 'Occasionally') selected @endif>Occasionally</option>
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('lifestyleForm').addEventListener('submit', function (event) {
        event.preventDefault();
        let isValid = true;

        // Clear previous errors
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');

        // Validation rules
        const fields = [
            { id: 'smoke', message: 'Smoke preference is required' },
            { id: 'drink', message: 'Drink preference is required' },
            { id: 'diet', message: 'Diet preference is required' }
        ];

        fields.forEach(field => {
            const input = document.getElementById(field.id);
            const errorMessageElement = input.nextElementSibling;

            if (!input.value.trim()) {
                isValid = false;
                if (errorMessageElement) {
                    errorMessageElement.textContent = field.message;
                }
            }
        });

        if (isValid) {
            this.submit();
        }
    });

    // Clear errors on input change
    ['smoke', 'drink', 'diet'].forEach(fieldId => {
        const field = document.getElementById(fieldId);
        field.addEventListener('change', () => {
            const errorMessageElement = field.nextElementSibling;
            if (field.value.trim() && errorMessageElement) {
                errorMessageElement.textContent = '';
            }
        });
    });
</script>
