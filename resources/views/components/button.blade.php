<button type="{{ $type ?? 'button' }}" {{ $attributes->merge(['class' => 'rounded-md border border-slate-300 bg-white px-2 py-1 text-center font-semibold text-black hover:bg-slate-100 shadow-sm text-sm']) }}>

  {{ $slot }}
</button>

