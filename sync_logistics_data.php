<?php
use App\Models\Inventory;
use App\Models\User;

foreach(Inventory::where('rdc_center_id', 1)->get() as $inv) {
    if ($inv->quantity_on_hand > 0 && $inv->quantity_available == 0) {
        $inv->update([
            'quantity_available' => $inv->quantity_on_hand,
            'reorder_level' => 33
        ]);
    }
}

// Make sure Logistics Officer exists and has right RDC
User::updateOrCreate(['email' => 'logistics.north@isdn.lk'], [
    'name' => 'Logistics Officer North',
    'password' => bcrypt('password'),
    'role_id' => 5,
    'rdc_center_id' => 1
]);

echo "Logistics Dashboard data and permissions synced.\n";
