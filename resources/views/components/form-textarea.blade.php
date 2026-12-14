@props(['name', 'label', 'value' => ''])
<div class="mb-5">
<label class="mb-1 block text-sm font-medium text-slate-700" for="{{ $name }}">{{ $label }}</label>
<textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200']) }}>{{ old($name, $value) }}</textarea>
@error($name)
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</div>