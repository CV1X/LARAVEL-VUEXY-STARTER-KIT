<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\UserPermissionOverride;

class UsersController extends Controller
{
  public function updatePermissions(Request $request, $id) {
    $currentUser = auth()->user();
    
    // Permission check: Only Admins or users with 'Permisiuni -> Editare' can change permissions
    if ($currentUser->user_role !== 1 && !$currentUser->hasPermissionTo('Permisiuni', 'Editare')) {
        return response()->json(['message' => 'Nu aveți permisiunea de a modifica permisiunile.'], 403);
    }

    $targetUser = User::find($id);
    if (!$targetUser) {
        return response()->json(['message' => 'Utilizatorul nu a fost găsit.'], 404);
    }

    // Warehouse check
    if ($currentUser->user_role !== 1) {
        if ($targetUser->user_id_warehouse !== $currentUser->user_id_warehouse) {
            return response()->json(['message' => 'Nu aveți acces la acest utilizator.'], 403);
        }
    }

    $submittedPermissions = $request->input('permissions', []); // Array of permission IDs
    $allPermissions = Permission::all();
    
    // Get target user's role permissions
    $rolePermissions = [];
    if ($targetUser->role) {
        $rolePermissions = $targetUser->role->permissions->pluck('id_permission')->toArray();
    }

    foreach ($allPermissions as $perm) {
        $permId = $perm->id_permission;
        $shouldHave = in_array($permId, $submittedPermissions);
        $roleHas = in_array($permId, $rolePermissions);

        if ($shouldHave != $roleHas) {
            // Create or update override
            UserPermissionOverride::updateOrCreate(
                [
                    'upo_id_user' => $targetUser->id_user,
                    'upo_id_permission' => $permId
                ],
                [
                    'upo_granted' => $shouldHave ? 1 : 0
                ]
            );
        } else {
            // Remove override if it matches role (restore default)
            UserPermissionOverride::where('upo_id_user', $targetUser->id_user)
                                  ->where('upo_id_permission', $permId)
                                  ->delete();
        }
    }

    return response()->json(['message' => 'Permisiunile au fost actualizate cu succes.']);
  }

  public function updateProfile(Request $request, $id) {
    $currentUser = auth()->user();
    $targetUser = User::find($id);

    if (!$targetUser) {
        return response()->json(['message' => 'Utilizatorul nu a fost găsit.'], 404);
    }

    // Permission check: Self or Admin/Permission
    $isSelf = $currentUser->id_user === $targetUser->id_user;
    $canEditOthers = $currentUser->user_role === 1 || $currentUser->hasPermissionTo('Utilizatori', 'Editare');

    if (!$isSelf && !$canEditOthers) {
        return response()->json(['message' => 'Nu aveți permisiunea de a edita acest utilizator.'], 403);
    }

    $request->validate([
        'user_name' => 'required|string|max:255',
        'user_email' => 'required|email|unique:users,user_email,' . $id . ',id_user',
    ]);

    $targetUser->user_name = $request->user_name;
    $targetUser->user_email = $request->user_email;
    $targetUser->save();

    return response()->json(['message' => 'Profilul a fost actualizat cu succes.']);
  }

  public function updatePassword(Request $request, $id) {
    $currentUser = auth()->user();
    $targetUser = User::find($id);

    if (!$targetUser) {
        return response()->json(['message' => 'Utilizatorul nu a fost găsit.'], 404);
    }

    // Permission check: Self or Admin/Permission
    $isSelf = $currentUser->id_user === $targetUser->id_user;
    $canEditOthers = $currentUser->user_role === 1 || $currentUser->hasPermissionTo('Utilizatori', 'Editare');

    if (!$isSelf && !$canEditOthers) {
        return response()->json(['message' => 'Nu aveți permisiunea de a schimba parola acestui utilizator.'], 403);
    }

    $request->validate([
        'currentPassword' => 'nullable|required_if:is_self,true',
        'newPassword' => 'required|min:8',
        'confirmPassword' => 'required|same:newPassword',
    ]);

    // If user is changing their own password, verify current password
    if ($isSelf) {
        if (!Hash::check($request->currentPassword, $targetUser->user_password)) {
            return response()->json(['message' => 'Parola curentă este incorectă.'], 422);
        }
    }

    $targetUser->user_password = Hash::make($request->newPassword);
    $targetUser->save();

    return response()->json(['message' => 'Parola a fost schimbată cu succes.']);
  }

  public function index() {
    if (auth()->user()->user_role !== 1 && !auth()->user()->hasPermissionTo('Utilizatori', 'Vizualizare')) {
        abort(403, 'Nu aveți permisiunea de a vizualiza utilizatorii.');
    }

    $user = auth()->user();
    $rolesQuery = Role::query()->where('role_name', '!=', 'Dev');

    if ($user->user_role !== 1) {
        $rolesQuery->where('role_id_warehouse', $user->user_id_warehouse);
    } elseif (session()->has('selected_warehouse_id')) {
        $rolesQuery->where('role_id_warehouse', session('selected_warehouse_id'));
    }

    $roles = $rolesQuery->get();

    return view('content.users.index', compact('roles'));
  }

