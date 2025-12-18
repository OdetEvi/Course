<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel Job Board</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class='mx-auto max-w-2xl mt-10 text-slate-900
bg-linear-to-r/srgb from-indigo-200 to-teal-100'>

<nav class="mb-8 flex justify-between font-medium text-lg">
    <ul class="flex space-x-2">
        <li>
            <a href="{{ route('jobs.index') }}">Home</a>
        </li>
    </ul>
    <ul class="flex space-x-2">
        @auth
             <li>
                <a href="{{ route('my-job-applications.index') }}">
                 
                {{ auth()->user()->name ??'anonymous'}}: Applied Jobs
            
            </a> 
           </li>
           <li>
            <a href="{{ route('my-jobs.index') }}">
                My Jobs
            </a>
           </li>
             <li>
                <form action="{{ route('auth.destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Logout</button>
                </form>
             </li>
        @else
        <a href="{{ route('auth.create') }}">Login</a>
        @endauth
    </ul>
</nav>
{{auth()->user()->name??'Guest'}}
@if (session()->has('success'))
    <div role="alert" class="my-8 rounded-md border-l-4 border-green-300 p-4 bg-green-50 text-green-700 opacity-90 alert alert-success">
      <p class="font-BOLD"> Success!</p>
        <p>{{ session()->get('success') }}</p>
    </div>
@endif
@if (session()->has('error'))
    <div role="alert" class="my-8 rounded-md border-l-4 border-red-300 p-4 bg-green-50 text-red-700 opacity-90 alert alert-success">
      <p class="font-BOLD"> Error!</p>
        <p>{{ session()->get('error') }}</p>
    </div>
@endif
 {{$slot}}
</body>
</html>