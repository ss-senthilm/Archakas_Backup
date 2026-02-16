@extends('app.layout')
@section('css')
    <style>
        .image-container {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            /* 👈 THIS makes it zoom out */
        }

        .upload-button {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        .upload-button input {
            display: none;
        }


        /* .modal.right .modal-dialog {
                    position: fixed;
                    right: 0;
                    top: 0;
                    bottom: 0;
                    margin: 0;
                    width: 30%;
                    transform: translateX(100%);
                    transition: transform 0.3s ease-out;
                }

                .modal.right .modal-dialog.show {
                    transform: translateX(0);
                } */
        /* @media screen and (min-width: 1400px) {
                    .modal-dialog {
                        margin-right: 0 !important;
                        margin-top: 0 !important;
                    }
                } */

        .modal-right {
            max-width: 100vw;
            margin: 0;
            height: 100vh;
        }

        .modal-right .modal-content {
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .modal {
            padding: 0 !important;
        }

        @media only screen and (min-width: 768px) {
            .modal-right {
                max-width: 50vw !important;
                margin-left: auto;
            }
        }

        .modal-dialog-slideout {
            min-height: 100%;
            margin: 0 0 0 auto;
            background: #fff;
        }

        .modal.fade .modal-dialog.modal-dialog-slideout {
            -webkit-transform: translate(100%, 0)scale(1);
            transform: translate(100%, 0)scale(1);
        }

        .modal.fade.show .modal-dialog.modal-dialog-slideout {
            -webkit-transform: translate(0, 0);
            transform: translate(0, 0);
            display: flex;
            align-items: stretch;
            -webkit-box-align: stretch;
            height: 100%;
        }

        .modal.fade.show .modal-dialog.modal-dialog-slideout .modal-body {
            overflow-y: auto;
            overflow-x: hidden;
        }

        .modal-dialog-slideout .modal-content {
            border: 0;
        }

        /* .modal-dialog-slideout .modal-header, */
        .modal-dialog-slideout .modal-footer {
            height: 4rem;
            display: block;
        }
    </style>
@endsection
@section('content')
    <section id="admin" class="section" style="font-size:0.9em">
        <div class="container pt-2">
            @if (auth()->check() && auth()->user()->is_admin == 1)
                <div class="row gy-4 mt-1">
                    <div class="col-sm-8">
                        <h6 class="mb-4 mt-2">Onboard Request ID: {{$onbRequests[0]->id}} (Requested on :
                            {{date('d-M-Y H:i:s', strtotime($onbRequests[0]->created_at))}})
                        </h6>
                    </div>
                    <div class="col-sm-4">
                        <div class="btn-group float-md-end justify-content-center" role="group">
                            <a class="btn btn-sm btn-primary" id="editRecord" href="#"
                                data-url="{{ route('serviceprovider.admin_editing', ['id' => $onbRequests[0]->id]) }}"><i
                                    class="bi bi-pencil-square"></i> Edit</a>
                            <a class="btn btn-sm btn-secondary" href="{{ route('admin_onboarding') }}"><i
                                    class="bi bi-list-task"></i> Pending Onboarding List</a>
                        </div>
                    </div>
                </div>
                @if(session('success'))
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        </div>
                    </div>
                @endif
                <div class="row">
                    <div class="col-sm-3">
                        <div class="card">
                            <div class="image-container bg-dark">
                                <img src="@if ($onbRequests[0]->photo != null)
                                    {{ route('serviceprovider.image', ['id' => $onbRequests[0]->id]) }}
                                 @else
                                            {{ asset('img/person.jpg') }}
                                         @endif" alt="Card image" class="profile-img">

                                <label class="upload-button">
                                    Upload
                                    <input type="file" name="photo" id="photo" accept="image/*"
                                        onchange="uploadPhoto('{{ $onbRequests[0]->id }}')">
                                </label>
                            </div>

                            <div class="card-body mt-1 mb-0 pt-1 pb-0">
                                <h4 class="text-center">{{$onbRequests[0]->provider_type}}</h4>
                                <div class="fw-bold">
                                    <span class="text-secondary">Name:</span> {{$onbRequests[0]->provider->name ?? "N/A"}}</br>
                                    <span class="text-secondary">Email:</span>
                                    {{$onbRequests[0]->provider->email ?? "N/A"}}</br>
                                    <span class="text-secondary">Mobile:</span> {{$onbRequests[0]->mobile_number}}</br>
                                    <span class="text-secondary">DOB:</span>
                                    @if ($onbRequests[0]->birth_date != "N/A"){{ \Carbon\Carbon::parse($onbRequests[0]->birth_date)->format('d-M-Y')}}
                                    ({{ \Carbon\Carbon::parse($onbRequests[0]->birth_date)->age }} years) @endif</br>
                                    <span class="text-secondary">Aadhar Number:</span>
                                    {{$onbRequests[0]->aadhar_number ?? "N/A"}}</br>
                                </div>
                            </div>
                        </div>
                        @if ($onbRequests[0]->institute_certificate != '')
                            <div class="row mt-2">
                                <div class="col-sm-12">
                                    <a href="{{ route('serviceprovider.certificate', ['id' => $onbRequests[0]->id]) }}"
                                        class="btn btn-outline-info w-100 btn-md" target="_blank"><i
                                            class="bi bi-box-arrow-down"></i> Certificate</a>
                                </div>
                            </div>
                            {{-- @else
                            <div class="row mt-2">
                                <div class="col-sm-12 text-center">
                                    <h4>
                                        <div class="badge text-bg-secondary">Certificate not available</div>
                                    </h4>
                                </div>
                            </div> --}}
                        @endif
                        @if ($onbRequests[0]->aadhar_image != '')
                            <div class="row mt-2">
                                <div class="col-sm-12">
                                    <a href="{{ route('serviceprovider.aadhar', ['id' => $onbRequests[0]->id]) }}"
                                        class="btn btn-outline-info w-100 btn-md" target="_blank"><i
                                            class="bi bi-box-arrow-down"></i> Aadhar File</a>
                                </div>
                            </div>
                            {{-- @else
                            <div class="row mt-2">
                                <div class="col-sm-12 text-center">
                                    <h4>
                                        <div class="badge text-bg-secondary">Aadhar file not available</div>
                                    </h4>
                                </div>
                            </div> --}}
                        @endif

                        @if ($onbRequests[0]->business_photo != '')
                            <div class="row mt-2">
                                <div class="col-sm-12">
                                    <a href="{{ route('serviceprovider.business_photo', ['id' => $onbRequests[0]->id]) }}"
                                        class="btn btn-outline-info w-100 btn-md" target="_blank"><i
                                            class="bi bi-box-arrow-down"></i> Business Photo</a>
                                </div>
                            </div>
                            {{-- @else
                            <div class="row mt-2">
                                <div class="col-sm-12 text-center">
                                    <h4>
                                        <div class="badge text-bg-secondary">Business photo not available</div>
                                    </h4>
                                </div>
                            </div> --}}
                        @endif
                    </div>
                    <div class="col-sm-9">
                        <table class="table table-striped table-bordered table-sm w-100" id="onboarding_request">
                            <caption>Onboarding Request</caption>
                            <thead>
                                {{-- <tr>
                                    <td width="60%">Service Type</td>
                                    <td width="40%">{{$onbRequests[0]->provider_type}}</td>
                                </tr>
                                <tr>
                                    <td>Name</td>
                                    <td>{{$onbRequests[0]->provider->name}}</td>
                                </tr>
                                <tr>
                                    <td>Mobile Number</td>
                                    <td>{{$onbRequests[0]->mobile_number}}</td>
                                </tr> --}}
                                @if ($onbRequests[0]->provider_type == 'sivachariyar')
                                    <tr>
                                        <td width="60%" class="text-secondary">Name as per Institution / Full Name</td>
                                        <td width="40%">{{$onbRequests[0]->name_as_per_institution}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Grand Father Name</td>
                                        <td>{{$onbRequests[0]->grandfather_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Father Name</td>
                                        <td>{{$onbRequests[0]->father_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Mother Name</td>
                                        <td>{{$onbRequests[0]->mother_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Gothiram / Soothiram</td>
                                        <td>{{$onbRequests[0]->type}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Origin Details</td>
                                        <td>{{$onbRequests[0]->origin_details}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Door Number</td>
                                        <td>{{$onbRequests[0]->door_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Street Name</td>
                                        <td>{{$onbRequests[0]->street_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Nearby Landmark</td>
                                        <td>{{$onbRequests[0]->nearby_landmark}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">District / Ward</td>
                                        <td>{{$onbRequests[0]->district_ward}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Village / City</td>
                                        <td>{{$onbRequests[0]->village_city}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Pincode</td>
                                        <td>{{$onbRequests[0]->pincode}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Institution Name and City</td>
                                        <td>{{$onbRequests[0]->institution_name_and_city}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Institution Address</td>
                                        <td>{{$onbRequests[0]->institution_address}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Institution Studies (Start - Completed Year)</td>
                                        <td>{{$onbRequests[0]->institution_studies_start_year}} -
                                            {{$onbRequests[0]->institution_studies_completed_year}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Gurunathar Name and Contact Number</td>
                                        <td>{{$onbRequests[0]->gurunathar_name}}
                                            @if ($onbRequests[0]->gurunathar_contact_number != '')
                                            ({{$onbRequests[0]->gurunathar_contact_number}}) @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Permanent Appointment Temple Details / Years</td>
                                        <td>{{$onbRequests[0]->permanent_appointment_details_in_temple_and_years}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Temporary Appointment Temple Details / Years</td>
                                        <td>{{$onbRequests[0]->temporary_appointment_details_in_temple_and_years}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Recruitment details of Nithya, Naimithya Pooja / Temple Urchava
                                            Pooja</td>
                                        <td>{{$onbRequests[0]->recruitment_details_nithya_naimithya_temple_urchava_pooja}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Feedback</td>
                                        <td>{{$onbRequests[0]->feedback}}</td>
                                    </tr>
                                @elseif ($onbRequests[0]->provider_type == 'iyengar')
                                    <tr>
                                        <td width="60%" class="text-secondary">Name as per Institution / Full Name</td>
                                        <td width="40%">{{$onbRequests[0]->name_as_per_institution}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Grand Father Name</td>
                                        <td>{{$onbRequests[0]->grandfather_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Father Name</td>
                                        <td>{{$onbRequests[0]->father_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Mother Name</td>
                                        <td>{{$onbRequests[0]->mother_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Iyengar Type</td>
                                        <td>{{$onbRequests[0]->type}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Door Number</td>
                                        <td>{{$onbRequests[0]->door_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Street Name</td>
                                        <td>{{$onbRequests[0]->street_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Nearby Landmark</td>
                                        <td>{{$onbRequests[0]->nearby_landmark}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">District / Ward</td>
                                        <td>{{$onbRequests[0]->district_ward}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Village / City</td>
                                        <td>{{$onbRequests[0]->village_city}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Pincode</td>
                                        <td>{{$onbRequests[0]->pincode}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Institution Name and City</td>
                                        <td>{{$onbRequests[0]->institution_name_and_city}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Institution Address</td>
                                        <td>{{$onbRequests[0]->institution_address}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Institution Studies (Start - Completed Year)</td>
                                        <td>{{$onbRequests[0]->institution_studies_start_year}} -
                                            {{$onbRequests[0]->institution_studies_completed_year}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Gurunathar Name and Contact Number</td>
                                        <td>{{$onbRequests[0]->gurunathar_name}}
                                            @if ($onbRequests[0]->gurunathar_contact_number != '')
                                            ({{$onbRequests[0]->gurunathar_contact_number}}) @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Permanent Appointment Temple Details / Years</td>
                                        <td>{{$onbRequests[0]->permanent_appointment_details_in_temple_and_years}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Temporary Appointment Temple Details / Years</td>
                                        <td>{{$onbRequests[0]->temporary_appointment_details_in_temple_and_years}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Recruitment details of Nithya, Naimithya Pooja / Temple Urchava
                                            Pooja</td>
                                        <td>{{$onbRequests[0]->recruitment_details_nithya_naimithya_temple_urchava_pooja}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Feedback</td>
                                        <td>{{$onbRequests[0]->feedback}}</td>
                                    </tr>
                                @elseif ($onbRequests[0]->provider_type == 'saurashtra brahmin')
                                    <tr>
                                        <td width="60%" class="text-secondary">Name as per Institution / Full Name</td>
                                        <td width="40%">{{$onbRequests[0]->name_as_per_institution}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Father Name</td>
                                        <td>{{$onbRequests[0]->father_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Origin Details</td>
                                        <td>{{$onbRequests[0]->origin_details}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Door Number</td>
                                        <td>{{$onbRequests[0]->door_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Street Name</td>
                                        <td>{{$onbRequests[0]->street_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Nearby Landmark</td>
                                        <td>{{$onbRequests[0]->nearby_landmark}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">District / Ward</td>
                                        <td>{{$onbRequests[0]->district_ward}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Village / City</td>
                                        <td>{{$onbRequests[0]->village_city}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Pincode</td>
                                        <td>{{$onbRequests[0]->pincode}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Permanent Appointment Temple Details / Years</td>
                                        <td>{{$onbRequests[0]->permanent_appointment_details_in_temple_and_years}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Temporary Appointment Temple Details / Years</td>
                                        <td>{{$onbRequests[0]->temporary_appointment_details_in_temple_and_years}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Feedback</td>
                                        <td>{{$onbRequests[0]->feedback}}</td>
                                    </tr>
                                @elseif ($onbRequests[0]->provider_type == 'other brahmin')
                                    <tr>
                                        <td width="60%" class="text-secondary">Name as per Institution / Full Name</td>
                                        <td width="40%">{{$onbRequests[0]->name_as_per_institution}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Father Name</td>
                                        <td>{{$onbRequests[0]->father_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Own Business</td>
                                        <td>@if ($onbRequests[0]->own_business || "" == 1) Yes
                                        @elseif ($onbRequests[0]->own_business || "" == 0) No @else @endif</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Business Name</td>
                                        <td>{{$onbRequests[0]->business_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Business Details</td>
                                        <td>{{$onbRequests[0]->business_details}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">GST Number</td>
                                        <td>{{$onbRequests[0]->gst_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Business Started Year</td>
                                        <td>{{$onbRequests[0]->business_started_year}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Door Delivery</td>
                                        <td>@if ($onbRequests[0]->door_delivery || "" == 1) Yes
                                        @elseif ($onbRequests[0]->door_delivery || "" == 0) No @else @endif</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Door Number</td>
                                        <td>{{$onbRequests[0]->door_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Street Name</td>
                                        <td>{{$onbRequests[0]->street_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Nearby Landmark</td>
                                        <td>{{$onbRequests[0]->nearby_landmark}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">District / Ward</td>
                                        <td>{{$onbRequests[0]->district_ward}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Village / City</td>
                                        <td>{{$onbRequests[0]->village_city}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Pincode</td>
                                        <td>{{$onbRequests[0]->pincode}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Permanent Appointment Temple Details / Years</td>
                                        <td>{{$onbRequests[0]->permanent_appointment_details_in_temple_and_years}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Temporary Appointment Temple Details / Years</td>
                                        <td>{{$onbRequests[0]->temporary_appointment_details_in_temple_and_years}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Feedback</td>
                                        <td>{{$onbRequests[0]->feedback}}</td>
                                    </tr>
                                @elseif ($onbRequests[0]->provider_type == 'general users')
                                    <tr>
                                        <td width="60%" class="text-secondary">Name as per Institution / Full Name</td>
                                        <td width="40%">{{$onbRequests[0]->name_as_per_institution}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Mobile Number</td>
                                        <td>{{$onbRequests[0]->mobile_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Aadhar Number</td>
                                        <td>{{$onbRequests[0]->aadhar_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Door Number</td>
                                        <td>{{$onbRequests[0]->door_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Street Name</td>
                                        <td>{{$onbRequests[0]->street_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Nearby Landmark</td>
                                        <td>{{$onbRequests[0]->nearby_landmark}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">District / Ward</td>
                                        <td>{{$onbRequests[0]->district_ward}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Village / City</td>
                                        <td>{{$onbRequests[0]->village_city}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Pincode</td>
                                        <td>{{$onbRequests[0]->pincode}}</td>
                                    </tr>
                                @elseif ($onbRequests[0]->provider_type == 'temple workers')
                                    <tr>
                                        <td width="60%" class="text-secondary">Name as per Institution / Full Name</td>
                                        <td width="40%">{{$onbRequests[0]->name_as_per_institution}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Work Type</td>
                                        <td>{{$onbRequests[0]->business_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Work Address</td>
                                        <td>{{$onbRequests[0]->business_details}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Door Number</td>
                                        <td>{{$onbRequests[0]->door_number}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Street Name</td>
                                        <td>{{$onbRequests[0]->street_name}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Nearby Landmark</td>
                                        <td>{{$onbRequests[0]->nearby_landmark}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">District / Ward</td>
                                        <td>{{$onbRequests[0]->district_ward}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Village / City</td>
                                        <td>{{$onbRequests[0]->village_city}}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Pincode</td>
                                        <td>{{$onbRequests[0]->pincode}}</td>
                                    </tr>
                                @endif
                            </thead>
                        </table>
                        <div class="row">
                            <div class="col-md-12">
                                @if ($onbRequests[0]->is_approved == 0)
                                    <form method="post" id="admin_onboarding_update">
                                        @csrf
                                        <div class="form-group mb-3 d-flex justify-content-end g-4">
                                            <div onclick="javascript:processRequest('2');" name="is_approved"
                                                class="btn btn-danger">Reject</div>
                                            &nbsp;&nbsp;&nbsp;&nbsp;<div onclick="javascript:processRequest('1');"
                                                name="is_approved" class="btn btn-success">Approve</div>
                                        </div>
                                    </form>
                                @else
                                    <div class="row gy-4 mt-1">
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <h6>Request has been already processed.</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="row gy-4 mt-1">
                    <div class="col-md-12">
                        <div class="alert alert-danger" role="alert">
                            <h4 class="alert-heading">Access Denied</h4>
                            <p>Only Admins can access this page.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- The Modal -->
        <div class="modal fade" id="editRecordWidget" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="NewsModalLabel" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-dialog-slideout modal-right modal-md modal-fullscreen-md-down modal-dialog-centered modal-dialog-scrollable"
                role="document">
                <div class="modal-content">

                    <!-- Modal Header -->
                    <div class="modal-header pt-0 pb-1">
                        <h4 class="modal-title" id="editRecordTitle">Modal Heading</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Modal body -->
                    <form id="registrationForm" method="POST" action="{{ route('serviceproviders.update') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div id="registrationFormBody"></div>
                        </div>

                        <!-- Modal footer -->
                        <div class="modal-footer d-flex">
                            <button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">Close</button>
                            <input type="submit" class="btn btn-sm btn-success text-white ml-auto" value="Submit">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script>
        @if ($onbRequests[0]->is_approved == 0)
            function processRequest(v) {
                var formData = new FormData();
                formData.append('is_approved', v);
                $.ajax({
                    url: "{{ route('admin_onboarding_update', ['id' => $onbRequests[0]->id]) }}", // Your endpoint to handle the upload
                    type: 'post',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        responseText = response.data.is_approved;
                        if (responseText == 1) {
                            responseValue = 'Approved';
                        } else {
                            responseValue = 'Rejected';
                        }
                        Swal.fire({
                            icon: "success",
                            title: "Processed Successfully",
                            html: '<p>Request has been ' + responseValue + '.</p>',
                            footer: `<a href="{{route('admin_onboarding')}}" class="btn btn-primary">Pending Onboarding List</a>`,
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
            }
        @endif

        $(document).ready(function () {
            $('#registrationForm').submit(function (event) {
                event.preventDefault(); // Prevent the default form submission
                var formData = new FormData(this);
                $.ajax({
                    url: "{{route('serviceproviders.update')}}", // Your endpoint to handle the upload
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        console.log(response)
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            html: '<p>Record Updated Successfully.</p>',
                            footer: '<a href="javascript:window.location.reload();" class="btn btn-primary">Ok</a>',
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

        $(document).ready(function () {
            $('#admin_onboarding_update').submit(function (event) {
                event.preventDefault(); // Prevent the default form submission
                alert(this.value);
                var formData = new FormData(this);
                $.ajax({
                    url: "{{ route('admin_onboarding_update', ['id' => $onbRequests[0]->id]) }}", // Your endpoint to handle the upload
                    type: 'post',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        responseText = response.data.is_approved;
                        if (responseText == 1) {
                            responseValue = 'Approved';
                        } else {
                            responseValue = 'Rejected';
                        }
                        Swal.fire({
                            icon: "success",
                            title: "Processed Successfully",
                            html: '<p>Request has been ' + responseValue + '.</p>',
                            footer: `<a href="{{route('admin_onboarding')}}" class="btn btn-primary">Pending Onboarding List</a>`,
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

        $(document).on('click', '#editRecord', function () {
            var dataURL = $(this).attr('data-url');
            $("#registrationFormBody").html('');
            // handleButtonClick(dataId);
            $.ajax({
                url: dataURL,
                type: 'get',
                success: function (response) {
                    // console.log(response);
                    // $('#editRecordWidget').toggle('modal');
                    // $('#myModal').toggle('modal');
                    $("#editRecordTitle").html('<span class="badge bg-secondary badge-md small">Edit Record</span> ' + response[0].provider.name + ' [' + response[0].provider_type + '] - ID:' + response[0].id);
                    var formBody = `<input type="hidden" name="id" id="id" value="${response[0].id}" />`;
                    var record_id = response[0].id;
                    if (response[0].aadhar_image != null) {
                        aadhar_url = `/serviceproviders/${response[0].id}/aadhar`;
                        var aadhar_download_url = `<a href="${aadhar_url}" class="btn btn-outline-info w-100 btn-sm" target="_blank"><i class="bi bi-box-arrow-down"></i> Download Aadhar</a>`;
                    } else {
                        var aadhar_download_url = '';
                    }

                    if (response[0].institute_certificate != null) {
                        certificate_url = `/serviceproviders/${response[0].id}/certificate`;
                        var certificate_download_url = `<a href="${certificate_url}" class="btn btn-outline-info w-100 btn-sm" target="_blank"><i class="bi bi-box-arrow-down"></i> Download Certificate</a>`;
                    } else {
                        certificate_download_url = '';
                    }

                    if (response[0].business_related_video != null) {
                        business_video_url = `/serviceproviders/${response[0].id}/business_video`;
                        var business_video_download_url = `<a href="${business_video_url}" class="btn btn-outline-info w-100 btn-sm" target="_blank"><i class="bi bi-box-arrow-down"></i> Download Video</a>`;
                    } else {
                        business_video_download_url = '';
                    }

                    if (response[0].business_photo != null) {
                        business_photo_url = `/serviceproviders/${response[0].id}/business_photo`;
                        var business_photo_download_url = `<a href="${business_photo_url}" class="btn btn-outline-info w-100 btn-sm" target="_blank"><i class="bi bi-box-arrow-down"></i> Download Photo</a>`;
                    } else {
                        business_photo_download_url = '';
                    }

                    if (response[0].provider_type == 'sivachariyar') {
                        var pooja_details = ['Nithya Pooja', 'Naimithya Pooja', 'Suba Kariyangal', 'Sri Ganapathy Homa', 'Gruha Pravesha', 'Santhi Parikara Homa', 'Sri Sudharsana Homa', 'Kunbabishekam', 'Chandi Homa', 'Manthi Homa', 'Swathi Thirukalyana Urchavam', 'Thirumana Nigazhchi', 'Jothidam', 'Silpa Sasthiram', 'Vasthu Sasthiram', 'Others'];
                        pooja_detail_list = ``;
                        for (let i = 0; i < pooja_details.length; ++i) {
                            // do something with `substr[i]`
                            pooja_detail_list += `<div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="pd_`+ pooja_details[i] + `" value="` + pooja_details[i] + `" `;
                            if (response[0].recruitment_details_nithya_naimithya_temple_urchava_pooja != null) {
                                if (response[0].recruitment_details_nithya_naimithya_temple_urchava_pooja.split(',').includes(pooja_details[i])) {
                                    pooja_detail_list += 'checked';
                                } else {
                                    pooja_detail_list += '';
                                }
                            }

                            pooja_detail_list += `>
                                    <label class="form-check-label" for="pd_`+ pooja_details[i] + `">` + pooja_details[i] + `</label>
                                </div>`;
                        }
                        formBody += `
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group pb-2">
                                        <label for="name_as_per_institution">Name as per Institution / Full Name</label>
                                        <input type="text" class="form-control" id="name_as_per_institution" name="name_as_per_institution" value="${response[0].name_as_per_institution || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="mobile_number">Mobile Number</label>
                                        <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="${response[0].mobile_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="grandfather_name">Grand Father Name</label>
                                        <input type="text" class="form-control" id="grandfather_name" name="grandfather_name" value="${response[0].grandfather_name || ''}">
                                    </div>
                                    <div class="form-group
                                        <label for="father_name">Father Name</label>
                                        <input type="text" class="form-control" id="father_name" name="father_name" value="${response[0].father_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="mother_name">Mother Name</label>
                                        <input type="text" class="form-control" id="mother_name" name="mother_name" value="${response[0].mother_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="service_type">Gothitam / Soothiram</label>
                                        <input type="text" class="form-control" id="service_type" name="service_type" value="${response[0].service_type || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="birth_date">Date of Birth</label>
                                        <input type="date" class="form-control" id="birth_date" name="birth_date" value="${response[0].birth_date || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_number">Aadhar Number</label>
                                        <input type="text" class="form-control" id="aadhar_number" name="aadhar_number" value="${response[0].aadhar_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_image">Aadhar Image</label>
                                        <input type="file" class="form-control" id="aadhar_image" name="aadhar_image">
                                        <small class="form-text text-muted">Format: JPEG, PNG, JPG, PDF, Max Size: 2MB</small>
                                        ${aadhar_download_url || ''}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="origin_details">Origin Details</label>
                                        <textarea class="form-control" id="origin_details" name="origin_details" rows="3">${response[0].origin_details || ''}</textarea>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="door_number">Door Number</label>
                                        <input type="text" class="form-control" id="door_number" name="door_number" value="${response[0].door_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="street_name">Street Name</label>
                                        <input type="text" class="form-control" id="street_name" name="street_name" value="${response[0].street_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="nearby_landmark">Nearby Landmark</label>
                                        <input type="text" class="form-control" id="nearby_landmark" name="nearby_landmark" value="${response[0].nearby_landmark || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="district_ward">District / Ward</label>
                                        <input type="text" class="form-control" id="district_ward" name="district_ward" value="${response[0].district_ward || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="village_city">Village / City</label>
                                        <input type="text" class="form-control" id="village_city" name="village_city" value="${response[0].village_city || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="pincode" class="label-required">Pincode</label>
                                        <input type="text" class="form-control" id="pincode" name="pincode" value="${response[0].pincode || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institution_name_and_city">Institution Name and City</label>
                                        <input type="text" class="form-control" id="institution_name_and_city" name="institution_name_and_city" value="${response[0].institution_name_and_city || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institution_address">Institution Address</label>
                                        <textarea class="form-control" id="institution_address" name="institution_address" rows="3">${response[0].institution_address || ''}</textarea>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institution_studies_start_year">Institution Studies Start Year</label>
                                        <input type="text" class="form-control" id="institution_studies_start_year" name="institution_studies_start_year" value="${response[0].institution_studies_start_year || ''}">
                                        <small class="form-text text-muted">Format: YYYY</small>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institution_studies_completed_year">Institution Studies Completed Year</label>
                                        <input type="text" class="form-control" id="institution_studies_completed_year" name="institution_studies_completed_year" value="${response[0].institution_studies_completed_year || ''}">
                                        <small class="form-text text-muted">Format: YYYY</small>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institute_certificate">Institute Certificate</label>
                                        <input type="file" class="form-control" id="institute_certificate" name="institute_certificate">
                                        <small class="form-text text-muted">Format: JPEG, PNG, JPG, PDF, Max Size: 2MB</small>
                                        ${certificate_download_url || ''}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="gurunathar_name">Gurunathar Name</label>
                                        <input type="text" class="form-control" id="gurunathar_name" name="gurunathar_name" value="${response[0].gurunathar_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="gurunarhar_contact_number">Gurunathar Contact Number</label>
                                        <input type="text" class="form-control" id="gurunathar_contact_number" name="gurunathar_contact_number" value="${response[0].gurunathar_contact_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="permanent_appointment_details_in_temple_and_years">Permanent Appointment Temple Details / Years</label>
                                        <input type="text" class="form-control" id="permanent_appointment_details_in_temple_and_years" name="permanent_appointment_details_in_temple_and_years" value="${response[0].permanent_appointment_details_in_temple_and_years || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="temporary_appointment_details_in_temple_and_years">Temporary Appointment Temple Details / Years</label>
                                        <input type="text" class="form-control" id="temporary_appointment_details_in_temple_and_years" name="temporary_appointment_details_in_temple_and_years" value="${response[0].temporary_appointment_details_in_temple_and_years || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="recruitment_details_nithya_naimithya_temple_urchava_pooja">Recruitment details of Nithya, Naimithya Pooja / Temple Urchava Pooja</label>
                                        ${pooja_detail_list}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="feedback">Feedback</label>
                                        <textarea class="form-control" id="feedback" name="feedback" rows="3">${response[0].feedback || ''}</textarea>
                                    </div>
                                    `;
                    } else if (response[0].provider_type == 'iyengar') {
                        var pooja_details = ['Nithya Pooja', 'Naimithya Pooja', 'Suba Kariyangal', 'Sri Ganapathy Homa', 'Gruha Pravesha', 'Santhi Parikara Homa', 'Sri Sudharsana Homa', 'Kunbabishekam', 'Chandi Homa', 'Manthi Homa', 'Swathi Thirukalyana Urchavam', 'Thirumana Nigazhchi', 'Jothidam', 'Silpa Sasthiram', 'Vasthu Sasthiram', 'Others'];
                        pooja_detail_list = ``;
                        for (let i = 0; i < pooja_details.length; ++i) {
                            // do something with `substr[i]`
                            pooja_detail_list += `<div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="recruitment_details_nithya_naimithya_temple_urchava_pooja[]" id="pd_`+ pooja_details[i] + `" value="` + pooja_details[i] + `" `;
                            if (response[0].recruitment_details_nithya_naimithya_temple_urchava_pooja != null) {
                                if (response[0].recruitment_details_nithya_naimithya_temple_urchava_pooja.split(',').includes(pooja_details[i])) {
                                    pooja_detail_list += 'checked';
                                } else {
                                    pooja_detail_list += '';
                                }
                            }

                            pooja_detail_list += `>
                                    <label class="form-check-label" for="pd_`+ pooja_details[i] + `">` + pooja_details[i] + `</label>
                                </div>`;
                        }
                        formBody += `<div class="row">
                                <div class="col-md-12">
                                    <div class="form-group pb-2">
                                        <label for="name_as_per_institution">Name as per Institution / Full Name</label>
                                        <input type="text" class="form-control" id="name_as_per_institution" name="name_as_per_institution" value="${response[0].name_as_per_institution || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="mobile_number">Mobile Number</label>
                                        <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="${response[0].mobile_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="grandfather_name">Grand Father Name</label>
                                        <input type="text" class="form-control" id="grandfather_name" name="grandfather_name" value="${response[0].grandfather_name || ''}">
                                    </div>
                                    <div class="form-group
                                        <label for="father_name">Father Name</label>
                                        <input type="text" class="form-control" id="father_name" name="father_name" value="${response[0].father_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="mother_name">Mother Name</label>
                                        <input type="text" class="form-control" id="mother_name" name="mother_name" value="${response[0].mother_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="service_type">Iyengar Type</label>
                                        <input type="text" class="form-control" id="service_type" name="service_type" value="${response[0].service_type || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="birth_date">Date of Birth</label>
                                        <input type="date" class="form-control" id="birth_date" name="birth_date" value="${response[0].birth_date || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_number">Aadhar Number</label>
                                        <input type="text" class="form-control" id="aadhar_number" name="aadhar_number" value="${response[0].aadhar_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_image">Aadhar Image</label>
                                        <input type="file" class="form-control" id="aadhar_image" name="aadhar_image">
                                        <small class="form-text text-muted">Format: JPEG, PNG, JPG, PDF, Max Size: 2MB</small>
                                        ${aadhar_download_url || ''}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="door_number">Door Number</label>
                                        <input type="text" class="form-control" id="door_number" name="door_number" value="${response[0].door_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="street_name">Street Name</label>
                                        <input type="text" class="form-control" id="street_name" name="street_name" value="${response[0].street_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="nearby_landmark">Nearby Landmark</label>
                                        <input type="text" class="form-control" id="nearby_landmark" name="nearby_landmark" value="${response[0].nearby_landmark || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="district_ward">District / Ward</label>
                                        <input type="text" class="form-control" id="district_ward" name="district_ward" value="${response[0].district_ward || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="village_city">Village / City</label>
                                        <input type="text" class="form-control" id="village_city" name="village_city" value="${response[0].village_city || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="pincode" class="label-required">Pincode</label>
                                        <input type="text" class="form-control" id="pincode" name="pincode" value="${response[0].pincode || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institution_name_and_city">Institution Name and City</label>
                                        <input type="text" class="form-control" id="institution_name_and_city" name="institution_name_and_city" value="${response[0].institution_name_and_city || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institution_address">Institution Address</label>
                                        <textarea class="form-control" id="institution_address" name="institution_address" rows="3">${response[0].institution_address || ''}</textarea>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institution_studies_start_year">Institution Studies Start Year</label>
                                        <input type="text" class="form-control" id="institution_studies_start_year" name="institution_studies_start_year" value="${response[0].institution_studies_start_year || ''}">
                                        <small class="form-text text-muted">Format: YYYY</small>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institution_studies_completed_year">Institution Studies Completed Year</label>
                                        <input type="text" class="form-control" id="institution_studies_completed_year" name="institution_studies_completed_year" value="${response[0].institution_studies_completed_year || ''}">
                                        <small class="form-text text-muted">Format: YYYY</small>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="institute_certificate">Institute Certificate</label>
                                        <input type="file" class="form-control" id="institute_certificate" name="institute_certificate">
                                        <small class="form-text text-muted">Format: JPEG, PNG, JPG, PDF, Max Size: 2MB</small>
                                        ${certificate_download_url || ''}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="gurunathar_name">Gurunathar Name</label>
                                        <input type="text" class="form-control" id="gurunathar_name" name="gurunathar_name" value="${response[0].gurunathar_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="gurunarhar_contact_number">Gurunathar Contact Number</label>
                                        <input type="text" class="form-control" id="gurunathar_contact_number" name="gurunathar_contact_number" value="${response[0].gurunathar_contact_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="permanent_appointment_details_in_temple_and_years">Permanent Appointment Temple Details / Years</label>
                                        <input type="text" class="form-control" id="permanent_appointment_details_in_temple_and_years" name="permanent_appointment_details_in_temple_and_years" value="${response[0].permanent_appointment_details_in_temple_and_years || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="temporary_appointment_details_in_temple_and_years">Temporary Appointment Temple Details / Years</label>
                                        <input type="text" class="form-control" id="temporary_appointment_details_in_temple_and_years" name="temporary_appointment_details_in_temple_and_years" value="${response[0].temporary_appointment_details_in_temple_and_years || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="recruitment_details_nithya_naimithya_temple_urchava_pooja">Recruitment details of Nithya, Naimithya Pooja / Temple Urchava Pooja</label>
                                        ${pooja_detail_list}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="feedback">Feedback</label>
                                        <textarea class="form-control" id="feedback" name="feedback" rows="3">${response[0].feedback || ''}</textarea>
                                    </div>
                                    `;

                    } else if (response[0].provider_type == 'saurashtra brahmin') {
                        formBody += `
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group pb-2">
                                        <label for="name_as_per_institution">Name as per Institution / Full Name</label>
                                        <input type="text" class="form-control" id="name_as_per_institution" name="name_as_per_institution" value="${response[0].name_as_per_institution || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="mobile_number">Mobile Number</label>
                                        <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="${response[0].mobile_number || ''}">
                                    </div>
                                    <div class="form-group
                                        <label for="father_name">Father Name</label>
                                        <input type="text" class="form-control" id="father_name" name="father_name" value="${response[0].father_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="birth_date">Date of Birth</label>
                                        <input type="date" class="form-control" id="birth_date" name="birth_date" value="${response[0].birth_date || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_number">Aadhar Number</label>
                                        <input type="text" class="form-control" id="aadhar_number" name="aadhar_number" value="${response[0].aadhar_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_image">Aadhar Image</label>
                                        <input type="file" class="form-control" id="aadhar_image" name="aadhar_image">
                                        <small class="form-text text-muted">Format: JPEG, PNG, JPG, PDF, Max Size: 2MB</small>
                                        ${aadhar_download_url || ''}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="origin_details">Origin Details</label>
                                        <textarea class="form-control" id="origin_details" name="origin_details" rows="3">${response[0].origin_details || ''}</textarea>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="door_number">Door Number</label>
                                        <input type="text" class="form-control" id="door_number" name="door_number" value="${response[0].door_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="street_name">Street Name</label>
                                        <input type="text" class="form-control" id="street_name" name="street_name" value="${response[0].street_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="nearby_landmark">Nearby Landmark</label>
                                        <input type="text" class="form-control" id="nearby_landmark" name="nearby_landmark" value="${response[0].nearby_landmark || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="district_ward">District / Ward</label>
                                        <input type="text" class="form-control" id="district_ward" name="district_ward" value="${response[0].district_ward || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="village_city">Village / City</label>
                                        <input type="text" class="form-control" id="village_city" name="village_city" value="${response[0].village_city || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="pincode" class="label-required">Pincode</label>
                                        <input type="text" class="form-control" id="pincode" name="pincode" value="${response[0].pincode || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="permanent_appointment_details_in_temple_and_years">Permanent Appointment Temple Details / Years</label>
                                        <input type="text" class="form-control" id="permanent_appointment_details_in_temple_and_years" name="permanent_appointment_details_in_temple_and_years" value="${response[0].permanent_appointment_details_in_temple_and_years || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="temporary_appointment_details_in_temple_and_years">Temporary Appointment Temple Details / Years</label>
                                        <input type="text" class="form-control" id="temporary_appointment_details_in_temple_and_years" name="temporary_appointment_details_in_temple_and_years" value="${response[0].temporary_appointment_details_in_temple_and_years || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="feedback">Feedback</label>
                                        <textarea class="form-control" id="feedback" name="feedback" rows="3">${response[0].feedback || ''}</textarea>
                                    </div>
                                    `;
                    } else if (response[0].provider_type == 'other brahmin') {
                        formBody += `
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group pb-2">
                                        <label for="name_as_per_institution">Name as per Institution / Full Name</label>
                                        <input type="text" class="form-control" id="name_as_per_institution" name="name_as_per_institution" value="${response[0].name_as_per_institution || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="mobile_number">Mobile Number</label>
                                        <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="${response[0].mobile_number || ''}">
                                    </div>
                                    <div class="form-group
                                        <label for="father_name">Father Name</label>
                                        <input type="text" class="form-control" id="father_name" name="father_name" value="${response[0].father_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="birth_date">Date of Birth</label>
                                        <input type="date" class="form-control" id="birth_date" name="birth_date" value="${response[0].birth_date || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_number">Aadhar Number</label>
                                        <input type="text" class="form-control" id="aadhar_number" name="aadhar_number" value="${response[0].aadhar_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_image">Aadhar Image</label>
                                        <input type="file" class="form-control" id="aadhar_image" name="aadhar_image">
                                        <small class="form-text text-muted">Format: JPEG, PNG, JPG, PDF, Max Size: 2MB</small>
                                        ${aadhar_download_url || ''}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="own_business">Own Business</label>
                                        <select name="own_business" id="own_business" class="form-select">
                                            <option value="">Select</option>
                                            <option value="1" ${response[0].own_business == 1 ? 'selected' : ""}>Yes</option>
                                            <option value="0" ${response[0].own_business == 0 ? 'selected' : ""}>No</option>
                                        </select>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="business_name">Business Name</label>
                                        <input type="text" class="form-control" id="business_name" name="business_name" value="${response[0].business_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="business_details">Business Details</label>
                                        <input type="text" class="form-control" id="business_details" name="business_details" value="${response[0].business_details || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="business_photo">Business Photo</label>
                                        <input type="file" class="form-control" id="business_photo" name="business_photo">
                                        <small class="form-text text-muted">Format: JPEG, PNG, JPG, PDF, Max Size: 2MB</small>
                                        ${business_photo_download_url || ''}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="business_related_video">Business Related Video</label>
                                        <input type="file" class="form-control" id="business_related_video" name="business_related_video">
                                        <small class="form-text text-muted">Format: MP4, Max Size: 10MB</small>
                                        ${business_video_download_url || ''}
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="gst_number">GST Number</label>
                                        <input type="text" class="form-control" id="gst_number" name="gst_number" value="${response[0].gst_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="business_started_year">Business Started Year</label>
                                        <input type="text" class="form-control" id="business_started_year" name="business_started_year" value="${response[0].business_started_year || ''}">
                                        <small class="form-text text-muted">Format: YYYY</small>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="door_delivery">Door Delivery</label>
                                        <select name="door_delivery" id="door_delivery" class="form-select">
                                            <option value="">Select</option>
                                            <option value="1" ${response[0].door_delivery == 1 ? 'selected' : ""}>Yes</option>
                                            <option value="0" ${response[0].door_delivery == 0 ? 'selected' : ""}>No</option>
                                        </select>
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="door_number">Door Number</label>
                                        <input type="text" class="form-control" id="door_number" name="door_number" value="${response[0].door_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="street_name">Street Name</label>
                                        <input type="text" class="form-control" id="street_name" name="street_name" value="${response[0].street_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="nearby_landmark">Nearby Landmark</label>
                                        <input type="text" class="form-control" id="nearby_landmark" name="nearby_landmark" value="${response[0].nearby_landmark || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="district_ward">District / Ward</label>
                                        <input type="text" class="form-control" id="district_ward" name="district_ward" value="${response[0].district_ward || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="village_city">Village / City</label>
                                        <input type="text" class="form-control" id="village_city" name="village_city" value="${response[0].village_city || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="pincode" class="label-required">Pincode</label>
                                        <input type="text" class="form-control" id="pincode" name="pincode" value="${response[0].pincode || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="permanent_appointment_details_in_temple_and_years">Permanent Appointment Temple Details / Years</label>
                                        <input type="text" class="form-control" id="permanent_appointment_details_in_temple_and_years" name="permanent_appointment_details_in_temple_and_years" value="${response[0].permanent_appointment_details_in_temple_and_years || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="temporary_appointment_details_in_temple_and_years">Temporary Appointment Temple Details / Years</label>
                                        <input type="text" class="form-control" id="temporary_appointment_details_in_temple_and_years" name="temporary_appointment_details_in_temple_and_years" value="${response[0].temporary_appointment_details_in_temple_and_years || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="feedback">Feedback</label>
                                        <textarea class="form-control" id="feedback" name="feedback" rows="3">${response[0].feedback || ''}</textarea>
                                    </div>
                                    `;
                    } else if (response[0].provider_type == 'temple workers') {
                        formBody += `
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group pb-2">
                                        <label for="name_as_per_institution">Name as per Institution / Full Name</label>
                                        <input type="text" class="form-control" id="name_as_per_institution" name="name_as_per_institution" value="${response[0].name_as_per_institution || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="mobile_number">Mobile Number</label>
                                        <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="${response[0].mobile_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="business_name">Work Type</label>
                                        <input type="text" class="form-control" id="business_name" name="business_name" value="${response[0].business_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="business_details">Work Address</label>
                                        <input type="text" class="form-control" id="business_details" name="business_details" value="${response[0].business_details || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_number">Aadhar Number</label>
                                        <input type="text" class="form-control" id="aadhar_number" name="aadhar_number" value="${response[0].aadhar_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="door_number">Door Number</label>
                                        <input type="text" class="form-control" id="door_number" name="door_number" value="${response[0].door_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="street_name">Street Name</label>
                                        <input type="text" class="form-control" id="street_name" name="street_name" value="${response[0].street_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="nearby_landmark">Nearby Landmark</label>
                                        <input type="text" class="form-control" id="nearby_landmark" name="nearby_landmark" value="${response[0].nearby_landmark || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="district_ward">District / Ward</label>
                                        <input type="text" class="form-control" id="district_ward" name="district_ward" value="${response[0].district_ward || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="village_city">Village / City</label>
                                        <input type="text" class="form-control" id="village_city" name="village_city" value="${response[0].village_city || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="pincode" class="label-required">Pincode</label>
                                        <input type="text" class="form-control" id="pincode" name="pincode" value="${response[0].pincode || ''}">
                                    </div>
                                    `;
                    } else if (response[0].provider_type == 'general users') {
                        formBody += `
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group pb-2">
                                        <label for="name_as_per_institution">Name as per Institution / Full Name</label>
                                        <input type="text" class="form-control" id="name_as_per_institution" name="name_as_per_institution" value="${response[0].name_as_per_institution || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="mobile_number">Mobile Number</label>
                                        <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="${response[0].mobile_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="aadhar_number">Aadhar Number</label>
                                        <input type="text" class="form-control" id="aadhar_number" name="aadhar_number" value="${response[0].aadhar_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="door_number">Door Number</label>
                                        <input type="text" class="form-control" id="door_number" name="door_number" value="${response[0].door_number || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="street_name">Street Name</label>
                                        <input type="text" class="form-control" id="street_name" name="street_name" value="${response[0].street_name || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="nearby_landmark">Nearby Landmark</label>
                                        <input type="text" class="form-control" id="nearby_landmark" name="nearby_landmark" value="${response[0].nearby_landmark || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="district_ward">District / Ward</label>
                                        <input type="text" class="form-control" id="district_ward" name="district_ward" value="${response[0].district_ward || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="village_city">Village / City</label>
                                        <input type="text" class="form-control" id="village_city" name="village_city" value="${response[0].village_city || ''}">
                                    </div>
                                    <div class="form-group pb-2">
                                        <label for="pincode" class="label-required">Pincode</label>
                                        <input type="text" class="form-control" id="pincode" name="pincode" value="${response[0].pincode || ''}">
                                    </div>
                                    `;
                    }
                    $("#registrationFormBody").append(formBody);
                    $("#editRecordWidget").modal('show');
                    // $("#editRecordWidget").modal('show');
                }
            });
        });

        function uploadPhoto(id) {
            var formData = new FormData();
            formData.append('photo', $('#photo')[0].files[0]);
            $.ajax({
                url: "{{ route('serviceprovider.image_update', ['id' => $onbRequests[0]->id]) }}", // Your endpoint to handle the upload
                type: 'post',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    Swal.fire({
                        icon: "success",
                        title: "Processed Successfully",
                        html: '<p>Image has been uploaded.</p>',
                        // footer: `<a href="{{route('dashboard')}}" class="btn btn-primary">Dashboard</a>`,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        backdrop: true,
                        showCancelButton: false,
                        showConfirmButton: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // When the user clicks "Confirm", reload the page
                            window.location.reload();
                        }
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
        }

        // var editRecordWidget = document.getElementById('editRecordWidget');
        // editRecordWidget.addEventListener('show.bs.modal', function (event) {
        //     var modalDialog = editRecordWidget.querySelector('.modal-dialog');
        //     modalDialog.classList.add('show');
        // });
        // editRecordWidget.addEventListener('hidden.bs.modal', function (event) {
        //     var modalDialog = editRecordWidget.querySelector('.modal-dialog');
        //     modalDialog.classList.remove('show');
        // });
    </script>
@endsection