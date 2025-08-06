@include('frontend.inc.header')

<body class="boxed_wrapper">
    <!-- <div class="preloader"></div> -->

    @include('frontend.inc.navbar')


    @yield('content')


    @include('frontend.inc.footer')

    <script src="<?php echo url(''); ?>/frontend/js/jquery.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/popper.min.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/bootstrap.min.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/owl.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/wow.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/validation.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/jquery.fancybox.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/appear.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/scrollbar.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/fancybox.min.js"></script>
    <script src="<?php echo url(''); ?>/frontend/js/tilt.jquery.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- main-js -->
    <script src="<?php echo url(''); ?>/frontend/js/script.js"></script>
    <script type="text/javascript">
    $(function() {
        $('#id_date_of_birth').change(function() {
            var date = $(this).val();
            console.log(date, 'change')
        });
    });
    </script>

    <script type="text/javascript">
    $(".toggle-passwords").click(function() {

        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });
    </script>

    <script type="text/javascript">
    $(".toggle-password").click(function() {

        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });
    </script>
    <script type="text/javascript">
    function validateForm(form) {
        console.log("checkbox checked is ", form.terms.checked);
        if (!form.terms.checked) {
            document.getElementById('agree_chk_error').style.visibility = 'visible';
            return false;
        } else {
            document.getElementById('agree_chk_error').style.visibility = 'hidden';
            return true;
        }
    }
    </script>

    <script>
if($('.accordion-box').length){
    $(".accordion-box").on('click', '.acc-btn', function() {

        var target = $(this).parents('.accordion');

        if($(this).hasClass('active')!==true){
            $('.accordion .acc-btn').removeClass('active');
        }

        if ($(this).next('.acc-content').is(':visible')){
            return false;
        }else{
            $(this).addClass('active');
            $('.accordion').removeClass('active-block');
            $('.accordion .acc-content').slideUp(300);
            target.addClass('active-block');
            $(this).next('.acc-content').slideDown(300);
        }
    });
}
</script>
</body>

</html>
