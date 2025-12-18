<x-layout>

    <h1 class="my-16 text-center text-4xl font-medium text-slate-600`">Sign in to your account</h1>
    <x-card class='mb-4 px-16 py-8'>
        <form action="{{ route('auth.store') }}" method="POST">
            @csrf
            <div class="mb-8">
                <x-label for="email" required>Email</x-label>
                <x-text-input type="email" name="email" id="email" />
            </div>
            <div class="mb-8 ">
                <x-label for="password" required>Password</x-label>
                <x-text-input  type="password" name="password" id="password" />
           </div>
             <div class="mb-8 mbt-8 flex justify-between text-sm font-medium">
                <div >
                    <div class="flex items-center space-x-2">
<input type="checkbox" name="remember" id="remember" class="rounded-sm 
border border-slate-400">
<x-label for="remember" >Remember me</x-label>
                    </div>
            </div>
            <div>
          <a href="#" 
       class="text-indigo-500  hover:underline">
          Forgot password?
         </a>
            </div>
        </div>
        <x-button type="submit" class="w-full bg-green-50">Login</x-button>
        </form>
    </x-card>
</x-layout>

