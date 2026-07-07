<div>
    <style>
        table {
            border: 1px solid #dddddd;
            font-family: Arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        thead {
            background-color: #51adebff;
            color: white;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <div class="flex items-center justify-between p-4 mb-6 bg-white shadow-lg rounded-xl">

        <div>
            <h1 class="text-3xl font-extrabold text-blue-900 ">
                Employees
            </h1>
        </div>

        <div class="flex items-center space-x-4">

            <form method="GET" action="{{ route('crud.index') }}" class="flex items-center space-x-3">
                <label for="date-filter" class="sr-only">Filter by Date</label>
                <input
                    type="date"
                    id="date-filter"
                    name="date"
                    value="{{ request('date') }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150">
                <button
                    type="submit"
                    class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Filter
                </button>
            </form>
            <a
                class="flex items-center px-4 py-2 font-semibold text-white bg-green-500 rounded-lg hover:bg-green-600 transition duration-150 shadow-md"
                href="{{ route('crud.add') }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add Employee
            </a>
        </div>
    </div>
    @if (session('success'))
    <div id="successMessage" class="max-w-xl mx-auto mb-4 p-4 rounded-lg bg-green-100 border border-green-400 text-green-700 font-medium flex items-center shadow-sm">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(function() {
            const message = document.getElementById('successMessage');
            if (message) {
                message.style.transition = "opacity 0.9s ease";
                message.style.opacity = 0;
                setTimeout(() => message.remove(), 500); 
            }
        }, 1000);
    </script>
    @endif

    <div>
        <table class="p-5">
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Joining Date</th>
                    <th>Department</th>
                    <th>Salary</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->joining_date }}</td>
                    <td>{{ $employee->department->department_name ?? " " }}</td>
                    <td>{{ $employee->salary }}</td>

                    <td>
                        <div class="flex items-center space-x-2 justify-center">

                            <a
                                href="{{ route('employees.edit', $employee->id) }}"
                                class="p-2 text-indigo-600 hover:text-indigo-800 bg-indigo-100 hover:bg-indigo-200 rounded-full transition duration-150"
                                title="Edit Employee">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>

                            <form action="{{ route('employees.delete', $employee->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?');" class="inline-block">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="p-2 text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 rounded-full transition duration-150"
                                    title="Delete Employee">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>
</div>