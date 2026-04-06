<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = ['invoice_number', 'customer_number', 'customer_name', 'status_id', 'is_active'];

    // Relationship: An order tracks one status 
    public function status() {
        return $this->belongsTo(Status::class);
    }

    // Relationship: An order contains 0..1 evidence 
    public function evidence() {
        return $this->hasOne(Evidence::class);
    }

    // Logical Delete Methods 
    public function logicalDelete() {
        $this->is_active = false;
        $this->save();
    }

    public function restore() {
        $this->is_active = true;
        $this->save();
    }
}
