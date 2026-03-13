<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Praticien extends Model
{
    use HasFactory;

    protected $table = 'Reference.praticiens';

    protected $fillable = [
        'nom', 'prenom', 'pays', 'numero_agrement',
        'specialite_id', 'telephone', 'email'
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($praticien) {
            $schemaName = 'Consultation_' . $praticien->id;

            // 1. Create Schema
            DB::statement("CREATE SCHEMA IF NOT EXISTS \"$schemaName\"");

            // 2. Create Ordonnances Table
            DB::statement("CREATE TABLE \"$schemaName\".\"ordonnances\" (
                id bigserial PRIMARY KEY,
                date timestamp(0) without time zone,
                patient_id bigint NOT NULL,
                created_at timestamp(0) without time zone,
                updated_at timestamp(0) without time zone,
                CONSTRAINT fk_ordonnances_patient FOREIGN KEY (patient_id) REFERENCES \"Patient\".\"patients\" (id)
            )");

            // 3. Create Details Table
            DB::statement("CREATE TABLE \"$schemaName\".\"details\" (
                id bigserial PRIMARY KEY,
                ordonnance_id bigint NOT NULL,
                code_medicament varchar(255),
                posologie text,
                created_at timestamp(0) without time zone,
                updated_at timestamp(0) without time zone,
                CONSTRAINT fk_details_ordonnance FOREIGN KEY (ordonnance_id) REFERENCES \"$schemaName\".\"ordonnances\" (id) ON DELETE CASCADE,
                CONSTRAINT fk_details_medicament FOREIGN KEY (code_medicament) REFERENCES \"Reference\".\"medicaments\" (code_medicament)
            )");
        });
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }
}
