@extends('frontend.app.layout')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">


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
                
                @php
                    $base_url = config('app.url'); 
                    $member = \App\Models\User::find(Auth::user()->id); 
                    $default_photo = ($member->member && $member->member->gender == '2') 
                    ? $base_url . '/default_images/female.png' 
                    : $base_url . '/default_images/male.png';
                    
                    $profile_photo = auth()->user() && auth()->user()->photo 
                                    ? $base_url . '/profile_images/' . auth()->user()->photo 
                                    : $default_photo;
                @endphp

                <div class="main-profile">
                    <div class="main-img-set">
                        <a href="{{ $profile_photo }}" data-fancybox="gallery"><img src="{{ $profile_photo }}" alt="Profile Photo" id="profileImage"></a>
                        <div class="main-names">
                            <h3>{{ auth()->user()->name }}</h3>
                            <h5>ID : {{ auth()->user()->user_unique_id }}</h5>
                        </div>
                        <div class="icons-editeds">
                            <a href="javascript:void(0);" onclick="document.getElementById('profile-image-upload').click();">
                                <i class="fa fa-pencil-alt"></i> 
                            </a>
                            <!-- Hidden file input for uploading a single image -->
                            <input type="file" id="profile-image-upload" name="profile_image" style="display:none" accept="image/*" onchange="submitImageFormProfile()">
                        </div>
                    </div>
                </div>
                <div class="main-content-seg">

                    <div class="main-images-upload-profile">
                        <a href="javascript:void(0);" onclick="document.getElementById('image-upload').click();">
                            <i class="fa fa-images"></i> Add Gallery
                        </a>
                        <!-- Hidden file input for uploading multiple images -->
                        <input type="file" id="image-upload" name="images[]" style="display:none" multiple onchange="submitImageForm()">
                    </div>
                    
                    @php $images = App\Models\Upload::where('type', 'gallery')->where('user_id', auth()->user()->id)->get(); @endphp
                    
                    <div class="profile-horscope">
                        <div class="row" id="image-gallery">
                            @foreach($images as $image)
                                <div class="col-lg-4 marg-btm-20" id="image-{{ $image->id }}">
                                   <div class="img-box">
                                       <a href="{{ url('' . $image->image_path) }}" data-fancybox="gallery"> <img src="{{ url('' . $image->image_path) }}" alt="Image" style="width: 100%; height: auto;"></a>
                                   </div>
                                    <button class="delete-image-btn" data-id="{{ $image->id }}" onclick="deleteImage({{ $image->id }})"><i class="fa fa-trash" aria-hidden="true"></i>&nbsp;Delete</button>
                                </div>
                            @endforeach
                        </div>
                    </div>

<hr class="mb-5">

                    <div class="main-images-upload-profile">
                        <a href="javascript:void(0);" onclick="document.getElementById('horoscope-upload').click();">
                            <i class="fa fa-images"></i> Add Horoscope
                        </a>
                        <!-- Hidden file input for uploading multiple images -->
                        <input type="file" id="horoscope-upload" name="horoscope[]" style="display:none" multiple onchange="submitImageForm2()">
                    </div>
                    @php $horoscope_images = App\Models\Upload::where('type', 'horoscope')->where('user_id', auth()->user()->id)->get(); @endphp
                    
                    
                    
                    <div class="profile-horscope">
                        <div class="row" id="horoscope-gallery">
                            @foreach($horoscope_images as $image)
                                <div class="col-lg-4 marg-btm-20" id="image-{{ $image->id }}">
                                   <div class="horoscope-img">
                                        <a href="{{ url('' . $image->image_path) }}" data-fancybox="gallery1"><img src="{{ url('' . $image->image_path) }}" alt="Image" style="width: 100%; height: auto;"></a>
                                   </div>
                                    <button class="delete-image-btn" data-id="{{ $image->id }}" onclick="deleteImage({{ $image->id }})"><i class="fa fa-trash" aria-hidden="true"></i>&nbsp;Delete</button>
                                </div>
                            @endforeach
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
function submitImageFormProfile() {
    const fileInput = document.getElementById('profile-image-upload');
    if (fileInput.files.length === 0) {
        alert('Please select an image before uploading.');
        return;
    }

    // Show confirmation alert
    if (!confirm('Are you sure you want to update your profile image?')) {
        fileInput.value = ''; // Reset the input
        return;
    }

    const formData = new FormData();
    formData.append('profile_image', fileInput.files[0]);

    // Use the route name (update with your correct route name)
    const updateProfileImageUrl = "{{ route('profile.image.upload') }}";

    fetch(updateProfileImageUrl, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Use Toastr to show a success message
                toastr.success("Profile image has been updated successfully.", "Success", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });

                // Update the profile image preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(fileInput.files[0]);
            } else {
                toastr.error("Failed to update profile image. Please try again.", "Error", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error("An error occurred while updating the profile image.", "Error", {
                timeOut: 7000,
                closeButton: true,
                progressBar: true
            });
        });
}
</script>

