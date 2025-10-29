<?php

namespace App\Models;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Model;


class TouristAttraction extends Model
{
    protected $fillable = [
        'admin_id',
        'tourist_attraction_name',
        'hero_image',
        'description',
        'attributes',
        'location',
        'latitude',
        'longitude',
        'status',
        'category',
        'facilities',
        'tourist_attraction_photos',
        'tourist_attraction_videos',
    ];

    public static function getCategoryEnumValues()
    {
        return [
            'Alam',
            'Kuliner',
            'Budaya',
            'Sejarah',
            'Seni',
            'Rekreasi',
            'Desa Wisata',
            'Religi',
        ];
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function electronicTickets()
    {
        return $this->hasOne(ElectronicTicket::class);
    }
}
