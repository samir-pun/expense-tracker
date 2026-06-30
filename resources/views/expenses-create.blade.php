<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">
                {{ __('Add New Expense') }}
            </h2>

            <a href="/expenses"
               class="text-blue-600 hover:underline">
                ⬅ Back to Expenses
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6">

                <form method="POST" action="/expenses" class="space-y-5">
                    @csrf

                   
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Title
                        </label>
                        <input type="text"
                               name="title"
                               required
                               class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Amount
                        </label>
                        <input type="number"
                               name="amount"
                               step="0.01"
                               required
                               class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                   
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Type
                        </label>
                        <select name="type"
                                required
                                class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>

                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Date
                        </label>
                        <input type="date"
                               name="date"
                               required
                               class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                            Save Expense
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>