<div class="verify-basic">
    <form action="{{ route('member.career_update', $member->id) }}" method="POST" id="careerInfoForm">
        @csrf
        <div class="verify-basic-set">
            <div>
                <h3>Career Details</h3>
                </br>
            </div>
            <div class="btn-box">
                <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
            </div>
        </div>
        <div class="row">
            <!-- Occupation and Sector Columns -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="occupation"><i class="fa fa-briefcase"></i> Occupation</label>
                    <select id="occupation" name="occupation" class="form-control">
                        <option value="" disabled @if(is_null($member->career) || !$member->career->occupation) selected @endif>Select</option>
                        @foreach ($occupation as $occupation)
                            <option value="{{$occupation->occupation_id}}" @if(!is_null($member->career) && $member->career->occupation == $occupation->occupation_id) selected @endif>
                                {{ $occupation->occupation }}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="sector"><i class="fa fa-industry"></i> Sector</label>
                    <select id="sector" name="sector" class="form-control">
                        <option value="" disabled @if(is_null($member->career) || !$member->career->sector_id) selected @endif>Select</option>
                        @foreach ($sector as $sector)
                            <option value="{{$sector->id}}" @if(!is_null($member->career) && $member->career->sector_id == $sector->id) selected @endif>
                                {{ $sector->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
            
            <!-- Company Department and Designation Columns -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="company_department"><i class="fa fa-building"></i> Company Department</label>
                    <input type="text" id="company_department" name="company_department" class="form-control" value="{{ $member->career->company_department ?? ""}}">
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="designation"><i class="fa fa-user-tie"></i> Designation</label>
                    <input type="text" id="designation" name="designation" class="form-control" value="{{ $member->career->designation ?? ""}}">
                    <small class="error-text text-danger"></small>
                </div>
            </div>

            <!-- Monthly Income and Transferable Job Fields -->
            <div class="col-lg-12">
                <div class="form-group">
                    <label for="monthly_income"><i class="fa fa-dollar-sign"></i> Monthly Income</label>
                    <input type="text" id="monthly_income" name="monthly_income" class="form-control" value="{{ $member->career->monthly_income ?? ""}}">
                    <small class="error-text text-danger"></small>
                </div>
                <div class="form-group">
                    <label for="transferable_job"><i class="fa fa-exchange-alt"></i> Transferable Job</label>
                    <select id="transferable_job" name="transferable_job" class="form-control">
                        <option value="" disabled @if(is_null($member->career) || !$member->career->transferable_job) selected @endif>Select</option>
                        <option value="1" {{ (isset($member->career->transferable_job) && $member->career->transferable_job == 1) ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ (isset($member->career->transferable_job) && $member->career->transferable_job == 0) ? 'selected' : '' }}>No</option>
                    </select>
                    <small class="error-text text-danger"></small>
                </div>
            </div>
        </div>
    </form>
</div>



<script>
    document.getElementById('careerInfoForm').addEventListener('submit', function (event) {
        event.preventDefault(); 
        let isValid = true;
    
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');
    
        const fields = [
            { id: 'occupation', message: 'Occupation is required' },
            { id: 'sector', message: 'Sector is required' },
            { id: 'monthly_income', message: 'Monthly income is required' },
            { id: 'transferable_job', message: 'Transferable job is required' },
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
    
    ['occupation', 'sector','monthly_income','transferable_job'].forEach(fieldId => {
        const field = document.getElementById(fieldId);
    
        field.addEventListener('input', () => {
            const errorMessageElement = field.nextElementSibling;
            if (field.value.trim() && errorMessageElement) {
                errorMessageElement.textContent = ''; 
            }
        });
    
        field.addEventListener('change', () => {
            const errorMessageElement = field.nextElementSibling;
            if (field.value.trim() && errorMessageElement) {
                errorMessageElement.textContent = ''; 
            }
        });
    });
</script>

