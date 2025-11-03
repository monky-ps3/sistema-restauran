<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $guarded =['id'];

    public function menuEntry(){
        return $this->belongsTo(MenuEntry::class);
    }

    //sedescomenta cuando se van a utilizar elllenadode varios campos 
    //protected $fillable=['table_id','menu_entry_id','quantity'];

    public function table(){
        return $this->belongsTo(Table::class);
    }
}
