<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto bg-white p-6 rounded-lg border border-gray-200 shadow-sm space-y-4">
        <h1 class="text-xl font-semibold text-gray-900">Register</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <x-form-input name="name" label="Name" />
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

            <button type="submit"
                    class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 cursor-pointer">
                Register
            </button>
        </form>

        <p class="text-sm text-gray-600 text-center">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">Login</a>
        </p>
    </div>
</x-layouts.app>