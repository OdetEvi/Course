<x-layout>
    <x-breadcrumbs class="mb-4" :links="['Jobs' => route('jobs.index'), $job->title => '#']" />
<x-job-card :job="$job">
 
    <p class="text-sm text-slate-500 mt-4 mb-4">
        {!! nl2br(e($job->description)) !!}
    </p>   

   

    <div class="flex justify-between items-center mb-4">
        <x-link-button :href="route('jobs.index')">
            Back to Jobs
        </x-link-button>

        @auth
        @can('apply', $job)
        <x-link-button :href="route('job-applications.create', $job)">
            Apply Now
        </x-link-button>
     @else
     <div class="text-sm text-slate-500 font-medium mt-4 mb-4">
        You have already applied for this job.
     </div>
     
    @endcan

        @endauth
    </div>

</x-job-card>
 <x-card class="mt-4">
    <h2 class="mb-4 text-lg font-medium">More Jobs from {{$job->employer->company_name}}</h2>
    <div class="text-sm text-slate-500">
        @foreach ($job->employer->jobs as $job)
        <div class="mb-4 flex justify-between">
            <div>
                <div class="text-slate-700">
               <a href="{{route('jobs.show', $job)}}" class="hover:underline"> {{$job->title}}</a>
                </div>
                <div class="text-slate-500">
                    {{$job->location}}
                </div>
             </div>
            <div class="text-s ">
                $ {{number_format($job->salary)}}
            </div>
       
        </div>
        @endforeach
    </div>
 </x-card>
</x-layout>