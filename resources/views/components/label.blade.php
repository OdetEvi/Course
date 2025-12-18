<label for="{{ $for }}" 
class="text-slate-900 block mb-2 text-sm font-medium">
    {{ $slot }} @if($required) <span class="text-red-500">*</span> @endif
</label>
