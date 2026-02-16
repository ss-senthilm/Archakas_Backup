@extends('app.layout')
@section('css')
    <style>
        .label-required:after {
            content: '*';
            color: red;
        }

        /* .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.50);
            transition: box-shadow 0.5s ease;
            cursor: pointer;
        } */

        .card {
            cursor: pointer;
            transition: all 0.5s ease-out;
            border-radius: 10px;

            &:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.50);
                /* box-shadow: var(--bs-shadow-lg); */
                transition: all 0.5s ease-in;
                transform: scale(1.02);

            }
        }
    </style>
@endsection
@section('content')
    <section id="service-provider-registration" class="section">
        @if(empty($onboardingRequest))
            <div id="OnboardingSelection" class="container">
                <div class="row gy-4 mt-1">
                    <div class="col-sm-12">
                        <h2 class="text-center">Select the type of Registration</h2>
                    </div>
                </div>

                <!-- ROW 1 (centered) -->
                <div class="row justify-content-center gy-4">
                    <div class="col-sm-3 text-center">
                        <div class="card" onclick="showForm('sivachariyar');">
                            <img class="card-img-top object-fit-cover" style="height:300px;"
                                src="{{ asset('img/sivachariyar.jpg') }}">
                            <div class="card-body">
                                <h6>Sivachariyar</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 text-center">
                        <div class="card" onclick="showForm('iyengar');">
                            <img class="card-img-top object-fit-cover" style="height:300px;"
                                src="{{ asset('img/iyengar.jpg') }}">
                            <div class="card-body">
                                <h6>Iyengar</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 text-center">
                        <div class="card" onclick="showForm('saurashtra brahmin');">
                            <img class="card-img-top object-fit-cover" style="height:300px;"
                                src="{{ asset('img/sourashtra_brahmin.jpg') }}">
                            <div class="card-body">
                                <h6>Saurashtra Brahmin</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ROW 2 (centered) -->
                <div class="row justify-content-center gy-4 mt-1">
                    <div class="col-sm-3 text-center">
                        <div class="card" onclick="showForm('other brahmin');">
                            <img class="card-img-top object-fit-cover" style="height:300px;"
                                src="{{ asset('img/other_brahmin.jpg') }}">
                            <div class="card-body">
                                <h6>Other Brahmin</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 text-center">
                        <div class="card" onclick="showForm('temple workers');">
                            <img class="card-img-top object-fit-cover" style="height:300px;"
                                src="{{ asset('img/Temple_Workers.png') }}">
                            <div class="card-body">
                                <h6>Temple workers</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 text-center">
                        <div class="card" onclick="showForm('general users');">
                            <img class="card-img-top object-fit-cover" style="height:300px;"
                                src="{{ asset('img/General_Users.png') }}">
                            <div class="card-body">
                                <h6>General Users</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="OnboardingForm" class="container d-none">
                <div class="row gy-4 mt-1">
                    <div class="offset-sm-3 col-sm-6">
                        <h4><span id="registrationType"></span> Registration</h4>
                        <p class="text-left">Fill the form below to register as a service provider.</p>
                        <form id="registrationForm" method="POST" action="{{ route('serviceproviders.store') }}">
                            @csrf
                            <input type="hidden" id="provider_type" name="provider_type" value="" />
                            <div class="form-group mb-3">
                                <label for="email" class="label-required">Email ID</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ auth()->user()->email }}" required>
                                <!-- <div class="alert alert-info mt-2">
                                    <strong>Info!</strong> Above email address should be a unregistered archakas, if the email address is already registered as archakas, please use another email address.</br>
                                    Default password for this email address will be set/reset to <strong>Archakas@123</strong>.
                                </div> -->
                            </div>
                            <div class="form-group mb-3">
                                <label for="photo" class="label-required">Photo</label>
                                <input type="file" class="form-control" id="photo" name="photo" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="name_as_per_institution" class="label-required">Name as per Institution / Full
                                    Name</label>
                                <input type="text" class="form-control" id="name_as_per_institution"
                                    name="name_as_per_institution" value="{{ auth()->user()->name }}" required />
                            </div>
                            <div class="form-group mb-3">
                                <label for="mobile_number" class="label-required">Mobile Number</label>
                                <input type="text" class="form-control" id="mobile_number" name="mobile_number"
                                    pattern="^[6-9][0-9]{9}$" required>
                            </div>
                            <div class="form-group mb-3" id="grandfather_name_div">
                                <label for="grandfather_name">GrandFather Name</label>
                                <input type="text" class="form-control" id="grandfather_name" name="grandfather_name">
                            </div>
                            <div class="form-group mb-3" id="father_name_div">
                                <label for="father_name">Father Name</label>
                                <input type="text" class="form-control" id="father_name" name="father_name">
                            </div>
                            <div class="form-group mb-3" id="mother_name_div">
                                <label for="mother_name">Mother Name</label>
                                <input type="text" class="form-control" id="mother_name" name="mother_name">
                            </div>
                            <div class="form-group mb-3 d-none" id="type_div">
                                <label for="type" id="service_type">Type</label>
                                {{-- <input type="text" class="form-control" id="type" name="type" required> --}}

                            </div>
                            <div class="form-group mb-3" id="birth_date_div">
                                <label for="birth_date">Date of Birth</label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date">
                            </div>
                            <div class="form-group mb-3">
                                <label for="aadhar_number">Aadhar Number</label>
                                <input type="text" class="form-control" id="aadhar_number" name="aadhar_number">
                            </div>
                            <div class="form-group mb-3">
                                <label for="aadhar_image">Aadhar Image</label>
                                <input type="file" class="form-control" id="aadhar_image" name="aadhar_image">
                            </div>
                            <div class="form-group mb-3 d-none" id="own_business_div">
                                <label for="own_business">Own Business</label>
                                <select name="own_business" id="own_business" class="form-select">
                                    <option value="">Select</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>

                             <!-- work type and work address -->
                            <div class="form-group mb-3 d-none" id="business_name_div">
                                <label for="business_name">Work Type</label>
                                <input type="text" class="form-control" id="business_name" name="business_name">
                            </div>
                            <div class="form-group mb-3 d-none" id="business_details_div">
                                <label for="business_details">Work Address</label>
                                <input type="text" class="form-control" id="business_details" name="business_details">
                            </div>
                            <!-- above two fields for temple workers only -->

                            <div class="form-group mb-3 d-none" id="business_name_div">
                                <label for="business_name">Business Name</label>
                                <input type="text" class="form-control" id="business_name" name="business_name">
                            </div>
                            <div class="form-group mb-3 d-none" id="business_details_div">
                                <label for="business_details">Business Details</label>
                                <input type="text" class="form-control" id="business_details" name="business_details">
                            </div>
                            <div class="form-group mb-3 d-none" id="business_photo_div">
                                <label for="business_photo">Business Photo</label>
                                <input type="file" class="form-control" id="business_photo" name="business_photo">
                            </div>
                            <div class="form-group mb-3 d-none" id="business_related_video_div">
                                <label for="business_related_video">Business Related Video (Max 10MB & MP4 Format)</label>
                                <input type="file" class="form-control" id="business_related_video"
                                    name="business_related_video">
                            </div>
                            <div class="form-group mb-3 d-none" id="gst_number_div">
                                <label for="gst_number">GST Number</label>
                                <input type="text" class="form-control" id="gst_number" name="gst_number">
                            </div>
                            <div class="form-group mb-3 d-none" id="business_started_year_div">
                                <label for="business_started_year">Business Started Year</label>
                                <input type="text" class="form-control" id="business_started_year" name="business_started_year"
                                    pattern="^[1|2][0-9]{4}$">
                            </div>
                            <div class="form-group mb-3 d-none" id="door_delivery_div">
                                <label for="door_delivery">Door Delivery</label>
                                <select name="door_delivery" id="door_delivery" class="form-select">
                                    <option value="">Select</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            <div class="form-group mb-3" id="origin_details_div">
                                <label for="origin_details">Your origin details</label>
                                <textarea id="origin_details" name="origin_details" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label for="door_number">Door Number</label>
                                <input type="text" class="form-control" id="door_number" name="door_number">
                            </div>
                            <div class="form-group mb-3">
                                <label for="street_name">Street Name</label>
                                <input type="text" class="form-control" id="street_name" name="street_name">
                            </div>
                            <div class="form-group mb-3">
                                <label for="nearby_landmark">Nearby Landmark</label>
                                <input type="text" class="form-control" id="nearby_landmark" name="nearby_landmark">
                            </div>
                            <div class="form-group mb-3">
                                <label for="district_ward">District / Ward</label>
                                <input type="text" class="form-control" id="district_ward" name="district_ward">
                            </div>
                            <div class="form-group mb-3">
                                <label for="village_city">City / Village</label>
                                <input type="text" class="form-control" id="village_city" name="village_city">
                            </div>
                            <div class="form-group mb-3">
                                <label for="pincode" class="label-required">Pincode</label>
                                <input type="text" class="form-control" id="pincode" name="pincode">
                            </div>
                            {{-- <div class="form-group mb-3">
                                <label for="postbox_number">Postbox Number</label>
                                <input type="text" class="form-control" id="postbox_number" name="postbox_number">
                            </div> --}}
                            <div class="form-group mb-3" id="institution_name_and_city_div">
                                <label for="institution_name_and_city">Institution Name and City</label>
                                <input type="text" class="form-control" id="institution_name_and_city"
                                    name="institution_name_and_city">
                            </div>
                            <div class="form-group mb-3" id="institution_address_div">
                                <label for="institution_address">Institution Address</label>
                                <textarea class="form-control" id="institution_address" name="institution_address"
                                    rows="3"></textarea>
                            </div>
                            <div class="form-group mb-3" id="institution_studies_start_year_div">
                                <label for="institution_studies_start_year">Institution Studies Start Year</label>
                                <input type="text" class="form-control" id="institution_studies_start_year"
                                    name="institution_studies_start_year" pattern="^[1|2][0-9]{4}$">
                            </div>
                            <div class="form-group mb-3" id="institution_studies_completed_year_div">
                                <label for="institution_studies_completed_year">Institution Studies Completed Year</label>
                                <input type="text" class="form-control" id="institution_studies_completed_year"
                                    name="institution_studies_completed_year" pattern="^[1|2][0-9]{4}$">
                            </div>
                            <div class="form-group mb-3" id="institute_certificate_div">
                                <label for="institute_certificate">Institution Certificate (If any)</label>
                                <input type="file" class="form-control" id="institute_certificate" name="institute_certificate">
                            </div>
                            <div class="form-group mb-3" id="gurunathar_name_div">
                                <label for="gurunathar_name">Gurunathar Name</label>
                                <input type="text" class="form-control" id="gurunathar_name" name="gurunathar_name">
                            </div>
                            <div class="form-group mb-3" id="gurunathar_contact_number_div">
                                <label for="gurunathar_contact_number">Gurunathar Contact Number</label>
                                <input type="text" class="form-control" id="gurunathar_contact_number"
                                    name="gurunathar_contact_number" pattern="^[6-9][0-9]{9}$">
                            </div>
                            {{-- <div class="form-group mb-3">
                                <label for="academic_year" class="label-required">Academic Year</label>
                                <input type="text" class="form-control" id="academic_year" name="academic_year" required>
                            </div> --}}
                            <div class="form-group mb-3" id="permanent_appointment_details_in_temple_and_years_div">
                                <label for="permanent_appointment_details_in_temple_and_years">Permanent Appointment Details in
                                    Temple and Years</label>
                                <input type="text" class="form-control" id="permanent_appointment_details_in_temple_and_years"
                                    name="permanent_appointment_details_in_temple_and_years">
                            </div>
                            <div class="form-group mb-3" id="temporary_appointment_details_in_temple_and_years_div">
                                <label for="temporary_appointment_details_in_temple_and_years">Temporary Appointment Details in
                                    Temple and Years</label>
                                <input type="text" class="form-control" id="temporary_appointment_details_in_temple_and_years"
                                    name="temporary_appointment_details_in_temple_and_years">
                            </div>
                            <div class="form-group mb-3" id="recruitment_details_nithya_naimithya_temple_urchava_pooja_div">
                                <label for="recruitment_details_nithya_naimithya_temple_urchava_pooja">Recruitment Details of
                                    Nithya Naimithya Pooja, Temple Urchava Pooja etc.</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="nithya_pooja"
                                        value="Nithya Pooja">
                                    <label class="form-check-label" for="nithya_pooja">Nithya Pooja</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="naimithya_pooja"
                                        value="Naimithya Pooja">
                                    <label class="form-check-label" for="naimithya_pooja">Naimithya Pooja</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="suba_kariyangal"
                                        value="Suba Kariyangal">
                                    <label class="form-check-label" for="suba_kariyangal">Suba Kariyangal</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]"
                                        id="sri_ganapathy_homa" value="Sri Ganapathy Homa">
                                    <label class="form-check-label" for="sri_ganapathy_homa">Sri Ganapathy Homa</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="gruha_pravesha"
                                        value="Gruha Pravesha">
                                    <label class="form-check-label" for="gruha_pravesha">Gruha Pravesha</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]"
                                        id="santhi_parikara_homa" value="Santhi Parikara Homa">
                                    <label class="form-check-label" for="santhi_parikara_homa">Santhi Parikara Homa</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]"
                                        id="sri_sudharsana_homa" value="Sri Sudharsana Homa">
                                    <label class="form-check-label" for="sri_sudharsana_homa">Sri Sudharsana Homa</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="kunbabishekam"
                                        value="Kunbabishekam">
                                    <label class="form-check-label" for="kunbabishekam">Kunbabishekam</label>
                                </div>
                                <div class="form-check" id="chandi_homa_div">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="chandi_homa"
                                        value="Chandi Homa">
                                    <label class="form-check-label" for="chandi_homa">Chandi Homa</label>
                                </div>
                                <div class="form-check" id="manthi_homa_div">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="manthi_homa"
                                        value="Manthi Homa">
                                    <label class="form-check-label" for="manthi_homa">Manthi Homa</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]"
                                        id="swathi_thirukalyana_urchavam" value="Swathi Thirukalyana Urchavam">
                                    <label class="form-check-label" for="swathi_thirukalyana_urchavam">Swathi Thirukalyana
                                        Urchavam</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]"
                                        id="thirumana_nigazhchi" value="Thirumana Nigazhchi">
                                    <label class="form-check-label" for="thirumana_nigazhchi">Thirumana Nigazhchi</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="jothidam"
                                        value="Jothidam">
                                    <label class="form-check-label" for="jothidam">Jothidam</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="silpa_sasthiram"
                                        value="Silpa Sasthiram">
                                    <label class="form-check-label" for="silpa_sasthiram">Silpa Sasthiram</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="vasthu_sasthiram"
                                        value="Vasthu Sasthiram">
                                    <label class="form-check-label" for="vasthu_sasthiram">Vasthu Sasthiram</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="others"
                                        value="Others">
                                    <label class="form-check-label" for="others">Others</label>
                                </div>
                                {{-- <input type="text" class="form-control"
                                    id="recruitment_details_nithya_naimithya_temple_urchava_pooja"
                                    name="recruitment_details_nithya_naimithya_temple_urchava_pooja" required> --}}
                            </div>
                            <div class="form-group mb-3" id="feedback_div">
                                <label for="feedback">Feedback</label>
                                <textarea name="feedback" class="form-control" id="feedback" rows="3"></textarea>
                            </div>
                            <div class="form-group mb-3 d-none" id="other_details_div">
                                <label for="other_recruitment_details">Other Details (eg:Moolavar/Urchavar Alangaram, Santhana
                                    Kaapu Analgaram, Including Ganapathi Homam, All parikarams, Kumbabishekam & all poojas,
                                    other specialities, astrology, any other missed specialities)</label>
                                <textarea name="other_recruitment_details" class="form-control" id="other_recruitment_details"
                                    rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <input type="reset" name="reset" value="Reset" class="btn btn-warning reset-btn">
                                <input type="submit" name="submit" value="Submit" class="btn btn-primary submit-btn">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="container">
                <div class="row gy-4 mt-4">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <h6>Your onboarding request is in progress or you have already onboarded.</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
