<?php

namespace App\Http\Controllers;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(Request $request) {
    // Pagination, search, filters
        return Restaurant::paginate(10);
    }

    public function orders($id, Request $request) {
        // Filter by date range, hour range
        $orders = Order::where('restaurant_id', $id)->get();
        // Calculate Daily Orders, Revenue, AOV, Peak Hour
        return $orders;
    }

    public function topRevenue(Request $request) {
        // Calculate top 3 restaurants by revenue
        return Restaurant::withSum('orders', 'amount')
            ->orderByDesc('orders_sum_amount')
            ->take(3)
            ->get();
    }
}
