<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class InventoryController extends Controller
{
    //

    public function index(){
        $items = Item::all();
        return view('inventory', ['items' => $items]);
    }

    public function store(Request $request){
        Item::create(['name' => $request->input('item')]);
        return redirect('/inventory');
    }

    public function destroy($id){
        Item::destroy($id);
        return redirect('/inventory');
    }

    public function edit($id){
        $item = Item::findOrFail($id);
        return view('edit',['item'=>$item]);
    }

    public function update(Request $request, $id){
        $item = Item::findOrFail($id);
        $item->name = $request->input('item');
        $item->save();
        return redirect(('/inventory'));
    }
}
