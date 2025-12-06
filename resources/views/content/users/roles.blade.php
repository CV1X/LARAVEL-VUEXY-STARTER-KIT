@extends('layouts/contentNavbarLayout')

@section('title', 'Roluri - Aplicații')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/app-access-roles.js')}}"></script>
<script src="{{asset('assets/js/modal-add-role.js')}}"></script>
@endsection

@section('content')
@php
$moduleTranslations = [
  'users' => 'Utilizatori',
  'roles' => 'Roluri',
  'permissions' => 'Permisiuni',
  'dashboard' => 'Panou de Control',
];

$actionTranslations = [
  'read' => 'Vizualizare',
  'write' => 'Scriere',
  'create' => 'Creare',
  'update' => 'Actualizare',
  'delete' => 'Ștergere',
];
@endphp

<h4 class="mb-1">Lista Roluri</h4>
<p class="mb-6">
  Un rol oferă acces la meniuri și funcționalități predefinite, astfel încât, în funcție de <br>
  rolul atribuit, un administrator poate avea acces la ceea ce are nevoie utilizatorul.
</p>

<div class="row g-6">
  @foreach($roles as $role)
  <div class="col-xl-3 col-lg-4 col-md-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h6 class="fw-normal mb-0 text-body">Total {{ $role->users_count }} utilizatori</h6>
          <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
            @foreach($role->users->take(4) as $user)
            <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="{{ $user->user_name }}" data-bs-original-title="{{ $user->user_name }}">
              @php
                $name = $user->user_name;
                $parts = explode(' ', $name);
                $initials = isset($parts[1]) ? substr($parts[0], 0, 1) . substr($parts[1], 0, 1) : substr($name, 0, 2);
                $initials = strtoupper($initials);
                $colors = ['bg-label-primary', 'bg-label-secondary', 'bg-label-success', 'bg-label-danger', 'bg-label-warning', 'bg-label-info'];
                $color = $colors[$user->id_user % count($colors)];
              @endphp
              <span class="avatar-initial rounded-circle {{ $color }}">{{ $initials }}</span>
            </li>
            @endforeach
            @if($role->users_count > 4)
            <li class="avatar">
              <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="{{ $role->users_count - 4 }} mai mulți">+{{ $role->users_count - 4 }}</span>
            </li>
            @endif
          </ul>
        </div>
        <div class="d-flex justify-content-between align-items-end">
          <div class="role-heading">
            <h5 class="mb-1">{{ $role->role_name }}</h5>
            <div class="d-flex align-items-center ">
                @if(Auth::user()->user_role === 1 || Auth::user()->hasPermissionTo('Roluri', 'Editare'))
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#addRoleModal" class="role-edit-modal me-2" data-id="{{ $role->id_role }}"><span>Editează Rol</span></a>
                @endif
                @if(Auth::user()->user_role === 1 || Auth::user()->hasPermissionTo('Roluri', 'Stergere'))
                <a href="javascript:;" class="role-delete-modal text-danger mb-1" data-id="{{ $role->id_role }}"><i class="ti ti-trash ti-xs me-1"></i></a>
                @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endforeach

  @if(Auth::user()->user_role === 1 || Auth::user()->hasPermissionTo('Roluri', 'Creare'))
  <div class="col-xl-3 col-lg-4 col-md-4">
    <div class="card h-100">
      <div class="row h-100">
        <div class="col-sm-5">
          <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-4">
            <img src="{{ asset('assets/img/illustrations/add-new-roles.png') }}" class="img-fluid" alt="Image" width="110">
          </div>
        </div>
        <div class="col-sm-7">
          <div class="card-body text-sm-end text-center ps-sm-0">
            <button data-bs-target="#addRoleModal" data-bs-toggle="modal" class="btn btn-sm btn-primary mb-4 text-nowrap add-new-role waves-effect waves-light">Adaugă Rol Nou</button>
            <p class="mb-0">
              Adaugă un rol nou, <br>
              dacă nu există.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif
  
 
</div>

<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-add-new-role">
    <div class="modal-content p-3 p-md-5">
      <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-body">
        <div class="text-center mb-6">
          <h4 class="role-title">Adaugă Rol Nou</h4>
          <p class="text-body-secondary">Setează permisiunile rolului</p>
        </div>
        <!-- Add role form -->
        <form id="addRoleForm" class="row g-3" onsubmit="return false">
          <input type="hidden" id="roleId" name="id">
          <div class="col-12 mb-3">
            <label class="form-label" for="modalRoleName">Nume Rol</label>
            <input type="text" id="modalRoleName" name="modalRoleName" class="form-control" placeholder="Introduceți numele rolului" tabindex="-1">
          </div>
          <div class="col-12">
            <h5 class="mb-6">Permisiuni Rol</h5>
            <!-- Permission table -->
            <div class="table-responsive">
              <table class="table table-flush-spacing">
                <tbody>
                  <tr>
                    <td class="text-nowrap fw-medium">
                      Acces Administrator
                      <i class="icon-base ti tabler-info-circle icon-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Permite acces complet la sistem"></i>
                    </td>
                    <td>
                      <div class="d-flex justify-content-end">
                        <div class="form-check mb-0">
                          <input class="form-check-input" type="checkbox" id="selectAll">
                          <label class="form-check-label" for="selectAll"> Selectează Tot </label>
                        </div>
                      </div>
                    </td>
                  </tr>
                  @foreach($permissions as $module => $modulePermissions)
                  <tr>
                    <td class="text-nowrap fw-medium text-heading">{{ $moduleTranslations[$module] ?? ucfirst($module) }}</td>
                    <td>
                      <div class="d-flex justify-content-end">
                        @foreach($modulePermissions as $permission)
                        <div class="form-check mb-0 me-4 me-lg-12">
                          <input class="form-check-input" type="checkbox" id="perm_{{ $permission->id_permission }}" name="permissions[]" value="{{ $permission->id_permission }}" data-module="{{ $module }}" data-action="{{ $permission->permission_action }}">
                          <label class="form-check-label" for="perm_{{ $permission->id_permission }}"> {{ $actionTranslations[$permission->permission_action] ?? ucfirst($permission->permission_action) }} </label>
                        </div>
                        @endforeach
                      </div>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <!-- Permission table -->
          </div>
          <div class="col-12 text-center">
            <button type="submit" class="btn btn-primary me-sm-4 me-1 waves-effect waves-light">Salvează</button>
            <button type="reset" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal" aria-label="Close">Anulează</button>
          </div>
        </form>
        <!--/ Add role form -->
      </div>
    </div>
  </div>
</div>
<!--/ Add Role Modal -->
@endsection
