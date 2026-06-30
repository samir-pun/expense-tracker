<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">
                {{ __('My Expenses') }}
            </h2>

            <a href="/expenses/create"
               class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                + Add Expense
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

           
            <div>
                <a href="/expenses"
                   class="text-blue-600 hover:underline">
                     Refresh List
                </a>
            </div>

            
            @if(count($expenses) > 0)

                <div class="space-y-4">

                    @foreach($expenses as $expense)
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 flex items-center justify-between hover:shadow-lg transition">

                            
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $expense->title }}
                                </h3>

                                <p class="text-gray-600 dark:text-gray-400 mt-1">
                                    NPR {{ $expense->amount }}
                                    <span class="ml-2 px-2 py-1 text-xs rounded bg-gray-200 dark:bg-gray-700">
                                        {{ $expense->type }}
                                    </span>
                                </p>
                            </div>

                            
                            <div class="flex items-center space-x-3">

                                
                                <a href="/expenses/{{ $expense->id }}/edit"
                                   class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm transition">
                                     Edit
                                </a>

                               
                                <form action="/expenses/{{ $expense->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this expense?')"
                                            class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm transition">
                                        Delete
                                    </button>
                                </form>

                            </div>

                        </div>
                    @endforeach

                </div>

            @else
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow text-gray-600 dark:text-gray-300">
                    No expenses found. Start by adding a new one.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>