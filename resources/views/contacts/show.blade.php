<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            {{ __('Detail Contact') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mt-2">
                    <x-input-label for="id" :value="__('Id')" />
                    <x-text-input disabled id="id" name="id" type="text" class="mt-1 block w-full" :value="old('id', $contact->id)" autofocus autocomplete="off" />
                </div>

                <div class="mt-2">
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input disabled id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $contact->name)" autofocus autocomplete="off" />
                </div>

                <div class="mt-2">
                    <x-input-label for="contact" :value="__('Contact')" />
                    <x-text-input disabled id="contact" name="contact" type="text" class="mt-1 block w-full" :value="old('contact', $contact->contact)" autofocus autocomplete="off" />
                </div>

                <div class="mt-2">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input disabled id="email" name="email" type="text" class="mt-1 block w-full" :value="old('email', $contact->email)" autofocus autocomplete="off" />
                </div>

                <div class="mt-2 flex items-center gap-4">
                    <a href="{{ route('contacts.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 border rounded-md font-semibold text-xs text-white uppercase">
                        {{ __('Back') }}
                    </a>

                    <a href="{{ route('contacts.edit', $contact) }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 border rounded-md font-semibold text-xs text-white uppercase">
                        {{ __('Edit') }}
                    </a>

                    <form 
                        method="POST"
                        action="{{ route('contacts.destroy', $contact) }}"
                        onsubmit="return confirm('Delete this contact?')">
                        @csrf
                        @method('DELETE')

                        <x-danger-button type="submit">
                            Delete
                        </x-danger-button>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>