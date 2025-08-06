@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<div class="row">
			<div class="col-xl-8 mx-auto">
				<div class="card">
					<div class="card-header px-4 py-3">
						<h5 class="mb-0">Add New Happy Story</h5>
					</div>
					<div class="card-body p-4">
						<form class="row g-3 needs-validation" action="{{ route('happy-stories.store') }}" method="POST" enctype='multipart/form-data' novalidate>
						    @csrf
							<div class="col-md-6">
								<label for="bsValidation1" class="form-label">Couple Name</label>
								<input type="text" class="form-control" id="bsValidation1" name="name" placeholder="John Jenifer" required>
								<div class="invalid-feedback">
									Please provide a couple name.
								  </div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation3" class="form-label">Couple Image</label>
								<input type="file" class="form-control" id="bsValidation3" name="image" placeholder="image" required>
								<div class="invalid-feedback">
									Please choose a image.
								  </div>
							</div>
							<div class="col-md-12">
                                <label for="bsValidation4" class="form-label">Description</label>
                                <textarea class="form-control" id="bsValidation4" name="description" rows="3" placeholder="Enter the description here" required></textarea>
                                <div class="invalid-feedback">
                                    Please provide a description in details.
                                </div>
                            </div>
							<div class="col-md-12">
								<div class="d-md-flex d-grid align-items-center gap-3">
									<button type="submit" class="btn btn-primary px-4">Submit</button>
								</div>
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
		(function () {
		  'use strict'

		  // Fetch all the forms we want to apply custom Bootstrap validation styles to
		  var forms = document.querySelectorAll('.needs-validation')

		  // Loop over them and prevent submission
		  Array.prototype.slice.call(forms)
			.forEach(function (form) {
			  form.addEventListener('submit', function (event) {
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