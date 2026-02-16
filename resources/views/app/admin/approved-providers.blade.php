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

        #approved_onboarding_request th:first-child,
        #approved_onboarding_request td:first-child {
            width: 40px;
            padding-left: 8px;
        }

        #approved_onboarding_request th,
        #approved_onboarding_request td {
            text-align: center;
            vertical-align: middle;
        }

        /* Prevent hover effects on checkbox itself */
        #approved_onboarding_request input[type="checkbox"] {
            cursor: pointer;
        }
    </style>
@endsection
@section('content')
    <section id="admin" class="section" style="font-size: 0.9em">
        <div class="container">
            <div class="row gy-4 mt-1">
                <div class="col-md-12">
                    @if (auth()->check() && auth()->user()->is_admin == 1)
                        <div class="mb-2 text-end">
                            <button class="btn btn-danger btn-sm" onclick="deleteSelected();">
                                <i class="bi bi-trash"></i> Delete Selected
                            </button>

                            <table class="table table-striped table-bordered table-sm w-100 small table-hover"
                                id="approved_onboarding_request">
                                <caption>Approved Service Providers</caption>
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="select-all" onclick="event.stopPropagation()">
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
                                    @foreach($approvedRequests as $request)
                                        <tr data-url="{{ route('admin_onboarding_view', $request->id) }}">
                                            <td onclick="event.stopPropagation()">
                                                <input type="checkbox" class="row-checkbox" value="{{ $request->id }}">
                                            </td>
                                            <td>{{ $request->id }}</td>
                                            <td>{{ $request->provider->name ?? 'N/A' }}</td>
                                            <td>{{ $request->mobile_number }}</td>
                                            <td>{{ $request->pincode }}</td>
                                            <td>{{ $request->provider_type }}</td>
                                            <td>{{ $request->type }}</td>
                                            <td>{{ date('Y-m-d H:i:s', strtotime($request->created_at)) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                    @else
                                <div class="alert alert-danger" role="alert">
                                    <h4 class="alert-heading">Access Denied</h4>
                                    <p>Only Admins can access this page.</p>
                                </div>

                            </div>

                        @endif
                </div>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script>
        $(document).ready(function () {

            const table = $('#approved_onboarding_request').DataTable({
                order: [[1, 'desc']],
                columnDefs: [
                    { orderable: false, targets: 0, searchable: false } // checkbox column
                ],
                layout: {
                    topStart: 'buttons',
                    topEnd: 'search',
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                },
                lengthMenu: [
                    [15, 30, 50, -1],
                    ['15 rows', '30 rows', '50 rows', 'Show all']
                ],
                buttons: [
                    { extend: 'pageLength', className: 'btn-sm' },
                    { extend: 'copy', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' },
                    { extend: 'colvis', text: 'Show/Hide fields', className: 'btn-sm' }
                ]
            });

            /* ✅ Row click navigation (EXCEPT checkbox) */
            $('#approved_onboarding_request tbody').on('click', 'tr', function (e) {
                if ($(e.target).is('input[type="checkbox"]')) return;
                window.location = $(this).data('url');
            });
            $('#select-all').on('change', function () {
                const checked = this.checked;
                table.rows({ search: 'applied' }).nodes()
                    .to$()
                    .find('.row-checkbox')
                    .prop('checked', checked);
            });

            table.on('search.dt', function () {
                // Uncheck all row checkboxes
                table.$('.row-checkbox').prop('checked', false);

                // Uncheck Select All
                $('#select-all').prop('checked', false);
            });

            $('#approved_onboarding_request tbody').on('change', '.row-checkbox', function () {

                const visibleCheckboxes = table
                    .rows({ search: 'applied' })
                    .nodes()
                    .to$()
                    .find('.row-checkbox');

                const allChecked =
                    visibleCheckboxes.length > 0 &&
                    visibleCheckboxes.filter(':checked').length === visibleCheckboxes.length;

                $('#select-all').prop('checked', allChecked);
            });
        });




        function deleteSelected() {

            const table = $('#approved_onboarding_request').DataTable();

            const ids = [];

            table.$('.row-checkbox:checked').each(function () {
                ids.push($(this).val());
            });

            if (ids.length === 0) {
                alert('Please select at least one record');
                return;
            }

            if (!confirm('Are you sure you want to delete selected records?')) {
                return;
            }

            $.ajax({
                url: "{{ route('admin.onboarding.bulkDelete') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    ids: ids
                },
                success: function (response) {

                    alert('Record(s) Deleted successfully');

                    // Remove rows from DataTable
                    table.rows(function (idx, data, node) {
                        return $(node).find('.row-checkbox').is(':checked');
                    }).remove().draw(false);

                    // Reset select all checkbox
                    $('#select-all').prop('checked', false);
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Delete failed');
                }
            });
        }


    </script>
@endsection