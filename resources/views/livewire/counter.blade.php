<form
wire:submit='increase'
class="flex items-center space-x-2 p-4 bg-white rounded-lg shadow-sm border border-gray-100 max-w-sm">
    <!-- Number Input -->
    <input type="number" wire:model="number"
        class="block w-24 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-3 py-2 outline-none border"
        placeholder="0">

    <!-- Increase Button -->
    <button type="submit"
        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
        Increase
    </button>
</form>
