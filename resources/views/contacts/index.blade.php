<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            {{ __('All Contacts') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">
                       {{ __('All Contacts') }}
                    </h3>

                    @auth
                    <a href="{{ route('contacts.create') }}"
                    class="inline-flex items-center gap-2
                            bg-indigo-600 hover:bg-indigo-700 font-semibold text-sm
                            px-4 py-2 rounded-md shadow-sm
                            transition duration-150 ease-in-out">

                        {{ __('New Contact') }}
                    </a>
                    @endauth
                </div>

                @if (session('success'))
                    <div class="mb-4 p-4 rounded-md bg-green-600 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                     <table class="w-full bg-white text-sm text-left text-gray-800">

                        <thead class="bg-gray-100 uppercase">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">Nmae</th>
                                <th class="px-6 py-3">Contact</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($contacts as $contact)
                                <tr class="border-b dark:border-gray-700
                                    hover:bg-gray-50 dark:hover:bg-gray-700">

                                    <td class="px-6 py-4">
                                        {{ $contact->id }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $contact->name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $contact->contact }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $contact->email }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @auth
                                            <a href="{{ route('contacts.show', $contact) }}"
                                               class="inline-flex items-center gap-2
                                                    bg-indigo-600 hover:bg-indigo-700 font-semibold text-sm
                                                    px-4 py-2 rounded-md shadow-sm
                                                    transition duration-150 ease-in-out
                                                    text-blue-600 hover:underline">
                                                Show
                                            </a>

                                            <a href="{{ route('contacts.edit', $contact) }}"
                                               class="inline-flex items-center gap-2
                                                    bg-indigo-600 hover:bg-indigo-700 font-semibold text-sm
                                                    px-4 py-2 rounded-md shadow-sm
                                                    transition duration-150 ease-in-out">
                                                Edit
                                            </a>

                                            <form 
                                                method="POST"
                                                action="{{ route('contacts.destroy', $contact) }}"
                                                onsubmit="return confirm('Deseja excluir este contato?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="inline-flex items-center gap-2
                                                            bg-indigo-600 hover:bg-indigo-700 font-semibold text-sm
                                                            px-4 py-2 rounded-md shadow-sm
                                                            transition duration-150 ease-in-out
                                                            text-red-600">
                                                    Delete
                                                </button>
                                            </form>
                                            @endauth

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center">
                                        Contact Empty.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>