  public function list(Request $request) {
    $query = User::with('role')->where('user_role', '!=', 1);

    // Filter by warehouse if not Dev (role 1) or if Dev has selected a warehouse
    $user = auth()->user();
    if ($user->user_role !== 1) {
        $query->where('user_id_warehouse', $user->user_id_warehouse);
    } elseif (session()->has('selected_warehouse_id')) {
        $query->where('user_id_warehouse', session('selected_warehouse_id'));
    }

    // Search
    if ($request->has('search') && !empty($request->search['value'])) {
        $searchValue = $request->search['value'];
        $query->where(function($q) use ($searchValue) {
            $q->where('user_name', 'like', "%{$searchValue}%")
              ->orWhere('user_email', 'like', "%{$searchValue}%");
        });
    }

    // Order
    if ($request->has('order')) {
        $orderColumnIndex = $request->order[0]['column'];
        $orderDirection = $request->order[0]['dir'];
        $columns = ['user_name', 'user_role', 'user_status', 'user_created_at']; // Adjust based on table columns
        
        if (isset($columns[$orderColumnIndex])) {
            $query->orderBy($columns[$orderColumnIndex], $orderDirection);
        }
    } else {
        $query->orderBy('user_created_at', 'desc');
    }

    $totalRecords = $query->count();
    
    // Pagination
    $start = $request->input('start', 0);
    $length = $request->input('length', 10);
    
    $users = $query->skip($start)->take($length)->get();

    $data = [];
    foreach ($users as $user) {
      $data[] = [
        'id' => $user->id_user,
        'full_name' => $user->user_name,
        'email' => $user->user_email,
        'role' => $user->role ? $user->role->role_name : 'Niciun rol',
        'status' => $user->user_status,
        'avatar' => '',
        'created_at' => $user->user_created_at ? $user->user_created_at->format('Y-m-d H:i:s') : 'N/A',
      ];
    }

    return response()->json([
        'draw' => intval($request->input('draw')),
        'recordsTotal' => $totalRecords, // Total records without filtering (simplified for now)
        'recordsFiltered' => $totalRecords, // Total records after filtering
        'data' => $data
    ]);
  }

  public function store(Request $request) {
    $request->validate([
        'user_name' => 'required|string|max:255',
        'user_email' => 'required|email|unique:users,user_email,' . $request->id . ',id_user',
        'user_role' => 'required|integer',
    ]);

    $data = [
        'user_name' => $request->user_name,
        'user_email' => $request->user_email,
        'user_role' => $request->user_role,
    ];

    if ($request->filled('user_password')) {
        $data['user_password'] = Hash::make($request->user_password);
    }

    // If ID is present, update; otherwise create
    if ($request->has('id') && !empty($request->id)) {
        if (auth()->user()->user_role !== 1 && !auth()->user()->hasPermissionTo('Utilizatori', 'Editare')) {
             return response()->json(['message' => 'Nu aveți permisiunea de a edita utilizatori.'], 403);
        }

        $user = User::find($request->id);
        if ($user) {
            $user->update($data);
            return response()->json(['message' => 'Utilizatorul a fost actualizat cu succes']);
        }
        return response()->json(['message' => 'Utilizatorul nu a fost găsit'], 404);
    } else {
        if (auth()->user()->user_role !== 1 && !auth()->user()->hasPermissionTo('Utilizatori', 'Creare')) {
             return response()->json(['message' => 'Nu aveți permisiunea de a crea utilizatori.'], 403);
        }

        $data['user_created_at'] = now();
        // Set default password if not provided for new user (though form should enforce it or generate one)
        if (!isset($data['user_password'])) {
             $data['user_password'] = Hash::make('password'); 
        }
        // Assign current user's warehouse if not Dev, or selected warehouse if Dev
        $currentUser = auth()->user();
        if ($currentUser->user_role !== 1) {
            $data['user_id_warehouse'] = $currentUser->user_id_warehouse;
        } elseif (session()->has('selected_warehouse_id')) {
            $data['user_id_warehouse'] = session('selected_warehouse_id');
        }

        User::create($data);
        return response()->json(['message' => 'Utilizatorul a fost creat cu succes']);
    }
  }

  public function edit($id) {
    $currentUser = auth()->user();
    $targetUser = User::find($id);

    if (!$targetUser) {
        abort(404);
    }

    // Warehouse check
    if ($currentUser->user_role !== 1) {
        if ($targetUser->user_id_warehouse !== $currentUser->user_id_warehouse) {
            abort(404); // Hide users from other warehouses
        }
    }

    // Permission check
    $isSelf = $currentUser->id_user === $targetUser->id_user;
    $canEditOthers = $currentUser->user_role === 1 || $currentUser->hasPermissionTo('Utilizatori', 'Editare');

    if (!$isSelf && !$canEditOthers) {
        abort(403, 'Nu aveți permisiunea de a edita acest utilizator.');
    }

    $permissions = Permission::all()->groupBy('permission_module');

    return view('content.users.edit_profile', compact('targetUser', 'permissions'));
  }

  public function destroy($id) {
    if (auth()->user()->user_role !== 1 && !auth()->user()->hasPermissionTo('Utilizatori', 'Stergere')) {
          return response()->json(['message' => 'Nu aveți permisiunea de a șterge utilizatori.'], 403);
    }

    $user = User::find($id);
    if ($user) $user->delete();
    return response()->json(['message' => 'Utilizatorul a fost șters']);
  }
}
