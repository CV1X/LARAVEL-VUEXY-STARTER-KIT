@extends('layouts/contentNavbarLayout')

@section('title', 'Gestiune Depozite')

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
        /* overflow-x: hidden; */
    }
    /* Ensure no horizontal scroll on the table wrapper if not needed */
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
      <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6">Lista Depozite</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto mt-0">
      <div class="dt-buttons btn-group flex-wrap mb-0">
        <button class="btn btn-label-primary waves-effect" tabindex="0" type="button" data-bs-toggle="modal" data-bs-target="#modalCenter">
          <span>
            <span class="d-flex align-items-center gap-2">
              <i class="ti ti-plus icon-sm"></i>
              <span class="d-none d-sm-inline-block">Adauga Depozit</span>
            </span>
          </span>
        </button>
      </div>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table class="datatables-warehouses table border-top w-100">
      <thead>
        <tr>
          <th>Nume</th>
          <th>Nume Firma</th>
          <th>CUI</th>
          <th>Utilizator Responsabil</th>
          <th>Status</th>
          <th>Creat La</th>
          <th>Actiuni</th>
        </tr>
      </thead>
    </table>
  </div>

  <!-- Modal to add/edit warehouse -->
  <div class="modal fade" id="modalCenter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalCenterTitle">Adauga Depozit</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="addNewWarehouseForm" onsubmit="return false">
        <div class="modal-body">
            <input type="hidden" name="id" id="warehouse_id">
            <div class="row">
              <div class="col mb-4">
                <label for="add-warehouse-name" class="form-label">Nume</label>
                <input type="text" id="add-warehouse-name" class="form-control" placeholder="Nume Depozit" name="warehouse_name">
              </div>
            </div>
            <div class="row g-4">
              <div class="col mb-0">
                <label for="add-warehouse-company" class="form-label">Nume Firma</label>
                <input type="text" id="add-warehouse-company" class="form-control" placeholder="Nume Firma" name="warehouse_nume_firma">
              </div>
              <div class="col mb-0">
                <label for="add-warehouse-cui" class="form-label">CUI</label>
                <input type="text" id="add-warehouse-cui" class="form-control" placeholder="CUI" name="warehouse_cui_firma">
              </div>
            </div>
            <div class="row mt-3">
              <div class="col mb-0">
                <label for="add-warehouse-responsible" class="form-label">Utilizator Responsabil</label>
                <select id="add-warehouse-responsible" name="warehouse_user_responsabil" class="select2 form-select">
                  <option value="">Selecteaza Utilizator</option>
                </select>
              </div>
              <div class="col mb-0">
                <label for="add-warehouse-status" class="form-label">Status</label>
                <select id="add-warehouse-status" name="warehouse_status" class="form-select">
                  <option value="active">Activ</option>
                  <option value="inactive">Inactiv</option>
                </select>
              </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Inchide</button>
            <button type="submit" id="btn-save-warehouse" form="addNewWarehouseForm" class="btn btn-primary waves-effect waves-light">Salveaza</button>
        </div>
    </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
  // Ensure jQuery is loaded
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ === 'undefined') {
      console.error('jQuery is not loaded!');
      return;
    }

    /**
     * Page Warehouse List
     */

    'use strict';

    console.log('Warehouse Management Script Loaded');

    // Datatable (jquery)
    $(function () {
      console.log('Warehouse Management: Document Ready');

      if (typeof FormValidation === 'undefined') {
        console.error('FormValidation is not loaded!');
      }

      var dt_warehouse_table = $('.datatables-warehouses'),
        select2 = $('.select2'),
        modalForm = $('#modalCenter');

      if (select2.length) {
        var $this = select2;
        $this.wrap('<div class="position-relative"></div>').select2({
          placeholder: 'Selecteaza Utilizator',
          dropdownParent: $this.parent()
        });
      }

      // ajax setup
      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      // Load users for dropdown
      $.ajax({
        url: '/app/warehouse/get-users',
        type: 'GET',
        success: function(data) {
          var userSelect = $('#add-warehouse-responsible');
          userSelect.empty();
          userSelect.append('<option value="">Selecteaza Utilizator</option>');
          $.each(data, function(key, value) {
            userSelect.append('<option value="' + value.id_user + '">' + value.user_name + '</option>');
          });
        }
      });

      // Users List Datatable
      if (dt_warehouse_table.length) {
        var dt_warehouse = dt_warehouse_table.DataTable({
          processing: true,
          serverSide: false,
          ajax: {
            url: '/app/warehouse/list'
          },
          columns: [
            // columns according to JSON
            { data: 'name' },
            { data: 'company_name' },
            { data: 'cui' },
            { data: 'responsible' },
            { data: 'status' },
            { data: 'created_at' },
            { data: null }
          ],
          columnDefs: [
            {
              // Status
              targets: 4,
              render: function (data, type, full, meta) {
                var $status = full['status'];
                var $status_class = $status === 'active' ? 'bg-label-success' : 'bg-label-danger';
                var $status_text = $status === 'active' ? 'Activ' : 'Inactiv';
                return '<span class="badge ' + $status_class + '">' + $status_text + '</span>';
              }
            },
            {
              // Actions
              targets: -1,
              title: 'Actiuni',
              searchable: false,
              orderable: false,
              render: function (data, type, full, meta) {
                return (
                  '<div class="d-inline-block text-nowrap">' +
                  '<button class="btn btn-sm btn-icon edit-record" data-id="' + full['id'] + '" data-bs-toggle="modal" data-bs-target="#modalCenter"><i class="ti ti-edit text-info"></i></button>' +
                  '<button class="btn btn-sm btn-icon delete-record" data-id="' + full['id'] + '"><i class="ti ti-trash text-danger"></i></button>' +
                  '</div>'
                );
              }
            }
          ],
          order: [[0, 'desc']],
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
          // For responsive popup
          responsive: true
        });
      }

      // Delete Record
      $(document).on('click', '.delete-record', function () {
        var warehouse_id = $(this).data('id'),
          dtrModal = $('.dtr-bs-modal.show');

        // hide responsive modal in small screen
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
              url: '/app/warehouse/delete/' + warehouse_id,
              success: function () {
                dt_warehouse.ajax.reload();
                Swal.fire({
                  icon: 'success',
                  title: 'Sters!',
                  text: 'Depozitul a fost sters cu success.',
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
        var warehouse_id = $(this).data('id'),
          dtrModal = $('.dtr-bs-modal.show');

        // hide responsive modal in small screen
        if (dtrModal.length) {
          dtrModal.modal('hide');
        }

        // changing the title of modal
        $('#modalCenterTitle').html('Editeaza Depozit');

        // get data from the row
        var tr = $(this).closest('tr');
        var row = dt_warehouse.row(tr);
        
        // Handle responsive child rows
        if (tr.hasClass('child')) {
            tr = tr.prev();
            row = dt_warehouse.row(tr);
        }
        
        var rowData = row.data();

        if (rowData) {
            $('#warehouse_id').val(rowData.id);
            $('#add-warehouse-name').val(rowData.name);
            $('#add-warehouse-company').val(rowData.company_name);
            $('#add-warehouse-cui').val(rowData.cui);
            $('#add-warehouse-responsible').val(rowData.responsible_id).trigger('change');
            $('#add-warehouse-status').val(rowData.status);
        }
      });

      // Changing the title of modal on closed
      modalForm.on('hidden.bs.modal', function () {
        $('#modalCenterTitle').html('Adauga Depozit');
        $('#addNewWarehouseForm')[0].reset();
        $('#warehouse_id').val('');
        $('#add-warehouse-responsible').val('').trigger('change');
        $('#add-warehouse-status').val('active');
      });

      // Form Validation
      const addNewWarehouseForm = document.getElementById('addNewWarehouseForm');
      console.log('Form element:', addNewWarehouseForm);

      const fv = FormValidation.formValidation(addNewWarehouseForm, {
        fields: {
          warehouse_name: {
            validators: {
              notEmpty: {
                message: 'Te rog introdu numele depozitului'
              }
            }
          },
          warehouse_nume_firma: {
            validators: {
              notEmpty: {
                message: 'Te rog introdu numele firmei'
              }
            }
          },
          warehouse_cui_firma: {
            validators: {
              notEmpty: {
                message: 'Te rog introdu CUI'
              }
            }
          },
          
        },
        excluded: [],
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            // Use this for enabling/changing valid/invalid class
            eleValidClass: '',
            rowSelector: '.col'
          }),
          // Submit the form when all fields are valid
          // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
          autoFocus: new FormValidation.plugins.AutoFocus()
        }
      });

      // Manually handle submit button click
      const submitButton = document.getElementById('btn-save-warehouse');
      console.log('Submit button:', submitButton);

      if (submitButton) {
        submitButton.addEventListener('click', function (e) {
          console.log('Submit button clicked');
          e.preventDefault();
          fv.validate().then(function (status) {
            console.log('Validation status:', status);
            if (status === 'Valid') {
              console.log('Form is valid, submitting...');
              // Submit form
              var formData = $('#addNewWarehouseForm').serialize();
              var id = $('#warehouse_id').val();
              var url = id ? '/app/warehouse/update/' + id : '/app/warehouse/store';
              var type = 'POST';

              $.ajax({
                data: formData,
                url: url,
                type: type,
                success: function (data) {
                  // Hide modal
                  modalForm.modal('hide');

                  // Reload datatable
                  dt_warehouse.ajax.reload();

                  // Show Toast
                  var toastHtml = `
                    <div class="bs-toast toast toast-ex animate__animated my-2 fade animate__fadeIn show" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="1000">
                        <div class="toast-header">
                          <i class="bx bx-bell me-2 bg-success"></i>
                          <div class="me-auto fw-medium ">Succes</div>
                          <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">Depozitul a fost salvat cu succes.</div>
                      </div>
                  `;
                  
                  // Append toast to body and show it
                  var toastContainer = document.createElement('div');
                  toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
                  toastContainer.style.zIndex = '1090';
                  toastContainer.innerHTML = toastHtml;
                  document.body.appendChild(toastContainer);
                  
                  // Auto remove after delay
                  setTimeout(function() {
                    toastContainer.remove();
                  }, 3000);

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

      // Revalidate Select2 on change
      if (select2.length) {
        select2.on('change', function () {
          fv.revalidateField('warehouse_user_responsabil');
        });
      }
    });
  });
</script>
@endsection