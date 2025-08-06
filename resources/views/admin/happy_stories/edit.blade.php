@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<div class="row">
			<div class="col-xl-8 mx-auto">
				<div class="card">
					<div class="card-header px-4 py-3">
						<h5 class="mb-0">Edit Happy Story</h5> 
					</div> 
					<div class="card-body p-4">
						<form class="row g-3 needs-validation" action="{{ route('happy-stories.update', $happy_stories->id) }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT') 
                            <input type="hidden" name="happy_story_id" value="{{ $happy_stories->id }}"> 
                            <div class="col-md-6">
                                <label for="bsValidation1" class="form-label">Couple Name</label>
                                <input type="text" class="form-control" id="bsValidation1" name="name" value="{{ $happy_stories->name }}" placeholder="Silver" required>
                                <div class="invalid-feedback">
                                    Please provide a couple name.
                                </div>
                            </div> 
                        
                            <div class="col-md-6">
                                <label for="bsValidation3" class="form-label">Couple Image</label>
                                <input type="file" class="form-control" id="bsValidation3" name="image">
                                @if($happy_stories->image)
                                    <img src="{{ url('happy_story_image/' . $happy_stories->image) }}" alt="Couple Image" style="max-width: 100px; margin-top: 10px;">
                                @endif
                                <div class="invalid-feedback">
                                    Please choose an image.
                                </div>
                            </div>
                        
                            <!-- Add additional fields as required -->
                            <div class="col-md-12">
                                <label for="bsValidation4" class="form-label">Description</label>
                                <textarea class="form-control" id="bsValidation4" name="description" rows="3" placeholder="Enter description here" required>{{ $happy_stories->description }}</textarea>
                                <div class="invalid-feedback">
                                    Please provide a description.
                                </div>
                            </div>

                            <!-- Submit Button -->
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