<x-layouts.app>
    <section class="max-w-xl mx-auto py-12 px-6">
        <div class="bg-white p-8 rounded-xl shadow border">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Tipe Pembayaran</h2>

            <form action="{{ route('admin.payment_types.update', $paymentType->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-control w-full mb-6">
                    <label class="label">
                        <span class="label-text font-bold text-gray-700">Nama Tipe Pembayaran</span>
                    </label>
                    <input type="text" name="name" 
                           class="input input-bordered w-full focus:border-blue-900 @error('name') border-red-500 @enderror" 
                           value="{{ old('name', $paymentType->name) }}" required />
                    @error('name')
                        <span class="text-red-500 text-sm mt-1 font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 mt-8">
    <a href="{{ route('admin.payment_types.index') }}" class="btn btn-ghost border-gray-300">
        Batal
    </a>
    
    <button type="submit" class="btn !bg-blue-900 !text-white !border-none px-8 shadow-lg">
        Simpan Perubahan
    </button>
</div>
            </form>
        </div>
    </section>
</x-layouts.app>