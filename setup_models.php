<?php
$modelsDir = __DIR__ . '/app/Models';
if (!is_dir($modelsDir)) mkdir($modelsDir, 0777, true);

$models = [
    'User' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use OwenIt\Auditing\Contracts\Auditable;

class User extends Authenticatable implements Auditable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'name', 'email', 'password', 'is_active', 'rdc_center_id', 'role_id'
    ];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function role() { return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'role_id'); }
    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function deliveries() { return $this->hasMany(Delivery::class, 'driver_id'); }
    public function collectedPayments() { return $this->hasMany(Payment::class, 'collected_by'); }

    public function scopeActive($query) { return $query->where('is_active', true); }
}
EOT,

    'Role' => <<<'EOT'
<?php
namespace App\Models;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    // Spatie Role already handles relationships to Permissions and Users
    protected $fillable = ['name', 'guard_name'];
}
EOT,

    'RdcCenter' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RdcCenter extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'code', 'manager_id', 'latitude', 'longitude', 'address'];

    public function manager() { return $this->belongsTo(User::class, 'manager_id'); }
    public function users() { return $this->hasMany(User::class); }
    public function inventories() { return $this->hasMany(Inventory::class); }
    public function stockTransfersFrom() { return $this->hasMany(StockTransfer::class, 'from_rdc_id'); }
    public function stockTransfersTo() { return $this->hasMany(StockTransfer::class, 'to_rdc_id'); }
    public function orders() { return $this->hasMany(Order::class); }
    public function deliveryRoutes() { return $this->hasMany(DeliveryRoute::class); }
    public function vehicles() { return $this->hasMany(Vehicle::class); }
}
EOT,

    'Category' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'parent_id', 'image'];

    public function parent() { return $this->belongsTo(Category::class, 'parent_id'); }
    public function children() { return $this->hasMany(Category::class, 'parent_id'); }
    public function products() { return $this->hasMany(Product::class); }
}
EOT,

    'Product' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'sku', 'barcode', 'description', 'price', 'category_id', 'image'];
    protected $casts = ['price' => 'decimal:2'];

    public function category() { return $this->belongsTo(Category::class); }
    public function inventories() { return $this->hasMany(Inventory::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function stockTransferItems() { return $this->hasMany(StockTransferItem::class); }
    public function promotions() { return $this->belongsToMany(Promotion::class); }
}
EOT,

    'Promotion' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Promotion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'description', 'discount_type', 'discount_value', 'start_date', 'end_date', 'is_active'];
    protected $casts = [
        'discount_value' => 'decimal:2', 
        'start_date' => 'date', 
        'end_date' => 'date', 
        'is_active' => 'boolean'
    ];

    public function products() { return $this->belongsToMany(Product::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    
    public function scopeActive($query) { 
        return $query->where('is_active', true)
                     ->where('start_date', '<=', now())
                     ->where('end_date', '>=', now()); 
    }
}
EOT,

    'Inventory' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventories';
    protected $fillable = ['rdc_center_id', 'product_id', 'quantity_available', 'quantity_reserved', 'reorder_level'];

    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function inventoryMovements() { 
        return $this->hasMany(InventoryMovement::class, 'product_id', 'product_id')
                    ->where('rdc_center_id', $this->rdc_center_id); 
    }

    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
EOT,

    'InventoryMovement' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    protected $fillable = ['rdc_center_id', 'product_id', 'user_id', 'type', 'quantity', 'reference_type', 'reference_id', 'notes'];

    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function performedBy() { return $this->belongsTo(User::class, 'user_id'); }
    public function reference() { return $this->morphTo(); }
    
    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
EOT,

    'StockTransfer' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockTransfer extends Model
{
    use HasFactory;
    protected $fillable = ['from_rdc_id', 'to_rdc_id', 'status', 'requested_by', 'approved_by'];

    public function fromRdc() { return $this->belongsTo(RdcCenter::class, 'from_rdc_id'); }
    public function toRdc() { return $this->belongsTo(RdcCenter::class, 'to_rdc_id'); }
    public function items() { return $this->hasMany(StockTransferItem::class); }
    public function requestedBy() { return $this->belongsTo(User::class, 'requested_by'); }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }
    
    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            $rdcId = auth()->user()->rdc_center_id;
            return $query->where(function($q) use ($rdcId) {
                $q->where('from_rdc_id', $rdcId)->orWhere('to_rdc_id', $rdcId);
            });
        }
        return $query;
    }
}
EOT,

    'StockTransferItem' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockTransferItem extends Model
{
    protected $fillable = ['stock_transfer_id', 'product_id', 'quantity_requested', 'quantity_transferred'];

    public function stockTransfer() { return $this->belongsTo(StockTransfer::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
EOT,

    'Order' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['order_number', 'user_id', 'rdc_center_id', 'status', 'total_amount', 'delivery_lat', 'delivery_lng'];
    protected $casts = ['total_amount' => 'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function delivery() { return $this->hasOne(Delivery::class); }
    public function invoice() { return $this->hasOne(Invoice::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function returnRequests() { return $this->hasMany(ReturnRequest::class); }

    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
EOT,

    'OrderItem' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'promotion_id', 'quantity', 'price'];
    protected $casts = ['price' => 'decimal:2'];

    public function order() { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function promotion() { return $this->belongsTo(Promotion::class); }
}
EOT,

    'Delivery' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = ['order_id', 'delivery_route_id', 'status', 'gps_lat', 'gps_lng', 'stop_sequence', 'proof_of_delivery_url'];

    public function order() { return $this->belongsTo(Order::class); }
    public function route() { return $this->belongsTo(DeliveryRoute::class, 'delivery_route_id'); }
}
EOT,

    'DeliveryRoute' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeliveryRoute extends Model
{
    use SoftDeletes;
    protected $fillable = ['rdc_center_id', 'driver_id', 'vehicle_id', 'route_date', 'status'];
    protected $casts = ['route_date' => 'date'];

    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function driver() { return $this->belongsTo(User::class, 'driver_id'); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function deliveries() { return $this->hasMany(Delivery::class); }
    
    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
EOT,

    'Vehicle' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes;
    protected $fillable = ['rdc_center_id', 'license_plate', 'type', 'capacity', 'is_active'];
    protected $casts = ['capacity' => 'decimal:2', 'is_active' => 'boolean'];

    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function deliveryRoutes() { return $this->hasMany(DeliveryRoute::class); }
    
    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
EOT,

    'Invoice' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;
    protected $fillable = ['order_id', 'user_id', 'invoice_number', 'total_amount', 'tax_amount', 'status', 'due_date'];
    protected $casts = ['total_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'due_date' => 'date'];

    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
EOT,

    'Payment' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['invoice_id', 'order_id', 'collected_by', 'amount', 'method', 'status'];
    protected $casts = ['amount' => 'decimal:2'];

    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function collectedBy() { return $this->belongsTo(User::class, 'collected_by'); }
}
EOT,

    'ReturnRequest' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    protected $fillable = ['return_number', 'order_id', 'user_id', 'reviewed_by', 'status', 'reason', 'description'];

    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(ReturnItem::class); }
    public function reviewedBy() { return $this->belongsTo(User::class, 'reviewed_by'); }
}
EOT,

    'ReturnItem' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ReturnItem extends Model
{
    protected $fillable = ['return_request_id', 'order_item_id', 'product_id', 'quantity', 'condition'];

    public function returnRequest() { return $this->belongsTo(ReturnRequest::class); }
    public function orderItem() { return $this->belongsTo(OrderItem::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
EOT,

    'Notification' => <<<'EOT'
<?php
namespace App\Models;
use Illuminate\Notifications\DatabaseNotification;

class Notification extends DatabaseNotification
{
    public function user() { return $this->belongsTo(User::class, 'notifiable_id'); }
}
EOT,

    'AuditLog' => <<<'EOT'
<?php
namespace App\Models;
use OwenIt\Auditing\Models\Audit;

class AuditLog extends Audit
{
    protected $table = 'audit_logs';

    public function user() { return $this->belongsTo(User::class, 'user_id'); }
}
EOT,

];

foreach ($models as $name => $code) {
    file_put_contents($modelsDir . '/' . $name . '.php', $code);
}

echo "All models generated successfully.";
