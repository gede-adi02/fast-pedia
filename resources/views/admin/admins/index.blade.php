@extends('layouts.admin')

@section('title', 'Kelola Admin')
@section('page_title', 'Kelola admin')

@section('content')
<div class="bg-sheet border border-rule rounded-lg">
    <div class="px-6 py-4 border-b border-rule flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-ink">Daftar admin</h2>
            <p class="text-sm text-graphite">Akun pengelola yang sedang digunakan tidak dapat dihapus.</p>
        </div>
        <a href="{{ route('admin.admins.create') }}" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark shrink-0">
            Tambah admin
        </a>
    </div>

    @if ($daftarAdmin->isEmpty())
        <div class="p-8 text-center">
            <p class="text-sm text-graphite">Belum ada data admin.</p>
        </div>
    @else
        <div class="md:hidden divide-y divide-rule">
            @foreach ($daftarAdmin as $admin)
                @php $isSelf = (int) $admin->id_admin === (int) $idAdminLogin; @endphp
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium text-ink truncate">{{ $admin->nama_lengkap }}</p>
                            <p class="mt-0.5 text-xs text-graphite truncate">{{ $admin->username }}</p>
                        </div>
                        @if ($isSelf)
                            <span class="shrink-0 inline-flex rounded px-2 py-0.5 text-xs font-medium bg-cobalt-tint text-cobalt">
                                Akun aktif
                            </span>
                        @else
                            <span class="shrink-0 text-xs text-graphite">Pengelola</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 pt-2 border-t border-rule/60">
                        <a href="{{ route('admin.admins.edit', $admin->id_admin) }}" class="flex-1 text-center px-3 py-1.5 text-xs font-medium text-cobalt border border-rule rounded-md hover:bg-paper">
                            Ubah
                        </a>
                        @if ($isSelf)
                            <button type="button" disabled aria-disabled="true" class="flex-1 px-3 py-1.5 text-xs font-medium text-graphite/60 border border-rule rounded-md cursor-not-allowed" title="Akun sendiri tidak dapat dihapus">
                                Hapus
                            </button>
                        @else
                            <form method="POST"
                                  action="{{ route('admin.admins.destroy', $admin->id_admin) }}"
                                  class="flex-1"
                                  data-confirm
                                  data-confirm-title="Hapus akun admin"
                                  data-confirm-message="Akun admin {{ $admin->nama_lengkap }} ({{ $admin->username }}) akan dihapus. Buku yang pernah diunggah tetap tersimpan.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-3 py-1.5 text-xs font-medium text-crimson border border-crimson/30 rounded-md hover:bg-crimson-tint cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        @endif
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
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach ($daftarAdmin as $admin)
                        @php $isSelf = (int) $admin->id_admin === (int) $idAdminLogin; @endphp
                        <tr class="hover:bg-paper/60">
                            <td class="px-6 py-3.5 font-medium text-ink">{{ $admin->nama_lengkap }}</td>
                            <td class="px-6 py-3.5 text-graphite">{{ $admin->username }}</td>
                            <td class="px-6 py-3.5">
                                @if ($isSelf)
                                    <span class="inline-flex rounded px-2 py-0.5 text-xs font-medium bg-cobalt-tint text-cobalt">
                                        Akun aktif
                                    </span>
                                @else
                                    <span class="text-graphite">Pengelola</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.admins.edit', $admin->id_admin) }}" class="font-medium text-cobalt hover:underline mr-4">
                                    Ubah
                                </a>
                                @if ($isSelf)
                                    <button type="button" disabled aria-disabled="true" class="text-graphite/60 cursor-not-allowed" title="Akun sendiri tidak dapat dihapus">Hapus</button>
                                @else
                                    <form method="POST"
                                          action="{{ route('admin.admins.destroy', $admin->id_admin) }}"
                                          class="inline"
                                          data-confirm
                                          data-confirm-title="Hapus akun admin"
                                          data-confirm-message="Akun admin {{ $admin->nama_lengkap }} ({{ $admin->username }}) akan dihapus. Buku yang pernah diunggah tetap tersimpan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-crimson hover:underline cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($daftarAdmin->hasPages())
            <div class="px-6 py-4 border-t border-rule">
                {{ $daftarAdmin->links() }}
            </div>
        @endif
    @endif
</div>
@endsection