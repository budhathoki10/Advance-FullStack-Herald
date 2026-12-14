@props(['name', 'label', 'value' => ''])
<div class="mb-4">
<label class="mb-1 block" for="{{ $name }}">{{ $label }}</label>
<textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['w-full max-w-[400px] border border-gray-300 bg-white p-1.5 focus:outline-2 focus:outline-offset-2 focus:outline-blue-700']) }}>{{ old($name, $value) }}</textarea>
@error($name)
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</div>