@extends('frontend.app.layout')
@section('content')

<section class="page-title" style="background-image: url(<?php echo url(''); ?>/frontend/images/webimages/sub-banner.png);">

    <div class="container">
        <div class="content-box clearfix text-center">
            <div class="title-box">
                <h1>Search Your Partners Here</h1>

            </div>
            
        </div>
    </div>
</section>



<section class="designe-process-two">
    <div class="auto-container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="tabs-box tabsss">
                    <div class="tab-btn-box centred">
                        <ul class="tab-btns tab-buttons clearfix">
                            <li class="tab-btn active-btn" data-tab="#tab-1"><i class="fa fa-filter"></i> Advanced Search</li>
                        </ul>
                    </div>
                    <div class="tabs-content">
                        <div class="tab active-tab" id="tab-1">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 content-column contact-sectionss-1">
                                    <div class="content-box">

                                        <div class="contact-form-area">

                                            <div class="form-inner">
                                                
                                                @php
                                                    $caste_id = old('caste_id', ''); 
                                                    $sub_caste_id = old('sub_caste_id', '');
                                                    $state_id = old('state_id', '');
                                                    $city_id = old('city_id', '');
                                                @endphp
                                                
                                                
                                                <form action="{{ route('member.listing') }}" method="get" class="default-form">
                                                    <div class="row">

                                                        <div class="col-lg-2 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Age from</label>
                                                                <input type="number" name="age_from" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Age to </label>
                                                                <input type="number" name="age_to" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Member Id</label>
                                                                <input type="text" name="member_code" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Marital Status </label>
                                                                @php $marital_statuses = \App\Models\MaritalStatus::all(); @endphp
                                                                <select name="marital_status" class="form-control" data-live-search="true">
                                                                    <option value="">Select One</option>
                                                                    @foreach ($marital_statuses as $marital_status)
                                                                        <option value="{{$marital_status->id}}">{{$marital_status->name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Religion</label>
                                                                @php $religions = \App\Models\Religion::all(); @endphp
                                                                <select name="religion_id" id="religion_id" class="form-control" data-live-search="true" >
                                                                    <option value="">Choose One</option>
                                                                    @foreach ($religions as $religion)
                                                                        <option value="{{ $religion->id }}"> {{ $religion->name }} </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Caste </label>
                                                                <select name="caste_id" id="caste_id" class="form-control" data-live-search="true" >
                                                                    <option value="">Select One</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Subcaste</label>
                                                                <select name="sub_caste_id" id="sub_caste_id" class="form-control" data-live-search="true">
                                                                    <option value="">Select One</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Occupation</label>
                                                                <?php $occupation = \App\Models\Occupation::get(); ?>
                                                                <select id="profession" name="profession" class="form-control" data-live-search="true">
                                                                    <option value="0" selected>Doesn't matter</option>
                                                                    @foreach($occupation as $education) 
                                                                     <option value="{{ $education->occupation_id }}">{{ $education->occupation }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Education</label>
                                                                <?php $education = \App\Models\Degree::get(); ?>
                                                                <select id="education" name="education" class="form-control" data-live-search="true">
                                                                    <option value="0" selected>Doesn't matter</option>
                                                                    @foreach($education as $education) 
                                                                     <option value="{{ $education->degree_id }}">{{ $education->degree_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Min Height</label>
                                                                <input type="number" name="min_height" class="form-control" min="0" step="0.01"  >
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Max Height</label>
                                                                <input type="number" name="max_height" class="form-control" min="0" step="0.01"   >
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>Country</label>
                                                                @php $countries = \App\Models\Country::where('status',1)->get(); @endphp
                                                                <select name="country_id" id="country_id" class="form-control" data-live-search="true" >
                                                                    <option value="">Select One</option>
                                                                    @foreach ($countries as $country)
                                                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>State</label>
                                                                <select name="state_id" id="state_id" class="form-control" data-live-search="true" >

                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                            <div class="form-group">
                                                                <label>City</label>
                                                                <select name="city_id" id="city_id" class="form-control" data-live-search="true" >

                                                                </select>
                                                            </div>
                                                        </div>



                                                        <div class="col-lg-12 col-md-12 col-sm-12 column">
                                                            <div class="form-group message-btn centred">
                                                                <button type="submit" class="theme-btn-two btn-welcome" name="submit-form">Search</button>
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
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .toast.toast-success {
        background-color: #266f26 !important;
        opacity:1 !important;
    }
    .toast.toast-error {
        background-color: #b50415 !important;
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
$(document).ready(function() {
    get_castes_by_religion();
    get_sub_castes_by_caste();
    get_states_by_country();
    get_cities_by_state()
});

// Get Castes and Subcastes
function get_castes_by_religion() {
    var religion_id = $('#religion_id').val();
    $.post('{{ route('castes.get_caste_by_religion') }}', {
        _token: '{{ csrf_token() }}',
        religion_id: religion_id
    }, function(data) {
        $('#caste_id').html(null);
        $('#caste_id').append($('<option>', {
            value: '',
            text: 'Choose One'
        }));
        for (var i = 0; i < data.length; i++) {
            $('#caste_id').append($('<option>', {
                value: data[i].id,
                text: data[i].name
            }));
        }
        $("#caste_id > option").each(function() {
            if (this.value == '{{ $caste_id }}') {
                $("#caste_id").val(this.value).change();
            }
        });
        $('.selectpicker').selectpicker('refresh');

        get_sub_castes_by_caste();
    });
}

function get_sub_castes_by_caste() {
    var caste_id = $('#caste_id').val();
    $.post('{{ route('sub_castes.get_sub_castes_by_religion') }}', {
        _token: '{{ csrf_token() }}',
        caste_id: caste_id
    }, function(data) {
        $('#sub_caste_id').html(null);
        $('#sub_caste_id').append($('<option>', {
            value: '',
            text: 'Choose One'
        }));
        for (var i = 0; i < data.length; i++) {
            $('#sub_caste_id').append($('<option>', {
                value: data[i].id,
                text: data[i].name
            }));
        }
        $("#sub_caste_id > option").each(function() {
            if (this.value == '{{ $sub_caste_id }}') {
                $("#sub_caste_id").val(this.value).change();
            }
        });
        $('.selectpicker').selectpicker('refresh');
    });
}

$('#religion_id').on('change', function() {
    get_castes_by_religion();
});

$('#caste_id').on('change', function() {
    get_sub_castes_by_caste();
});

// Get Countries and States
function get_states_by_country() {
    var country_id = $('#country_id').val();
    $.post('{{ route('states.get_state_by_country') }}', {
        _token: '{{ csrf_token() }}',
        country_id: country_id
    }, function(data) {
        $('#state_id').html(null);
        $('#state_id').append($('<option>', {
            value: '',
            text: 'Choose One'
        }));
        for (var i = 0; i < data.length; i++) {
            $('#state_id').append($('<option>', {
                value: data[i].id,
                text: data[i].name
            }));
        }
        $("#state_id > option").each(function() {
            if (this.value == '{{ $state_id }}') {
                $("#state_id").val(this.value).change();
            }
        });

        $('.selectpicker').selectpicker('refresh');

        get_cities_by_state();
    });
}

function get_cities_by_state() {
    var state_id = $('#state_id').val();
    $.post('{{ route('cities.get_cities_by_state') }}', {
        _token: '{{ csrf_token() }}',
        state_id: state_id
    }, function(data) {
        $('#city_id').html(null);
        $('#city_id').append($('<option>', {
            value: '',
            text: 'Choose One'
        }));
        for (var i = 0; i < data.length; i++) {
            $('#city_id').append($('<option>', {
                value: data[i].id,
                text: data[i].name
            }));
        }
        $("#city_id > option").each(function() {
            if (this.value == '{{ $city_id }}') {
                $("#city_id").val(this.value).change();
            }
        });
        $('.selectpicker').selectpicker('refresh');
    });
}

$('#country_id').on('change', function() {
    get_states_by_country();
});

$('#state_id').on('change', function() {
    get_cities_by_state();
});
</script>


@endsection