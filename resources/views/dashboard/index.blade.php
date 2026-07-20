<x-dashboard>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

        {{-- Total Products --}}
        <div class="bg-white rounded-xl shadow p-6 border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">
                        Total Products
                    </p>

                    <h2 class="text-3xl font-bold mt-2">
                        {{ $totalProducts }}
                    </h2>
                </div>

                <div class="bg-blue-100 p-4 rounded-full">
                    📦
                </div>
            </div>
        </div>

        {{-- Total Transactions --}}
        <div class="bg-white rounded-xl shadow p-6 border">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">
                        Total Transactions
                    </p>

                    <h2 class="text-3xl font-bold mt-2">
                        {{ $totalTransactions }}
                    </h2>
                </div>
                <div class="bg-green-100 p-4 rounded-full">
                    💳
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow border p-6">
        <h2 class="text-xl font-semibold mb-4">
            Welcome, {{ $name }} 👋
        </h2>
        <p class="text-gray-600 leading-7">
            Welcome to the <strong>TechTest Dashboard</strong>.
            You can manage products and transactions using the navigation menu on the left.
            Use the Product menu to add, edit, search, and delete products.
            Use the Transaction menu to record sales transactions.
        </p>
    </div>
    <div class="bg-white rounded-xl shadow border p-6 mt-8">
    <h2 class="text-lg font-semibold mb-4">
        Latest Products
    </h2>
    <table class="w-full">
        <thead class="border-b">
            <tr>
                <th class="text-left py-2">Code</th>
                <th class="text-left py-2">Name</th>
                <th class="text-left py-2">Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($latestProducts as $product)
                <tr class="border-b">
                    <td class="py-3">{{ $product->product_code }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>Rp{{ number_format($product->price,0,',','.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-dashboard>
