<section>
    <header class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">
            Profile Information
        </h2>
        <p class="text-gray-600">
            Update your account's profile information and email address.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" x-data="{ imagePreview: null }">
        @csrf
        @method('patch')

        <!-- Avatar Section -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Profile Photo
            </h3>

            <div class="flex items-center space-x-6">
                <!-- Current Avatar -->
                <div class="flex-shrink-0">
                    @if ($user->imageUrl())
                        <img src="{{ $user->imageUrl() }}" alt="{{ $user->name }}"
                            class="h-24 w-24 rounded-full object-cover border-4 border-white shadow-lg"
                            x-show="!imagePreview">
                    @else
                        <div class="h-24 w-24 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center border-4 border-white shadow-lg"
                            x-show="!imagePreview">
                            <span class="text-white text-2xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    @endif

                    <!-- Preview New Image -->
                    <img x-show="imagePreview" :src="imagePreview" alt="Preview"
                        class="h-24 w-24 rounded-full object-cover border-4 border-white shadow-lg">
                </div>

                <!-- Upload Controls -->
                <div class="flex-1">
                    <div class="flex items-center space-x-3">
                        <label for="image"
                            class="cursor-pointer inline-flex items-center px-4 py-2 bg-blue-500 text-white text-sm font-medium rounded-lg hover:bg-blue-600 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            Change Photo
                        </label>
                        <button type="button" x-show="imagePreview"
                            @click="imagePreview = null; document.getElementById('image').value = ''"
                            class="text-gray-500 hover:text-red-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                    <input id="image" type="file" name="image" accept="image/*" class="hidden"
                        @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = e => imagePreview = e.target.result; reader.readAsDataURL(file); }">
                    <p class="text-xs text-gray-500 mt-2">JPG, PNG or GIF. Max size 2MB.</p>
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="space-y-6">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Personal Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Full Name')" class="text-sm font-medium text-gray-700 mb-2" />
                    <x-text-input id="name" name="name" type="text"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                        :value="old('name', $user->name)" required placeholder="Enter your full name" />
                    <x-input-error class="mt-1 text-sm" :messages="$errors->get('name')" />
                </div>

                <!-- Username -->
                <div>
                    <x-input-label for="username" :value="__('Username')" class="text-sm font-medium text-gray-700 mb-2" />
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-500">@</span>
                        <x-text-input id="username" name="username" type="text"
                            class="block w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                            :value="old('username', $user->username)" required placeholder="username" />
                    </div>
                    <x-input-error class="mt-1 text-sm" :messages="$errors->get('username')" />
                </div>
            </div>

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email Address')" class="text-sm font-medium text-gray-700 mb-2" />
                <x-text-input id="email" name="email" type="email"
                    class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                    :value="old('email', $user->email)" required placeholder="your.email@example.com" />
                <x-input-error class="mt-1 text-sm" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                    <div class="mt-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            <span class="text-sm text-yellow-800 font-medium">Email verification required</span>
                        </div>
                        <p class="text-sm text-yellow-700 mt-1">
                            Your email address is unverified.
                            <button form="send-verification"
                                class="underline text-yellow-800 hover:text-yellow-900 font-medium">
                                Click here to re-send the verification email.
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm text-green-700 font-medium">
                                A new verification link has been sent to your email address.
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Bio -->
            <div>
                <x-input-label for="bio" :value="__('Bio')" class="text-sm font-medium text-gray-700 mb-2" />
                <textarea id="bio" name="bio" rows="4"
                    class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none"
                    placeholder="Tell us a little about yourself...">{{ old('bio', $user->bio) }}</textarea>
                <div class="flex justify-between mt-1">
                    <span class="text-xs text-gray-500">Share your story in a few words</span>
                    <span class="text-xs text-gray-500" id="bioCount">{{ strlen($user->bio ?? '') }}/160</span>
                </div>
                <x-input-error :messages="$errors->get('bio')" class="mt-1 text-sm" />
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200 mt-8">
            <div class="flex items-center">
                @if (session('status') === 'profile-updated')
                    <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                        class="flex items-center text-green-600 text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        Profile updated successfully!
                    </div>
                @endif
            </div>

            <button type="submit"
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Save Changes
            </button>
        </div>
    </form>

    <script>
        // Bio character counter
        document.getElementById('bio').addEventListener('input', function() {
            const count = this.value.length;
            document.getElementById('bioCount').textContent = count + '/160';
        });
    </script>
</section>
