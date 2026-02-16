<?php
namespace App\Imports;
use App\Models\Serviceprovider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ServiceProviderImport implements OnEachRow, WithHeadingRow
{
    private const ALLOWED_PROVIDERS = [
        'sivachariyar',
        'iyengar',
        'other brahmin',
        'saurashtra brahmin',
        'general users',
        'temple workers',
    ];

    public function onRow(Row $row)
    {
        $data = $row->toArray();
        $providerType = strtolower(trim($data['provider_type'] ?? ''));

        $isValid = in_array($providerType, self::ALLOWED_PROVIDERS);

        Serviceprovider::create([
            'provider_type' => $providerType,
            'name_as_per_institution' => $data['name_as_per_institution'] ?? null,
            'mobile_number' => $data['mobile_number'] ?? null,
            'pincode' => $data['pincode'] ?? null,

            'is_valid' => $isValid ? 1 : 0,   
            'is_active' => 1,
            'is_approved' => 0,              
            'created_by_id' => Auth::id(),
            'updated_by_id' => Auth::id(),
        ]);
    }
}


?>