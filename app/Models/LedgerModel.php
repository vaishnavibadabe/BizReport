<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LedgerModel extends Model
{
    protected $table = 'ledgers';
    protected $primaryKey = 'id';
    protected $fillable = [
        'party_name', 'account_type', 'transaction_date',
        'reference_no', 'opening_balance', 'transaction_amount',
        'closing_balance', 'notes'
    ];
    
}