<script>
    const imageUploadUrl = @json(route('gallery.update')); // URL for image upload
    const imageUploadUrlHoroscope = @json(route('horoscope.update')); // URL for image upload
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const appUrl = @json(env('APP_URL')); // Get the APP_URL from the environment

    function submitImageForm() {
        let formData = new FormData();
        let imageFiles = document.getElementById('image-upload').files;


        for (let i = 0; i < imageFiles.length; i++) {
            formData.append('images[]', imageFiles[i]);  
        }


        let xhr = new XMLHttpRequest();
        xhr.open('POST', imageUploadUrl, true);


        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

        xhr.onload = function() {
            if (xhr.status === 200) {
                let response = JSON.parse(xhr.responseText);
                if (response.status) {
                    // Display the uploaded images
                    displayUploadedImages(response.data); 
                    toastr.success("Gallery images have been updated successfully.", "Success", {
                        timeOut: 7000,
                        closeButton: true,
                        progressBar: true
                    });
                } else {
                    toastr.error("Failed to upload images", "Error", {
                        timeOut: 7000,
                        closeButton: true,
                        progressBar: true
                    });
                }
            } else {
                toastr.error("Failed to upload images", "Error", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            }
        };
        xhr.send(formData);
    }

    function displayUploadedImages(images) {
        const galleryContainer = document.getElementById('image-gallery');

        images.forEach(image => {
            let imageElement = document.createElement('div');
            imageElement.classList.add('col-lg-4', 'marg-btm-20');
            imageElement.id = 'image-' + image.id;

            let img = document.createElement('img');

            img.src = appUrl + '/gallery_images/' + image.name;
            img.alt = image.name;
            img.style.width = '100%';
            img.style.height = 'auto';

            let deleteButton = document.createElement('button');
            deleteButton.classList.add('delete-image-btn');
            deleteButton.textContent = 'Delete';
            deleteButton.onclick = function() { deleteImage(image.id); };

            imageElement.appendChild(img);
            imageElement.appendChild(deleteButton);

            galleryContainer.appendChild(imageElement);
        });
    }
    
    function submitImageForm2() {
        let formData = new FormData();
        let imageFiles = document.getElementById('horoscope-upload').files;


        for (let i = 0; i < imageFiles.length; i++) {
            formData.append('horoscope[]', imageFiles[i]);  // 'horoscope[]' allows multiple files
        }


        let xhr = new XMLHttpRequest();
        xhr.open('POST', imageUploadUrlHoroscope, true);


        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

        xhr.onload = function() {
            if (xhr.status === 200) {
                let response = JSON.parse(xhr.responseText);
                if (response.status) {
                    // Display the uploaded images
                    displayUploadedImages2(response.data); 
                    toastr.success("Horoscope images have been updated successfully.", "Success", {
                        timeOut: 7000,
                        closeButton: true,
                        progressBar: true
                    });
                } else {
                    toastr.error("Failed to upload images", "Error", {
                        timeOut: 7000,
                        closeButton: true,
                        progressBar: true
                    });
                }
            } else {
                toastr.error("Failed to upload images", "Error", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            }
        };
        xhr.send(formData);
    }
    
    function displayUploadedImages2(images) {
        const galleryContainer = document.getElementById('horoscope-gallery');

        images.forEach(image => {
            let imageElement = document.createElement('div');
            imageElement.classList.add('col-lg-4', 'marg-btm-20');
            imageElement.id = 'image-' + image.id;

            let img = document.createElement('img');

            img.src = appUrl + '/horoscope_images/' + image.name;
            img.alt = image.name;
            img.style.width = '100%';
            img.style.height = 'auto';

            let deleteButton = document.createElement('button');
            deleteButton.classList.add('delete-image-btn');
            deleteButton.textContent = 'Delete';
            deleteButton.onclick = function() { deleteImage(image.id); };

            imageElement.appendChild(img);
            imageElement.appendChild(deleteButton);

            galleryContainer.appendChild(imageElement);
        });
    }

    function deleteImage(imageId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const userId = @json(auth()->user()->id);  
    
        const deleteUrl = @json(route('image.delete'));  
    
        $.ajax({
            url: deleteUrl,
            type: 'DELETE',
            data: {
                image_id: imageId,
                user_id: userId,
                _token: csrfToken  
            },
            success: function(response) {
                if (response.status) {
                    const imageElement = document.getElementById('image-' + imageId);
                    if (imageElement) {
                        imageElement.remove();  
                    }
                    toastr.success(response.message, "Success", { 
                        timeOut: 7000, 
                        closeButton: true, 
                        progressBar: true 
                    });
                } else {
                    toastr.error(response.message, "Error", { 
                        timeOut: 7000, 
                        closeButton: true, 
                        progressBar: true 
                    });
                }
            },
            error: function() {
                toastr.error('Failed to delete the image.', "Error", { 
                    timeOut: 7000, 
                    closeButton: true, 
                    progressBar: true 
                });
            }
        });
    }


</script>



@endsection