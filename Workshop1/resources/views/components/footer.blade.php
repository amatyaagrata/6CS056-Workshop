<footer class="bg-white border-t border-gray-200 py-4 px-4 text-center text-sm text-gray-500">
    Training Institute Management System
</footer>
@if (session('success'))
    <div class="mb-4 rounded-md border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
@endif