<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ordonnance extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'patient_id'];

    public function details()
    {
        $instance = new Detail();
        $table = $this->getTable();
        $parts = explode('.', $table);

        if (count($parts) > 1) {
             $instance->setTable($parts[0] . '.details');
        }

        return new \Illuminate\Database\Eloquent\Relations\HasMany(
            $instance->newQuery(),
            $this,
            $instance->getTable().'.ordonnance_id',
            $this->getKeyName()
        );
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
