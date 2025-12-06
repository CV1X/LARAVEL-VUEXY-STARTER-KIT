/**
 * Add new role Modal JS
 */

'use strict';

document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    // add role form validation
    const form = document.getElementById('addRoleForm');
    const fv = FormValidation.formValidation(form, {
      fields: {
        modalRoleName: {
          validators: {
            notEmpty: {
              message: 'Please enter role name'
            }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          // Use this for enabling/changing valid/invalid class
          // eleInvalidClass: '',
          eleValidClass: '',
          rowSelector: '.col-12'
        }),
        submitButton: new FormValidation.plugins.SubmitButton(),
        // Submit the form when all fields are valid
        // defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
        autoFocus: new FormValidation.plugins.AutoFocus()
      }
    });

    // Select All checkbox click
    const selectAll = document.querySelector('#selectAll'),
      checkboxList = document.querySelectorAll('[type="checkbox"]');
    if (selectAll) {
        selectAll.addEventListener('change', t => {
        checkboxList.forEach(e => {
            e.checked = t.target.checked;
        });
        });
    }

    // Permission Dependency Logic: If Create/Edit/Delete is checked, auto-check View
    checkboxList.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const module = this.getAttribute('data-module');
            const action = this.getAttribute('data-action');
            
            if (this.checked && ['Creare', 'Editare', 'Stergere'].includes(action)) {
                const viewCheckbox = document.querySelector(`input[data-module="${module}"][data-action="Vizualizare"]`);
                if (viewCheckbox) {
                    viewCheckbox.checked = true;
                }
            }
        });
    });

    // Handle Form Submit
    const submitButton = form.querySelector('button[type="submit"]');
    submitButton.addEventListener('click', function (e) {
        e.preventDefault();
        fv.validate().then(function (status) {
            if (status === 'Valid') {
                const formData = new FormData(form);
                const roleId = document.getElementById('roleId').value;
                const url = roleId ? '/app/access-roles/update/' + roleId : '/app/access-roles/store';
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: $(form).serialize(), // Use serialize for array handling
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        $('#addRoleModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            customClass: {
                                confirmButton: 'btn btn-success'
                            }
                        }).then(() => {
                            location.reload(); // Reload to see changes
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON.message || 'Something went wrong.',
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

    // Handle Edit Role Click
    $(document).on('click', '.role-edit-modal', function () {
        const roleId = $(this).data('id');
        const modalTitle = document.querySelector('.role-title');
        
        // Reset form
        form.reset();
        document.getElementById('roleId').value = roleId;
        modalTitle.innerHTML = 'Edit Role';
        
        // Fetch role data
        $.ajax({
            url: '/app/access-roles/' + roleId,
            type: 'GET',
            success: function (role) {
                document.getElementById('modalRoleName').value = role.role_name;
                
                // Check permissions
                if (role.permissions) {
                    role.permissions.forEach(perm => {
                        const checkbox = document.getElementById('perm_' + perm.id_permission);
                        if (checkbox) checkbox.checked = true;
                    });
                }
            },
            error: function (xhr) {
                console.error('Error fetching role data', xhr);
            }
        });
    });

    // Handle Add Role Click (Reset)
    $(document).on('click', '.add-new-role', function () {
        form.reset();
        document.getElementById('roleId').value = '';
        document.querySelector('.role-title').innerHTML = 'Add New Role';
    });

    // Handle Delete Role Click
    $(document).on('click', '.role-delete-modal', function () {
        const roleId = $(this).data('id');
        Swal.fire({
            title: 'Esti sigur ca doresti sa stergi rolul?',
            text: "Aceasta actiune este ireversibila! Daca rolul este asignat unui user, acesta nu poate fi sters.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Da, sterge-l!',
            cancelButtonText: 'Anuleaza',
            customClass: {
                confirmButton: 'btn btn-primary me-3',
                cancelButton: 'btn btn-label-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/app/access-roles/delete/' + roleId,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sters!',
                            text: response.message,
                            customClass: {
                                confirmButton: 'btn btn-success'
                            }
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            title: 'Eroare!',
                            text: xhr.responseJSON.message || 'A aparut o eroare.',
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

  })();
});
