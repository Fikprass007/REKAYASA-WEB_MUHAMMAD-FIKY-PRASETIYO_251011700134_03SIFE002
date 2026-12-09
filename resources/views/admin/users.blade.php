@extends('admin.template')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between mb-3 py-3">
            <h3>Data Users</h3>
            <header class="justify-content-end">
                <button class="btn btn-primary" id="btnAdd">Tambah Users</button>
            </header>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered" id="tabel_user">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="userForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="id" id="id">

                    <div class="form-group mb-3">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" id="password" required autocomplete="new-password">
                    </div>

                    <div class="form-group mb-3">
                        <label for="phone">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone">
                    </div>

                    <div class="form-group mb-3">
                        <label for="address">Address</label>
                        <textarea class="form-control" name="address" id="address"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="role">Role</label>
                        <select class="form-control" name="role" id="role" required>
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-vEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
$(document).ready(function() {
    const userModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('userModal'));
    const usersUrl = '{{ url('/admin/users') }}';

    const table = $('#tabel_user').DataTable({
        ajax: {
            url: '{{ route("admin.users.data") }}',
            dataSrc: "data",
            method: "GET"
        },
        columns: [
            { data: null, render: function(data, type, row, meta) { return meta.row + 1; } },
            { data: "name" },
            { data: "email" },
            { data: "phone" },
            { data: "address" },
            { data: "role" },
            {
                data: null,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">Edit</button>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">Delete</button>
                    `;
                }
            }
        ],
        error: function() {
            toastr.error("Terjadi kesalahan saat mengambil data");
        }
    });

    $('#btnAdd').click(function() {
        $('#userForm')[0].reset();
        $('#id').val('');
        $('#password').prop('required', true).attr('placeholder', '');
        $('#userModalLabel').text('Tambah User');
        userModal.show();
    });

    $('#userForm').submit(function(e) {
        e.preventDefault();
        const id = $('#id').val();
        const url = id ? `${usersUrl}/${id}` : usersUrl;
        const method = id ? 'PUT' : 'POST';

        let formData = $(this).serializeArray();
        if (id) {
            formData = formData.filter(f => !(f.name === 'password' && f.value === ''));
        }

        $.ajax({
            url: url,
            method: method,
            data: $.param(formData),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(json) {
                userModal.hide();
                table.ajax.reload();
                toastr.success(json.message);
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Gagal menyimpan data user';
                toastr.error(message);
                console.log(xhr.responseText);
            }
        });
    });

    //EDIT
    $('#tabel_user').on('click', '.btn-edit', function() {
        const row = table.row($(this).closest('tr')).data();

        $('#userForm')[0].reset();
        $('#id').val(row.id);
        $('#name').val(row.name);
        $('#email').val(row.email);
        $('#phone').val(row.phone);
        $('#address').val(row.address);
        $('#role').val(row.role);

        $('#password').val('').prop('required', false).attr('placeholder', 'Kosongkan jika tidak diubah');

        $('#userModalLabel').text('Edit User');
        userModal.show();
    });

    //DELETE
    $('#tabel_user').on('click', '.btn-delete', function() {
        const id = $(this).data('id');
        const url = `${usersUrl}/${id}`;

        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                url: url,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(json) {
                    table.ajax.reload();
                    toastr.success(json.message);
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'Gagal menghapus data user';
                    toastr.error(message);
                    console.log(xhr.responseText);
                }
            });
        }
    });
});
</script>
@endsection
