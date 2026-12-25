<x-app-layout>
    @if (Auth::user()->is_verified)
        <script>window.location.href = "{{ route('dashboard') }}";</script>
    @endif

    <div class="max-w-md mx-auto mt-10 p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-2xl font-bold mb-4 text-center">Email Verification</h2>

        @if (session('success'))
            <div class="mb-4 text-green-600 font-semibold text-center">
                {{ session('success') }}
            </div>
            <div class="text-center">
                <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:underline">Go to Dashboard</a>
            </div>
        @else
            <p class="mb-4 text-sm text-gray-600">
                Enter the code sent to your email address. For this showcase, you can use the demo code shown below.
            </p>

            <div class="mb-4 rounded-md border border-blue-200 bg-blue-50 p-3 text-sm text-blue-800">
                Demo verification code: <strong>99999</strong>
            </div>

            @if (session('error'))
                <div class="mb-4 text-red-600 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('verify.email.code') }}">
                @csrf

                <label for="code" class="block mb-2 text-sm font-medium text-gray-700">Verification Code</label>
                <input type="text" name="code" maxlength="6" inputmode="numeric" autocomplete="one-time-code"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md mb-4 focus:ring-blue-500"
                        placeholder="Enter 6 digit code" required>
                
                @error('code')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
                <button type="submit"
                        class="w-full bg-indigo-600 text-black py-2 rounded hover:bg-indigo-700 transition">
                    Verify
                </button>
            </form>
        @endif
    </div>
</x-app-layout>
