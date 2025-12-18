<div class="relative">
@if('textarea'!= $type)
@if ($formRef)
<button
    type="button"
    class="absolute right-0 top-0 bottom-0 flex items-center px-4 bg-slate-100 text-slate-500 hover:bg-slate-200"
    onclick="this.form['{{ $name }}'].value=''; this.form.submit();"
>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
        stroke="currentColor" class="h-4 w-4">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
    </svg>
</button>
@endif

<input
type="{{ $type }}"
placeholder="{{ $placeholder }}"
name="{{ $name }}"
id="{{ $id }}"
value="{{ old($name) ?? $value }}"
@class([
'w-full rounded-md border-0 py-1.5 px-2.5 text-sm ring-1 placeholder:text-slate-400 focus:ring-2 ',
'pr-8' => $formRef,
'ring-slate-300' => !$errors->has($name),
'ring-red-500' => $errors->has($name),
]) 
>
@else
<textarea
placeholder="{{ $placeholder }}"
name="{{ $name }}"
id="{{ $id }}"
@class([
'w-full rounded-md border-0 py-1.5 px-2.5 text-sm ring-1 placeholder:text-slate-400 focus:ring-2 ',
'ring-slate-300' => !$errors->has($name),
'ring-red-500' => $errors->has($name),
]) 
>{{ old($name) ?? $value }}</textarea>
@endif

    @error($name)
        <p class="text-red-500 mt-1 text-sm">{{ $message }}</p>
    @enderror
</div>