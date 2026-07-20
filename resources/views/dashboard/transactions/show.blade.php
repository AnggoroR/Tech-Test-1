<x-dashboard>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
            <h2 class="mb-2 text-2xl font-semibold leading-none text-gray-900 dark:text-white">
                Transaction #{{ $transaction->id }}
            </h2>
            <p class="mb-6 text-xl font-extrabold text-gray-900 dark:text-white">
                Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
            </p>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <dt class="mb-2 font-semibold text-gray-900 dark:text-white">
                        Product Code
                    </dt>
                    <dd class="text-gray-500 dark:text-gray-400">
                        {{ $transaction->product->product_code }}
                    </dd>
                </div>
                <div>
                    <dt class="mb-2 font-semibold text-gray-900 dark:text-white">
                        Product Name
                    </dt>
                    <dd class="text-gray-500 dark:text-gray-400">
                        {{ $transaction->product->product_name }}
                    </dd>
                </div>
                <div>
                    <dt class="mb-2 font-semibold text-gray-900 dark:text-white">
                        Product Price
                    </dt>
                    <dd class="text-gray-500 dark:text-gray-400">
                        Rp{{ number_format($transaction->product->price, 0, ',', '.') }}
                    </dd>
                </div>
                <div>
                    <dt class="mb-2 font-semibold text-gray-900 dark:text-white">
                        Quantity
                    </dt>
                    <dd class="text-gray-500 dark:text-gray-400">
                        {{ $transaction->quantity }}
                    </dd>
                </div>
                <div>
                    <dt class="mb-2 font-semibold text-gray-900 dark:text-white">
                        Total Price
                    </dt>
                    <dd class="text-gray-500 dark:text-gray-400">
                        Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                    </dd>
                </div>
                <div>
                    <dt class="mb-2 font-semibold text-gray-900 dark:text-white">
                        Transaction Date
                    </dt>
                    <dd class="text-gray-500 dark:text-gray-400">
                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                    </dd>
                </div>
                <div>
                    <dt class="mb-2 font-semibold text-gray-900 dark:text-white">
                        Created At
                    </dt>
                    <dd class="text-gray-500 dark:text-gray-400">
                        {{ $transaction->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                    </dd>
                </div>
                <div>
                    <dt class="mb-2 font-semibold text-gray-900 dark:text-white">
                        Updated At
                    </dt>
                    <dd class="text-gray-500 dark:text-gray-400">
                        {{ $transaction->updated_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                    </dd>
                </div>
            </dl>
            <div class="flex items-center space-x-4 mt-8">
                <a href="{{ route('edit-transaction', $transaction->id) }}"
                    class="inline-flex items-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5">
                    <svg class="mr-2 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                        <path fill-rule="evenodd"
                            d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                            clip-rule="evenodd"/>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('index-transaction') }}"
                    class="inline-flex items-center text-white bg-gray-600 hover:bg-gray-700 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5">
                    Back
                </a>
            </div>
        </div>
    </section>
</x-dashboard>
