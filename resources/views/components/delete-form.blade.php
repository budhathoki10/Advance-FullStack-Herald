@props(['action'])
<form action="{{ $action }}" method="POST" class="inline-block"
onsubmit="return confirm('Are you sure you want to delete this record?')">
@csrf
@method('DELETE')
<button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Delete</button>
</form>