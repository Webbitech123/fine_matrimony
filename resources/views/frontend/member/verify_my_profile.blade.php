@extends('frontend.app.layout')
@section('content')

<style>
    .login-page {
        padding: 60px 0px;
        background:#efefef;
    }

    .login-page .login-detail {
        box-shadow: 0px 5px 16px 0px #080F340F;
        border-radius: 15px;
        background:white;
    }

    .login-page .login-detail .login-left {
        background: var(--style-2, linear-gradient(111deg, #29abe2 -1.4%, #00425E 91.89%));
        border-radius: 15px 0px 0px 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    .login-page .login-detail .login-right {
        padding: 25px;
    }

    .login-page .login-detail .login-right .form-label {
        color: #29abe2;
    }

    .login-page .login-detail .login-right .form-control {
        padding: 8px;
    }

    .login-page .login-detail .login-right .login-title {
        font-size: 25px;
        font-weight: 700;
        line-height: 32.55px;
        letter-spacing: 0.07em;
        text-align: left;
        text-transform: uppercase;
        background: linear-gradient(111.43deg, #29abe2 -1.4%, #00425E 91.89%);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent !important;
    }
</style>
<style type="text/css">
    .main-menu .navigation > li > a{
        text-transform: unset !important;
        color: #000;
    }
    .main-header .outer-container{
        position: unset;
    }
    .main-header.home-1 .menu-area .mobile-nav-toggler .icon-bar{
        background: #000;
    }
    @media only screen and (min-width: 1200px) and (max-width: 1300px) {
    .main-menu .navigation > li {
        margin: 0px 10px;
    }
    .header-dashboard{
        padding: 35px 0px 0px 18px;
    }
        .sticky-header .main-menu .navigation > li > a {
        padding: 30px 9px !important;
    }
    .header-dashboard .header-account .box-avatar{
        margin-right: 10px;
    }
}
    @media only screen and (min-width: 1301px) and (max-width: 1400px) { 

 .main-menu .navigation > li {
        margin: 0px 16px;
    }
        .sticky-header .main-menu .navigation > li > a {
        padding: 30px 16px !important;
    }
    .header-dashboard{
        padding: 35px 0px 0px 18px;
    }
}
</style>

<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
    <div class="container">
        <div class="row">

            <div class="col-lg-3 sidebarss-stic">
                @include('frontend.inc.sidebar')

            </div>
            <div class="col-lg-6">


                <div class="main-content-seg radius">

                    <div class="verify-se-my-prof">
                        <H3> Upload Your ID Proof</H3>

                        <p>Upload documents to verify your identity with information such as your name & date of birth.</p>
                    </div>
                    
                    
                    @php $member = \App\Models\User::find(Auth::user()->id); @endphp
                    
                   
                    

                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 content-column contact-sectionss-1">
                            <div class="content-box">

                                <div class="verify-basic mt-3">

                                    <div class="form-inner">
                                        <form method="post" action="{{ route('member.id_proof_update', $member->id) }}" class="default-form" id="idVerificationInfoForm" enctype="multipart/form-data">
                                            @csrf 
                                            <div class="row align-items-center">
                                                <!-- Id Proof Type -->
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="id_proof_type"><i class="fa fa-id-badge"></i> Id Proof Type</label>
                                                        <select id="id_proof_type" name="id_proof_type" class="form-control">
                                                            <option value="" disabled {{ empty($member->id_proof_type) ? 'selected' : '' }}>Select Id Proof Type</option>
                                                            <option value="Aadhar card" {{ isset($member->id_proof_type) && $member->id_proof_type == 'Aadhar card' ? 'selected' : '' }}>Aadhar card</option>
                                                            <option value="Driving licence" {{ isset($member->id_proof_type) && $member->id_proof_type == 'Driving licence' ? 'selected' : '' }}>Driving licence</option>
                                                            <option value="Pan card" {{ isset($member->id_proof_type) && $member->id_proof_type == 'Pan card' ? 'selected' : '' }}>Pan card</option>
                                                        </select>
                                                        <small class="error-text text-danger"></small>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-6">
                                                    
                                                </div>
                                        
                                                <!-- Front Image -->
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="front_photo"><i class="fa fa-file-image"></i> Front Image</label>
                                                        <input type="file" id="front_photo" name="front_photo" class="form-control">
                                                        <small class="error-text text-danger"></small>
                                                        @if(!empty($member->front_photo)) 
                                                            <img src="{{ url('id_proof_images/'.$member->front_photo) }}" alt="Front Image" class="img-thumbnail mb-2 mt-2" width="100">
                                                        @endif
                                                    </div>
                                                </div>
                                        
                                                <!-- Back Image -->
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="back_photo"><i class="fa fa-file-image"></i> Back Image</label>
                                                        <input type="file" id="back_photo" name="back_photo" class="form-control">
                                                        <small class="error-text text-danger"></small>
                                                        @if(!empty($member->back_photo)) 
                                                            <img src="{{ url('id_proof_images/'.$member->back_photo) }}" alt="Back Image" class="img-thumbnail mb-2 mt-2" width="100">
                                                        @endif
                                                    </div>
                                                </div>
                                        
                                                <!-- Submit Button -->
                                                <div class="col-lg-12">
                                                    <div class="verify-basic-set">
                                                        <div class="btn-box d-flex justify-content-end">
                                                            <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>




                </div>



</div>
           
            <div class="col-lg-3 sidebarss-stic">
                @include('frontend.inc.sidebar2')
            </div>
        </div>
</section>


<style>
    .toast.toast-success {
        background-color: #266f26 !important;
        opacity:1 !important;
    }
</style>

<!-- Include jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Toastr CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    @if (session('error'))
        toastr.error("{{ session('error') }}", "Error", { 
            timeOut: 7000, 
            closeButton: true, 
            progressBar: true 
        });
    @endif

    @if (session('success'))
        toastr.success("{{ session('success') }}", "Success", { 
            timeOut: 7000, 
            closeButton: true, 
            progressBar: true 
        });
    @endif

    @if (session('info'))
        toastr.info("{{ session('info') }}", "Info", { 
            timeOut: 7000, 
            closeButton: true, 
            progressBar: true 
        });
    @endif

    @if (session('warning'))
        toastr.warning("{{ session('warning') }}", "Warning", { 
            timeOut: 7000, 
            closeButton: true, 
            progressBar: true 
        });
    @endif
});
</script>


<script>
    document.getElementById('idVerificationInfoForm').addEventListener('submit', function (event) {
        event.preventDefault(); // Prevent default form submission
        let isValid = true;

        // Clear previous error messages
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');

        // Check for already uploaded images
        const existingFrontPhoto = {{ !empty($member->front_photo) ? 'true' : 'false' }};
        const existingBackPhoto = {{ !empty($member->back_photo) ? 'true' : 'false' }};

        // Define fields to validate
        const fields = [
            { id: 'id_proof_type', message: 'Type is required' },
        ];

        // Conditionally add image fields to validation
        if (!existingFrontPhoto) {
            fields.push({ id: 'front_photo', message: 'Front image is required' });
        }
        if (!existingBackPhoto) {
            fields.push({ id: 'back_photo', message: 'Back image is required' });
        }

        // Validate each field
        fields.forEach(field => {
            const input = document.getElementById(field.id);
            if (!input.value.trim()) {
                isValid = false;
                input.nextElementSibling.textContent = field.message;
            }
        });

        // If the form is valid, submit it
        if (isValid) {
            this.submit();
        }
    });

    // Add input/change event listeners to clear error messages dynamically
    const fields = [
        'id_proof_type', 'front_photo', 'back_photo',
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





@endsection