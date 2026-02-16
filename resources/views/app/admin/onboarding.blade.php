@extends('app.layout')
@section('css')
    <style>
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        /* Checkbox column alignment */
        #pending_onboarding_request th,
        #pending_onboarding_request td {
            text-align: center;
            vertical-align: middle;
        }

        #pending_onboarding_request th:first-child,
        #pending_onboarding_request td:first-child {
            width: 40px;
            padding-left: 8px;
        }

        /* Prevent hover effects on checkbox itself */
        #pending_onboarding_request input[type="checkbox"] {
            cursor: pointer;
        }
    </style>
@endsection
@section('content')
    <section id="admin" class="section" style="font-size: 0.9em">
        <div class="container">
            @if (auth()->check() && auth()->user()->is_admin == 1)
                <div class="row gy-4 mt-1">
                    <div class="mb-2 text-end">
                        <button class="btn btn-danger btn-sm" onclick="deletePendingSelected();">
                            <i class="bi bi-trash"></i> Delete Selected
                        </button>
                        <table class="table table-striped table-bordered table-sm w-100 small table-hover"
                            id="pending_onboarding_request">

                            <caption>Pending Onboarding Request</caption>

                            <thead>
                                <tr class="table-primary">
                                    <th>
                                        <input type="checkbox" id="select-all-pending" onclick="event.stopPropagation()">
                                    </th>
                                    <th>Request ID</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Pincode</th>
                                    <th>Service Type</th>
                                    <th>Type</th>
                                    <th>Requested on</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($pendingRequests as $request)
                                    <tr data-url="{{ route('admin_onboarding_view', $request->id) }}">
                                        <td onclick="event.stopPropagation()">
                                            <input type="checkbox" class="row-checkbox" value="{{ $request->id }}">
                                        </td>
                                        <td>{{ $request->id }}</td>
                                        <td>{{ $request->name_as_per_institution }}</td>
                                        <!-- <td>{{ $request->email }}</td> -->
                                        <td>{{ $request->mobile_number }}</td>
                                        <td>{{ $request->pincode }}</td>
                                        <td>{{ $request->provider_type }}</td>
                                        <td>{{ $request->type }}</td>
                                        <td>{{ $request->created_at->format('Y-m-d H:i:s') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            @else
                <div class="row gy-4 mt-1">
                    <div class="col-md-12">
                        <div class="alert alert-danger" role="alert">
                            <h4 class="alert-heading">Access Denied</h4>
                            <p>Only Admins can access this page.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
@section('js')
    <script>
        $(document).ready(function () {

            const table = $('#pending_onboarding_request').DataTable({
                order: [[1, 'desc']],
                columnDefs: [
                    { orderable: false, targets: 0, searchable: false }
                ],
                layout: {
                    topStart: 'buttons',
                    topEnd: 'search',
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                },
                buttons: [
                    { extend: 'pageLength', className: 'btn-sm' },
                    { extend: 'copy', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' }
                ]
            });

            /* Row click navigation (except checkbox) */
            $('#pending_onboarding_request tbody').on('click', 'tr', function (e) {
                if ($(e.target).is('input[type="checkbox"]')) return;
                window.location = $(this).data('url');
            });

            /* Select all */
            $('#select-all-pending').on('change', function () {
                const checked = this.checked;
                table.rows({ search: 'applied' }).nodes()
                    .to$()
                    .find('.row-checkbox')
                    .prop('checked', checked);
            });

            /* Sync select-all */
            $('#pending_onboarding_request').on('change', '.row-checkbox', function () {
                const all = table.$('.row-checkbox').length;
                const checked = table.$('.row-checkbox:checked').length;
                $('#select-all-pending').prop('checked', all === checked);
            });
        });

        function deletePendingSelected() {

            const table = $('#pending_onboarding_request').DataTable();

            const ids = [];

            table.$('.row-checkbox:checked').each(function () {
                ids.push($(this).val());
            });

            if (ids.length === 0) {
                alert('Please select at least one request');
                return;
            }

            if (!confirm('Are you sure you want to delete the selected record(s)?')) {
                return;
            }

            $.ajax({
                url: "{{ route('admin.onboarding.bulkDelete') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    ids: ids
                },
                success: function () {

                    alert('Record(s) deleted successfully');

                    // Remove deleted rows from table
                    table.rows(function (idx, data, node) {
                        return $(node).find('.row-checkbox').is(':checked');
                    }).remove().draw(false);

                    // Reset select all checkbox
                    $('#select-all-pending').prop('checked', false);
                },
                error: function () {
                    alert('Delete failed');
                }
            });
        }



    </script>
@endsection