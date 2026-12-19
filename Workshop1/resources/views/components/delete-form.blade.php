@props(['action'])

<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm('Are you sure?');">
    @csrf
    @method('DELETE')
    <button type="submit"
            class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 cursor-pointer">
        Delete
    </button>
</form>