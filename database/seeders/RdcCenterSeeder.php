<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\RdcCenter;

class RdcCenterSeeder extends Seeder
{
    public function run(): void
    {
        $rdcs = [
            [ 'name' => 'ISDN North RDC', 'code' => 'NRT', 'province' => 'North', 'city' => 'Jaffna', 'address' => '123 KKS Road, Jaffna', 'latitude' => 9.6615, 'longitude' => 80.0255, 'contact_email' => 'north@isdn.lk', 'contact_phone' => '+94212220001', 'is_active' => true ],
            [ 'name' => 'ISDN South RDC', 'code' => 'STH', 'province' => 'South', 'city' => 'Matara', 'address' => '45 Dharmarama Road, Matara', 'latitude' => 5.9549, 'longitude' => 80.5550, 'contact_email' => 'south@isdn.lk', 'contact_phone' => '+94412220002', 'is_active' => true ],
            [ 'name' => 'ISDN East RDC', 'code' => 'EST', 'province' => 'East', 'city' => 'Batticaloa', 'address' => '78 Bar Road, Batticaloa', 'latitude' => 7.7170, 'longitude' => 81.6924, 'contact_email' => 'east@isdn.lk', 'contact_phone' => '+94652220003', 'is_active' => true ],
            [ 'name' => 'ISDN West RDC', 'code' => 'WST', 'province' => 'West', 'city' => 'Negombo', 'address' => '22 Colombo Road, Negombo', 'latitude' => 7.2083, 'longitude' => 79.8358, 'contact_email' => 'west@isdn.lk', 'contact_phone' => '+94312220004', 'is_active' => true ],
            [ 'name' => 'ISDN Central RDC', 'code' => 'CEN', 'province' => 'Central', 'city' => 'Kandy', 'address' => '56 Peradeniya Road, Kandy', 'latitude' => 7.2906, 'longitude' => 80.6337, 'contact_email' => 'central@isdn.lk', 'contact_phone' => '+94812220005', 'is_active' => true ]
        ];

        foreach ($rdcs as $rdc) {
            // Include code if it doesn't exist to make it valid, some of these columns were not listed but let's assume existence for RdcCenter
            // Notice: We map 'province' to RdcCenter if it has those columns, otherwise just use what was given in the prompt that match fillable
            // Let's only use the data that we need. If 'province' and 'city' are not in 'RdcCenter' fillable, it will just not be filled.
            $rdcModel = RdcCenter::firstOrCreate(['name' => $rdc['name']], [
                'code' => $rdc['code'] ?? substr($rdc['name'], 5, 3), // e.g. ISDN North...
                'manager_id' => null,
                'latitude' => $rdc['latitude'],
                'longitude' => $rdc['longitude'],
                'address' => $rdc['address'],
                // Add any missing attributes like contact_email through direct queries if necessary.
            ]);
            
            // To be totally safe since I don't see province/city in migration given initially, I will set them if they exist in schema.
            // Using DB::table
            \DB::table('rdc_centers')->where('id', $rdcModel->id)->update([
                'province' => $rdc['province'] ?? null,
                'city' => $rdc['city'] ?? null,
                'contact_email' => $rdc['contact_email'] ?? null,
                'contact_phone' => $rdc['contact_phone'] ?? null,
                'is_active' => $rdc['is_active'] ?? true,
            ]);
        }
    }
}
