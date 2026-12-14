@props(['action'])
<form action="{{ $action }}" method="POST" class="inline-block"
onsubmit="return confirm('Are you sure you want to delete this record?')">
@csrf
@method('DELETE')
<button type="submit" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700">Delete</button>
</form>