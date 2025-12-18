<x-layout>
  <x-card class="mb-4 px-16 py-8">
    <h2 class="mb-4 text-lg font-medium">Create Employer</h2>
    <form action="{{ route('employers.store') }}" method="POST">
        @csrf
        <div class="mb-8">
            <x-label for="company_name" required>Company Name</x-label>
            <x-text-input name="company_name" id="company_name" />
            <button type="submit" class="btn btn-primary">Create</button>
        </div>
    </x-card>
</x-layout>