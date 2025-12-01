<x-app>

    <header class="flex items-center justify-between">

        <x-heading>Data Barang</x-heading>

        <a class="btn btn-neutral" href="/goods/create">Tambah Barang</a>

    </header>

    <section class="space-y-4">

        <div class="rounded-box border-base-content/5 bg-base-100 max-h-196 overflow-x-auto border">
            <table class="table-zebra table-pin-rows table-pin-cols table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th>Harga</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($goods as $good)
                        <tr class="hover:bg-base-300">
                            <td class="font-bold">{{ $loop->iteration }}</td>
                            <td>{{ $good->code }}</td>
                            <td>{{ $good->name }}</td>
                            <td>{{ Number::currency($good->price, in: 'IDR') }}</td>
                            <td class="flex justify-end gap-2">
                                <a class="btn btn-sm" href="/goods/{{ $good->id }}/edit">
                                    Edit
                                </a>
                                <form action="/goods/{{ $good->id }}" method="POST"
                                    onsubmit="return confirm('Yakin?')">
                                    @method('DELETE')
                                    @csrf

                                    <button class="btn btn-error btn-sm" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center" colspan="4">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $goods->links() }}

    </section>

</x-app>
