@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <a href="{{ route('admin.invoices.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Daftar Invoice
                </a>
                <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Detail Invoice</h1>
                <p class="text-gray-600">Invoice No: <span class="font-bold text-blue-600">{{ $invoice->invoice_number }}</span></p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.invoices.edit', $invoice->id) }}"
                    class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg shadow transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('admin.invoices.pdf', $invoice->id) }}" target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white font-semibold rounded-lg shadow transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Download PDF
                </a>
            </div>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="text-green-800 font-medium">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        <!-- Invoice Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Invoice Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-3xl font-bold mb-2">INVOICE</h2>
                        <p class="text-blue-100">Laundry Ukhuwah</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-blue-100">Tanggal Invoice</p>
                        <p class="text-lg font-semibold">{{ $invoice->created_at->format('d F Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Invoice Body -->
            <div class="px-8 py-6">
                <!-- Customer Info & Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Customer Info -->
                    <div>
                        <h3 class="text-sm font-bold text-gray-500 uppercase mb-2">Ditagihkan Kepada:</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="font-bold text-gray-900 text-lg">{{ $invoice->customer_name }}</p>
                            @if ($invoice->customer_whatsapp)
                            <p class="text-gray-600 mt-1">
                                <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                +62{{ $invoice->customer_whatsapp }}
                            </p>
                            @endif
                            @if ($invoice->customer && $invoice->customer->email)
                            <p class="text-gray-600 mt-1">{{ $invoice->customer->email }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Invoice Status -->
                    <div>
                        <h3 class="text-sm font-bold text-gray-500 uppercase mb-2">Status & Info:</h3>
                        <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                            <div>
                                <p class="text-sm text-gray-600">Status Pembayaran</p>
                                @if ($invoice->status === 'paid')
                                <span class="inline-flex items-center px-3 py-1 mt-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Lunas
                                </span>
                                @elseif ($invoice->status === 'pending')
                                <span class="inline-flex items-center px-3 py-1 mt-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    Pending
                                </span>
                                @else
                                <span class="inline-flex items-center px-3 py-1 mt-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    Dibatalkan
                                </span>
                                @endif
                            </div>
                            @if ($invoice->paid_at)
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Pembayaran</p>
                                <p class="font-medium">{{ $invoice->paid_at->format('d F Y, H:i') }}</p>
                            </div>
                            @endif
                            @if ($invoice->order)
                            <div>
                                <p class="text-sm text-gray-600">Order Terkait</p>
                                <p class="font-medium">{{ $invoice->order->invoice_number ?? 'Order #'.$invoice->order_id }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Order Details (if order exists) -->
                @if ($invoice->order)
                <div class="mb-8">
                    <h3 class="text-sm font-bold text-gray-500 uppercase mb-3">Detail Layanan:</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div>
                                <p class="text-xs text-gray-500">Layanan</p>
                                <p class="font-semibold">{{ $invoice->order->layanan }}</p>
                            </div>
                            @if ($invoice->order->berat)
                            <div>
                                <p class="text-xs text-gray-500">Berat</p>
                                <p class="font-semibold">{{ $invoice->order->berat }} kg</p>
                            </div>
                            @endif
                            @if ($invoice->order->jumlah_pakaian)
                            <div>
                                <p class="text-xs text-gray-500">Jumlah Pakaian</p>
                                <p class="font-semibold">{{ $invoice->order->jumlah_pakaian }} pcs</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-xs text-gray-500">Status Order</p>
                                <p class="font-semibold capitalize">{{ $invoice->order->status }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Invoice Breakdown -->
                <div class="mb-8">
                    <h3 class="text-sm font-bold text-gray-500 uppercase mb-3">Rincian Pembayaran:</h3>
                    <div class="bg-gray-50 rounded-lg overflow-hidden">
                        <table class="w-full">
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-3 text-gray-700">Subtotal</td>
                                    <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @if ($invoice->discount > 0)
                                <tr>
                                    <td class="px-4 py-3 text-gray-700">Diskon</td>
                                    <td class="px-4 py-3 text-right font-semibold text-red-600">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                @if ($invoice->tax > 0)
                                <tr>
                                    <td class="px-4 py-3 text-gray-700">Pajak / Biaya Tambahan</td>
                                    <td class="px-4 py-3 text-right font-semibold text-blue-600">+ Rp {{ number_format($invoice->tax, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                <tr class="bg-blue-600 text-white">
                                    <td class="px-4 py-4 font-bold text-lg">TOTAL</td>
                                    <td class="px-4 py-4 text-right font-bold text-2xl">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Notes -->
                @if ($invoice->notes)
                <div class="mb-8">
                    <h3 class="text-sm font-bold text-gray-500 uppercase mb-2">Catatan:</h3>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                        <p class="text-gray-700">{{ $invoice->notes }}</p>
                    </div>
                </div>
                @endif

                <!-- WhatsApp Status -->
                @if ($invoice->whatsapp_sent)
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span class="text-green-800 font-medium">
                            Invoice telah dikirim via WhatsApp pada {{ $invoice->whatsapp_sent_at->format('d F Y, H:i') }}
                        </span>
                    </div>
                </div>
                @elseif ($invoice->customer_whatsapp)
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                    <form action="{{ route('admin.invoices.send-whatsapp', $invoice->id) }}" method="POST" class="flex items-center justify-between">
                        @csrf
                        <span class="text-blue-800 font-medium">Invoice belum dikirim via WhatsApp</span>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg shadow transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Kirim via WhatsApp
                        </button>
                    </form>
                </div>
                @endif

            </div>

            <!-- Invoice Footer -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500 text-center">Terima kasih atas kepercayaan Anda menggunakan layanan Laundry Ukhuwah</p>
            </div>
        </div>

    </div>
</div>
@endsection
