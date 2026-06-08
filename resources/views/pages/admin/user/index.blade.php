@extends('layouts.admin.app')
@section('title', 'data users')

@section('style')
    <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
@endsection

@section('content')

    @include('components.toast')

    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between mb-3 py-3">
                <h2>Data Users</h2>
                <header class="justify-content-end">
                    <button id="btn-create" class="btn btn-primary">Tambah User</button>
                </header>
            </div>
        </div>
        @component('components.card', [
            'title' => '',
            'beforeBody' => '',
            'attr' => 'shadow-sm',
        ])
            @include('components.success-message')
            @include('components.error-message', ['is_clossable' => true])
            <table class="table table-striped table-bordered py-3" id="userTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        @endcomponent
    </div>

    @component('components.modal', [
        'id' => 'userModal',
        'title' => 'User',
    ])
        <form id="userForm">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3" id="passwordField">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone">
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    @endcomponent

    @component('components.confirm-modal', [
        'id' => 'deleteConfirmModal',
        'title' => 'Konfirmasi Hapus',
    ])
    @endcomponent

@section('script')
    <script src="{{ asset('js/datatables.min.js') }}"></script>
    <script>
        let userTable;
        let userModal;
        let deleteConfirmModal;
        let isEditMode = false;
        let editingUserId = null;
        let deletingUserId = null;

        $(document).ready(function() {
            userTable = $('#userTable').DataTable({
                ajax: {
                    url: "{{ route('api.user.index', ['ajax' => true]) }}",
                    type: "GET",
                    dataSrc: "data",
                    error: function(xhr, error, message) {
                        console.log(xhr, error, message);
                        showToast("Gagal memuat data dari server", "danger");
                    },
                    headers: {
                        "Authorization": `Bearer ${API_TOKEN}`
                    }
                },
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'role',
                        name: 'role'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return `
                                <div class="btn-group">
                                    <button href="#" class="btn btn-primary btn-sm btn-edit" data-id="${data}">Edit</button>
                                    <button href="#" class="btn btn-danger btn-sm btn-delete" data-id="${data}" data-name="${row.name}">Delete</button>
                                </div>
                            `;
                        }
                    }
                ]
            });

            // Initialize Bootstrap Modals
            userModal = new bootstrap.Modal(document.getElementById('userModal'));
            deleteConfirmModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));

            // Create Button Click
            $("#btn-create").on("click", function() {
                openCreateModal();
            });

            // Edit Button Click
            $(document).on("click", ".btn-edit", function(event) {
                event.preventDefault();
                let id = $(this).data("id");
                openEditModal(id);
            });

            // Delete Button Click
            $(document).on("click", ".btn-delete", function(event) {
                event.preventDefault();
                let id = $(this).data("id");
                let name = $(this).data("name");
                openDeleteConfirmModal(id, name);
            });

            // Confirm Delete Button Click
            $("#deleteConfirmModalBtnConfirm").on("click", function() {
                deleteUser(deletingUserId);
            });

            // Form Submit
            $("#userForm").on("submit", function(e) {
                e.preventDefault();
                if (isEditMode) {
                    updateUser(editingUserId);
                } else {
                    createUser();
                }
            });
        });

        // Show toast notification
        function showToast(message, type = 'info') {
            const toastId = 'toast-' + Date.now();
            const bgClass = type === 'success' ? 'bg-success' :
                           type === 'danger' ? 'bg-danger' :
                           type === 'warning' ? 'bg-warning' : 'bg-primary';
            const textClass = 'text-white';

            const toastHtml = `
                <div id="${toastId}" class="toast ${bgClass} ${textClass}" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header">
                        <strong class="me-auto">${type.charAt(0).toUpperCase() + type.slice(1)}</strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        ${message}
                    </div>
                </div>
            `;

            $('#toastContainer').append(toastHtml);
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement);
            toast.show();

            // Remove from DOM after it's hidden
            toastElement.addEventListener('hidden.bs.toast', () => {
                toastElement.remove();
            });
        }

        function openDeleteConfirmModal(id, name) {
            deletingUserId = id;
            $("#deleteConfirmModalMessage").text(`Apakah Anda yakin ingin menghapus user "${name}"?`);
            deleteConfirmModal.show();
        }

        function openCreateModal() {
            isEditMode = false;
            editingUserId = null;
            $('#userModalLabel').text('Tambah User');
            $('#userForm')[0].reset();
            $('#passwordField').show(); // Show password field for create
            userModal.show();
        }

        function openEditModal(id) {
            isEditMode = true;
            editingUserId = id;
            $('#userModalLabel').text('Edit User');
            $('#passwordField').hide(); // Hide password field for edit
            $('#userForm')[0].reset();

            // Load user data
            $.ajax({
                url: `/api/user/${id}`,
                type: "GET",
                headers: {
                    "Authorization": `Bearer ${API_TOKEN}`
                },
                success: function(response) {
                    const user = response.data;
                    $('#name').val(user.name);
                    $('#email').val(user.email);
                    $('#phone').val(user.phone || '');
                    $('#address').val(user.address || '');
                    $('#role').val(user.role || 'user'); // Default to user if empty
                    userModal.show();
                    showToast("Berhasil memuat data user", "success");
                },
                error: function(xhr, error, message) {
                    console.log(xhr, error, message);
                    showToast("Gagal memuat data user", "danger");
                }
            });
        }

        function createUser() {
            const formData = {
                name: $('#name').val(),
                email: $('#email').val(),
                password: $('#password').val(),
                phone: $('#phone').val(),
                address: $('#address').val(),
                role: $('#role').val()
            };

            $.ajax({
                url: `/api/user`,
                type: "POST",
                headers: {
                    "Authorization": `Bearer ${API_TOKEN}`,
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                data: JSON.stringify(formData),
                success: function() {
                    userModal.hide();
                    userTable.ajax.reload(); // Refresh datatable
                    showToast("User berhasil dibuat", "success");
                },
                error: function(xhr) {
                    console.error(xhr);
                    showToast("Gagal membuat user: " + (xhr.responseJSON?.message || xhr.statusText), "danger");
                }
            });
        }

        function updateUser(id) {
            const formData = {
                name: $('#name').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                address: $('#address').val(),
                role: $('#role').val()
            };

            // Only add password if it's not empty
            if ($('#password').val()) {
                formData.password = $('#password').val();
            }

            $.ajax({
                url: `/api/user/${id}`,
                type: "PUT",
                headers: {
                    "Authorization": `Bearer ${API_TOKEN}`,
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                data: JSON.stringify(formData),
                success: function() {
                    userModal.hide();
                    userTable.ajax.reload(); // Refresh datatable
                    showToast("User berhasil diperbarui", "success");
                },
                error: function(xhr) {
                    console.error(xhr);
                    showToast("Gagal memperbarui user: " + (xhr.responseJSON?.message || xhr.statusText), "danger");
                }
            });
        }

        function deleteUser(id) {
            $.ajax({
                url: `/api/user/${id}`,
                type: "DELETE",
                headers: {
                    "Authorization": `Bearer ${API_TOKEN}`
                },
                success: function() {
                    deleteConfirmModal.hide();
                    userTable.ajax.reload(); // Refresh datatable
                    showToast("User berhasil dihapus", "success");
                },
                error: function(xhr) {
                    console.error(xhr);
                    showToast("Gagal menghapus user: " + (xhr.responseJSON?.message || xhr.statusText), "danger");
                }
            });
        }
    </script>
@endsection

@endsection
