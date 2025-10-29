<?php

namespace App\Models;

use App\Models\User;
use App\Models\ElectronicTicket;
use Illuminate\Database\Eloquent\Model;

class TicketOrder extends Model
{
    protected $fillable = [
        'electronic_ticket_id',
        'admin_id',
        'user_id',
        'purchase_date',
        'valid_until',
        'visitor_count',
        'visit_date',
        'international_ticket_quantity',
        'male_international_ticket_quantity',
        'female_international_ticket_quantity',
        'international_visitor_country',
        'adult_ticket_quantity',
        'male_adult_ticket_quantity',
        'female_adult_ticket_quantity',
        'researcher_ticket_quantity',
        'male_researcher_ticket_quantity',
        'female_researcher_ticket_quantity',
        'child_ticket_quantity',
        'male_child_ticket_quantity',
        'female_child_ticket_quantity',
        'total_price',
        'foundation_revenue',
        'government_revenue',
        'payment_option',
        'payment_status',
        'payment_receipt',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function electronicTicket() 
    {
        return $this->belongsTo(ElectronicTicket::class);
    }

    public function touristAttraction()
    {
        return $this->hasOneThrough(
            TouristAttraction::class,
            ElectronicTicket::class,
            'id',                    // Foreign key di tabel ElectronicTicket
            'id',                    // Foreign key di tabel TouristAttraction
            'electronic_ticket_id',  // Local key di tabel TicketOrder
            'tourist_attraction_id'  // Local key di tabel ElectronicTicket
        );
    }

}
