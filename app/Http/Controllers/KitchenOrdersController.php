<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\Role;
use App\Models\Order;
use Illuminate\Http\Request;

class KitchenOrdersController extends Controller
{   
    ///Request $request es para el axios interval 
    public function index(Request $request)
    {

          $pendingOrders= Order::with(['menuEntry', 'table'])
                ->where('status', OrderStatus::Pending)->get();
        //si la peticion es por axios que requiera json
        if($request->wantsJson()){
            return $pendingOrders;
        }

        return view('kitchen.index', [
            //ordenes pendientes
            'pendingOrders' => Order::with(['menuEntry', 'table'])
                ->where('status', OrderStatus::Pending)->get(),

            //ordenes ya preparadas 
            'preparingOrders' => Order::with(['menuEntry', 'table'])
                ->where('status', OrderStatus::Preparing)
                ->get(),

            //ordenes completadas
            'completedOrders' => Order::with(['menuEntry', 'table'])
                ->where('status', OrderStatus::Completed)
                ->get(),

                'orderStatus'=>OrderStatus::toArray(),
        ]);
    }
}
