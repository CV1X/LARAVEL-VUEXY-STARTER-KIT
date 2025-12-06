<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Http\Request;
use App\Helpers\Helpers;

class WarehouseController extends Controller
{
    public function index()
    {
        Helpers::isDev();
        return view('content.warehouses.index');
    }

    public function list()
    {
        Helpers::isDev();
        $warehouses = Warehouse::with('responsibleUser')->get();
        $data = [];
        foreach ($warehouses as $warehouse) {
            $data[] = [
                'id' => $warehouse->id_warehouse,
                'name' => $warehouse->warehouse_name,
                'company_name' => $warehouse->warehouse_nume_firma,
                'cui' => $warehouse->warehouse_cui_firma,
                'responsible' => $warehouse->responsibleUser ? $warehouse->responsibleUser->user_name : 'N/A',
                'responsible_id' => $warehouse->warehouse_user_responsabil,
                'created_at' => $warehouse->warehouse_created_at,
                'status' => $warehouse->warehouse_status ?? 'active',
            ];
        }
        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        Helpers::isDev();
        $request->validate([
            'warehouse_name' => 'required|string|max:50',
            'warehouse_nume_firma' => 'nullable|string|max:50',
            'warehouse_cui_firma' => 'nullable|string|max:50',
            'warehouse_user_responsabil' => 'nullable|integer|exists:users,id_user',
            'warehouse_status' => 'nullable|in:active,inactive',
        ]);

        Warehouse::create([
            'warehouse_name' => $request->warehouse_name,
            'warehouse_nume_firma' => $request->warehouse_nume_firma,
            'warehouse_cui_firma' => $request->warehouse_cui_firma,
            'warehouse_user_responsabil' => $request->warehouse_user_responsabil,
            'warehouse_created_at' => now(),
            'warehouse_status' => $request->warehouse_status ?? 'active',
        ]);

        return response()->json(['message' => 'Warehouse created successfully']);
    }

    public function update(Request $request, $id)
    {
        Helpers::isDev();
        $request->validate([
            'warehouse_name' => 'required|string|max:50',
            'warehouse_nume_firma' => 'nullable|string|max:50',
            'warehouse_cui_firma' => 'nullable|string|max:50',
            'warehouse_user_responsabil' => 'nullable|integer|exists:users,id_user',
            'warehouse_status' => 'nullable|in:active,inactive',
        ]);

        $warehouse = Warehouse::findOrFail($id);
        $warehouse->update([
            'warehouse_name' => $request->warehouse_name,
            'warehouse_nume_firma' => $request->warehouse_nume_firma,
            'warehouse_cui_firma' => $request->warehouse_cui_firma,
            'warehouse_user_responsabil' => $request->warehouse_user_responsabil,
            'warehouse_status' => $request->warehouse_status ?? 'active',
        ]);

        return response()->json(['message' => 'Warehouse updated successfully']);
    }

    public function destroy($id)
    {
        Helpers::isDev();
        $warehouse = Warehouse::findOrFail($id);
        $warehouse->delete();
        return response()->json(['message' => 'Warehouse deleted successfully']);
    }
    
    public function getUsers() {
        Helpers::isDev();
        $users = User::select('id_user', 'user_name')->get();
        return response()->json($users);
    }

    public function switchWarehouse($id)
    {
        Helpers::isDev();
        $warehouse = Warehouse::findOrFail($id);
        session(['selected_warehouse_id' => $warehouse->id_warehouse]);
        session(['selected_warehouse_name' => $warehouse->warehouse_name]);
        return redirect()->back()->with('success', 'Warehouse switched to ' . $warehouse->warehouse_name);
    }
}
