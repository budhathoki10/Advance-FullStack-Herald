@props(['type' => 'success'])
@if(session($type))
<div class="mb-4 rounded bg-green-50 px-3.5 py-2.5 text-green-800">
{{ session($type) }}
</div>
@endif