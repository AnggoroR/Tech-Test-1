<x-dashboard>
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">
                Edit Transaction
            </h2>
            <form action="{{ route('update-transaction', $transaction->id) }}" method="POST">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">

                    {{-- Product --}}
                    <div class="sm:col-span-2">
                        <label for="product_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Product
                        </label>
                        <select name="product_id" id="product_id"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id', $transaction->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->product_code }}
                                    -
                                    {{ $product->product_name }}
                                    (Rp {{ number_format($product->price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Quantity --}}
                    <div class="w-full">
                        <label for="quantity" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Quantity
                        </label>
                        <input type="number" name="quantity" id="quantity" min="1"
                            value="{{ old('quantity', $transaction->quantity) }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                        @error('quantity')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Transaction Date --}}
                    <div class="w-full">
                        <label for="transaction_date"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Transaction Date
                        </label>
                        <input type="date" name="transaction_date" id="transaction_date"
                            value="{{ old('transaction_date', $transaction->transaction_date) }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                        @error('transaction_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
                <div class="flex gap-3 mt-6">
                    <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800">
                        Update Transaction
                    </button>
                    <a href="{{ route('index-transaction') }}"
                        class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </section>
</x-dashboard>
