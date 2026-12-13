<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
    <x-input-label for="password" :value="__('Password')" />
    
    <!-- Added oninput to trigger the JS function -->
    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" oninput="checkPasswordStrength(); checkPasswordMatch();" />
    
    <!-- The strength meter -->
    <div style="margin-top: 8px;">
        <div style="height: 6px; width: 100%; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
            <div id="password-strength-bar" style="height: 100%; width: 0%; transition: all 0.3s ease;"></div>
        </div>
        <p id="password-strength-text" style="font-size: 13px; margin-top: 5px; font-weight: bold; color: #6b7280;">Enter a password</p>
    </div>

    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>

        <!-- Confirm Password -->
        <div class="mt-4">
    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
    
    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" oninput="checkPasswordMatch()" />
    
    <!-- The match message -->
    <p id="password-match-text" style="font-size: 13px; margin-top: 5px; font-weight: bold;"></p>

    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
</div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
    <script>
    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const bar = document.getElementById('password-strength-bar');
        const text = document.getElementById('password-strength-text');
        
        let strength = 0;
        
        // Check length
        if (password.length >= 8) strength++;
        // Check lowercase
        if (password.match(/[a-z]/)) strength++;
        // Check uppercase
        if (password.match(/[A-Z]/)) strength++;
        // Check numbers
        if (password.match(/[0-9]/)) strength++;
        // Check special characters
        if (password.match(/[@$!%*#?&]/)) strength++;

        // Update UI based on strength score
        if (password.length === 0) {
            bar.style.width = '0%';
            text.textContent = 'Enter a password';
            text.style.color = '#6b7280';
        } else if (strength <= 2) {
            bar.style.width = '33%';
            bar.style.background = '#ef4444'; // Red
            text.textContent = 'Weak Password';
            text.style.color = '#ef4444';
        } else if (strength === 3 || strength === 4) {
            bar.style.width = '66%';
            bar.style.background = '#f59e0b'; // Yellow/Orange
            text.textContent = 'Moderate Password';
            text.style.color = '#f59e0b';
        } else if (strength === 5) {
            bar.style.width = '100%';
            bar.style.background = '#10b981'; // Green
            text.textContent = 'Strong Password';
            text.style.color = '#10b981';
        }
    }
        function checkPasswordMatch() {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        const text = document.getElementById('password-match-text');

        if (confirmPassword.length === 0) {
            text.textContent = '';
        } else if (password === confirmPassword) {
            text.textContent = '✅ Passwords match';
            text.style.color = '#10b981'; // Green
        } else {
            text.textContent = '❌ Passwords do not match';
            text.style.color = '#ef4444'; // Red
        }
    }
</script>
</x-guest-layout>
