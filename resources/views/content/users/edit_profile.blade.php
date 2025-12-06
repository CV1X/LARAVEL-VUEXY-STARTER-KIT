@extends('layouts/contentNavbarLayout')

@section('title', 'Editare Profil')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<style>
    .form-check-input.is-overridden:checked {
        background-color: #ff9f43 !important;
        border-color: #ff9f43 !important;
    }
    .form-check-input.is-overridden {
        border-color: #ff9f43 !important;
    }
    .text-warning-custom {
        color: #ff9f43 !important;
    }
</style>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="nav-align-top">
      <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-md-0 gap-2">
        <li class="nav-item">
          <a class="nav-link active waves-effect waves-light" href="javascript:void(0);" data-bs-toggle="pill" data-bs-target="#account-details">
            <i class="ti ti-user-check me-1_5 mx-2 mb-1"></i> Detalii generale
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link waves-effect waves-light" href="javascript:void(0);" data-bs-toggle="pill" data-bs-target="#change-password">
            <i class="ti ti-lock me-1_5 mx-2 mb-1"></i> Schimba parola
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link waves-effect waves-light" href="javascript:void(0);" data-bs-toggle="pill" data-bs-target="#permissions">
            <i class="ti ti-settings me-1_5 mx-2 mb-1"></i> Modifica permisiuni
          </a>
        </li>
      </ul>
    </div>

    <div class="tab-content p-0 pt-3">
      <!-- Tab 1: Detalii generale -->
      <div class="tab-pane fade show active" id="account-details" role="tabpanel">
        <div class="card mb-6">
         
          <div class="card-body pt-4">
            <form id="formAccountSettings" method="POST" onsubmit="return false">
              <div class="row gy-4 gx-6 mb-6">
                <div class="col-md-3">
                  <label for="user_name" class="form-label">Nume Complet</label>
                  <input class="form-control" type="text" id="user_name" name="user_name" value="{{ $targetUser->user_name }}" autofocus />
                </div>
                <div class="col-md-3">
                  <label for="user_email" class="form-label">E-mail</label>
                  <input class="form-control" type="text" id="user_email" name="user_email" value="{{ $targetUser->user_email }}" placeholder="john.doe@example.com" />
                </div>
              </div>
              <div class="mt-4">
                <button type="submit" class="btn btn-primary me-3 waves-effect waves-light">Salveaza modificarile</button>
              </div>
            </form>
          </div>
          <!-- /Account -->
        </div>
        @if(auth()->user()->user_role === 1 || auth()->user()->hasPermissionTo('Utilizatori', 'Stergere'))
        <div class="card mt-3">
          <h5 class="card-header">Stergere Cont</h5>
          <div class="card-body">
            <div class="mb-6 col-12 mb-0">
              <div class="alert alert-warning">
                <h5 class="alert-heading mb-1">Esti sigur ca vrei sa stergi contul?</h5>
                <p class="mb-0">Odata ce stergi contul, nu mai exista cale de intoarcere. Te rugam sa fii sigur.</p>
              </div>
            </div>
            <form id="formAccountDeactivation" onsubmit="return false">
              <div class="form-check my-8 ">
                <input class="form-check-input" type="checkbox" name="accountActivation" id="accountActivation" />
                <label class="form-check-label" for="accountActivation">Confirm dezactivarea contului</label>
              </div>
              <button type="submit" class="btn btn-danger deactivate-account waves-effect waves-light mt-2">Dezactiveaza Contul</button>
            </form>
          </div>
        </div>
        @endif
      </div>

      <!-- Tab 2: Schimba parola -->
      <div class="tab-pane fade" id="change-password" role="tabpanel">
        <div class="card mb-6">
          <h5 class="card-header">Schimba Parola</h5>
          <div class="card-body">
            <form id="formChangePassword" method="POST" onsubmit="return false">
              <div class="row gy-4 gx-4">
                <div class="col-md-4 form-password-toggle">
                  <label class="form-label" for="currentPassword">Parola Curenta</label>
                  <div class="input-group input-group-merge">
                    <input class="form-control" type="password" name="currentPassword" id="currentPassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                  </div>
                </div>
                <div class="col-md-4 form-password-toggle">
                  <label class="form-label" for="newPassword">Parola Noua</label>
                  <div class="input-group input-group-merge">
                    <input class="form-control" type="password" id="newPassword" name="newPassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                  </div>
                </div>
                <div class="col-md-4 form-password-toggle">
                  <label class="form-label" for="confirmPassword">Confirma Parola Noua</label>
                  <div class="input-group input-group-merge">
                    <input class="form-control" type="password" name="confirmPassword" id="confirmPassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                  </div>
                </div>
            </div>
              <div class="col-12 mt-4">
                  <h6 class="text-body">Recomandare Parola:</h6>
                  <ul class="ps-4 mb-0">
                    <li class="mb-1">Minim 8 caractere - cu cat mai multe, cu atat mai bine</li>
                    <li class="mb-1">Cel putin o litera mica</li>
                    <li>Cel putin un numar, simbol sau spatiu</li>
                  </ul>
              </div>
              <div class="mt-4">
                <button type="submit" class="btn btn-primary me-3 waves-effect waves-light">Salveaza modificarile</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Tab 3: Modifica permisiuni -->
      <div class="tab-pane fade" id="permissions" role="tabpanel">
         @if(auth()->user()->user_role === 1 || auth()->user()->hasPermissionTo('Permisiuni', 'Editare'))
         <div class="card mb-6">
            <h5 class="card-header">Modifica Permisiuni</h5>
            <div class="card-body">
                <div class="col-12">
                    <h5 class="mb-6">Permisiuni Rol</h5>
                    <!-- Permission table -->
                    <div class="table-responsive">
                      <table class="table table-flush-spacing">
                        <tbody>
                          <tr>
                            <td class="text-nowrap fw-medium">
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
                            <td class="text-nowrap fw-medium text-heading">{{ $module }}</td>
                            <td>
                              <div class="d-flex justify-content-end">
                                @foreach($modulePermissions as $perm)
                                @php
                                    $isOverridden = $targetUser->permissionOverrides->contains('upo_id_permission', $perm->id_permission);
                                @endphp
                                <div class="form-check mb-0 me-4 me-lg-12">
                                  <input class="form-check-input permission-checkbox {{ $isOverridden ? 'is-overridden' : '' }}" type="checkbox" 
                                         id="perm_{{ $perm->id_permission }}" 
                                         name="permissions[]" 
                                         value="{{ $perm->id_permission }}" 
                                         data-module="{{ $module }}" 
                                         data-action="{{ $perm->permission_action }}"
                                         {{ $targetUser->hasPermissionTo($module, $perm->permission_action) ? 'checked' : '' }}>
                                  <label class="form-check-label {{ $isOverridden ? 'text-warning-custom fw-bold' : '' }}" for="perm_{{ $perm->id_permission }}"
                                         @if($isOverridden) data-bs-toggle="tooltip" data-bs-placement="top" title="Permisiune suprascrisă manual" @endif> 
                                         {{ $perm->permission_action }} 
                                  </label>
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
                    <div class="mt-4">
                        <button type="button" id="savePermissions" class="btn btn-primary me-3 waves-effect waves-light">Salveaza permisiunile</button>
                        <button type="reset" class="btn btn-label-secondary waves-effect">Resetare</button>
                    </div>
                </div>
            </div>
         </div>
         @else
         <div class="alert alert-danger">
            Nu aveți permisiunea de a modifica permisiunile.
         </div>
         @endif
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ... existing delete account logic ...
    const deactivateButton = document.querySelector('.deactivate-account');
    if (deactivateButton) {
        // ... (keep existing logic)
        deactivateButton.onclick = function() {
            if (!document.querySelector('#accountActivation').checked) {
                 Swal.fire({
                    text: 'Te rugam sa confirmi dezactivarea contului.',
                    icon: 'warning',
                    customClass: { confirmButton: 'btn btn-primary' }
                 });
                 return;
            }

            Swal.fire({
                title: 'Esti sigur?',
                text: "Aceasta actiune este ireversibila!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Da, sterge!',
                cancelButtonText: 'Anuleaza',
                customClass: {
                    confirmButton: 'btn btn-primary me-3',
                    cancelButton: 'btn btn-label-secondary'
                },
                buttonsStyling: false
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        url: "{{ route('app-user-delete', $targetUser->id_user) }}",
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Sters!',
                                text: 'Utilizatorul a fost sters.',
                                customClass: { confirmButton: 'btn btn-success' }
                            }).then(() => {
                                window.location.href = "{{ route('app-user-list') }}";
                            });
                        },
                        error: function(xhr) {
                             Swal.fire({
                                title: 'Eroare!',
                                text: xhr.responseJSON?.message || 'Ceva nu a mers bine.',
                                icon: 'error',
                                customClass: { confirmButton: 'btn btn-primary' }
                            });
                        }
                    });
                }
            });
        };
    }

    // Update Profile Logic
    const formAccountSettings = document.getElementById('formAccountSettings');
    if (formAccountSettings) {
        const fvAccount = FormValidation.formValidation(formAccountSettings, {
            fields: {
                user_name: {
                    validators: {
                        notEmpty: {
                            message: 'Te rog introdu numele complet'
                        }
                    }
                },
                user_email: {
                    validators: {
                        notEmpty: {
                            message: 'Te rog introdu adresa de email'
                        },
                        emailAddress: {
                            message: 'Adresa de email nu este validă'
                        }
                    }
                }
            },
            plugins: {
                trigger: new FormValidation.plugins.Trigger(),
                bootstrap5: new FormValidation.plugins.Bootstrap5({
                    eleValidClass: '',
                    rowSelector: '.col-md-3'
                }),
                submitButton: new FormValidation.plugins.SubmitButton(),
                autoFocus: new FormValidation.plugins.AutoFocus()
            }
        });

        const submitAccountBtn = formAccountSettings.querySelector('button[type="submit"]');
        submitAccountBtn.addEventListener('click', function(e) {
            e.preventDefault();
            fvAccount.validate().then(function(status) {
                if (status === 'Valid') {
                    const formData = new FormData(formAccountSettings);
                    
                    $.ajax({
                        url: "{{ route('app-user-update-profile', $targetUser->id_user) }}",
                        type: 'POST',
                        data: Object.fromEntries(formData),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succes!',
                                text: response.message,
                                customClass: { confirmButton: 'btn btn-success' }
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: 'Eroare!',
                                text: xhr.responseJSON?.message || 'Ceva nu a mers bine.',
                                icon: 'error',
                                customClass: { confirmButton: 'btn btn-primary' }
                            });
                        }
                    });
                }
            });
        });
    }

    // Change Password Logic
    const formChangePassword = document.getElementById('formChangePassword');
    if (formChangePassword) {
        const fvPassword = FormValidation.formValidation(formChangePassword, {
            fields: {
                currentPassword: {
                    validators: {
                        notEmpty: {
                            message: 'Te rog introdu parola curentă'
                        }
                    }
                },
                newPassword: {
                    validators: {
                        notEmpty: {
                            message: 'Te rog introdu parola nouă'
                        },
                        stringLength: {
                            min: 8,
                            message: 'Parola trebuie să aibă minim 8 caractere'
                        }
                    }
                },
                confirmPassword: {
                    validators: {
                        notEmpty: {
                            message: 'Te rog confirmă parola nouă'
                        },
                        identical: {
                            compare: function () {
                                return formChangePassword.querySelector('[name="newPassword"]').value;
                            },
                            message: 'Parolele nu se potrivesc'
                        }
                    }
                }
            },
            plugins: {
                trigger: new FormValidation.plugins.Trigger(),
                bootstrap5: new FormValidation.plugins.Bootstrap5({
                    eleValidClass: '',
                    rowSelector: '.col-md-4'
                }),
                submitButton: new FormValidation.plugins.SubmitButton(),
                autoFocus: new FormValidation.plugins.AutoFocus()
            }
        });

        const submitPasswordBtn = formChangePassword.querySelector('button[type="submit"]');
        submitPasswordBtn.addEventListener('click', function(e) {
            e.preventDefault();
            fvPassword.validate().then(function(status) {
                if (status === 'Valid') {
                    const formData = new FormData(formChangePassword);
                    // Add flag to indicate if it's self-edit for validation logic in backend if needed, 
                    // though backend checks auth user vs target user ID.
                    // We can pass is_self param if we want to be explicit, but backend logic handles it.
                    // Let's just send the data.
                    
                    // Append is_self for validation rule 'required_if:is_self,true'
                    const isSelf = {{ auth()->user()->id_user == $targetUser->id_user ? 'true' : 'false' }};
                    formData.append('is_self', isSelf);

                    $.ajax({
                        url: "{{ route('app-user-update-password', $targetUser->id_user) }}",
                        type: 'POST',
                        data: Object.fromEntries(formData),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succes!',
                                text: response.message,
                                customClass: { confirmButton: 'btn btn-success' }
                            });
                            formChangePassword.reset();
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: 'Eroare!',
                                text: xhr.responseJSON?.message || 'Ceva nu a mers bine.',
                                icon: 'error',
                                customClass: { confirmButton: 'btn btn-primary' }
                            });
                        }
                    });
                }
            });
        });
    }

    // Select All Logic
    const selectAll = document.querySelector('#selectAll');
    const checkboxes = document.querySelectorAll('.permission-checkbox');

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        });
    }
    
    // Save Permissions Logic
    const savePermissionsBtn = document.querySelector('#savePermissions');
    if (savePermissionsBtn) {
        savePermissionsBtn.addEventListener('click', function() {
            const selectedPermissions = [];
            document.querySelectorAll('.permission-checkbox:checked').forEach(cb => {
                selectedPermissions.push(cb.value);
            });

            $.ajax({
                url: "{{ route('app-user-update-permissions', $targetUser->id_user) }}",
                type: 'POST',
                data: {
                    permissions: selectedPermissions,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succes!',
                        text: response.message,
                        customClass: { confirmButton: 'btn btn-success' }
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Eroare!',
                        text: xhr.responseJSON?.message || 'Ceva nu a mers bine.',
                        icon: 'error',
                        customClass: { confirmButton: 'btn btn-primary' }
                    });
                }
            });
        });
    }
});
</script>
@endsection
