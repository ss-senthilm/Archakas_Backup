<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Serviceprovider;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithValidation;

class ServiceProviderImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    use Importable;

    public function model(array $row)
    {
        // dd($row['email']);
        // $user = new user([
        //     'email' => $row['email'],
        //     'name' => $row['name'],
        //     'password' => Hash::make($row['password']),
        //     // Add other columns as per your user model
        // ]);

        // Get the user if exists, else create a new one
        // $email = $row['email'];
        $user = User::updateOrCreate(['email' => $row['email']], [
            'name' => $row['name'],
            'password' => Hash::make($row['password']),
        ]);


        $providerType = trim($row['provider_type'] ?? '');

        if (!in_array($providerType, Serviceprovider::ALLOWED_PROVIDERS)) {
            logger()->warning('Skipped provider import', [
                'row' => $row,
                'value' => $providerType
            ]);
            return null; // 👈 IMPORTANT
        }

        if (empty($row['email'])) {
            logger()->warning('Skipped row due to empty email', $row);
            return null;
        }
        $service_provider = Serviceprovider::updateOrCreate(
            ['provider_id' => $user->id],
            [
                'created_by_id' => auth()->user()->id,
                'updated_by_id' => auth()->user()->id,
                'provider_type' => $row['provider_type'],
                'name_as_per_institution' => $row['name_as_per_institution'],
                'type' => $row['type'],
                'mobile_number' => $row['mobile_number'],
                'aadhar_number' => $row['aadhar_number'],
                'birth_date' => date('Y-m-d', strtotime($row['birth_date'])),
                'door_number' => $row['door_number'],
                'street_name' => $row['street_name'],
                'nearby_landmark' => $row['nearby_landmark'],
                'district_ward' => $row['district_ward'],
                'village_city' => $row['village_city'],
                'pincode' => $row['pincode'],
                // 'postbox_number' => $row['postbox_number'],
                'institution_name_and_city' => $row['institution_name_and_city'],
                'gurunathar_name' => $row['gurunathar_name'],
                'gurunathar_contact_number' => $row['gurunathar_contact_number'],
                'academic_year' => $row['academic_year'],
                'institution_address' => $row['institution_address'],
                'permanent_appointment_details_in_temple_and_years' => $row['permanent_appointment_details_in_temple_and_years'],
                'temporary_appointment_details_in_temple_and_years' => $row['temporary_appointment_details_in_temple_and_years'],
                'recruitment_details_nithya_naimithya_temple_urchava_pooja' => $row['recruitment_details_nithya_naimithya_temple_urchava_pooja'],
                'other_recruitment_details' => $row['other_recruitment_details'],
                'own_business' => $row['own_business'],
                'business_name' => $row['business_name'],
                'business_details' => $row['business_details'],
                'gst_number' => $row['gst_number'],
                'business_started_year' => $row['business_started_year'],
                'door_delivery' => $row['door_delivery'],
                'origin_details' => $row['origin_details'],
                'institution_studies_start_year' => $row['institution_studies_start_year'],
                'institution_studies_completed_year' => $row['institution_studies_completed_year'],
                'feedback' => $row['feedback'],
                'grandfather_name' => $row['grandfather_name'],
                'father_name' => $row['father_name'],
                'mother_name' => $row['mother_name'],
                'is_approved' => 1,
                'approved_rejected_by_id' => auth()->user()->id,
                'approved_rejected_on' => now(),
                'created_by_id' => auth()->user()->id,
                'updated_by_id' => auth()->user()->id,
                // Add other columns as per your service provider model
            ]
        );

        return $user;

    }

    // public function rules(): array
    // {
    //     return [
    //         'name' => 'required',
    //         'password' => 'required|min:5',
    //         'email' => 'required|email|unique:users'
    //     ];
    // }

    /**
     * Get the batch size for chunk reading.
     *
     * @return int
     */
    public function batchSize(): int
    {
        return 1; // Adjust batch size for performance
    }

    /**
     * Get the chunk size for chunk reading.
     *
     * @return int
     */
    public function chunkSize(): int
    {
        return 1; // Adjust chunk size for performance
    }
}
