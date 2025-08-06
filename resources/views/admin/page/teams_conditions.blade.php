@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<div class="row">
			<div class="col-xl-8 mx-auto">
				<div class="card">
					<div class="card-header px-4 py-3">
						<h5 class="mb-0">Update Teams And Conditions</h5>
					</div>
					@php
					    $teams_conditions = App\Models\User::where('id',1)->first();
					@endphp
					<div class="card-body p-4">
						<form class="row g-3 needs-validation" action="{{ route('teams_conditions.update') }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT') 
                            <div class="col-md-12">
                                <label for="bsValidation3" class="form-label">Teams And Conditions</label>
                                <textarea name="teams_conditions" class="editor" rows="6">
                                  {{ $teams_conditions->teams_conditions }}
                                </textarea>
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

<script src="https://cdn.ckeditor.com/4.11.3/standard/ckeditor.js"></script>

<script>
    // Normal ckEditor example code
    var elements = CKEDITOR.document.find( '.editor' ),
        i = 0,
        element;
    while (( element = elements.getItem( i++ ) )) {
        CKEDITOR.replace( element );
    }
    
    // Inline ckEditor example code
    var elements = CKEDITOR.document.find( '.inlineEditor' ),
        i = 0,
        element;
    while (( element = elements.getItem( i++ ) )) {
        CKEDITOR.inline( element );
    }
    
    // CkEditor custom toolbar example
    var elements = CKEDITOR.document.find( '.customToolbarEditor' ),
        i = 0,
        element;
    while (( element = elements.getItem( i++ ) )) {
      CKEDITOR.replace(element, {
        skin: 'moono',
        enterMode: CKEDITOR.ENTER_BR,
        shiftEnterMode:CKEDITOR.ENTER_P,
        toolbar: [
          { name: 'basicstyles', groups: [ 'basicstyles' ], items: [ 'Bold', 'Italic', 'Underline', 'StrikeThrough', "-", 'TextColor', 'BGColor' ] },
          { name: 'styles', items: [ 'Format', 'Font', 'FontSize' ] },
          { name: 'scripts', items: [ 'Subscript', 'Superscript' ] },
          { name: 'justify', groups: [ 'blocks', 'align' ], items: [ 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
          { name: 'paragraph', groups: [ 'list', 'indent' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
          { name: 'links', items: [ 'Link', 'Unlink' ] },
          { name: 'insert', items: [ 'Image'] },
          { name: 'spell', items: [ 'jQuerySpellChecker' ] },
          { name: 'table', items: [ 'Table' ] }
        ],
      });
    }
</script>

@endsection