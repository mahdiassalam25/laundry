@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Edit Order</h1>
            <p class="text-gray-600">Perbarui informasi pesanan laundry</p>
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
            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">

                    <!-- Nama Pelanggan / Wali Santri -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Nama Pelanggan / Wali Santri <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_pelanggan" required
                            value="{{ old('nama_pelanggan', $order->nama_pelanggan) }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('nama_pelanggan') border-red-500 @enderror"
                            placeholder="Contoh: Bapak Ahmad">
                        @error('nama_pelanggan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No WhatsApp -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            No WhatsApp Wali Santri
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-gray-500 font-medium">+62</span>
                            </div>
                            <input type="text" name="whatsapp"
                                value="{{ old('whatsapp', $order->whatsapp) }}"
                                class="w-full pl-16 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('whatsapp') border-red-500 @enderror"
                                placeholder="81234567890">
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Untuk kirim nota otomatis via WhatsApp</p>
                        @error('whatsapp')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Layanan -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Layanan <span class="text-red-500">*</span>
                        </label>
                        <select name="layanan" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('layanan') border-red-500 @enderror">
                            <option value="">-- Pilih Layanan --</option>
                            <option value="Cuci Kering" {{ old('layanan', $order->layanan) == 'Cuci Kering' ? 'selected' : '' }}>Cuci Kering</option>
                            <option value="Cuci Basah" {{ old('layanan', $order->layanan) == 'Cuci Basah' ? 'selected' : '' }}>Cuci Basah</option>
                            <option value="Setrika" {{ old('layanan', $order->layanan) == 'Setrika' ? 'selected' : '' }}>Setrika</option>
                            <option value="Cuci + Setrika" {{ old('layanan', $order->layanan) == 'Cuci + Setrika' ? 'selected' : '' }}>Cuci + Setrika</option>
                        </select>
                        @error('layanan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Grid 2 Kolom: Berat dan Jumlah Pakaian -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Berat -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Berat (kg)
                            </label>
                            <div class="relative">
                                <input type="number" name="berat" step="0.1"
                                    value="{{ old('berat', $order->berat) }}"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('berat') border-red-500 @enderror"
                                    placeholder="2.5">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <span class="text-gray-500 font-medium">kg</span>
                                </div>
                            </div>
                            @error('berat')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah Pakaian -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Jumlah Pakaian
                            </label>
                            <div class="relative">
                                <input type="number" name="jumlah_pakaian" min="0"
                                    value="{{ old('jumlah_pakaian', $order->jumlah_pakaian) }}"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('jumlah_pakaian') border-red-500 @enderror"
                                    placeholder="10">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <span class="text-gray-500 font-medium">pcs</span>
                                </div>
                            </div>
                            @error('jumlah_pakaian')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Total Harga -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Total Harga <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-gray-500 font-medium">Rp</span>
                            </div>
                            <input type="number" name="total_harga" required
                                value="{{ old('total_harga', $order->total_harga) }}"
                                class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('total_harga') border-red-500 @enderror"
                                placeholder="0">
                            @error('total_harga')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Tahap Proses -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Tahap Proses <span class="text-red-500">*</span>
                        </label>
                        <select name="process_status" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('process_status') border-red-500 @enderror">
                            <option value="penerimaan" {{ old('process_status', $order->process_status) == 'penerimaan' ? 'selected' : '' }}>Penerimaan</option>
                            <option value="pencucian" {{ old('process_status', $order->process_status) == 'pencucian' ? 'selected' : '' }}>Pencucian</option>
                            <option value="pengeringan" {{ old('process_status', $order->process_status) == 'pengeringan' ? 'selected' : '' }}>Pengeringan</option>
                            <option value="setrika" {{ old('process_status', $order->process_status) == 'setrika' ? 'selected' : '' }}>Setrika</option>
                            <option value="selesai" {{ old('process_status', $order->process_status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('process_status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('status') border-red-500 @enderror">
                            <option value="proses" {{ old('status', $order->status) == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="selesai" {{ old('status', $order->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="diambil" {{ old('status', $order->status) == 'diambil' ? 'selected' : '' }}>Sudah Diambil</option>
                        </select>
                        @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Catatan / Notes -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Catatan (Opsional)
                        </label>
                        <textarea name="catatan" rows="3"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('catatan') border-red-500 @enderror"
                            placeholder="Tambahkan catatan khusus untuk pesanan ini...">{{ old('catatan', $order->catatan) }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">Contoh: Pisahkan pakaian putih, jangan pakai pewangi tertentu, dll</p>
                        @error('catatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t-2 border-gray-200">
                    <a href="{{ route('admin.orders.index') }}"
                        class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition-colors">
                        Kembali
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-lg shadow-lg transform hover:scale-105 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Order
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
