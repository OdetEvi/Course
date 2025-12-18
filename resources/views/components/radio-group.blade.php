<div class="space-y-1">
    {{-- "All" option --}}
    <label class="flex items-center">
        <input
            type="radio"
            name="{{ $name }}"
            value="all"
            {{ request($name, 'all') === 'all' ? 'checked' : '' }}
        />
        <span class="ml-2">All</span>
      </label>

    {{-- Dynamic options --}}
      @foreach ($options as $option)
        <label class="flex items-center">
            <input
                type="radio"
                name="{{ $name }}"
                value="{{ $option }}"
                {{ request($name) === $option ? 'checked' : '' }}
            />
            <span class="ml-2">{{ \Illuminate\Support\Str::ucfirst($option) }}</span>
      </label>
      @endforeach
</div>