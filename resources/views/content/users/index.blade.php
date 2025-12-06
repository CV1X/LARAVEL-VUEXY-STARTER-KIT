@extends('layouts/contentNavbarLayout')

@section('title', 'Gestiune Utilizatori')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<style>
    .fixed-height-card {
        height: calc(100vh - 12rem); /* Adjust based on layout */
        display: flex;
        flex-direction: column;
    }
    .card-datatable {
        flex-grow: 1;
        overflow-y: auto;
    }
    .dataTables_wrapper .row {
        margin-left: 0;
        margin-right: 0;
    }
    .dataTables_wrapper .col-md-auto {
        padding-left: 0;
        padding-right: 0;
    }
</style>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
@endsection

@section('content')
<div class="card fixed-height-card">
  <div class="row card-header flex-column flex-md-row border-bottom mx-0 px-3">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto mt-0">
      <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6">Lista Utilizatori</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto mt-0">
      <div class="dt-buttons btn-group flex-wrap mb-0">
        @if(auth()->user()->user_role === 1 || auth()->user()->hasPermissionTo('Utilizatori', 'Creare'))
        <button class="btn btn-label-primary waves-effect" tabindex="0" type="button" data-bs-toggle="modal" data-bs-target="#modalCenter">
          <span>
            <span class="d-flex align-items-center gap-2">
              <i class="ti ti-plus icon-sm"></i>
              <span class="d-none d-sm-inline-block">Adauga Utilizator</span>
            </span>
          </span>
        </button>
        @endif
      </div>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table class="datatables-users table border-top w-100">
      <thead>
        <tr>
          <th>Utilizator</th>
          <th>Rol</th>
          <th>Status</th>
          <th>Creat La</th>
          <th>Actiuni</th>
        </tr>
      </thead>
    </table>
  </div>

  <!-- Modal to add/edit user -->
  <div class="modal fade" id="modalCenter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalCenterTitle">Adauga Utilizator</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="addNewUserForm" onsubmit="return false">
        <div class="modal-body">
            <input type="hidden" name="id" id="user_id">
            <div class="row">
              <div class="col mb-4">
                <label for="add-user-fullname" class="form-label">Nume Complet</label>
                <input type="text" id="add-user-fullname" class="form-control" placeholder="John Doe" name="user_name">
              </div>
            </div>
            <div class="row g-4">
              <div class="col mb-0">
                <label for="add-user-email" class="form-label">Email</label>
                <input type="text" id="add-user-email" class="form-control" placeholder="john.doe@example.com" name="user_email">
              </div>
              <div class="col mb-0">
                <label for="add-user-role" class="form-label">Rol</label>
                <select id="add-user-role" name="user_role" class="form-select">
                  <option value="">Selecteaza Rol</option>
                  @foreach($roles as $role)
                    <option value="{{ $role->id_role }}">{{ $role->role_name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="row mt-3">
                <div class="col mb-0">
                    <label for="add-user-password" class="form-label">Parola</label>
                    <input type="password" id="add-user-password" class="form-control" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" name="user_password">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Inchide</button>
            <button type="submit" id="btn-save-user" form="addNewUserForm" class="btn btn-primary waves-effect waves-light">Salveaza</button>
        </div>
    </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
  var userPermissions = {
    create: @json(auth()->user()->user_role === 1 || auth()->user()->hasPermissionTo('Utilizatori', 'Creare')),
    edit: @json(auth()->user()->user_role === 1 || auth()->user()->hasPermissionTo('Utilizatori', 'Editare')),
    delete: @json(auth()->user()->user_role === 1 || auth()->user()->hasPermissionTo('Utilizatori', 'Stergere'))
  };

  document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ === 'undefined') {
      console.error('jQuery is not loaded!');
      return;
    }

    'use strict';

    $(function () {
      var dt_user_table = $('.datatables-users'),
        modalForm = $('#modalCenter');

      // ajax setup
      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      // Users List Datatable
      if (dt_user_table.length) {
        var dt_user = dt_user_table.DataTable({
          processing: true,
          serverSide: true,
          ajax: {
            url: '/app/user/list-data'
          },
          columns: [
            { data: 'full_name' },
            { data: 'role' },
            { data: 'status' },
            { data: 'created_at' },
            { data: null }
          ],
          columnDefs: [
            {
              // User full name and email
              targets: 0,
              render: function (data, type, full, meta) {
                var $name = full['full_name'],
                    $email = full['email'],
                    $image = full['avatar'];
                if ($image) {
                  var $output = '<img src="' + assetsPath + 'img/avatars/' + $image + '" alt="Avatar" class="rounded-circle">';
                } else {
                  var stateNum = Math.floor(Math.random() * 6);
                  var states = ['success', 'danger', 'warning', 'info', 'dark', 'primary', 'secondary'];
                  var $state = states[stateNum],
                    $name = full['full_name'],
                    $initials = $name.match(/\b\w/g) || [];
                  $initials = (($initials.shift() || '') + ($initials.pop() || '')).toUpperCase();
                  $output = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + $initials + '</span>';
                }
                var $row_output =
                  '<div class="d-flex justify-content-start align-items-center user-name">' +
                  '<div class="avatar-wrapper">' +
                  '<div class="avatar me-3">' +
                  $output +
                  '</div>' +
                  '</div>' +
                  '<div class="d-flex flex-column">' +
                  '<a href="/app/user/edit/' + full['id'] + '" class="text-body text-truncate"><span class="fw-semibold">' +
                  $name +
                  '</span></a>' +
                  '<small class="text-muted">' +
                  $email +
                  '</small>' +
                  '</div>' +
                  '</div>';
                return $row_output;
              }
            },
            {
              // Role
              targets: 1,
              render: function (data, type, full, meta) {
                var $role = full['role'];
                if ($role === 'Niciun rol') {
                    return '<span class="badge bg-label-secondary">Niciun rol</span>';
                }
                var states = ['success', 'danger', 'warning', 'info', 'dark', 'primary'];
                // Simple hash to get consistent color for the same role name
                var hash = 0;
                for (var i = 0; i < $role.length; i++) {
                    hash = $role.charCodeAt(i) + ((hash << 5) - hash);
                }
                var stateNum = Math.abs(hash) % states.length;
                var $state = states[stateNum];
                
                return "<span class='badge bg-label-" + $state + "'>" + $role + "</span>";
              }
            },
            {
              // Status
              targets: 2,
              render: function (data, type, full, meta) {
                var $status = full['status'];
                if ($status === 'active') {
                    return '<span class="badge bg-label-success">Active</span>';
                } else {
                    return '<span class="badge bg-label-secondary">Inactive</span>';
                }
              }
            },
            {
              // Actions
              targets: -1,
              title: 'Actiuni',
              searchable: false,
              orderable: false,
              render: function (data, type, full, meta) {
                var editBtn = '';
                var deleteBtn = '';
                
                if (userPermissions.edit) {
                    editBtn = '<a href="/app/user/edit/' + full['id'] + '" class="btn btn-sm btn-icon"><i class="ti ti-eye text-warning"></i></a>' +
                              '<button class="btn btn-sm btn-icon edit-record" data-id="' + full['id'] + '" data-bs-toggle="modal" data-bs-target="#modalCenter"><i class="ti ti-edit text-info"></i></button>';
                }
                
                if (userPermissions.delete) {
                    deleteBtn = '<button class="btn btn-sm btn-icon delete-record" data-id="' + full['id'] + '"><i class="ti ti-trash text-danger"></i></button>';
                }
                
                return (
                  '<div class="d-inline-block text-nowrap">' +
                  editBtn +
                  deleteBtn +
                  '</div>'
                );
              }
            }
          ],
          order: [[3, 'desc']],
          dom:
            '<"row mx-0 px-3 my-0 justify-content-between border-bottom"' +
            '<"d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto mt-0"l>' +
            '<"d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto mt-0"f>' +
            '>t' +
            '<"row mx-3 justify-content-between"' +
            '<"d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto mt-0"i>' +
            '<"d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto mt-0"p>' +
            '>',
          displayLength: 10,
          lengthMenu: [ 10, 25, 50, 75, 100],
          language: {
            sLengthMenu: 'Show _MENU_ entries',
            search: 'Search:',
            searchPlaceholder: '',
            paginate: {
              first: '<i class="ti ti-chevrons-left scaleX-n1-rtl" style="font-size: 15px"></i>',
              previous: '<i class="ti ti-chevron-left scaleX-n1-rtl" style="font-size: 15px"></i>',
              next: '<i class="ti ti-chevron-right scaleX-n1-rtl" style="font-size: 15px"></i>',
              last: '<i class="ti ti-chevrons-right scaleX-n1-rtl" style="font-size: 15px"></i>'
            }
          },
          responsive: true
        });
      }

      // Delete Record
      $(document).on('click', '.delete-record', function () {
        var user_id = $(this).data('id'),
          dtrModal = $('.dtr-bs-modal.show');

        if (dtrModal.length) {
          dtrModal.modal('hide');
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
              type: 'DELETE',
              url: '/app/user/delete/' + user_id,
              success: function () {
                dt_user.ajax.reload();
                Swal.fire({
                  icon: 'success',
                  title: 'Sters!',
                  text: 'Utilizatorul a fost sters cu success.',
                  customClass: {
                    confirmButton: 'btn btn-success'
                  }
                });
              },
              error: function (error) {
                console.log(error);
              }
            });
          } 
        });
      });

      // Edit Record
      $(document).on('click', '.edit-record', function () {
        var user_id = $(this).data('id'),
          dtrModal = $('.dtr-bs-modal.show');

        if (dtrModal.length) {
          dtrModal.modal('hide');
        }

        $('#modalCenterTitle').html('Editeaza Utilizator');

        var tr = $(this).closest('tr');
        var row = dt_user.row(tr);
        
        if (tr.hasClass('child')) {
            tr = tr.prev();
            row = dt_user.row(tr);
        }
        
        var rowData = row.data();

        if (rowData) {
            $('#user_id').val(rowData.id);
            $('#add-user-fullname').val(rowData.full_name);
            $('#add-user-email').val(rowData.email);
            // Map role name back to ID if needed, or just select by text if values match
            // For now assuming simple mapping or manual selection
        }
      });

      modalForm.on('hidden.bs.modal', function () {
        $('#modalCenterTitle').html('Adauga Utilizator');
        $('#addNewUserForm')[0].reset();
        $('#user_id').val('');
      });

      // Form Validation
      const addNewUserForm = document.getElementById('addNewUserForm');
      const fv = FormValidation.formValidation(addNewUserForm, {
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
                message: 'Adresa de email nu este valida'
              }
            }
          }
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            eleValidClass: '',
            rowSelector: '.col'
          }),
          autoFocus: new FormValidation.plugins.AutoFocus()
        }
      });

      const submitButton = document.getElementById('btn-save-user');
      if (submitButton) {
        submitButton.addEventListener('click', function (e) {
          e.preventDefault();
          fv.validate().then(function (status) {
            if (status === 'Valid') {
              var formData = $('#addNewUserForm').serialize();
              var id = $('#user_id').val();
              var url = '/app/user/store'; // Assuming store handles both create and update based on ID presence
              var type = 'POST';

              $.ajax({
                data: formData,
                url: url,
                type: type,
                success: function (data) {
                  modalForm.modal('hide');
                  dt_user.ajax.reload();
                  Swal.fire({
                    icon: 'success',
                    title: 'Succes!',
                    text: 'Utilizatorul a fost salvat cu succes.',
                    customClass: {
                      confirmButton: 'btn btn-success'
                    }
                  });
                },
                error: function (err) {
                  Swal.fire({
                    title: 'Eroare!',
                    text: 'Ceva nu a mers bine.',
                    icon: 'error',
                    customClass: {
                      confirmButton: 'btn btn-primary'
                    }
                  });
                }
              });
            }
          });
        });
      }
    });
  });
</script>
@endsection
