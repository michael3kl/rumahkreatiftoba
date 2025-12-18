<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Http\Requests\StoreWarehouseRequest;
use App\Http\Requests\UpdateWarehouseRequest;
use App\Http\Requests\WarehouseRequest;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = $request->input('query') ?? '';
        $warehouses = Warehouse::with('category')
            ->where('user_id', auth()->user()->id)
            ->where('product_name', 'LIKE', '%' . $query . '%')
            ->paginate(10);

        $total = Warehouse::all()->count();
        $categories_warehouse = Warehouse::select(DB::raw('count(*) as total'))->groupBy('category_id')->get();

        // return $warehouses;
        return view('user.toko.warehouse.index', compact('warehouses', 'total', 'categories_warehouse'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        return view('user.toko.warehouse.add', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreWarehouseRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(WarehouseRequest $request)
    {
        $input = $request->validated();

        Warehouse::create(
            [
                'merchant_id' => auth()->user()->merchant->merchant_id,
                'category_id' => $input['jenis_produk'],
                'user_id' => auth()->user()->id,
                'product_name' => $input['nama_produk'],
                'product_description' => $input['deskripsi_produk'],
                'image' => 'example.png',
                'price' => $input['harga'],
                'heavy' => $input['berat'],
                'stok' => $input['jumlah'],
                'expired_at' => Carbon::createFromFormat('Y-m-d h:i:s', date('Y-m-d h:i:s', strtotime($input['expired_date'])))->format('Y-m-d h:i:s'),
                'is_request' => 1,
                'is_accepted' => 0,
                'alasan_ditolak' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia eligendi deleniti cum tempore. Ipsa laudantium architecto perspiciatis cupiditate, rerum omnis temporibus non. Ducimus beatae deleniti, hic esse dignissimos recusandae maxime!',
                'in_gallery' => 0,
                'is_deleted' => 0,
            ]
        );

        return redirect()->route('warehouse.index')->with('status', 'Success menambah request');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Warehouse  $warehouse
     * @return \Illuminate\Http\Response
     */
    public function show(Warehouse $warehouse)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Warehouse  $warehouse
     * @return \Illuminate\Http\Response
     */
    public function edit(Warehouse $warehouse)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateWarehouseRequest  $request
     * @param  \App\Models\Warehouse  $warehouse
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Warehouse  $warehouse
     * @return \Illuminate\Http\Response
     */
    public function destroy(Warehouse $warehouse)
    {
        //
    }
}
