<x-app-layout>

    <x-slot name="header">
        <div class="pt-6 mt-16">
            <h2 class="text-2xl font-bold text-gray-800">Activity Logs</h2>
            <p class="text-sm text-gray-500">Audit trail sistem</p>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">

        {{-- FILTER --}}
        <div class="bg-white rounded-2xl shadow p-4">

            <div class="flex flex-col md:flex-row gap-3">

                <select id="userFilter" class="border border-gray-300 rounded-xl px-4 py-3 w-full md:w-64">

                    <option value="">Semua User</option>

                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach

                </select>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <table id="activityTable" class="w-full min-w-full whitespace-nowrap">

                <thead class="bg-gray-100">
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Model</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

            </table>

        </div>

    </div>

    {{-- JS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(function() {

            let table = $('#activityTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('activity.index') }}",
                    data: function(d) {
                        d.user_id = $('#userFilter').val();
                    }
                },

                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        order: [[4, 'desc']],
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'user',
                        name: 'users.name'
                    },

                    {
                        data: 'description',
                        name: 'description'
                    },

                    {
                        data: 'subject',
                        name: 'subject_type'
                    },

                    {
                        data: 'date',
                        name: 'created_at'
                    },
                ],

                pageLength: 10,
                ordering: true,
                searching: true,
                responsive: true,
                scrollX: true,
                autoWidth: false,

                dom: '<"flex justify-between items-center mb-4"lf>rt<"flex justify-between items-center mt-4"ip>',
            });

            // FILTER USER
            $('#userFilter').change(function() {
                table.ajax.reload();
            });

        });
    </script>

</x-app-layout>
