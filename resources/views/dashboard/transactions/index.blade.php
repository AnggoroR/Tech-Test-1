<x-dashboard>
    <section class="dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-7xl px-4 lg:px-12">
            <div class="bg-white p-5 m-5 dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                    <div class="w-full md:w-1/2">
                        <form action="{{ route('index-transaction') }}" method="get" class="flex items-center">
                            <label for="simple-search" class="sr-only">Search</label>
                            <div class="relative w-full">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                       <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400"
                                        fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="text" name="search" id="simple-search" value="{{ request('search') }}"
                                    placeholder="Search"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full pl-10 p-2">
                            </div>
                        </form>
                    </div>
                    <div class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                        <a href="{{ route('create-transaction') }}"
                            class="flex items-center justify-center text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2">
                            <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            Add Transaction
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                            <tr>
                                <th class="px-6 py-3">No</th>
                                <th class="px-6 py-3">Product Code</th>
                                <th class="px-6 py-3">Product Name</th>
                                <th class="px-6 py-3">Quantity</th>
                                <th class="px-6 py-3">Total Price</th>
                                <th class="px-6 py-3">Transaction Date</th>
                                <th class="px-6 py-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        {{ $transactions->firstItem() + $loop->index }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $transaction->product->product_code }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $transaction->product->product_name }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $transaction->quantity }}
                                    </td>
                                    <td class="px-6 py-4">
                                        Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $transaction->transaction_date }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('show-transaction', $transaction->id) }}"
                                            class="text-blue-600 hover:underline mr-3">
                                            Show
                                        </a>
                                        <a href="{{ route('edit-transaction', $transaction->id) }}"
                                            class="text-yellow-600 hover:underline mr-3">
                                            Edit
                                        </a>
                                        <form action="{{ route('delete-transaction', $transaction->id) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Delete this transaction?')"
                                                class="text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-6">
                                        No transaction available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mx-4">
                {{ $transactions->links() }}
            </div>
        </div>
    </section>
</x-dashboard>