@section('js')
    <script>
        $(document).ready(function () {

            $('#registrationForm').submit(function (event) {
                event.preventDefault(); // Prevent the default form submission
                var formData = new FormData(this);
                $.ajax({
                    url: "{{route('serviceproviders.store')}}", // Your endpoint to handle the upload
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        Swal.fire({
                            icon: "success",
                            title: "Congratulations!",
                            html: '<p>Your onboard request has been successfully submitted!<br>You will get a confirmation mail, once you are approved by the admin.</p>',
                            footer: '<a href="/" class="btn btn-primary">Home</a>',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            backdrop: true,
                            showCancelButton: false,
                            showConfirmButton: false,
                        });
                    }, error: function (xhr) {
                        errorResponse = xhr.responseJSON.errors;
                        // Append the message
                        errorTitle = '<p>' + xhr.responseJSON.message + '</p>';

                        errorMsg = '<ul>';
                        // Parse and append errors
                        $.each(xhr.responseJSON.errors, function (key, value) {
                            errorMsg += '<li>' + value + '</li>';
                        });
                        errorMsg += '</ul>';

                        Swal.fire({
                            icon: "error",
                            title: errorTitle,
                            // text: errorMsg,
                            html: errorMsg,
                            // footer: '<a href="#">Why do I have this issue?</a>'
                        });
                    }
                });
            });
        });

        // const fetchProducts = () => {
        //     $.ajax({
        //         url: '/api/serviceproviders',
        //         method: 'GET',
        //         success: (response) => {
        //             $('#productList').empty();
        //             response.forEach(product => {
        //                 $('#productList').append(`<li>${product.name} - $${product.price}</li>`);
        //             });
        //         }
        //     });
        // };

        document.getElementById('photo').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const reader = new FileReader();

    reader.onload = function (event) {
        const preview = document.getElementById('previewImage');
        preview.src = event.target.result;
        preview.style.display = 'block';
    };

    if (file) {
        reader.readAsDataURL(file);
    }
});


        function showForm(type) {
            $("#registrationType").html(type);
            $("#provider_type").val(type);
            if (type == 'sivachariyar') {
                // $("#service_type").html("Gothiram / Soothiram");
                // $("#type_div").removeClass("d-block");
                // $("#type_div").addClass("d-none");
                $("#service_type").html("Gothiram / Soothiram");
                // $("#type_div").append('<div class="form-check"><input class="form-check-input" type="radio" name="service_type" id="vadakalai" value="Vadakalai"><label class="form-check-label" for="vadakalai">Vadakalai</label></div>');
                // $("#type_div").append('<div class="form-check"><input class="form-check-input" type="radio" name="service_type" id="vadakalai" value="Thenkalai"><label class="form-check-label" for="thenkalai">Thenkalai</label></div>');
                // $("#type_div").append('<div class="form-check"><input class="form-check-input" type="radio" name="service_type" id="vaikanasam" value="Vaikanasam"><label class="form-check-label" for="vaikanasam">Vaikanasam</label></div>');
                // $("#type_div").append('<div class="form-check"><input class="form-check-input" type="radio" name="service_type" id="pancharathram" value="Pancharathram"><label class="form-check-label" for="pancharathram">Pancharathram</label></div>');
                $("#type_div").append('<input class="form-control" type="text" name="service_type" value="" placeholder="eg: Jumbo Maharishi, Koundinya, Bharadwaja, etc.">');
                $("#type_div").removeClass("d-none");
                $("#type_div").addClass("d-block");
                // $('#service_type').attr('required', true);;
                $('#mother_name_div').removeClass("d-none");
                $('#mother_name_div').addClass("d-block");
                // $('#mother_name').attr('required', true);
                $("#OnboardingSelection").fadeOut(500, function () {
                    $("#OnboardingForm").removeClass('d-none').hide().fadeIn(500);
                });
            } else if (type == 'iyengar') {
                $("#service_type").html("Iyengar Type");
                $("#type_div").append('<div class="form-check"><input class="form-check-input" type="radio" name="service_type" id="vadakalai" value="Vadakalai"><label class="form-check-label" for="vadakalai">Vadakalai</label></div>');
                $("#type_div").append('<div class="form-check"><input class="form-check-input" type="radio" name="service_type" id="vadakalai" value="Thenkalai"><label class="form-check-label" for="thenkalai">Thenkalai</label></div>');
                $("#type_div").append('<div class="form-check"><input class="form-check-input" type="radio" name="service_type" id="vaikanasam" value="Vaikanasam"><label class="form-check-label" for="vaikanasam">Vaikanasam</label></div>');
                $("#type_div").append('<div class="form-check"><input class="form-check-input" type="radio" name="service_type" id="pancharathram" value="Pancharathram"><label class="form-check-label" for="pancharathram">Pancharathram</label></div>');
                $("#type_div").removeClass("d-none");
                $("#type_div").addClass("d-block");
                // $('#service_type').attr('required', true);
                $('#mother_name_div').removeClass("d-none");
                $('#mother_name_div').addClass("d-block");
                // $('#mother_name').attr('required', true);
                $('#origin_details_div').removeClass("d-block");
                $('#origin_details_div').addClass("d-none");
                // $('#origin_details').removeAttr('required');
                $("#manthi_homa_div").removeClass("d-block");
                $("#manthi_homa_div").addClass("d-none");
                $("#chandi_homa_div").removeClass("d-block");
                $("#chandi_homa_div").addClass("d-none");
                $("#OnboardingSelection").fadeOut(500, function () {
                    $("#OnboardingForm").removeClass('d-none').hide().fadeIn(500);
                });
            } else if (type == 'saurashtra brahmin') {
                // $("#service_type").html("Gothiram / Soothiram");
                $("#type_div").removeClass("d-block");
                $("#type_div").addClass("d-none");
                // $('#service_type').removeAttr('required');
                $('#mother_name_div').removeClass("d-block");
                $('#mother_name_div').addClass("d-none");
                // $('#mother_name').removeAttr('required');
                $('#grandfather_name_div').removeClass("d-block");
                $('#grandfather_name_div').addClass("d-none");
                // $('#grandfather_name').removeAttr('required');
                $('#gurunathar_name_div').removeClass("d-block");
                $('#gurunathar_name_div').addClass("d-none");
                // $('#gurunathar_name').removeAttr('required');
                $('#gurunathar_contact_number_div').removeClass("d-block");
                $('#gurunathar_contact_number_div').addClass("d-none");
                // $('#gurunathar_contact_number').removeAttr('required');
                $("#institution_name_and_city_div").removeClass("d-block");
                $("#institution_name_and_city_div").addClass("d-none");
                // $("#institution_name_and_city").removeAttr('required');
                $("#institution_address_div").removeClass("d-block");
                $("#institution_address_div").addClass("d-none");
                // $("#institution_address").removeAttr('required');
                $("#institution_studies_start_year_div").removeClass("d-block");
                $("#institution_studies_start_year_div").addClass("d-none");
                // $("#institution_studies_start_year").removeAttr('required');
                $("#institution_studies_completed_year_div").removeClass("d-block");
                $("#institution_studies_completed_year_div").addClass("d-none");
                // $("#institution_studies_completed_year").removeAttr('required');
                $("#institute_certificate_div").removeClass("d-block");
                $("#institute_certificate_div").addClass("d-none");
                $("#recruitment_details_nithya_naimithya_temple_urchava_pooja_div").removeClass("d-block");
                $("#recruitment_details_nithya_naimithya_temple_urchava_pooja_div").addClass("d-none");
                $("#OnboardingSelection").fadeOut(500, function () {
                    $("#OnboardingForm").removeClass('d-none').hide().fadeIn(500);
                });
            } else if (type == 'other brahmin') {
                // $("#service_type").html("Gothiram / Soothiram");
                $("#type_div").removeClass("d-block");
                $("#type_div").addClass("d-none");
                // $('#service_type').removeAttr('required');
                // $('#own_business').attr('required', true);
                $('#own_business_div').removeClass("d-none");
                $('#own_business_div').addClass("d-block");
                $('#business_name_div').removeClass("d-none");
                $('#business_name_div').addClass("d-block");
                // $('#business_name').attr('required', true);
                $('#business_details_div').removeClass("d-none");
                $('#business_details_div').addClass("d-block");
                // $('#business_details').attr('required', true);
                $('#business_photo_div').removeClass("d-none");
                $('#business_photo_div').addClass("d-block");
                // $('#business_photo').attr('required', true);
                $('#business_related_video_div').removeClass("d-none");
                $('#business_related_video_div').addClass("d-block");
                // $('#business_related_video').attr('required', true);
                $('#gst_number_div').removeClass("d-none");
                $('#gst_number_div').addClass("d-block");
                // $('#gst_number').attr('required', true);
                $('#business_started_year_div').removeClass("d-none");
                $('#business_started_year_div').addClass("d-block");
                // $('#business_started_year').attr('required', true);
                $('#door_delivery_div').removeClass("d-none");
                $('#door_delivery_div').addClass("d-block");
                // $('#door_delivery').attr('required', true);
                $('#origin_details_div').removeClass("d-block");
                $('#origin_details_div').addClass("d-none");
                // $('#origin_details').removeAttr('required');
                $('#mother_name_div').removeClass("d-block");
                $('#mother_name_div').addClass("d-none");
                // $('#mother_name').removeAttr('required');
                $('#grandfather_name_div').removeClass("d-block");
                $('#grandfather_name_div').addClass("d-none");
                // $('#grandfather_name').removeAttr('required');
                $('#gurunathar_name_div').removeClass("d-block");
                $('#gurunathar_name_div').addClass("d-none");
                // $('#gurunathar_name').removeAttr('required');
                $('#gurunathar_contact_number_div').removeClass("d-block");
                $('#gurunathar_contact_number_div').addClass("d-none");
                // $('#gurunathar_contact_number').removeAttr('required');
                $("#institution_name_and_city_div").removeClass("d-block");
                $("#institution_name_and_city_div").addClass("d-none");
                // $("#institution_name_and_city").removeAttr('required');
                $("#institution_address_div").removeClass("d-block");
                $("#institution_address_div").addClass("d-none");
                // $("#institution_address").removeAttr('required');
                $("#institution_studies_start_year_div").removeClass("d-block");
                $("#institution_studies_start_year_div").addClass("d-none");
                $("#institution_studies_completed_year_div").removeClass("d-block");
                $("#institution_studies_completed_year_div").addClass("d-none");
                $("#institute_certificate_div").removeClass("d-block");
                $("#institute_certificate_div").addClass("d-none");
                $("#recruitment_details_nithya_naimithya_temple_urchava_pooja_div").removeClass("d-block");
                $("#recruitment_details_nithya_naimithya_temple_urchava_pooja_div").addClass("d-none");
                $("#OnboardingSelection").fadeOut(500, function () {
                    $("#OnboardingForm").removeClass('d-none').hide().fadeIn(500);
                });
            } else if (type == 'Temple workers') {

                
                $(
                    '#type_div, #father_name_div, #mother_name_div, #grandfather_name_div, #gurunathar_name_div, #gurunathar_contact_number_div, #birth_date_div,' +
                    '#institution_name_and_city_div, #institution_address_div, #institution_studies_start_year_div,' +
                    '#institution_studies_completed_year_div, #institute_certificate_div,' +
                    '#recruitment_details_nithya_naimithya_temple_urchava_pooja_div,' +
                    '#origin_details_div, #manthi_homa_div, #chandi_homa_div,' +
                    '#business_details_div, #business_photo_div, #business_related_video_div,' +
                    '#gst_number_div, #business_started_year_div, #door_delivery_div,' +
                    '#permanent_appointment_details_in_temple_and_years_div,' +
                    '#temporary_appointment_details_in_temple_and_years_div,' +
                    '#feedback_div'
                ).removeClass('d-block').addClass('d-none');

                
                $('#name_div, #email_div, #password_div, #mobile_number_div')
                    .removeClass('d-none').addClass('d-block');

                // ✅ Show ADDRESS fields
                $('#door_no_div, #street_div, #city_div, #pincode_div, #business_name_div, #business_details_div')
                    .removeClass('d-none').addClass('d-block');

                // ✅ Show ID & PHOTO
                $('#photo_div, #aadhar_number_div, #aadhar_photo_div')
                    .removeClass('d-none').addClass('d-block');

                // ✅ Show BUSINESS fields (only required ones)
                $('#business_type_div, #business_details_div')
                    .removeClass('d-none').addClass('d-block');

                $("#OnboardingSelection").fadeOut(500, function () {
                    $("#OnboardingForm").removeClass('d-none').hide().fadeIn(500);
                });

            } else if (type == 'general users') {

                // Hide provider specific fields
                $("#type_div").addClass("d-none");

                $('#father_name_div, #mother_name_div, #grandfather_name_div, #gurunathar_name_div, #gurunathar_contact_number_div, #birth_date_div')
                    .removeClass("d-block").addClass("d-none");

                $("#institution_name_and_city_div, #institution_address_div, #institution_studies_start_year_div, #institution_studies_completed_year_div")
                    .removeClass("d-block").addClass("d-none");

                $("#institute_certificate_div, #recruitment_details_nithya_naimithya_temple_urchava_pooja_div")
                    .removeClass("d-block").addClass("d-none");

                $("#origin_details_div, #own_business_div, #business_name_div, #business_details_div, #business_photo_div")
                    .removeClass("d-block").addClass("d-none");

                $("#business_related_video_div, #gst_number_div, #business_started_year_div, #door_delivery_div, #permanent_appointment_details_in_temple_and_years_div, #temporary_appointment_details_in_temple_and_years_div, #feedback_div")
                    .removeClass("d-block").addClass("d-none");

                $("#manthi_homa_div, #chandi_homa_div").removeClass("d-block").addClass("d-none");

                // ✅ Show ONLY General User fields
                $('#name_div, #email_div, #password_div, #mobile_number_div')
                    .removeClass("d-none").addClass("d-block");

                $('#door_no_div, #street_div, #city_div, #pincode_div')
                    .removeClass("d-none").addClass("d-block");

                $('#aadhar_number_div, #aadhar_photo_div')
                    .removeClass("d-none").addClass("d-block");

                $("#OnboardingSelection").fadeOut(500, function () {
                    $("#OnboardingForm").removeClass('d-none').hide().fadeIn(500);
                });
            }
        }
    </script>
@endsection