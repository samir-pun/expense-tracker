<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        Welcome back 
                    </h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-300">
                        You're logged in successfully. Manage your expenses below.
                    </p>
                </div>
            </div>

            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 hover:shadow-lg transition">
                    <h4 class="text-md font-semibold text-gray-900 dark:text-gray-100">
                        Expenses Overview
                    </h4>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        View all your recorded expenses in one place.
                    </p>

                    <a href="/expenses"
                       class="mt-4 inline-block px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        View Expenses
                    </a>
                </div>

                
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 hover:shadow-lg transition">
                    <h4 class="text-md font-semibold text-gray-900 dark:text-gray-100">
                        Add New Expense
                    </h4>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        Quickly add a new expense entry to your tracker.
                    </p>

                    <a href="/expenses/create"
                       class="mt-4 inline-block px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                        + Add Expense
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>