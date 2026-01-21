<x-layouts.app>
    <section class="max-w-7xl mx-auto py-12 px-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Tipe Pembayaran</h1>
            <a href="{{ route('admin.payment_types.create') }}" class="btn bg-blue-900 hover:bg-blue-800 text-white border-none">
                + Tambah Baru
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4 shadow-lg border-none bg-emerald-500 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="overflow-x-auto bg-white rounded-xl shadow border">
            <table class="table w-full">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="w-20 text-center uppercase tracking-wider">No</th>
                        <th class="uppercase tracking-wider">Nama Tipe Pembayaran</th>
                        <th class="text-center w-48 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($paymentTypes as $index => $type)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="text-center font-medium text-gray-500">{{ $index + 1 }}</th>
                        <td class="font-semibold text-gray-700">{{ $type->name }}</td>
                        <td class="text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.payment_types.edit', $type->id) }}" class="btn btn-sm btn-warning font-bold">
                                    Edit
                                </a>
                                
                                <form action="{{ route('admin.payment_types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tipe pembayaran ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm bg-red-600 hover:bg-red-700 text-white border-none shadow-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-12 text-gray-400 italic">
                            Belum ada tipe pembayaran tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>