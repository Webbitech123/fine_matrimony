@extends('admin.layout.app')
@section('content')
    <!--start page wrapper -->
    <div class="page-wrapper">
        <div class="page-content">
            <div class="row">
                <div class="col-xl-8 mx-auto">
                    <div class="card">
                        <div class="card-header px-4 py-3">
                            <h5 class="mb-0">Dashboard Settings</h5>
                        </div>
                        @php
                            $header = App\Models\User::where('id', 1)->first();
                        @endphp
                        <div class="card-body p-4">
                            <form class="row g-3 needs-validation" action="{{ route('dashboard_settings.update') }}"
                                method="POST" novalidate>
                                @csrf
                                @method('PUT')

                                <!-- Display Daily Matches Toggle -->
                                <div class="col-md-12">
                                    <label class="form-label">Display Daily Matches</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="display_daily_matches"
                                            id="display_daily_matches" value="1"
                                            {{ $settings->display_daily_matches ? 'checked' : '' }}>
                                        <label class="form-check-label" for="display_daily_matches">
                                            {{ $settings->display_daily_matches ? 'ON' : 'OFF' }}
                                        </label>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary px-4">Update Settings</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    </div>
    <!--end page wrapper -->


    <script src="<?php echo url(''); ?>/dashboard/assets/plugins/validation/jquery.validate.min.js"></script>
    <script src="<?php echo url(''); ?>/dashboard/assets/plugins/validation/validation-script.js"></script>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function() {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }

                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
@endsection
