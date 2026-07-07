<div>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <h1 class="text-3xl font-extrabold text-blue-900 text-center mb-8 mt-4">
        Edit Employee Details
    </h1>

    <form action="{{ route('employees.update', $employee->id) }}" method="POST" class="max-w-xl mx-auto p-8 bg-white rounded-2xl shadow-2xl border border-gray-100">
        @csrf
        <h2 class="text-2xl font-bold mb-8 text-gray-800 border-b pb-3">Update Employee Information</h2>
        <div class="mb-5">
            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name:<span class="text-red-500">*</span></label>
            <input
                type="text"
                name="first_name"
                value="{{ $employee->first_name }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150 shadow-sm">
        </div>

        <div class="mb-5">
            <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name:<span class="text-red-500">*</span></label>
            <input
                type="text"
                name="last_name"
                value="{{ $employee->last_name }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150 shadow-sm">
        </div>

        <div class="mb-5">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email:<span class="text-red-500">*</span></label>
            <input
                type="email"
                name="email"
                value="{{ $employee->email }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150 shadow-sm">
        </div>

        <div class="mb-5">
            <label for="joining_date" class="block text-sm font-medium text-gray-700 mb-2">Joining Date:<span class="text-red-500">*</span></label>
            <input
                type="date"
                name="joining_date"
                value="{{ $employee->joining_date }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150 shadow-sm">
        </div>

        <div class="mb-5">
            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department:<span class="text-red-500">*</span></label>
            <select
                name="department_id"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150 shadow-sm appearance-none bg-white">
                @foreach($departments as $dept)
                <option
                    value="{{ $dept->department_id }}"
                    {{ $employee->department_id == $dept->department_id ? 'selected' : '' }}>
                    {{ $dept->department_name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-8">
            <label for="salary" class="block text-sm font-medium text-gray-700 mb-2">Salary:<span class="text-red-500">*</span></label>
            <input
                type="number"
                name="salary"
                value="{{ $employee->salary }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150 shadow-sm">
        </div>

        <button
            type="submit"
            class="w-full bg-indigo-600 text-white font-semibold py-3 px-4 rounded-lg hover:bg-indigo-700 transition duration-200 shadow-lg hover:shadow-xl transform hover:scale-[1.01] focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
            <span class="flex items-center justify-center">
                Update Employee
            </span>
        </button>
    </form>
</div>