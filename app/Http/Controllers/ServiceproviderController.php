<?php

namespace App\Http\Controllers;
use App\Imports\ServiceProviderImport;
use App\Models\Serviceprovider;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;


class ServiceproviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (Auth::user()) {
            //Check for Onboarding Request Pending
            $onboardingRequest = Serviceprovider::where('provider_id', auth()->user()->id)
                ->where('is_active', 1)
                ->where('is_valid', 1) 
                ->first();
        } else {
            $onboardingRequest = null;
        }
        return view('app.serviceprovider')->with('onboardingRequest', $onboardingRequest);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $allowedTypes = [
        'sivachariyar',
        'iyengar',
        'saurashtra brahmin',
        'other brahmin',
        'general users',
        'temple workers'
    ];

    if(!in_array($request->provider_type, $allowedTypes)){
        return back()->with('error','Invalid Provider Type');
    }
        // dd($request);
        $validatedData = $request->validate([
            'provider_type' => 'required|string',
            'name_as_per_institution' => 'nullable|string',
            'type' => 'nullable|string',
            'mobile_number' => ['required', 'regex:/^(\+?[1-9][0-9]{0,2})?([0-9]{10})$/', 'unique:serviceproviders,mobile_number'],
            // 'aadhar_number' => ['required', 'regex:/^[2-9][0-9]{11}$/', 'unique:serviceproviders,aadhar_number'],
            'aadhar_number' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'door_number' => 'nullable|string',
            'street_name' => 'nullable|string',
            'nearby_landmark' => 'nullable|string',
            'district_ward' => 'nullable|string',
            'village_city' => 'nullable|string',
            'pincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
            // 'pincode' =>  'nullable|string',
            'postbox_number' => 'nullable|string',
            'institution_name_and_city' => 'nullable|string',
            'gurunathar_name' => 'nullable|string',
            'gurunathar_contact_number' => ['nullable', 'regex:/^(\+?[1-9][0-9]{0,2})?([0-9]{10})$/'],
            // 'academic_year' => 'nullable|string',
            'institution_address' => 'nullable|string',
            'institute_certificate' => 'nullable|mimes:jpg,png,jpeg,gif,svg,pdf|max:2048',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:10240',
            'aadhar_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'business_photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            // 'business_related_video'=> 'nullable|mimes:mp4|max:10240',
            // 'vedha_institute_certificate_path'=> 'nullable|string',
            'permanent_appointment_details_in_temple_and_years' => 'nullable|string',
            'temporary_appointment_details_in_temple_and_years' => 'nullable|string',
            'recruitment_details_nithya_naimithya_temple_urchava_pooja' => 'nullable|array',
            'recruitment_details_nithya_naimithya_temple_urchava_pooja.*' => 'string',
            // 'other_recruitment_details' => 'nullable|string'
        ]);

        //For checking existing provider type for the user
        $providerId = $request->email
            ? User::where('email', $request->email)->value('id')
            : Auth::user()->id;

        $existingProvider = Serviceprovider::where('provider_id', $providerId)->first();

        if ($existingProvider) {
            return response()->json([
                'message' => 'This provider already has a provider type assigned. Multiple provider types are not allowed.'
            ], 422);
        }


        $serviceprovider = new Serviceprovider();
        foreach ($validatedData as $key => $value) {
            $serviceprovider->$key = $value;
        }

        $fileFields = ['photo', 'aadhar_image', 'business_photo', 'institute_certificate', 'business_related_video'];
        foreach ($fileFields as $field) {
            if ($request->file($field) !== null && $request->file($field)->isValid()) {
                $serviceprovider->$field = base64_encode(file_get_contents($request->file($field)->getRealPath()));
            }
        }

        // 4️⃣ Assign provider_id
        if (isset($request->email)) {
            $user = User::updateOrCreate(['email' => $request->email], [
                'name' => $request->name_as_per_institution,
                'password' => Hash::make('Archakas@123')
            ]);
            $serviceprovider->provider_id = $user->id;
        } else {
            $serviceprovider->provider_id = Auth::id();
        }

        $serviceprovider->created_by_id = Auth::id();
        $serviceprovider->updated_by_id = Auth::id();

        $serviceprovider->recruitment_details_nithya_naimithya_temple_urchava_pooja =
            isset($validatedData['recruitment_details_nithya_naimithya_temple_urchava_pooja'])
            ? implode(',', $validatedData['recruitment_details_nithya_naimithya_temple_urchava_pooja'])
            : null;

        $serviceprovider->save();

        // 6️⃣ Return JSON
        return response()->json([
            'success' => true,
            'message' => 'Service Provider Created',
            'data' => $serviceprovider
        ], 201);



        // $serviceprovider = Serviceprovider::create($validatedData);

        // Save the data to the database
        $serviceprovider = new Serviceprovider();
        $serviceprovider->provider_type = $request->provider_type;
        $serviceprovider->name_as_per_institution = $request->name_as_per_institution;
        $serviceprovider->type = $request->service_type;
        $serviceprovider->grandfather_name = $request->grandfather_name;
        $serviceprovider->father_name = $request->father_name;
        $serviceprovider->mother_name = $request->mother_name;
        $serviceprovider->mobile_number = $request->mobile_number;
        $serviceprovider->aadhar_number = $request->aadhar_number;
        $serviceprovider->origin_details = $request->origin_details;
        $serviceprovider->institution_studies_start_year = $request->institution_studies_start_year;
        $serviceprovider->institution_studies_completed_year = $request->institution_studies_completed_year;
        $serviceprovider->institute_provided_certificate_name = $request->institute_provided_certificate_name;
        $serviceprovider->feedback = $request->feedback;
        $serviceprovider->birth_date = $request->birth_date;
        $serviceprovider->door_number = $request->door_number;
        $serviceprovider->street_name = $request->street_name;
        $serviceprovider->nearby_landmark = $request->nearby_landmark;
        $serviceprovider->district_ward = $request->district_ward;
        $serviceprovider->village_city = $request->village_city;
        $serviceprovider->pincode = $request->pincode;
        $serviceprovider->postbox_number = $request->postbox_number;
        $serviceprovider->institution_name_and_city = $request->institution_name_and_city;
        $serviceprovider->gurunathar_name = $request->gurunathar_name;
        $serviceprovider->gurunathar_contact_number = $request->gurunathar_contact_number;
        // $serviceprovider->academic_year = $request->academic_year;
        $serviceprovider->institution_address = $request->institution_address;
        // $serviceprovider->vedha_institute_certificate_path = $request->vedha_institute_certificate_path;
        $serviceprovider->permanent_appointment_details_in_temple_and_years = $request->permanent_appointment_details_in_temple_and_years;
        $serviceprovider->temporary_appointment_details_in_temple_and_years = $request->temporary_appointment_details_in_temple_and_years;
        if ($request->recruitment_details_nithya_naimithya_temple_urchava_pooja !== null) {
            $serviceprovider->recruitment_details_nithya_naimithya_temple_urchava_pooja = implode(',', $request->recruitment_details_nithya_naimithya_temple_urchava_pooja);
        }
        // $serviceprovider->other_recruitment_details = $request->other_recruitment_details;
        $serviceprovider->own_business = $request->own_business;
        $serviceprovider->business_name = $request->business_name;
        $serviceprovider->business_details = $request->business_details;
        $serviceprovider->gst_number = $request->gst_number;
        $serviceprovider->business_started_year = $request->business_started_year;
        $serviceprovider->door_delivery = $request->door_delivery;


        if ($request->file('institute_certificate') !== null) {
            if ($request->file('institute_certificate')->isValid()) {
                $institute_certificate = file_get_contents($request->file('institute_certificate')->getRealPath());
                $serviceprovider->institute_certificate = base64_encode($institute_certificate);
            }
        }

        if ($request->file('photo') !== null) {
            if ($request->file('photo')->isValid()) {
                $photo = file_get_contents($request->file('photo')->getRealPath());
                $serviceprovider->photo = base64_encode($photo);
            }
        }

        if ($request->file('aadhar_image') !== null) {
            if ($request->file('aadhar_image')->isValid()) {
                $aadhar_image = file_get_contents($request->file('aadhar_image')->getRealPath());
                $serviceprovider->aadhar_image = base64_encode($aadhar_image);
            }
        }

        if ($request->file('business_photo') !== null) {
            if ($request->file('business_photo')->isValid()) {
                $business_photo = file_get_contents($request->file('business_photo')->getRealPath());
                $serviceprovider->business_photo = base64_encode($business_photo);
            }
        }

        if ($request->file('business_related_video') !== null) {
            if ($request->file('business_related_video')->isValid()) {
                $business_related_video = file_get_contents($request->file('business_related_video')->getRealPath());
                $serviceprovider->business_related_video = base64_encode($business_related_video);
            }
        }

        if (isset($request->email)) {
            $user = User::updateOrCreate(['email' => $request->email], [
                'name' => $request->name_as_per_institution,
                'password' => Hash::make('Archakas@123'),
            ]);

            $serviceprovider->provider_id = $user->id;
        } else {
            $serviceprovider->provider_id = Auth::user()->id;
        }
        $serviceprovider->created_by_id = Auth::user()->id;
        $serviceprovider->updated_by_id = Auth::user()->id;
        $serviceprovider->save();

        // $photo = file_get_contents($request->file('photo')->getRealPath());

        // $serviceprovider->photo = $request->input('photo');



        // Add authenticated user's ID to the data
        // $validatedData['provider_type'] = $request->file('provider_type');
        // $validatedData['provider_id'] = Auth::user()->id;
        // $validatedData['created_by_id'] = Auth::user()->id;
        // $validatedData['updated_by_id'] = Auth::user()->id;
        // $validatedData['institute_certificate'] = $institute_certificate;
        // $validatedData['photo'] = $photo;




        // dd($serviceprovider);

        return response()->json($serviceprovider, 201);
    }

    public function getImage($id)
    {
        $serviceprovider = Serviceprovider::findOrFail($id);
        if (!$serviceprovider->photo) {
            // return response()->json(['message' => 'Image not found'], 404);
            $path = public_path('img/logo.png');
            $imageData = File::get($path);
            $photo_data = base64_encode($imageData);
        } else {
            $photo_data = $serviceprovider->photo;
        }
        $image = base64_decode($photo_data);// Determine the Content-Type of the binary data
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $contentType = $finfo->buffer($image);
        return response($image)->header('Content-Type', $contentType); // Adjust the content type as needed
    }

    public function getCertificate($id)
    {
        $serviceprovider = Serviceprovider::findOrFail($id);
        if (!$serviceprovider->institute_certificate) {
            return response()->json(['message' => 'Certificate not found'], 404);
        }
        $image = base64_decode($serviceprovider->institute_certificate);
        // Determine the Content-Type of the binary data
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $contentType = $finfo->buffer($image);

        // Set headers for the file download
        // $certificate_name = downloaded_file.jpg;
        // $headers = [
        //     'Content-Type' => $contentType,
        //     'Content-Disposition' => 'attachment;
        //     filename="downloaded_file.jpg"', // Adjust the filename as needed
        // ];

        return response($image)->header('Content-Type', $contentType); // Adjust the content type as needed
        // return response($image, 200, $headers); // Download Code
    }

    public function getAadhar($id)
    {
        $serviceprovider = Serviceprovider::findOrFail($id);
        if (!$serviceprovider->aadhar_image) {
            return response()->json(['message' => 'Aadhar file not found'], 404);
        }
        $image = base64_decode($serviceprovider->aadhar_image);
        // Determine the Content-Type of the binary data
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $contentType = $finfo->buffer($image);

        // Set headers for the file download
        // $certificate_name = downloaded_file.jpg;
        // $headers = [
        //     'Content-Type' => $contentType,
        //     'Content-Disposition' => 'attachment;
        //     filename="downloaded_file.jpg"', // Adjust the filename as needed
        // ];

        return response($image)->header('Content-Type', $contentType); // Adjust the content type as needed
        // return response($image, 200, $headers); // Download Code
    }

    public function getBusinessPhoto($id)
    {
        $serviceprovider = Serviceprovider::findOrFail($id);
        if (!$serviceprovider->business_photo) {
            return response()->json(['message' => 'Business photo not found'], 404);
        }
        $image = base64_decode($serviceprovider->business_photo);
        // Determine the Content-Type of the binary data
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $contentType = $finfo->buffer($image);

        // Set headers for the file download
        // $certificate_name = downloaded_file.jpg;
        // $headers = [
        //     'Content-Type' => $contentType,
        //     'Content-Disposition' => 'attachment;
        //     filename="downloaded_file.jpg"', // Adjust the filename as needed
        // ];

        return response($image)->header('Content-Type', $contentType); // Adjust the content type as needed
        // return response($image, 200, $headers); // Download Code
    }

    public function getBusinessVideo($id)
    {
        $serviceprovider = Serviceprovider::findOrFail($id);
        if (!$serviceprovider->business_related_video) {
            return response()->json(['message' => 'Business video not found'], 404);
        }
        $image = base64_decode($serviceprovider->business_related_video);
        // Determine the Content-Type of the binary data
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $contentType = $finfo->buffer($image);

        // Set headers for the file download
        // $certificate_name = downloaded_file.jpg;
        // $headers = [
        //     'Content-Type' => $contentType,
        //     'Content-Disposition' => 'attachment;
        //     filename="downloaded_file.jpg"', // Adjust the filename as needed
        // ];

        return response($image)->header('Content-Type', $contentType); // Adjust the content type as needed
        // return response($image, 200, $headers); // Download Code
    }

    public function import(Request $request)
    {
        if (auth()->user()->is_admin == true) {
            // Validate the uploaded file
            $request->validate([
                'file' => 'required|file|mimes:xlsx,xls',
            ]);

            // Get the uploaded file
            $file = $request->file('file');

            // Import the data into the database
            Excel::import(new ServiceProviderImport, $file);

            // Redirect or return a response
            return back()->with('success', 'Data imported successfully!');
        } else {
            // return response()->json(['message' => 'Unauthorized'], 401);
            return redirect()->route('home');
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //
        $id = $request->id;
        $serviceprovider = Serviceprovider::findOrFail($id);

        if (auth()->user()->is_admin == true or auth()->user()->id == $serviceprovider->provider_id) {
            $validatedData = $request->validate([
                'name_as_per_institution' => 'nullable|string',
                'type' => 'nullable|string',
                // 'mobile_number' => ['required', 'regex:/^(\+?[1-9][0-9]{0,2})?([0-9]{10})$/', 'unique:serviceproviders,mobile_number'],
                'mobile_number' => ['required', 'string', 'max:10'],
                // 'aadhar_number' => ['required', 'regex:/^[2-9][0-9]{11}$/', 'unique:serviceproviders,aadhar_number'],
                'aadhar_number' => 'nullable|string',
                'birth_date' => 'nullable|date',
                'door_number' => 'nullable|string',
                'street_name' => 'nullable|string',
                'nearby_landmark' => 'nullable|string',
                'district_ward' => 'nullable|string',
                'village_city' => 'nullable|string',
                'pincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
                // 'pincode' =>  'nullable|string',
                'postbox_number' => 'nullable|string',
                'institution_name_and_city' => 'nullable|string',
                'gurunathar_name' => 'nullable|string',
                'gurunathar_contact_number' => ['nullable', 'regex:/^(\+?[1-9][0-9]{0,2})?([0-9]{10})$/'],
                // 'academic_year' => 'nullable|string',
                'institution_address' => 'nullable|string',
                'institute_certificate' => 'nullable|mimes:jpg,png,jpeg,gif,svg,pdf|max:2048',
                'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:10240',
                'aadhar_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
                'business_photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
                'business_related_video' => 'nullable|mimes:mp4|max:10240',
                // 'vedha_institute_certificate_path'=> 'nullable|string',
                'permanent_appointment' => 'nullable|string',
                'temporary_appointment' => 'nullable|string',
                // 'recruitment_details_nithya_naimithya_temple_urchava_pooja' => 'nullable|string',
                'recruitment_details_nithya_naimithya_temple_urchava_pooja' => 'nullable|array',
                // 'other_recruitment_details' => 'nullable|string'
            ]);
            // Save the data to the database
            $serviceprovider->name_as_per_institution = $request->name_as_per_institution;
            $serviceprovider->type = $request->service_type;
            $serviceprovider->grandfather_name = $request->grandfather_name;
            $serviceprovider->father_name = $request->father_name;
            $serviceprovider->mother_name = $request->mother_name;
            $serviceprovider->mobile_number = $request->mobile_number;
            $serviceprovider->aadhar_number = $request->aadhar_number;
            $serviceprovider->origin_details = $request->origin_details;
            $serviceprovider->institution_studies_start_year = $request->institution_studies_start_year;
            $serviceprovider->institution_studies_completed_year = $request->institution_studies_completed_year;
            $serviceprovider->institute_provided_certificate_name = $request->institute_provided_certificate_name;
            $serviceprovider->feedback = $request->feedback;
            $serviceprovider->birth_date = $request->birth_date;
            $serviceprovider->door_number = $request->door_number;
            $serviceprovider->street_name = $request->street_name;
            $serviceprovider->nearby_landmark = $request->nearby_landmark;
            $serviceprovider->district_ward = $request->district_ward;
            $serviceprovider->village_city = $request->village_city;
            $serviceprovider->pincode = $request->pincode;
            $serviceprovider->postbox_number = $request->postbox_number;
            $serviceprovider->institution_name_and_city = $request->institution_name_and_city;
            $serviceprovider->gurunathar_name = $request->gurunathar_name;
            $serviceprovider->gurunathar_contact_number = $request->gurunathar_contact_number;
            // $serviceprovider->academic_year = $request->academic_year;
            $serviceprovider->institution_address = $request->institution_address;
            // $serviceprovider->vedha_institute_certificate_path = $request->vedha_institute_certificate_path;
            $serviceprovider->permanent_appointment_details_in_temple_and_years = $request->permanent_appointment_details_in_temple_and_years;
            $serviceprovider->temporary_appointment_details_in_temple_and_years = $request->temporary_appointment_details_in_temple_and_years;
            if ($request->recruitment_details_nithya_naimithya_temple_urchava_pooja !== null) {
                $serviceprovider->recruitment_details_nithya_naimithya_temple_urchava_pooja = implode(',', $request->recruitment_details_nithya_naimithya_temple_urchava_pooja);
            }
            // $serviceprovider->other_recruitment_details = $request->other_recruitment_details;
            $serviceprovider->own_business = $request->own_business;
            $serviceprovider->business_name = $request->business_name;
            $serviceprovider->business_details = $request->business_details;
            $serviceprovider->gst_number = $request->gst_number;
            $serviceprovider->business_started_year = $request->business_started_year;
            $serviceprovider->door_delivery = $request->door_delivery;

            // dd($request);
            if ($request->file('institute_certificate') !== null) {
                if ($request->file('institute_certificate')->isValid()) {
                    $institute_certificate = file_get_contents($request->file('institute_certificate')->getRealPath());
                    $serviceprovider->institute_certificate = base64_encode($institute_certificate);
                }
            }

            if ($request->file('photo') !== null) {
                if ($request->file('photo')->isValid()) {
                    $photo = file_get_contents($request->file('photo')->getRealPath());
                    $serviceprovider->photo = base64_encode($photo);
                }
            }

            if ($request->file('aadhar_image') !== null) {
                if ($request->file('aadhar_image')->isValid()) {
                    $aadhar_image = file_get_contents($request->file('aadhar_image')->getRealPath());
                    $serviceprovider->aadhar_image = base64_encode($aadhar_image);
                }
            }

            if ($request->file('business_photo') !== null) {
                if ($request->file('business_photo')->isValid()) {
                    $business_photo = file_get_contents($request->file('business_photo')->getRealPath());
                    $serviceprovider->business_photo = base64_encode($business_photo);
                }
            }

            if ($request->file('business_related_video') !== null) {
                if ($request->file('business_related_video')->isValid()) {
                    $business_related_video = file_get_contents($request->file('business_related_video')->getRealPath());
                    $serviceprovider->business_related_video = base64_encode($business_related_video);
                }
            }

            $serviceprovider->updated_by_id = Auth::user()->id;
            $serviceprovider->save();

            return back()->with('success', 'Archaka updated successfully!');

            // return response()->json($serviceprovider, 201);
            // } else {
            //     return response()->json(['message' => 'Unauthorized to update this resource'], 401);
            // }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function updateImage(Request $request, $id)
    {
        $serviceprovider = Serviceprovider::findOrFail($id);
        if (auth()->user()->is_admin == true or auth()->user()->id == $serviceprovider->provider_id) {
            if ($request->file('photo')->isValid()) {
                $photo = file_get_contents($request->file('photo')->getRealPath());
                $serviceprovider->photo = base64_encode($photo);
            }
            $serviceprovider->save();
            return response()->json(['message' => 'Image updated successfully'], 200);
        } else {
            return response()->json(['message' => 'Unauthorized to update this resource'], 401);
        }
    }

    public function getSearchArchakas(Request $request)
    {
        //Check for Onboarding Request Pending
        $onboardingRequest = Serviceprovider::where('provider_id', auth()->user()->id)
            ->where('is_active', 1)
            ->first();

        $subscription = Subscription::where('user_id', Auth::user()->id)
            ->where('subscription_ends_at', '>', Carbon::now())->first();
        if ($subscription || auth()->user()->is_admin) {
            // $serviceproviders = Serviceprovider::where('is_active', 1)->get();
            // return view('app.explore-archakas')->with('serviceproviders', $serviceproviders);
            return view('app.archakas')
                ->with('onboardingRequest', $onboardingRequest);
        } else {
            // return response()->json(['message' => 'Unauthorized'], 401);
            return redirect()->route('home');
        }
    }

    public function getListArchakas(Request $request)
    {
        $onboardingRequest = Serviceprovider::where('provider_id', auth()->user()->id)
            ->where('is_active', 1)
            ->first();
        $subscription = Subscription::where('user_id', Auth::user()->id)
            ->where('subscription_ends_at', '>', Carbon::now())->first();
        if ($subscription || auth()->user()->is_admin) {
            $serviceproviders = Serviceprovider::where('is_active', 1)
                ->where('pincode', $request->postal_code)
                ->where('is_approved', 1)
                ->select('id', 'provider_type', 'name_as_per_institution', 'birth_date', 'aadhar_number', 'mobile_number', 'provider_id')
                ->with([
                    'provider' => function ($query) {
                        $query->select('id', 'email'); // Specify the columns you want to retrieve
                    }
                ])->paginate(4);
            if ($serviceproviders->isNotEmpty()) {
                return view('app.archakas')
                    ->with('serviceproviders', $serviceproviders)
                    ->with('onboardingRequest', $onboardingRequest);
            } else {
                return view('app.archakas')
                    ->with('cstm_message', "Sorry! No Archakas are available for this postal code.")
                    ->with('onboardingRequest', $onboardingRequest);
            }
        } else {
            // return response()->json(['message' => 'Unauthorized'], 401);
            return redirect()->route('home');
        }
    }

    public function getAdminOnboarding(Request $request)
    {
        return view('app.admin.admin-serviceprovider');
    }

    public function apiList(Request $request)
    {
        $postal = $request->pincode;

        $data = \App\Models\Serviceprovider::where('pincode', $postal)
            ->where('is_active', 1)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }


    public function apiStore(Request $request)
    {
        $request->validate([
            'provider_type' => 'required',
            'mobile_number' => 'required|unique:serviceproviders'
        ]);

        $sp = \App\Models\Serviceprovider::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Saved successfully',
            'data' => $sp
        ]);
    }

    public function myProfile()
    {
        $profile = Serviceprovider::where('provider_id', auth()->user()->id)->first();

        if (!$profile) {
            return redirect()->back()->with('error', 'Profile not created yet');
        }

        return view('app.my-profile', compact('profile'));
    }


}
