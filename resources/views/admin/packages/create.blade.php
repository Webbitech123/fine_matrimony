@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<div class="row">
			<div class="col-xl-8 mx-auto">
				<div class="card">
					<div class="card-header px-4 py-3">
						<h5 class="mb-0">Add New Package</h5>
					</div>
					<div class="card-body p-4">
						<form class="row g-3 needs-validation" action="{{ route('packages.store') }}" method="POST" enctype='multipart/form-data' novalidate>
						    @csrf
							<div class="col-md-6">
								<label for="bsValidation1" class="form-label">package Name</label>
								<input type="text" class="form-control" id="bsValidation1" name="name" placeholder="Silver" required>
								<div class="invalid-feedback">
									Please provide a package name.
								  </div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation2" class="form-label">Price</label>
								<input type="number" class="form-control" id="bsValidation2" name="price" placeholder="2999" value="Deo" required>
								<div class="invalid-feedback">
									Please provide a package price
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation3" class="form-label">Package Image</label>
								<input type="file" class="form-control" id="bsValidation3" name="image" placeholder="image" required>
								<div class="invalid-feedback">
									Please choose a image.
								  </div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation4" class="form-label">Validity For(Days)</label>
								<input type="number" class="form-control" id="bsValidation4" name="validity" placeholder="90" required>
								<div class="invalid-feedback">
									Please provide a total validity days.
								  </div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">Express Interest</label>
								<input type="number" class="form-control" id="bsValidation5" name="express_interest" placeholder="10" required>
								<div class="invalid-feedback">
									Please provide express interest count.
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">Contact View</label>
								<input type="number" class="form-control" id="bsValidation5" name="contact_view" placeholder="10" required>
								<div class="invalid-feedback">
									Please provide contact view count.
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">Daily Contact View</label>
								<input type="number" class="form-control" id="bsValidation5" name="daily_contact_view" placeholder="2" required>
								<div class="invalid-feedback">
									Please provide daily contact view count.
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">Horoscope View</label>
								<input type="number" class="form-control" id="bsValidation5" name="horoscope_view" placeholder="5" required>
								<div class="invalid-feedback">
									Please provide horoscope view count.
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">Gallery Image View</label>
								<input type="number" class="form-control" id="bsValidation5" name="gallery_image_view" placeholder="5" required>
								<div class="invalid-feedback">
									Please provide gallery image view count.
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">Auto Profile Match</label>
								<select id="bsValidation11" class="form-select" name="auto_profile_match" required>
									<option selected disabled value>Choose...</option>
									<option value="1">Yes</option>
									<option value="0">No</option>
								</select>
								<div class="invalid-feedback">
									Please select a option.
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