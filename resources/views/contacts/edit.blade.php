<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            {{ __('Edit Contact') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('contacts.update', $contact) }}" method="post">
                    @csrf
                    @method('PATCH')

                    <div class="mt-2">
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $contact->name)" autofocus autocomplete="off" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div class="mt-2">
                        <x-input-label for="contact" :value="__('Contact')" />
                        <x-text-input id="contact" name="contact" type="text" class="mt-1 block w-full" :value="old('contact', $contact->contact)" autofocus autocomplete="off" />
                        <x-input-error class="mt-2" :messages="$errors->get('contact')" />
                    </div>

                    <div class="mt-2">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="text" class="mt-1 block w-full" :value="old('email', $contact->email)" autofocus autocomplete="off" />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div class="mt-2 flex items-center gap-4">
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>