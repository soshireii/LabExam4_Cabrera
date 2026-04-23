<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Menu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg font-bold">

                {{-- Filter Form --}}
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('menu.index') }}" class="flex flex-wrap gap-4 items-center">

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Search:</label>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search rice name..."
                                class="w-96 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Category:</label>
                            <select name="category" class="w-48 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="All">All</option>
                                <option value="Premium" {{ request('category') == 'Premium' ? 'selected' : '' }}>Premium</option>
                                <option value="Regular" {{ request('category') == 'Regular' ? 'selected' : '' }}>Regular</option>
                                <option value="Health" {{ request('category') == 'Health' ? 'selected' : '' }}>Health</option>
                            </select>
                        </div>

                        <div class="self-end">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Filter
                            </button>
                            <a href="{{ route('menu.index') }}" class="ml-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                                Reset
                            </a>
                        </div>

                    </form>
                </div>

                {{-- Menu Table --}}
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-2">
                        <p>{{ __("Menu List") }}</p>
                        {{-- Add Button triggers modal --}}
                        <button onclick="document.getElementById('addModal').classList.remove('hidden')"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm">
                            + Add Menu
                        </button>
                    </div>

                    <table class="mt-4 w-full text-center border border-gray-300 border-collapse">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2">Rice ID</th>
                                <th class="border border-gray-300 px-4 py-2">Name</th>
                                <th class="border border-gray-300 px-4 py-2">Category</th>
                                <th class="border border-gray-300 px-4 py-2">Price</th>
                                <th class="border border-gray-300 px-4 py-2">Stock</th>
                                <th class="border border-gray-300 px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($menus as $menu)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 px-4 py-2">{{ $menu->id }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $menu->rice_name }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $menu->category }}</td>
                                <td class="border border-gray-300 px-4 py-2">₱{{ number_format($menu->price, 2) }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $menu->stock }}</td>
                                <td class="border border-gray-300 px-4 py-2 space-x-2">
                                    <a href="{{ route('menu.edit', $menu->id) }}"
                                        class="px-3 py-1 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 text-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Are you sure you want to delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="border border-gray-300 px-4 py-2 text-gray-500">No menu items found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- Add Modal --}}
    <div id="addModal" class="hidden fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h2 class="text-lg font-bold mb-4">Add Menu Item</h2>
            <form method="POST" action="{{ route('menu.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Rice Name</label>
                    <input type="text" name="rice_name" required
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category" required
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="Premium">Premium</option>
                        <option value="Regular">Regular</option>
                        <option value="Health">Health</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Price</label>
                    <input type="number" name="price" step="0.01" min="0" required
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Stock</label>
                    <input type="number" name="stock" min="0" required
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Add
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>