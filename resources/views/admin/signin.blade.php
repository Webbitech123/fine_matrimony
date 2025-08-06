<!doctype html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="<?php echo url(''); ?>/dashboard/img/favicon.png" type="image/png" />
	<!--plugins-->
	<link href="<?php echo url(''); ?>/dashboard/assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
	<link href="<?php echo url(''); ?>/dashboard/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
	<link href="<?php echo url(''); ?>/dashboard/assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
	<!-- loader-->
	<link href="<?php echo url(''); ?>/dashboard/assets/css/pace.min.css" rel="stylesheet" />
	<script src="<?php echo url(''); ?>/dashboard/assets/js/pace.min.js"></script>
	<!-- Bootstrap CSS -->
	<link href="<?php echo url(''); ?>/dashboard/assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo url(''); ?>/dashboard/assets/css/bootstrap-extended.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
	<link href="<?php echo url(''); ?>/dashboard/assets/css/app.css" rel="stylesheet">
	<link href="<?php echo url(''); ?>/dashboard/assets/css/icons.css" rel="stylesheet">
    
	<title>Matrimony</title>
</head>

<body class="">
	<!--wrapper-->
	<div class="wrapper" style="background: url(<?php echo url(''); ?>/dashboard/img/bg.jpg);height: 100vh; width:100%; background-size: cover !important;background-repeat: no-repeat !important;background-position: center !important; display:flex; justify-content:center; align-items:center;">
		<div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7 col-lg-5 col-xxl-5">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="p-4">
                                <div class="mb-3 text-center">
                                    <img src="<?php echo url(''); ?>/frontend/images/webimages/profile/fine-logo.png" width="200" alt="" />
                                </div>
                                <br>

                                @if (session('error'))
                                    <div id="dangerAlert" class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                    <script>
                                        setTimeout(function() {
                                            $('#dangerAlert').fadeOut('fast');
                                        }, 3000); 
                                    </script>
                                @endif

                                @if(session('success'))
                                    <div id="successAlert" class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                
                                    <script>
                                        setTimeout(function() {
                                            $('#successAlert').fadeOut('fast');
                                        }, 3000); 
                                    </script>
                                @endif
                                
                                <div class="form-body">
                                    <form class="row g-3" method="POST" action="{{ route('admin.login') }}">
                                        @csrf
                                        <div class="col-12">
                                            <label for="inputEmailAddress" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" placeholder="example@user.com" name="email" value="{{ old('email') }}" required>
                                        </div>
                                        <div class="col-12">
                                            <label for="inputChoosePassword" class="form-label">Password</label>
                                            <div class="input-group" id="show_hide_password">
                                                <input type="password" class="form-control border-end-0" placeholder="Enter Password" name="password" required> <a href="javascript:;" class="input-group-text bg-transparent"><i class='bx bx-hide'></i></a>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-primary" style="background: #2bace2;border-color: #2bace2;">Sign up</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                
    
                            </div>
                        </div>
                    </div>
                </div>
             </div>
            <!--end row-->
        </div>
	</div>
	<!--end wrapper-->
	<!-- Bootstrap JS -->
	<script src="<?php echo url(''); ?>/dashboard/assets/js/bootstrap.bundle.min.js"></script>
	<!--plugins-->
	<script src="<?php echo url(''); ?>/dashboard/assets/js/jquery.min.js"></script>
	<script src="<?php echo url(''); ?>/dashboard/assets/plugins/simplebar/js/simplebar.min.js"></script>
	<script src="<?php echo url(''); ?>/dashboard/assets/plugins/metismenu/js/metisMenu.min.js"></script>
	<script src="<?php echo url(''); ?>/dashboard/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
	<!--Password show & hide js -->
	<script>
		$(document).ready(function () {
			$("#show_hide_password a").on('click', function (event) {
				event.preventDefault();
				if ($('#show_hide_password input').attr("type") == "text") {
					$('#show_hide_password input').attr('type', 'password');
					$('#show_hide_password i').addClass("bx-hide");
					$('#show_hide_password i').removeClass("bx-show");
				} else if ($('#show_hide_password input').attr("type") == "password") {
					$('#show_hide_password input').attr('type', 'text');
					$('#show_hide_password i').removeClass("bx-hide");
					$('#show_hide_password i').addClass("bx-show");
				}
			});
		});
	</script>
	<!--app JS-->
	<script src="<?php echo url(''); ?>/dashboard/assets/js/app.js"></script>
</body>


<!-- Mirrored from codervent.com/rocker/demo/vertical/auth-basic-signup.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 24 Oct 2024 05:36:12 GMT -->
</html>