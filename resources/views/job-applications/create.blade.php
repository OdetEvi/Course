<x-layout>
    <x-breadcrumbs class="mb-4" :links="['Jobs' => route('jobs.index'), $job->title => route('jobs.show', $job), 'Apply' => '#']" />
    <x-job-card :job="$job" />

    <x-card class="mb-4 px-16 py-8">
        <h2 class="mb-4 text-lg font-medium">Apply for {{$job->title}}</h2>
        <form action="{{ route('job-applications.store', $job) }}" method="POST"
          enctype="multipart/form-data">
            @csrf
            <div class="mb-8">
                <x-label for="expected_salary" required>Expected Salary</x-label>
                <x-text-input name="expected_salary" id="expected_salary" />
            </div>
            <div class="mb-8">
                <x-label for="cv" required>Upload your CV</x-label>
                <x-text-input type="file" name="cv" id="cv" />
            </div>
            <x-button type="submit" class="w-full bg-green-50">Apply</x-button>
        </form>
    </x-card>
</x-layout>
