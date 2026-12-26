@extends('layouts.admin')

@section('title', 'Kelola User')
@section('page_title', 'Kelola user')

@section('content')
<div class="bg-sheet border border-rule rounded-lg">
    <div class="px-6 py-4 border-b border-rule flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-ink">Daftar user</h2>
            <p class="text-sm text-graphite">Kelola akun pembaca yang memiliki akses ke katalog dan unduhan PDF.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark shrink-0">
            Tambah user
        </a>
    </div>

    @if ($daftarUser->isEmpty())
        <div class="p-8 text-center">
            <p class="text-sm text-graphite">Belum ada user terdaftar.</p>
            <a href="{{ route('admin.users.create') }}" class="mt-3 inline-block text-sm font-medium text-cobalt hover:underline">
                Tambah user baru
            </a>
        </div>
    @else
        <div class="md:hidden divide-y divide-rule">
            @foreach ($daftarUser as $user)
                <div class="p-4 space-y-3">
                    <div class="min-w-0">
                        <p class="font-medium text-ink truncate">{{ $user->nama_lengkap }}</p>
                        <p class="mt-0.5 text-xs text-graphite truncate">{{ $user->username }}</p>
                        <p class="mt-0.5 text-xs text-graphite truncate">{{ $user->email }}</p>
                    </div>
                    <div class="flex items-center gap-2 pt-2 border-t border-rule/60">
                        <a href="{{ route('admin.users.edit', $user->id_user) }}" class="flex-1 text-center px-3 py-1.5 text-xs font-medium text-cobalt border border-rule rounded-md hover:bg-paper">
                            Ubah
                        </a>
                        <form method="POST"
                              action="{{ route('admin.users.destroy', $user->id_user) }}"
                              class="flex-1"
                              data-confirm
                              data-confirm-title="Hapus akun user"
                              data-confirm-message="Akun {{ $user->nama_lengkap }} ({{ $user->username }}) akan dihapus permanen.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-3 py-1.5 text-xs font-medium text-crimson border border-crimson/30 rounded-md hover:bg-crimson-tint cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-paper border-b border-rule text-graphite">
                    <tr>
                        <th class="px-6 py-3 font-medium">Nama lengkap</th>
                        <th class="px-6 py-3 font-medium">Username</th>
                        <th class="px-6 py-3 font-medium">Email</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach ($daftarUser as $user)
                        <tr class="hover:bg-paper/60">
                            <td class="px-6 py-3.5 font-medium text-ink">{{ $user->nama_lengkap }}</td>
                            <td class="px-6 py-3.5 text-graphite">{{ $user->username }}</td>
                            <td class="px-6 py-3.5 text-graphite">{{ $user->email }}</td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user->id_user) }}" class="font-medium text-cobalt hover:underline mr-4">
                                    Ubah
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.users.destroy', $user->id_user) }}"
                                      class="inline"
                                      data-confirm
                                      data-confirm-title="Hapus akun user"
                                      data-confirm-message="Akun {{ $user->nama_lengkap }} ({{ $user->username }}) akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-crimson hover:underline cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($daftarUser->hasPages())
            <div class="px-6 py-4 border-t border-rule">
                {{ $daftarUser->links() }}
            </div>
        @endif
    @endif
</div>
@endsection