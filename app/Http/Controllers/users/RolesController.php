<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolesController extends Controller
{
  public function index()
  {
    $warehouseId = session('selected_warehouse_id');
    $user = auth()->user();

    if ($user->user_role !== 1 && !$user->hasPermissionTo('Roluri', 'Vizualizare')) {
        abort(403, 'Nu aveți permisiunea de a vizualiza rolurile.');
    }

    // If user is not Dev (role 1), force their warehouse
    if ($user->user_role !== 1) {
        $warehouseId = $user->user_id_warehouse;
    }

    $roles = Role::with('users')->withCount('users')
                 ->where('role_name', '!=', 'Dev')
                 ->where(function($q) use ($warehouseId) {
                     $q->where('role_id_warehouse', $warehouseId)
                       ->orWhereNull('role_id_warehouse'); // Assuming NULL means global/default
                 })
                 ->get();

    // Group permissions by module
    $permissions = Permission::all()->groupBy('permission_module');

    return view('content.users.roles', compact('roles', 'permissions'));
  }

  public function store(Request $request)
  {
    if (auth()->user()->user_role !== 1 && !auth()->user()->hasPermissionTo('Roluri', 'Creare')) {
        return response()->json(['message' => 'Nu aveți permisiunea de a crea roluri.'], 403);
    }

    $request->validate([
        'modalRoleName' => 'required|string|max:50',
        'permissions' => 'array'
    ]);

    $warehouseId = session('selected_warehouse_id');
    $user = auth()->user();
    if ($user->user_role !== 1) {
        $warehouseId = $user->user_id_warehouse;
    }

    DB::transaction(function () use ($request, $warehouseId, $user) {
        $role = Role::create([
            'role_name' => $request->modalRoleName,
            'role_id_warehouse' => $warehouseId,
            'role_created_by' => $user->id_user,
            'role_created_at' => now()
        ]);

        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        }
    });

    return response()->json(['message' => 'Rolul a fost creat cu succes']);
  }

  public function update(Request $request, $id)
  {
      if (auth()->user()->user_role !== 1 && !auth()->user()->hasPermissionTo('Roluri', 'Editare')) {
          return response()->json(['message' => 'Nu aveți permisiunea de a edita roluri.'], 403);
      }

      $request->validate([
          'modalRoleName' => 'required|string|max:50',
          'permissions' => 'array'
      ]);

      $role = Role::findOrFail($id);

      DB::transaction(function () use ($request, $role) {
          $role->update([
              'role_name' => $request->modalRoleName
          ]);

          if ($request->has('permissions')) {
              $role->permissions()->sync($request->permissions);
          } else {
              $role->permissions()->detach();
          }
      });

      return response()->json(['message' => 'Rolul a fost actualizat cu succes']);
  }
  
  public function destroy($id)
  {
      if (auth()->user()->user_role !== 1 && !auth()->user()->hasPermissionTo('Roluri', 'Stergere')) {
          return response()->json(['message' => 'Nu aveți permisiunea de a șterge roluri.'], 403);
      }

      $role = Role::findOrFail($id);
      // Check if role has users?
      if ($role->users()->count() > 0) {
          return response()->json(['message' => 'Nu se poate șterge un rol care are utilizatori atribuiți.'], 422);
      }
      
      $role->delete();
      return response()->json(['message' => 'Rolul a fost șters cu succes']);
  }

  public function getRole($id)
  {
      $role = Role::with('permissions')->findOrFail($id);
      return response()->json($role);
  }
}
