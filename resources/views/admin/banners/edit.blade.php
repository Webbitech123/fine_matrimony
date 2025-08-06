<div class="modal-header">
    <h5 class="modal-title" id="bannerModalLabel">Edit Banner</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="countryForm" action="{{ route('banners.update', $banners->id) }}" method="POST" enctype="multipart/form-data">
    <div class="modal-body">
        <input name="_method" type="hidden" value="PATCH">
        @csrf
        <div class="mb-3">
            <label for="banner_link" class="form-label">Banner Link</label>
            <input type="text" class="form-control" id="banner_link" name="banner_link" value="{{ $banners->banner_link }}" placeholder="https://example.com">
        </div>
        
        <div class="mb-3">
            <!-- Image Upload Field -->
            <input type="file" name="image" class="form-control" id="banner-image-upload" accept="image/*" />
            <br>
            
            <!-- Display Existing Image if Available -->
            @if(!empty($banners->image))
                <img id="current-banner-image" src="{{ url('banner_image/' . $banners->image) }}" alt="Current Image" style="max-width: 100%; height: 115px; margin-bottom: 17px;" />
            @endif
            
            <!-- Image Preview for New Upload -->
            <img id="new-banner-image-preview" src="" alt="New Image Preview" style="display: none; max-width: 100%; height: 115px; margin-bottom: 17px;" />
            
            <!-- jQuery (Make sure it’s not loaded multiple times) -->
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
            
            <!-- Script to Show Image Preview and Hide Current Image -->
            <script>
                $(document).ready(function () {
                    $('#banner-image-upload').on('change', function(event) {
                        var imagePreview = $('#new-banner-image-preview');
                        var currentImage = $('#current-banner-image');
                        var file = event.target.files[0];
            
                        if (file) {
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                imagePreview.attr('src', e.target.result);
                                imagePreview.show();
                                currentImage.hide(); // Hide the current image
                            }
                            reader.readAsDataURL(file);
                        } else {
                            imagePreview.hide();
                            currentImage.show(); // Show the current image if no new file is selected
                        }
                    });
                });
            </script>
        </div>
        
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="" disabled selected>Select status</option>
                <option value="1" {{ $banners->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $banners->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form> 