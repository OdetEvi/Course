<x-layout>
    <x-breadcrumbs class="mb-4"
        :links="['My Job Applications' => route('my-job-applications.index')]" />

    @forelse ($applications as $application)
        <x-job-card :job="$application->job">
            <div class="flex justify-between items-center text-sm text-slate-500">
                <div>
                    <div class="text-sm text-slate-500">
                        Applied on {{ $application->created_at->format('M j, Y') }}
                    </div>
                    <div>
                        Other applicants {{ $application->job->jobApplications()->count() - 1 }}
                    </div>
               
           <div>
            Your asking salary: ${{ number_format($application->expected_salary) }}
            </div>
            <div>
                Avarage asking salary: ${{ number_format($application->job->jobApplications()->avg('expected_salary')) }}
            </div> 
        </div>
        <div>
            <form action="{{ route('my-job-applications.destroy', $application) }}" method="POST">
                @csrf
                @method('DELETE')
                <x-button type="submit">Cancel</x-button>
            </form>
        </div>
        </x-job-card>
    @empty
       <div class='rounded-md border-dashed border-slate-300 p-8'>
        <div class='text-center font-medium'>
            You have not applied for any jobs yet.
        </div>
        <div class='text-center mt-4'>Go find some Jobs
           <a href="{{ route('jobs.index') }}" class='text-blue-500 hover:underline'>here!</a>
        </div>
       </div>
    @endforelse
</x-layout>