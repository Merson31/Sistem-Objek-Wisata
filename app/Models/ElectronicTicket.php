<?php

namespace App\Models;

use App\Models\TicketOrder;
use App\Models\TouristAttraction;
use Illuminate\Database\Eloquent\Model;

class ElectronicTicket extends Model
{
    protected $fillable = [
        'admin_id',
        'tourist_attraction_id',
        'ticket_price_international',
        'ticket_price_adult',
        'ticket_price_researcher',
        'ticket_price_child',
        'payment_method',
        'account_holder_name',
        'account_number',
        'payment_method',
        'foundation_retribution',
        'government_retribution',
    ];

    public function ticketOrder() 
    {
        return $this->belongsTo(TicketOrder::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
    
    public function touristAttraction()
    {
        return $this->belongsTo(TouristAttraction::class);
    }
}
