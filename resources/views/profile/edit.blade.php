<x-app-layout>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Profile Settings') }}
            </h1>
        </div>

        <div class="space-y-6">
            <div class="bg-white/[0.03] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 md:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="bg-white/[0.03] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 md:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="bg-rose-500/[0.02] backdrop-blur-sm ring-1 ring-rose-500/20 rounded-2xl p-6 md:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
