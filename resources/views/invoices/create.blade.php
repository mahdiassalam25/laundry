@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.invoices.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Buat Invoice Baru</h1>
            <p class="text-gray-600">Isi form di bawah untuk membuat invoice</p>
        </div>

        <!-- Error Alert -->
        @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h3 class="text-red-800 font-semibold mb-2">Ada kesalahan!</h3>
                    <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="{{ route('admin.invoices.store') }}" method="POST" id="invoiceForm">
                @csrf

                <div class="space-y-6">

                    <!-- Pilih Order -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Pilih Order <span class="text-red-500">*</span>
                        </label>
                        <select name="order_id" id="order_id" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('order_id') border-red-500 @enderror">
                            <option value="">-- Pilih Order --</option>
                            @if($order)
                            <option value="{{ $order->id }}" selected>
                                {{ $order->invoice_number ?? 'Order #'.$order->id }} - {{ $order->nama_pelanggan }} - Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </option>
                            @endif
                        </select>
                        @error('order_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Invoice akan dibuat berdasarkan order yang dipilih</p>
                    </div>

                    <!-- Customer Name -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Nama Pelanggan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="customer_name" id="customer_name" required
                            value="{{ old('customer_name', $order->nama_pelanggan ?? '') }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('customer_name') border-red-500 @enderror"
                            placeholder="Nama pelanggan">
                        @error('customer_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Customer WhatsApp -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            No WhatsApp Pelanggan
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-gray-500 font-medium">+62</span>
                            </div>
                            <input type="text" name="customer_whatsapp" id="customer_whatsapp"
                                value="{{ old('customer_whatsapp', $order->whatsapp ?? '') }}"
                                class="w-full pl-16 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('customer_whatsapp') border-red-500 @enderror"
                                placeholder="81234567890">
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Untuk kirim invoice via WhatsApp</p>
                        @error('customer_whatsapp')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subtotal -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Subtotal <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-gray-500 font-medium">Rp</span>
                            </div>
                            <input type="number" name="subtotal" id="subtotal" required
                                value="{{ old('subtotal', $order->total_harga ?? 0) }}"
                                class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('subtotal') border-red-500 @enderror"
                                placeholder="0"
                                oninput="calculateTotal()">
                            @error('subtotal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Grid 2 Kolom: Discount dan Tax -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Discount -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Diskon
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <span class="text-gray-500 font-medium">Rp</span>
                                </div>
                                <input type="number" name="discount" id="discount"
                                    value="{{ old('discount', 0) }}"
                                    class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('discount') border-red-500 @enderror"
                                    placeholder="0"
                                    oninput="calculateTotal()">
                            </div>
                            @error('discount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tax -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Pajak / Biaya Tambahan
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <span class="text-gray-500 font-medium">Rp</span>
                                </div>
                                <input type="number" name="tax" id="tax"
                                    value="{{ old('tax', 0) }}"
                                    class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('tax') border-red-500 @enderror"
                                    placeholder="0"
                                    oninput="calculateTotal()">
                            </div>
                            @error('tax')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Total (Read-only, calculated) -->
                    <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Total yang Harus Dibayar
                        </label>
                        <div class="text-3xl font-extrabold text-blue-600" id="totalDisplay">
                            Rp {{ number_format(old('subtotal', $order->total_harga ?? 0), 0, ',', '.') }}
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Catatan (Opsional)
                        </label>
                        <textarea name="notes" rows="3"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('notes') border-red-500 @enderror"
                            placeholder="Tambahkan catatan untuk invoice ini...">{{ old('notes') }}</textarea>
                        @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Send WhatsApp Checkbox -->
                    <div>
                        <label for="send_whatsapp" class="inline-flex items-center">
                            <input id="send_whatsapp" type="checkbox" name="send_whatsapp" value="1"
                                {{ old('send_whatsapp') ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            <span class="ml-2 text-sm font-medium text-gray-700">Kirim invoice via WhatsApp setelah dibuat</span>
                        </label>
                        <p class="mt-1 text-xs text-gray-500 ml-6">Invoice akan otomatis dikirim ke nomor WhatsApp pelanggan</p>
                    </div>

                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t-2 border-gray-200">
                    <a href="{{ route('admin.invoices.index') }}"
                        class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-lg shadow-lg transform hover:scale-105 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Buat Invoice
                    </button>
                </div>

            </form>
        </div>

        <!-- Info Card -->
        <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-blue-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div class="text-sm text-blue-700">
                    <p class="font-semibold mb-1">Tips Membuat Invoice:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Pilih order yang sudah selesai untuk dibuatkan invoice</li>
                        <li>Subtotal akan otomatis terisi dari total harga order</li>
                        <li>Anda bisa menambahkan diskon atau pajak jika diperlukan</li>
                        <li>Total akan dihitung otomatis: Subtotal - Diskon + Pajak</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function calculateTotal() {
    const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const tax = parseFloat(document.getElementById('tax').value) || 0;

    const total = subtotal - discount + tax;

    document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

// Calculate on page load
document.addEventListener('DOMContentLoaded', function() {
    calculateTotal();
});
</script>
@endsection
